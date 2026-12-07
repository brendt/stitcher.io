<?php

declare(strict_types=1);

namespace App\Multitrack;

final class MultitrackConfig
{
    public const string DEV_KID = 'dev';

    /** The dev seed is public on purpose: only local builds of the app trust it. */
    public const string DEV_SEED = '20e4aa702a53ff60f66269688fa2fcd4233859edaa80bf629e031940c6394ab6';

    /**
     * @param string $signingKid The `kid` of the key that signs new tokens.
     * @param string $signingSeed The 32-byte Ed25519 seed of that key, hex encoded.
     * @param array<string, string> $retiredPublicKeys Public keys (hex) of keys that signed tokens in the past, by `kid`. Tokens signed with them can still be refreshed.
     * @param array<string, int[]> $paddlePrices Paddle price ids mapped to the major versions they unlock.
     */
    public function __construct(
        private(set) string $signingKid = self::DEV_KID,
        private(set) string $signingSeed = self::DEV_SEED,
        private(set) array $retiredPublicKeys = [],
        private(set) string $paddleEnvironment = 'sandbox',
        private(set) ?string $paddleApiKey = null,
        private(set) ?string $paddleWebhookSecret = null,
        private(set) ?string $paddleClientToken = null,
        private(set) array $paddlePrices = [],
        private(set) ?string $checkoutPriceId = null,
        private(set) string $priceLabel = '$49',
        private(set) string $supportEmail = 'brendt@stitcher.io',
    ) {}

    public bool $isPaddleSandbox {
        get => $this->paddleEnvironment !== 'live';
    }

    public string $paddleApiUrl {
        get => $this->isPaddleSandbox ? 'https://sandbox-api.paddle.com' : 'https://api.paddle.com';
    }

    /** @return int[] */
    public function majorsForPrice(string $priceId): array
    {
        return $this->paddlePrices[$priceId] ?? [];
    }
}
