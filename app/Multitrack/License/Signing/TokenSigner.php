<?php

declare(strict_types=1);

namespace App\Multitrack\License\Signing;

use App\Multitrack\MultitrackConfig;
use RuntimeException;
use SodiumException;
use Tempest\Core\Environment;

/**
 * Signs and verifies license tokens: base64url(payload) . "." . base64url(Ed25519 signature over the payload bytes).
 */
final class TokenSigner
{
    public function __construct(
        private readonly MultitrackConfig $config,
        private readonly Environment $environment,
    ) {}

    public string $kid {
        get => $this->config->signingKid;
    }

    /** The public key of the signing key, hex encoded: this is what gets compiled into the app. */
    public string $publicKey {
        get => bin2hex(sodium_crypto_sign_publickey($this->keypair()));
    }

    public function sign(TokenPayload $payload): string
    {
        return $this->signBytes($payload->toJson($this->kid));
    }

    public function signBytes(string $payload): string
    {
        if ($this->environment->isProduction() && $this->kid === MultitrackConfig::DEV_KID) {
            throw new RuntimeException('Refusing to sign production license tokens with the dev key. Set MULTITRACK_SIGNING_KID and MULTITRACK_SIGNING_SEED.');
        }

        $signature = sodium_crypto_sign_detached($payload, sodium_crypto_sign_secretkey($this->keypair()));

        return self::encode($payload) . '.' . self::encode($signature);
    }

    /**
     * Returns the decoded payload when the token was signed by one of our keys, expired or not. Returns null otherwise.
     *
     * @return array<string, mixed>|null
     */
    public function verify(string $token): ?array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 2) {
            return null;
        }

        $payload = self::decode($parts[0]);
        $signature = self::decode($parts[1]);

        if ($payload === null || $signature === null || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
            return null;
        }

        /** @var mixed $data */
        $data = json_decode($payload, associative: true);

        if (! is_array($data) || ! is_string($data['kid'] ?? null)) {
            return null;
        }

        $publicKey = $this->publicKeys()[$data['kid']] ?? null;

        if ($publicKey === null) {
            return null;
        }

        try {
            if (! sodium_crypto_sign_verify_detached($signature, $payload, $publicKey)) {
                return null;
            }
        } catch (SodiumException) {
            return null;
        }

        /** @var array<string, mixed> $data */
        return $data;
    }

    /** @return array<string, string> Binary public keys by kid. */
    private function publicKeys(): array
    {
        $keys = [];

        foreach ($this->config->retiredPublicKeys as $kid => $hex) {
            $binary = @hex2bin($hex);

            if (is_string($binary) && strlen($binary) === SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES) {
                $keys[$kid] = $binary;
            }
        }

        $keys[$this->kid] = sodium_crypto_sign_publickey($this->keypair());

        return $keys;
    }

    private function keypair(): string
    {
        $seed = @hex2bin($this->config->signingSeed);

        if (! is_string($seed) || strlen($seed) !== SODIUM_CRYPTO_SIGN_SEEDBYTES) {
            throw new RuntimeException('MULTITRACK_SIGNING_SEED must be a 32-byte Ed25519 seed, hex encoded.');
        }

        return sodium_crypto_sign_seed_keypair($seed);
    }

    private static function encode(string $bytes): string
    {
        return sodium_bin2base64($bytes, SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
    }

    private static function decode(string $encoded): ?string
    {
        if ($encoded === '') {
            return null;
        }

        try {
            return sodium_base642bin($encoded, SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);
        } catch (SodiumException) {
            return null;
        }
    }
}
