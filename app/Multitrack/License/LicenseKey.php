<?php

declare(strict_types=1);

namespace App\Multitrack\License;

/**
 * License keys are 16 characters of Crockford base32 (80 random bits), shown as XXXX-XXXX-XXXX-XXXX.
 */
final readonly class LicenseKey
{
    private const string ALPHABET = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

    /** Returns a new key in its normalized form (no dashes). */
    public static function generate(): string
    {
        $bits = '';

        foreach (str_split(random_bytes(10)) as $byte) {
            $bits .= str_pad(decbin(ord($byte)), 8, '0', STR_PAD_LEFT);
        }

        $alphabet = str_split(self::ALPHABET);
        $key = '';

        foreach (str_split($bits, 5) as $chunk) {
            $key .= $alphabet[(int) bindec($chunk)] ?? '';
        }

        return $key;
    }

    /** Normalizes user input: trims, uppercases, drops spaces and dashes, and maps O to 0 and I/L to 1. */
    public static function normalize(string $input): string
    {
        $key = strtoupper(trim($input));
        $key = str_replace([' ', '-', "\t"], '', $key);

        return strtr($key, ['O' => '0', 'I' => '1', 'L' => '1']);
    }

    public static function isValid(string $normalized): bool
    {
        return strlen($normalized) === 16 && strspn($normalized, self::ALPHABET) === 16;
    }

    public static function format(string $normalized): string
    {
        return implode('-', str_split($normalized, 4));
    }
}
