<?php

declare(strict_types=1);

namespace App\Multitrack\License\Models;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;
use Tempest\DateTime\DateTime;

/** A processed Paddle webhook event, so retries are handled only once. */
#[Table('multitrack_paddle_events')]
final class PaddleEvent
{
    use IsDatabaseModel;

    public function __construct(
        public string $eventId,
        public string $eventType,
        public DateTime $processedAt,
    ) {}
}
