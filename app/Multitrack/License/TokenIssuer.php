<?php

declare(strict_types=1);

namespace App\Multitrack\License;

use App\Multitrack\License\Models\Activation;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\Models\Trial;
use App\Multitrack\License\Signing\TokenPayload;
use App\Multitrack\License\Signing\TokenSigner;
use Tempest\Clock\Clock;

/**
 * Applies the issuing rules of spec §2.
 */
final readonly class TokenIssuer
{
    public const int REFRESH_AFTER_DAYS = 30;

    /** Past Paddle's refund window plus margin: from then on, tokens are permanent. */
    public const int PERMANENT_AFTER_DAYS = 60;

    public function __construct(
        private TokenSigner $signer,
        private Clock $clock,
    ) {}

    public function forActivation(License $license, Activation $activation): string
    {
        $now = $this->clock->seconds();
        $boughtAt = $license->createdAt->getTimestamp()->getSeconds();
        $isPermanent = ! $license->isRevoked && ($now - $boughtAt) > (self::PERMANENT_AFTER_DAYS * 86_400);

        return $this->signer->sign(new TokenPayload(
            licenseId: $license->publicId,
            activationId: $activation->publicId,
            machine: $activation->machine,
            plan: 'pro',
            features: TokenPayload::PRO_FEATURES,
            issuedAt: $now,
            refreshBefore: $isPermanent ? null : $now + (self::REFRESH_AFTER_DAYS * 86_400),
            expiresAt: null,
            majors: $license->majorVersions(),
        ));
    }

    public function forTrial(Trial $trial): string
    {
        return $this->signer->sign(new TokenPayload(
            licenseId: $trial->publicId,
            activationId: $trial->publicId,
            machine: $trial->machine,
            plan: 'trial',
            features: TokenPayload::PRO_FEATURES,
            issuedAt: $this->clock->seconds(),
            refreshBefore: null,
            expiresAt: $trial->expiresAt,
            majors: [$trial->major],
        ));
    }
}
