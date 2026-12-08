<?php

declare(strict_types=1);

namespace App\Multitrack\License;

use App\Multitrack\License\Api\ApiError;
use App\Multitrack\License\Models\Activation;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\Models\Trial;
use Tempest\Clock\Clock;
use Tempest\Database\Database;
use Tempest\Database\Query;
use Tempest\DateTime\DateTime;

/**
 * What the app's four API calls do (spec §3). Final answers are thrown as ApiError, anything else is our own trouble.
 */
final readonly class LicenseService
{
    public const int MAX_ACTIVATIONS = 3;

    public function __construct(
        private Database $database,
        private Transaction $transaction,
        private TokenIssuer $issuer,
        private Clock $clock,
    ) {}

    public function activate(string $key, string $machine, string $appVersion): string
    {
        $appMajor = AppVersion::major($appVersion) ?? throw ApiError::invalidRequest();
        $normalizedKey = LicenseKey::normalize($key);

        $license = LicenseKey::isValid($normalizedKey) ? License::findByKey($normalizedKey) : null;

        if ($license === null) {
            throw ApiError::invalidKey();
        }

        if ($license->isRevoked) {
            throw ApiError::revoked($license->revokedReason);
        }

        if (! $license->includesMajor($appMajor)) {
            throw ApiError::wrongVersion($license->majorVersions(), $appMajor);
        }

        $activation = $this->transaction->run(function () use ($license, $machine, $appVersion): Activation {
            // Lock the license, so concurrent activations can't exceed the limit.
            $this->database->fetch(new Query('SELECT id FROM multitrack_licenses WHERE id = ? FOR UPDATE', [$license->id->value]));

            $activations = Activation::forLicense($license);
            $now = $this->now();

            foreach ($activations as $existing) {
                if ($existing->machine !== $machine) {
                    continue;
                }

                // Reinstalling doesn't use up a Mac.
                $existing->appVersion = $appVersion;
                $existing->lastSeenAt = $now;

                return $existing->save();
            }

            if (count($activations) >= self::MAX_ACTIVATIONS) {
                throw ApiError::activationLimit(self::MAX_ACTIVATIONS);
            }

            return Activation::create(
                publicId: PublicId::generate('act'),
                license: $license,
                machine: $machine,
                appVersion: $appVersion,
                createdAt: $now,
                lastSeenAt: $now,
            );
        });

        return $this->issuer->forActivation($license, $activation);
    }

    /** @param array<string, mixed> $payload A verified token payload. */
    public function refresh(array $payload): string
    {
        if (($payload['plan'] ?? null) === 'trial') {
            return $this->refreshTrial($payload);
        }

        $activation = $this->findActivation($payload);

        if ($activation->license->isRevoked) {
            throw ApiError::revoked($activation->license->revokedReason);
        }

        $activation->lastSeenAt = $this->now();
        $activation->save();

        return $this->issuer->forActivation($activation->license, $activation);
    }

    /** @param array<string, mixed> $payload A verified token payload. */
    public function deactivate(array $payload): void
    {
        if (($payload['plan'] ?? null) === 'trial') {
            // A trial isn't tied to a slot: there's nothing to free up, and the trial stays used.
            return;
        }

        $this->findActivation($payload)->delete();
    }

    public function startTrial(string $machine, string $appVersion): string
    {
        $major = AppVersion::major($appVersion) ?? throw ApiError::invalidRequest();

        $existing = Trial::findFor($machine, $major);

        if ($existing !== null) {
            throw ApiError::trialUsed();
        }

        // Sign within the transaction: if issuing the token fails, the trial isn't used up.
        return $this->transaction->run(function () use ($machine, $major): string {
            $trial = Trial::create(
                publicId: PublicId::generate('trial'),
                machine: $machine,
                major: $major,
                createdAt: $this->now(),
            );

            return $this->issuer->forTrial($trial);
        });
    }

    /** @param array<string, mixed> $payload */
    private function findActivation(array $payload): Activation
    {
        $activationId = $payload['activation_id'] ?? null;

        $activation = is_string($activationId) ? Activation::findByPublicId($activationId) : null;

        if ($activation === null || $activation->license->publicId !== ($payload['license_id'] ?? null)) {
            throw ApiError::activationNotFound();
        }

        return $activation;
    }

    /**
     * The app doesn't refresh trial tokens (they have no refresh_before), but if it does, it gets the same trial back.
     *
     * @param array<string, mixed> $payload
     */
    private function refreshTrial(array $payload): string
    {
        $activationId = $payload['activation_id'] ?? null;
        $trial = is_string($activationId) ? Trial::findByPublicId($activationId) : null;

        if ($trial === null) {
            throw ApiError::activationNotFound();
        }

        return $this->issuer->forTrial($trial);
    }

    private function now(): DateTime
    {
        return DateTime::fromTimestamp($this->clock->seconds());
    }
}
