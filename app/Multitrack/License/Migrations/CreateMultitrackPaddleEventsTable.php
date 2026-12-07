<?php

declare(strict_types=1);

namespace App\Multitrack\License\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateMultitrackPaddleEventsTable implements MigratesUp
{
    public string $name = '2026-12-07_05_create_multitrack_paddle_events_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('multitrack_paddle_events')
            ->primary()
            ->string('eventId', length: 64)
            ->string('eventType', length: 64)
            ->datetime('processedAt')
            ->unique('eventId');
    }
}
