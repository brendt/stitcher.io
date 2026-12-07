<?php

namespace Tests\Multitrack;

use App\Multitrack\License\Mail\LicenseKeysEmail;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\Paddle\PaddleSignature;
use Tempest\Http\Status;
use Tempest\Testing\Test;
use Tempest\Testing\Testers\Database\TestsDatabase;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestResponseHelper;
use Tempest\Testing\Testers\Http\TestsHttp;
use Tempest\Testing\Testers\Mail\TestsMail;

use function Tempest\Testing\test;

final class PaddleWebhookTest
{
    use TestsDatabase;
    use TestsHttp;
    use TestsMail;
    use HasContainer;
    use TestsLicensing;

    #[Test]
    public function rejects_unsigned_and_stale_webhooks(): void
    {
        $this->setUpLicensing();
        $body = json_encode($this->transactionCompleted());

        $this->http
            ->withoutSecFetchHeaders()
            ->post('/multitrack/paddle/webhook', body: $body, headers: ['content-type' => 'application/json'])
            ->assertStatus(Status::UNAUTHORIZED);

        $this->http
            ->withoutSecFetchHeaders()
            ->post('/multitrack/paddle/webhook', body: $body, headers: [
                'content-type' => 'application/json',
                'paddle-signature' => PaddleSignature::create($body, 'wrong secret', $this->clock->seconds()),
            ])
            ->assertStatus(Status::UNAUTHORIZED);

        $this->http
            ->withoutSecFetchHeaders()
            ->post('/multitrack/paddle/webhook', body: $body, headers: [
                'content-type' => 'application/json',
                'paddle-signature' => PaddleSignature::create($body, self::WEBHOOK_SECRET, $this->clock->seconds() - 3600),
            ])
            ->assertStatus(Status::UNAUTHORIZED);

        $this->database->assertTableEmpty('multitrack_licenses');
    }

    #[Test]
    public function signature_rotation_with_multiple_h1_values(): void
    {
        $body = '{"a":1}';
        $now = 1_800_000_000;
        $header = sprintf('ts=%d;h1=%s;h1=%s', $now, str_repeat('0', 64), hash_hmac('sha256', "{$now}:{$body}", 'secret'));

        test(PaddleSignature::isValid($header, $body, 'secret', $now))->isTrue();
        test(PaddleSignature::isValid($header, $body . ' ', 'secret', $now))->isFalse();
    }

    #[Test]
    public function a_completed_transaction_creates_one_license_per_unit_and_emails_them(): void
    {
        $this->setUpLicensing();

        $this->webhook($this->transactionCompleted(quantity: 3))->assertStatus(Status::OK);

        $licenses = License::select()->all();
        test($licenses)->hasCount(3);
        test($licenses[0]->email)->is('ctm_1@example.com');
        test($licenses[0]->majorVersions())->is([1]);
        test($licenses[0]->paddleTransactionId)->is('txn_1');
        test($licenses[0]->paddleItemId)->is('txnitm_1');
        test($licenses[0]->paddleCustomerId)->is('ctm_1');

        $this->mailer->assertSent(LicenseKeysEmail::class);
        $this->assertMailSentTo('ctm_1@example.com');
        test($this->sentMail())->hasCount(1);
        test($this->renderedMail())->contains($licenses[0]->formattedKey);
        test($this->renderedMail())->contains($licenses[2]->formattedKey);
    }

    #[Test]
    public function unmapped_prices_are_ignored(): void
    {
        $this->setUpLicensing();

        $this->webhook($this->transactionCompleted(priceId: 'pri_tshirt'))->assertStatus(Status::OK);

        $this->database->assertTableEmpty('multitrack_licenses');
        test($this->sentMail())->hasCount(0);
    }

