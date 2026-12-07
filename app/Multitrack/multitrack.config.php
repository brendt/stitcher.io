<?php

declare(strict_types=1);

use App\Multitrack\MultitrackConfig;

use function Tempest\env;

/**
 * Parses "kid:hex,kid:hex" into ['kid' => 'hex'].
 *
 * @return array<string, string>
 */
$parsePublicKeys = static function (?string $value): array {
    $keys = [];

    foreach (array_filter(explode(',', (string) $value)) as $pair) {
        $kid = trim(strstr($pair, ':', before_needle: true) ?: '');
        $publicKey = trim(substr((string) strstr($pair, ':'), 1));

        if ($kid !== '' && $publicKey !== '') {
            $keys[$kid] = $publicKey;
        }
    }

    return $keys;
};

/**
 * Parses a JSON object of price ids to majors: {"pri_…": [1]}.
 *
 * @return array<string, int[]>
 */
$parsePrices = static function (?string $value): array {
    $decoded = json_decode((string) $value, associative: true);

    if (! is_array($decoded)) {
        return [];
    }

    $prices = [];

    foreach ($decoded as $priceId => $majors) {
        $prices[(string) $priceId] = array_values(array_map(intval(...), is_array($majors) ? $majors : [$majors]));
    }

    return $prices;
};

return new MultitrackConfig(
    signingKid: env('MULTITRACK_SIGNING_KID', default: MultitrackConfig::DEV_KID),
    signingSeed: env('MULTITRACK_SIGNING_SEED', default: MultitrackConfig::DEV_SEED),
    retiredPublicKeys: $parsePublicKeys(env('MULTITRACK_RETIRED_PUBLIC_KEYS')),
    paddleEnvironment: env('MULTITRACK_PADDLE_ENVIRONMENT', default: 'sandbox'),
    paddleApiKey: env('MULTITRACK_PADDLE_API_KEY'),
    paddleWebhookSecret: env('MULTITRACK_PADDLE_WEBHOOK_SECRET'),
    paddleClientToken: env('MULTITRACK_PADDLE_CLIENT_TOKEN'),
    paddlePrices: $parsePrices(env('MULTITRACK_PADDLE_PRICES')),
    checkoutPriceId: env('MULTITRACK_PADDLE_CHECKOUT_PRICE_ID'),
    priceLabel: env('MULTITRACK_PRICE_LABEL', default: '$49'),
    supportEmail: env('MULTITRACK_SUPPORT_EMAIL', default: 'brendt@stitcher.io'),
);
