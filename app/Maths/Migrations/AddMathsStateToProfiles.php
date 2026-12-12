<?php

namespace App\Maths\Migrations;

use Tempest\Database\MigratesUp;
use Tempest\Database\QueryStatement;
use Tempest\Database\QueryStatements\AlterTableStatement;
use Tempest\Database\QueryStatements\JsonStatement;

final class AddMathsStateToProfiles implements MigratesUp
{
    public string $name = '2026-12-12-001_add_maths_state_to_profiles';

    public function up(): QueryStatement
    {
        // The maths trainer's progress (points, stickers, shop) follows the profile across devices
        return new AlterTableStatement('profiles')
            ->add(new JsonStatement('mathsState', nullable: true));
    }
}
