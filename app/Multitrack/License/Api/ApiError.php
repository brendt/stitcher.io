<?php

declare(strict_types=1);

namespace App\Multitrack\License\Api;

use App\Multitrack\License\Customer\CustomerController;
use App\Multitrack\MultitrackConfig;
use Exception;
use Tempest\Http\Status;

use function Tempest\Container\get;
use function Tempest\Router\uri;

/**
 * A final answer to the app (spec §3): a 4xx with a code and a message that the app shows verbatim.
 */
final class ApiError extends Exception
{
    private function __construct(
        public readonly Status $status,
        public readonly string $errorCode,
        string $message,
    ) {
        parent::__construct($message);
    }

    public static function invalidRequest(): self
    {
        return new self(Status::BAD_REQUEST, 'invalid_request', 'Something went wrong sending the request. Please update the app and try again.');
    }

    public static function invalidToken(): self
    {
        return new self(Status::UNAUTHORIZED, 'invalid_token', "This license couldn't be verified. Enter your license key again.");
    }

    public static function activationLimit(int $limit): self
    {
        return new self(
            Status::FORBIDDEN,
            'activation_limit',
            sprintf(
                "This license is already active on %d Macs. Deactivate one of them (in the app's License settings, or at %s), then try again.",
                $limit,
                self::customerPageUrl(),
            ),
        );
    }

    public static function revoked(?string $reason): self
    {
        $what = match ($reason) {
            'chargeback' => 'was charged back',
            'refunded' => 'was refunded',
            default => 'was revoked',
        };

        return new self(
            Status::FORBIDDEN,
            'revoked',
            sprintf('This license %s, so it no longer works. Questions? Contact %s', $what, get(MultitrackConfig::class)->supportEmail),
        );
    }

    /** @param int[] $licenseMajors */
    public static function wrongVersion(array $licenseMajors, int $appMajor): self
    {
        $for = implode(' and ', array_map(fn (int $major) => "Multitrack Recorder {$major}", $licenseMajors));

        $message = $appMajor > max([0, ...$licenseMajors])
            ? sprintf('This license is for %s. This is version %d: upgrade your license at %s', $for, $appMajor, self::buyUrl())
            : sprintf("This license is for %s, so it doesn't work in version %d of the app.", $for, $appMajor);

        return new self(Status::FORBIDDEN, 'wrong_version', $message);
    }

    public static function trialUsed(): self
    {
        return new self(Status::FORBIDDEN, 'trial_used', 'The free trial was already used on this Mac.');
    }

    public static function invalidKey(): self
    {
        return new self(
            Status::NOT_FOUND,
            'invalid_key',
            sprintf("This license key doesn't exist. Check for typos, or find your key at %s", self::customerPageUrl()),
        );
    }

    public static function activationNotFound(): self
    {
        return new self(Status::NOT_FOUND, 'activation_not_found', "This Mac's activation was removed. Enter your license key again to activate it.");
    }

    public static function rateLimited(): self
    {
        return new self(Status::TOO_MANY_REQUESTS, 'rate_limited', 'Too many attempts. Please wait a minute and try again.');
    }

    /** @return array{code: string, message: string} */
    public function toArray(): array
    {
        return [
            'code' => $this->errorCode,
            'message' => $this->getMessage(),
        ];
    }

    private static function customerPageUrl(): string
    {
        return uri([CustomerController::class, 'index']);
    }

    private static function buyUrl(): string
    {
        return uri('/multitrack') . '#buy';
    }
}
