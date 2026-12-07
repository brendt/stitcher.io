<?php

declare(strict_types=1);

namespace App\Multitrack\License\Signing;

/**
 * The contents of a license token, as described in spec §2.
 */
final readonly class TokenPayload
{
    public const array PRO_FEATURES = ['unlimited_tracks', 'scenes', 'track_names', 'appearance'];

    /**
     * @param string[] $features
     * @param int[] $majors
     */
    public function __construct(
        public string $licenseId,
        public string $activationId,
        public string $machine,
        public string $plan,
        public array $features,
        public int $issuedAt,
        public ?int $refreshBefore,
        public ?int $expiresAt,
        public array $majors,
    ) {}

    public function toJson(string $kid): string
    {
        return json_encode([
            'v' => 1,
            'kid' => $kid,
            'license_id' => $this->licenseId,
            'activation_id' => $this->activationId,
            'machine' => $this->machine,
            'plan' => $this->plan,
            'features' => array_values($this->features),
            'issued_at' => $this->issuedAt,
            'refresh_before' => $this->refreshBefore,
            'expires_at' => $this->expiresAt,
            'majors' => array_values($this->majors),
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
