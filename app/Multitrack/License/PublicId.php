<?php

declare(strict_types=1);

namespace App\Multitrack\License;

/** Opaque, random ids for things the app gets to see, so they don't reveal how many licenses exist. */
final readonly class PublicId
{
    public static function generate(string $prefix): string
    {
        return $prefix . '_' . strtolower(rtrim(sodium_bin2base64(random_bytes(12), SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING), '='));
    }
}
