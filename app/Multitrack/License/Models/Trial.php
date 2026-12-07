<?php

declare(strict_types=1);

namespace App\Multitrack\License\Models;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;
use Tempest\DateTime\DateTime;

#[Table('multitrack_trials')]
final class Trial
{
    use IsDatabaseModel;

    public const int DAYS = 14;

    public function __construct(
        public string $publicId,
        public string $machine,
        public int $major,
        public DateTime $createdAt,
    ) {}

    public static function findByPublicId(string $publicId): ?self
    {
        /** @var self|null */
        return self::select()->where('publicId', $publicId)->first();
    }

    public static function findFor(string $machine, int $major): ?self
    {
        /** @var self|null */
        return self::select()->where('machine', $machine)->where('major', $major)->first();
    }

    public int $expiresAt {
        get => $this->createdAt->getTimestamp()->getSeconds() + (self::DAYS * 86_400);
    }
}