    #[Test]
    public function retries_are_idempotent(): void
    {
        $this->setUpLicensing();
        $event = $this->transactionCompleted(quantity: 2);

        $this->webhook($event)->assertStatus(Status::OK);
        $this->webhook($event)->assertStatus(Status::OK);

        // A different event about the same transaction doesn't create new keys either.
        $this->webhook([...$event, 'event_id' => 'evt_other'])->assertStatus(Status::OK);

        $this->database->assertTableHasCount('multitrack_licenses', 2);
    }

    #[Test]
    public function a_failure_halfway_makes_paddle_retry(): void
    {
        $this->setUpLicensing();
        $this->paddleCustomers->fail = true;

        $this->webhook($this->transactionCompleted())->assertServerError();
        $this->database->assertTableEmpty('multitrack_paddle_events');

        $this->paddleCustomers->fail = false;

        $this->webhook($this->transactionCompleted())->assertStatus(Status::OK);
        $this->database->assertTableHasCount('multitrack_licenses', 1);
    }

    #[Test]
    public function an_approved_full_refund_revokes_the_license(): void
    {
        $this->setUpLicensing();
        $this->webhook($this->transactionCompleted())->assertStatus(Status::OK);

        $this->webhook($this->adjustment(status: 'pending_approval'))->assertStatus(Status::OK);
        test(License::select()->first()->isRevoked)->isFalse();

        $this->webhook($this->adjustment(eventId: 'evt_adj_2', status: 'approved', type: 'partial', eventType: 'adjustment.updated'))->assertStatus(Status::OK);
        test(License::select()->first()->isRevoked)->isFalse();

        $this->webhook($this->adjustment(eventId: 'evt_adj_3', status: 'approved', eventType: 'adjustment.updated'))->assertStatus(Status::OK);

        $license = License::select()->first();
        test($license->isRevoked)->isTrue();
        test($license->revokedReason)->is('refunded');
    }

    #[Test]
    public function a_chargeback_revokes_the_license(): void
    {
        $this->setUpLicensing();
        $this->webhook($this->transactionCompleted())->assertStatus(Status::OK);

        $this->webhook($this->adjustment(action: 'chargeback', status: 'approved'))->assertStatus(Status::OK);

        test(License::select()->first()->revokedReason)->is('chargeback');
    }

    private function webhook(array $event): TestResponseHelper
    {
        $body = json_encode($event);

        return $this->http->withoutSecFetchHeaders()->post('/multitrack/paddle/webhook', body: $body, headers: [
            'content-type' => 'application/json',
            'paddle-signature' => PaddleSignature::create($body, self::WEBHOOK_SECRET, $this->clock->seconds()),
        ]);
    }

    private function transactionCompleted(int $quantity = 1, string $priceId = 'pri_mtr1'): array
    {
        return [
            'event_id' => 'evt_txn_1',
            'event_type' => 'transaction.completed',
            'occurred_at' => '2026-12-07T12:00:00.000000Z',
            'data' => [
                'id' => 'txn_1',
                'status' => 'completed',
                'customer_id' => 'ctm_1',
                'billed_at' => '2026-12-07T11:59:00.000000Z',
                'items' => [
                    ['price' => ['id' => $priceId], 'quantity' => $quantity],
                ],
                'details' => [
                    'line_items' => [
                        ['id' => 'txnitm_1', 'price_id' => $priceId, 'quantity' => $quantity],
                    ],
                ],
            ],
        ];
    }

    private function adjustment(
        string $eventId = 'evt_adj_1',
        string $action = 'refund',
        string $status = 'approved',
        string $type = 'full',
        string $eventType = 'adjustment.created',
    ): array {
        return [
            'event_id' => $eventId,
            'event_type' => $eventType,
            'data' => [
                'id' => 'adj_1',
                'action' => $action,
                'status' => $status,
                'transaction_id' => 'txn_1',
                'customer_id' => 'ctm_1',
                'items' => [
                    ['item_id' => 'txnitm_1', 'type' => $type, 'amount' => '4900'],
                ],
            ],
        ];
    }
}
