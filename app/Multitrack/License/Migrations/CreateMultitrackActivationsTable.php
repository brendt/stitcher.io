<?php

declare(strict_types=1);

namespace App\Multitrack\License\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateMultitrackActivationsTable implements MigratesUp
{
    public string $name = '2026-12-07_02_create_multitrack_activations_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('multitrack_activations')
            ->primary()
            ->string('publicId', length: 32)
            ->belongsTo('multitrack_activations.license_id', 'multitrack_licenses.id')
            ->string('machine', length: 64)
            ->string('appVersion', length: 32)
            ->datetime('createdAt')
            ->datetime('lastSeenAt')
            ->unique('publicId')
            ->unique('license_id', 'machine');
    }
}
