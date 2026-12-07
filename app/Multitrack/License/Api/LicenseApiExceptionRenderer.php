<?php

declare(strict_types=1);

namespace App\Multitrack\License\Api;

use App\Multitrack\License\Paddle\PaddleWebhookController;
use Tempest\Http\HttpRequestFailed;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Responses\Json;
use Tempest\Http\Status;
use Tempest\Router\Exceptions\ExceptionRenderer;
use Tempest\Support\Priority;
use Throwable;

/**
 * Keeps the license API and the Paddle webhook answering JSON, whatever the client's Accept header says.
 *
 * Our own 4xx answers pass through as they are. Anything else (exceptions, a database that's down, a route that doesn't
 * match) becomes a 503: the app must never see a 4xx for our own trouble, because a 4xx on refresh switches Pro off.
 */
#[Priority(Priority::HIGHEST)]
final readonly class LicenseApiExceptionRenderer implements ExceptionRenderer
{
    public function canRender(Throwable $throwable, Request $request): bool
    {
        return str_starts_with($request->path, LicenseApiController::PREFIX . '/') || $request->path === PaddleWebhookController::PATH;
    }

    public function render(Throwable $throwable): Response
    {
        $cause = $throwable instanceof HttpRequestFailed ? $throwable->cause : null;

        if ($cause instanceof Json && $this->isOwnAnswer($cause)) {
            return $cause;
        }

        return new Json(
            body: [
                'code' => 'server_error',
                'message' => 'The license server is having trouble right now. Please try again later.',
            ],
            status: Status::SERVICE_UNAVAILABLE,
        );
    }

    private function isOwnAnswer(Json $response): bool
    {
        return is_array($response->body) && is_string($response->body['code'] ?? null) && is_string($response->body['message'] ?? null);
    }
}
