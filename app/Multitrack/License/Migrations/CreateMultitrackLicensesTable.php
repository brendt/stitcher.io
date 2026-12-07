<?php

declare(strict_types=1);

namespace App\Multitrack\License\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\CreateTableStatement;

final class CreateMultitrackLicensesTable implements MigratesUp
{
    public string $name = '2026-12-07_01_create_multitrack_licenses_table';

    public function up(): QueryStatement
    {
        return new CreateTableStatement('multitrack_licenses')
            ->primary()
            ->string('publicId', length: 32)
            ->string('key', length: 16)
            ->string('majors', length: 64)
            ->string('email')
            ->string('paddleTransactionId', length: 64, nullable: true)
            ->string('paddleItemId', length: 64, nullable: true)
            ->integer('paddleUnit', default: 0)
            ->string('paddleCustomerId', length: 64, nullable: true)
            ->datetime('createdAt')
            ->datetime('revokedAt', nullable: true)
            ->string('revokedReason', length: 32, nullable: true)
            ->unique('publicId')
            ->unique('key')
            ->raw('UNIQUE KEY `multitrack_licenses_paddle_unit` (`paddleTransactionId`, `paddleItemId`, `paddleUnit`)')
            ->index('email');
    }
}
