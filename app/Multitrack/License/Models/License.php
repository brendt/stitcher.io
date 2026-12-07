<?php

declare(strict_types=1);

namespace App\Multitrack\License\Models;

use App\Multitrack\License\LicenseKey;
use Tempest\Database\IsDatabaseModel;
use Tempest\Database\Table;
use Tempest\DateTime\DateTime;

#[Table('multitrack_licenses')]
final class License
{
    use IsDatabaseModel;

    public function __construct(
        public string $publicId,
        /** The normalized key, without dashes. */
        public string $key,
        /** Comma-separated major versions, e.g. "1" or "1,2". */
        public string $majors,
        public string $email,
        public DateTime $createdAt,
    ) {}

    // Optional fields are declared outside of the constructor: models loaded from the database don't go through it,
    // so promoted defaults would leave them uninitialized.

    public ?string $paddleTransactionId = null;

    public ?string $paddleItemId = null;

    public int $paddleUnit = 0;

    public ?string $paddleCustomerId = null;

    public ?DateTime $revokedAt = null;

    public ?string $revokedReason = null;

    public string $formattedKey {
        get => LicenseKey::format($this->key);
    }

    public bool $isRevoked {
        get => $this->revokedAt !== null;
    }

    /** @return int[] */
    public function majorVersions(): array
    {
        return array_values(array_map(intval(...), array_filter(explode(',', $this->majors), fn (string $major) => $major !== '')));
    }

    public function includesMajor(int $major): bool
    {
        return in_array($major, $this->majorVersions(), strict: true);
    }

    /** @param int[] $majors */
    public static function serializeMajors(array $majors): string
    {
        $majors = array_values(array_unique(array_map(intval(...), $majors)));
        sort($majors);

        return implode(',', $majors);
    }

    public static function findByKey(string $normalizedKey): ?self
    {
        /** @var self|null */
        return self::select()->where('key', $normalizedKey)->first();
    }

    /** @return self[] */
    public static function forEmail(string $email): array
    {
        /** @var self[] */
        return self::select()->where('email', $email)->orderBy('createdAt')->all();
    }

    public static function forPaddleUnit(string $transactionId, string $itemId, int $unit): ?self
    {
        /** @var self|null */
        return self::select()
            ->where('paddleTransactionId', $transactionId)
            ->where('paddleItemId', $itemId)
            ->where('paddleUnit', $unit)
            ->first();
    }

    /** @return self[] */
    public static function forPaddleItem(string $transactionId, string $itemId): array
    {
        /** @var self[] */
        return self::select()
            ->where('paddleTransactionId', $transactionId)
            ->where('paddleItemId', $itemId)
            ->all();
    }
}
