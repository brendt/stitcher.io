<?php

declare(strict_types=1);

namespace App\Multitrack\License\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateMultitrackRateLimitsTable implements MigratesUp
{
    public string $name = '2026-12-07_06_create_multitrack_rate_limits_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('multitrack_rate_limits')
            ->primary()
            ->string('bucket', length: 128)
            ->integer('hits')
            ->datetime('expiresAt')
            ->unique('bucket')
            ->index('expiresAt');
    }
}
