<?php

declare(strict_types=1);

namespace App\Multitrack\License;

use Tempest\Clock\Clock;
use Tempest\Database\Database;
use Tempest\Database\Query;
use Tempest\DateTime\DateTime;
use Tempest\Http\Request;

/**
 * A fixed-window rate limiter, stored in the database so it holds across PHP processes.
 */
final readonly class RateLimiter
{
    public function __construct(
        private Database $database,
        private Clock $clock,
    ) {}

    /** Records an attempt and returns whether it's allowed. */
    public function attempt(string $action, Request $request, int $maxPerMinute = 10): bool
    {
        $now = $this->clock->seconds();
        $window = intdiv($now, 60);
        $client = hash('sha256', $request->ip?->toString() ?? 'unknown');
        $bucket = "{$action}:{$client}:{$window}";

        $this->database->execute(new Query(
            'INSERT INTO multitrack_rate_limits (bucket, hits, expiresAt) VALUES (?, 1, ?) ON DUPLICATE KEY UPDATE hits = hits + 1',
            [$bucket, DateTime::fromTimestamp(($window + 1) * 60)->format('yyyy-MM-dd HH:mm:ss')],
        ));

        $row = $this->database->fetchFirst(new Query('SELECT hits FROM multitrack_rate_limits WHERE bucket = ?', [$bucket]));

        if (random_int(1, 100) === 1) {
            $this->database->execute(new Query(
                'DELETE FROM multitrack_rate_limits WHERE expiresAt < ?',
                [DateTime::fromTimestamp($now)->format('yyyy-MM-dd HH:mm:ss')],
            ));
        }

        return (int) ($row['hits'] ?? 0) <= $maxPerMinute;
    }
}
