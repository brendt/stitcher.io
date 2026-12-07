<?php

declare(strict_types=1);

namespace App\Multitrack\License\Paddle;

/**
 * Verifies Paddle's "Paddle-Signature" header: "ts=…;h1=…", where h1 is the HMAC-SHA256 of "{ts}:{raw body}" with the
 * notification destination's secret. While a secret is being rotated, the header carries more than one h1.
 *
 * @see https://developer.paddle.com/webhooks/signature-verification
 */
final readonly class PaddleSignature
{
    /** Reject signatures older than this, against replays. */
    public const int TOLERANCE_SECONDS = 300;

    public static function isValid(?string $header, string $rawBody, string $secret, int $now): bool
    {
        if ($header === null || $header === '' || $secret === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(';', $header) as $part) {
            $name = trim(strstr($part, '=', before_needle: true) ?: '');
            $value = trim(substr((string) strstr($part, '='), 1));

            match ($name) {
                'ts' => $timestamp = $value,
                'h1' => $signatures[] = $value,
                default => null,
            };
        }

        if ($timestamp === null || ! ctype_digit($timestamp) || $signatures === []) {
            return false;
        }

        if (abs($now - (int) $timestamp) > self::TOLERANCE_SECONDS) {
            return false;
        }

        $expected = hash_hmac('sha256', "{$timestamp}:{$rawBody}", $secret);

        return array_any($signatures, fn (string $signature) => hash_equals($expected, $signature));
    }

    public static function create(string $rawBody, string $secret, int $timestamp): string
    {
        return sprintf('ts=%d;h1=%s', $timestamp, hash_hmac('sha256', "{$timestamp}:{$rawBody}", $secret));
    }
}
