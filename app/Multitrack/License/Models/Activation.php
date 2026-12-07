<?php

declare(strict_types=1);

namespace App\Multitrack\License\Models;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;
use Tempest\DateTime\DateTime;

#[Table('multitrack_activations')]
final class Activation
{
    use IsDatabaseModel;

    public function __construct(
        public string $publicId,
        public License $license,
        /** A one-way hash of the Mac's hardware id, as sent by the app: 64 hex characters. */
        public string $machine,
        public string $appVersion,
        public DateTime $createdAt,
        public DateTime $lastSeenAt,
    ) {}

    public static function findByPublicId(string $publicId): ?self
    {
        /** @var self|null */
        return self::select()->with('license')->where('publicId', $publicId)->first();
    }

    /** @return self[] */
    public static function forLicense(License $license): array
    {
        /** @var self[] */
        return self::select()
            ->with('license')
            ->where('license_id', $license->id->value)
            ->orderBy('createdAt')
            ->all();
    }
}
