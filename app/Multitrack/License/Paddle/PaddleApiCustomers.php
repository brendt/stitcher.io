<?php

declare(strict_types=1);

namespace App\Multitrack\License\Paddle;

use App\Multitrack\MultitrackConfig;
use RuntimeException;
use Tempest\HttpClient\HttpClient;

final readonly class PaddleApiCustomers implements PaddleCustomers
{
    public function __construct(
        private HttpClient $http,
        private MultitrackConfig $config,
    ) {}

    public function emailFor(string $customerId): string
    {
        if ($this->config->paddleApiKey === null || $this->config->paddleApiKey === '') {
            throw new RuntimeException('MULTITRACK_PADDLE_API_KEY is not set.');
        }

        $response = $this->http->get(
            uri: sprintf('%s/customers/%s', $this->config->paddleApiUrl, rawurlencode($customerId)),
            headers: [
                'Authorization' => 'Bearer ' . $this->config->paddleApiKey,
                'Accept' => 'application/json',
            ],
        );

        $body = $response->body;

        if (is_string($body)) {
            $body = json_decode($body, associative: true);
        }

        $email = is_array($body) ? $body['data']['email'] ?? null : null;

        if (! $response->status->isSuccessful() || ! is_string($email) || $email === '') {
            throw new RuntimeException(sprintf('Could not fetch the email of Paddle customer %s (HTTP %d).', $customerId, $response->status->value));
        }

        return $email;
    }
}
