<?php

declare(strict_types=1);

namespace App\Multitrack\License\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateMultitrackTrialsTable implements MigratesUp
{
    public string $name = '2026-12-07_03_create_multitrack_trials_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('multitrack_trials')
            ->primary()
            ->string('publicId', length: 32)
            ->string('machine', length: 64)
            ->integer('major')
            ->datetime('createdAt')
            ->unique('publicId')
            ->unique('machine', 'major');
    }
}
