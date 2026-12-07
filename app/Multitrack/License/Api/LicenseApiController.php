<?php

declare(strict_types=1);

namespace App\Multitrack\License\Api;

use App\Multitrack\License\LicenseService;
use App\Multitrack\License\RateLimiter;
use App\Multitrack\License\Signing\TokenSigner;
use Closure;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Responses\Json;
use Tempest\Router\Post;
use Tempest\Router\Prefix;
use Tempest\Router\Stateless;

/**
 * The API the macOS app calls (spec §3). Stateless: no session, cookies or cross-site checks, because the app is no browser.
 *
 * Success is always exactly 200. Final answers are 4xx with {"code", "message"}. Everything else, our own trouble included,
 * ends up as a 5xx through LicenseApiExceptionRenderer, so the app keeps its token and tries again later.
 */
#[Stateless]
#[Prefix(self::PREFIX)]
final readonly class LicenseApiController
{
    public const string PREFIX = '/multitrack/api/v1';

    public function __construct(
        private LicenseService $licenses,
        private TokenSigner $signer,
        private RateLimiter $rateLimiter,
    ) {}

    #[Post('/activate')]
    public function activate(Request $request): Response
    {
        return $this->handle(function () use ($request): Response {
            $body = $this->body($request);

            if (! $this->rateLimiter->attempt('activate', $request)) {
                throw ApiError::rateLimited();
            }

            $token = $this->licenses->activate(
                key: $this->string($body, 'key'),
                machine: $this->machine($body),
                appVersion: $this->string($body, 'app_version'),
            );

            return new Json(['token' => $token]);
        });
    }

    #[Post('/refresh')]
    public function refresh(Request $request): Response
    {
        return $this->handle(function () use ($request): Response {
            $payload = $this->verifiedToken($this->body($request));

            return new Json(['token' => $this->licenses->refresh($payload)]);
        });
    }

    #[Post('/deactivate')]
    public function deactivate(Request $request): Response
    {
        return $this->handle(function () use ($request): Response {
            $payload = $this->verifiedToken($this->body($request));

            $this->licenses->deactivate($payload);

            return new Json(new EmptyJsonObject());
        });
    }

    #[Post('/trial')]
    public function trial(Request $request): Response
    {
        return $this->handle(function () use ($request): Response {
            $body = $this->body($request);

            if (! $this->rateLimiter->attempt('trial', $request)) {
                throw ApiError::rateLimited();
            }

            $token = $this->licenses->startTrial(
                machine: $this->machine($body),
                appVersion: $this->string($body, 'app_version'),
            );

            return new Json(['token' => $token]);
        });
    }

    /** @param Closure(): Response $action */
    private function handle(Closure $action): Response
    {
        try {
            return $action();
        } catch (ApiError $error) {
            return new Json($error->toArray(), $error->status);
        }
    }

    /** @return array<string, mixed> */
    private function body(Request $request): array
    {
        $body = json_decode($request->raw ?? '', associative: true);

        if (! is_array($body)) {
            throw ApiError::invalidRequest();
        }

        /** @var array<string, mixed> $body */
        return $body;
    }

    /** @param array<string, mixed> $body */
    private function string(array $body, string $key, int $maxLength = 255): string
    {
        $value = $body[$key] ?? null;

        if (! is_string($value) || $value === '' || strlen($value) > $maxLength) {
            throw ApiError::invalidRequest();
        }

        return $value;
    }

    /** @param array<string, mixed> $body */
    private function machine(array $body): string
    {
        $machine = $this->string($body, 'machine');

        if (preg_match('/^[0-9a-fA-F]{64}$/', $machine) !== 1) {
            throw ApiError::invalidRequest();
        }

        return $machine;
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    private function verifiedToken(array $body): array
    {
        $payload = $this->signer->verify($this->string($body, 'token', maxLength: 8192));

        if ($payload === null) {
            throw ApiError::invalidToken();
        }

        return $payload;
    }
}
