<?php

declare(strict_types=1);

namespace App\Multitrack\License\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateMultitrackLoginLinksTable implements MigratesUp
{
    public string $name = '2026-12-07_04_create_multitrack_login_links_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('multitrack_login_links')
            ->primary()
            ->string('tokenHash', length: 64)
            ->string('email')
            ->datetime('expiresAt')
            ->datetime('usedAt', nullable: true)
            ->unique('tokenHash');
    }
}
