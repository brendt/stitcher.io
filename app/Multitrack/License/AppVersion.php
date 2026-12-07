<?php

declare(strict_types=1);

namespace App\Multitrack\License;

final readonly class AppVersion
{
    /** Returns the app's major version, where 0.x counts as 1. Null when the version can't be parsed. */
    public static function major(string $version): ?int
    {
        $matches = [];

        if (preg_match('/^\s*v?(\d+)(\.\d+)*/', $version, $matches) !== 1) {
            return null;
        }

        return max(1, (int) ($matches[1] ?? 0));
    }
}
