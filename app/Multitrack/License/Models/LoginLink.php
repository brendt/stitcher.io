<?php

declare(strict_types=1);

namespace App\Multitrack\License\Models;

use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;
use Tempest\DateTime\DateTime;

#[Table('multitrack_login_links')]
final class LoginLink
{
    use IsDatabaseModel;

    public function __construct(
        /** SHA-256 of the token in the link: the token itself is never stored. */
        public string $tokenHash,
        public string $email,
        public DateTime $expiresAt,
    ) {}

    /** Declared outside of the constructor, so models loaded from the database get the default too. */
    public ?DateTime $usedAt = null;

    public static function findByTokenHash(string $tokenHash): ?self
    {
        /** @var self|null */
        return self::select()->where('tokenHash', $tokenHash)->first();
    }
}
