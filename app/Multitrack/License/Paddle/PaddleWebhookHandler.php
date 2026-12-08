<?php

declare(strict_types=1);

namespace App\Multitrack\License\Paddle;

use App\Multitrack\License\LicenseKey;
use App\Multitrack\License\Mail\LicenseKeysEmail;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\Models\PaddleEvent;
use App\Multitrack\License\PublicId;
use App\Multitrack\MultitrackConfig;
use Tempest\Clock\Clock;
use Tempest\DateTime\DateTime;
use Tempest\Log\Logger;
use Tempest\Mail\Mailer;

/**
 * Handles Paddle events. Each step is idempotent on Paddle's ids, so a retry after a failure halfway is safe; the event
 * id is only recorded once everything succeeded.
 */
final readonly class PaddleWebhookHandler
{
    private const array REVOKING_ACTIONS = [
        'refund' => 'refunded',
        'chargeback' => 'chargeback',
    ];

    public function __construct(
        private MultitrackConfig $config,
        private PaddleCustomers $customers,
        private Mailer $mailer,
        private Clock $clock,
        private Logger $logger,
    ) {}

    /** @param array<string, mixed> $data */
    public function handle(string $eventId, string $eventType, array $data): void
    {
        if (PaddleEvent::count()->where('eventId', $eventId)->execute() > 0) {
            return;
        }

        match ($eventType) {
            'transaction.completed' => $this->onTransactionCompleted($data),
            'adjustment.created', 'adjustment.updated' => $this->onAdjustment($data),
            default => null,
        };

        PaddleEvent::create(
            eventId: $eventId,
            eventType: $eventType,
            processedAt: $this->now(),
        );
    }

    /** @param array<string, mixed> $transaction */
    private function onTransactionCompleted(array $transaction): void
    {
        $transactionId = (string) ($transaction['id'] ?? '');
        $customerId = is_string($transaction['customer_id'] ?? null) ? $transaction['customer_id'] : null;
        $items = $this->lineItems($transaction);

        $mapped = array_filter($items, fn (array $item) => $this->config->majorsForPrice($item['priceId']) !== []);

        if ($transactionId === '') {
            $this->logger->warning('Ignored a Paddle transaction.completed event without a transaction id.');

            return;
        }

        if ($mapped === []) {
            $this->logger->warning(sprintf(
                'Ignored Paddle transaction %s: none of its prices (%s) are in MULTITRACK_PADDLE_PRICES (%s).',
                $transactionId,
                implode(', ', array_column($items, 'priceId')) ?: 'no line items found',
                implode(', ', array_keys($this->config->paddlePrices)) ?: 'empty',
            ));

            return;
        }

        $licenses = [];
        $email = null;

        foreach ($mapped as $item) {
            $majors = $this->config->majorsForPrice($item['priceId']);

            // One license per unit: quantity 3 gets 3 keys.
            for ($unit = 0; $unit < $item['quantity']; $unit++) {
                $license = License::forPaddleUnit($transactionId, $item['id'], $unit);

                if ($license === null) {
                    $email ??= $this->customers->emailFor($customerId ?? throw new \RuntimeException("Transaction {$transactionId} has no customer."));

                    $license = License::create(
                        publicId: PublicId::generate('lic'),
                        key: LicenseKey::generate(),
                        majors: License::serializeMajors($majors),
                        email: $email,
                        createdAt: $this->purchasedAt($transaction),
                        paddleTransactionId: $transactionId,
                        paddleItemId: $item['id'],
                        paddleUnit: $unit,
                        paddleCustomerId: $customerId,
                    );

                    $this->logger->info(sprintf('Created Multitrack license %s for transaction %s.', $license->publicId, $transactionId));
                }

                $licenses[] = $license;
            }
        }

        $this->mailer->send(new LicenseKeysEmail(
            to: $licenses[0]->email,
            licenses: $licenses,
            afterPurchase: true,
        ));
    }

    /** @param array<string, mixed> $adjustment */
    private function onAdjustment(array $adjustment): void
    {
        $action = (string) ($adjustment['action'] ?? '');
        $reason = self::REVOKING_ACTIONS[$action] ?? null;
        $transactionId = (string) ($adjustment['transaction_id'] ?? '');

        if ($reason === null || ($adjustment['status'] ?? null) !== 'approved' || $transactionId === '') {
            return;
        }

        $items = $adjustment['items'] ?? [];

        foreach (is_array($items) ? $items : [] as $item) {
            if (! is_array($item) || ! is_string($item['item_id'] ?? null)) {
                continue;
            }

            if (($item['type'] ?? null) !== 'full') {
                $this->logger->info(sprintf('Partial %s on Paddle item %s of transaction %s: licenses stay valid.', $action, $item['item_id'], $transactionId));

                continue;
            }

            $licenses = License::forPaddleItem($transactionId, $item['item_id']);

            foreach ($licenses as $license) {
                if ($license->isRevoked) {
                    continue;
                }

                $license->revokedAt = $this->now();
                $license->revokedReason = $reason;
                $license->save();

                $this->logger->info(sprintf('Revoked Multitrack license %s (%s).', $license->publicId, $reason));
            }
        }
    }

    /**
     * Normalizes a transaction's items. Paddle lists line items, with their own ids, under details.line_items; adjustments
     * refer to those ids.
     *
     * @param array<string, mixed> $transaction
     * @return array<int, array{id: string, priceId: string, quantity: int}>
     */
    private function lineItems(array $transaction): array
    {
        $items = [];

        $lineItems = $transaction['details']['line_items'] ?? [];

        foreach (is_array($lineItems) ? $lineItems : [] as $lineItem) {
            if (! is_array($lineItem) || ! is_string($lineItem['id'] ?? null)) {
                continue;
            }

            $priceId = $lineItem['price_id'] ?? $lineItem['price']['id'] ?? null;

            if (! is_string($priceId)) {
                continue;
            }

            $items[] = [
                'id' => $lineItem['id'],
                'priceId' => $priceId,
                'quantity' => max(1, (int) ($lineItem['quantity'] ?? 1)),
            ];
        }

        return $items;
    }

    /** @param array<string, mixed> $transaction */
    private function purchasedAt(array $transaction): DateTime
    {
        $billedAt = $transaction['billed_at'] ?? $transaction['created_at'] ?? null;

        return is_string($billedAt) ? DateTime::parse($billedAt) : $this->now();
    }

    private function now(): DateTime
    {
        return DateTime::fromTimestamp($this->clock->seconds());
    }
}
