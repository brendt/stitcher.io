<?php

declare(strict_types=1);

namespace App\Multitrack\License\Paddle;

use App\Multitrack\MultitrackConfig;
use Tempest\Clock\Clock;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Responses\Json;
use Tempest\Http\Status;
use Tempest\Log\Logger;
use Tempest\Router\Post;
use Tempest\Router\Stateless;

/**
 * Receives Paddle Billing webhooks (spec §4). Anything other than a 2xx makes Paddle retry, which is what we want when
 * something on our side fails halfway: handling is idempotent.
 */
#[Stateless]
final readonly class PaddleWebhookController
{
    public const string PATH = '/multitrack/paddle/webhook';

    public function __construct(
        private MultitrackConfig $config,
        private PaddleWebhookHandler $handler,
        private Clock $clock,
        private Logger $logger,
    ) {}

    #[Post(self::PATH)]
    public function __invoke(Request $request): Response
    {
        // Verify against the raw body, before anything is parsed.
        $rawBody = $request->raw ?? '';

        $isSigned = PaddleSignature::isValid(
            header: $request->headers->get('paddle-signature'),
            rawBody: $rawBody,
            secret: $this->config->paddleWebhookSecret ?? '',
            now: $this->clock->seconds(),
        );

        if (! $isSigned) {
            $this->logger->warning('Rejected a Paddle webhook with a missing, invalid or stale signature.');

            return new Json(['code' => 'invalid_signature', 'message' => 'The webhook signature is missing, invalid or stale.'], Status::UNAUTHORIZED);
        }

        $event = json_decode($rawBody, associative: true);

        if (! is_array($event) || ! is_string($event['event_id'] ?? null) || ! is_string($event['event_type'] ?? null) || ! is_array($event['data'] ?? null)) {
            return new Json(['code' => 'invalid_payload', 'message' => 'The webhook payload is not a Paddle event.'], Status::BAD_REQUEST);
        }

        /** @var array<string, mixed> $data */
        $data = $event['data'];

        $this->handler->handle($event['event_id'], $event['event_type'], $data);

        return new Json(['ok' => true]);
    }
}
