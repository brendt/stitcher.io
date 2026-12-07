<?php

declare(strict_types=1);

namespace App\Multitrack\License\Customer;

use App\Multitrack\License\Mail\LicenseKeysEmail;
use App\Multitrack\License\Mail\LoginLinkEmail;
use App\Multitrack\License\Models\Activation;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\Models\LoginLink;
use App\Multitrack\License\RateLimiter;
use App\Multitrack\MultitrackConfig;
use Tempest\Clock\Clock;
use Tempest\DateTime\DateTime;
use Tempest\Http\Request;
use Tempest\Http\Responses\Redirect;
use Tempest\Http\Session\Session;
use Tempest\Mail\Mailer;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\View\View;

use function Tempest\Router\uri;
use function Tempest\View\view;

/**
 * The customer page (spec §6): find your license keys by email, and manage the Macs they're active on through a
 * one-time login link.
 */
final readonly class CustomerController
{
    public const int LOGIN_LINK_MINUTES = 30;

    /** How long you stay logged in after using a login link. */
    private const int SESSION_MINUTES = 60;

    private const string SESSION_EMAIL = 'multitrack_customer_email';

    private const string SESSION_UNTIL = 'multitrack_customer_until';

    private const string SENT_MESSAGE = "If we have licenses for this address, we've sent you an email. It can take a minute to arrive.";

    public function __construct(
        private Session $session,
        private Mailer $mailer,
        private RateLimiter $rateLimiter,
        private Clock $clock,
        private MultitrackConfig $config,
    ) {}

    #[Get('/multitrack/license')]
    public function index(): View
    {
        return view(
            __DIR__ . '/license-index.view.php',
            message: $this->session->get('multitrack_message'),
            error: $this->session->get('multitrack_error'),
            supportEmail: $this->config->supportEmail,
        );
    }

    #[Post('/multitrack/license/find')]
    public function find(Request $request): Redirect
    {
        $email = $this->email($request);

        if ($email === null) {
            return $this->back(error: 'Please enter a valid email address.');
        }

        if (! $this->rateLimiter->attempt('find', $request)) {
            return $this->back(error: 'Too many attempts. Please wait a minute and try again.');
        }

        $licenses = License::forEmail($email);

        if ($licenses !== []) {
            $this->mailer->send(new LicenseKeysEmail(to: $licenses[0]->email, licenses: $licenses, afterPurchase: false));
        }

        return $this->back(message: self::SENT_MESSAGE);
    }

    #[Post('/multitrack/license/login')]
    public function requestLoginLink(Request $request): Redirect
    {
        $email = $this->email($request);

        if ($email === null) {
            return $this->back(error: 'Please enter a valid email address.');
        }

        if (! $this->rateLimiter->attempt('login', $request)) {
            return $this->back(error: 'Too many attempts. Please wait a minute and try again.');
        }

        $license = License::forEmail($email)[0] ?? null;

        if ($license !== null) {
            $token = bin2hex(random_bytes(32));

            LoginLink::create(
                tokenHash: hash('sha256', $token),
                email: $license->email,
                expiresAt: $this->now()->plusMinutes(self::LOGIN_LINK_MINUTES),
            );

            $this->mailer->send(new LoginLinkEmail(
                to: $license->email,
                url: uri([self::class, 'showLogin'], token: $token),
                validForMinutes: self::LOGIN_LINK_MINUTES,
            ));
        }

        return $this->back(message: self::SENT_MESSAGE);
    }

    /**
     * Opening the link only shows a button: link scanners in mail clients open links too, and must not use up the login.
     */
    #[Get('/multitrack/license/login/{token}')]
    public function showLogin(string $token): View
    {
        return view(
            __DIR__ . '/license-login.view.php',
            token: $token,
            isValid: $this->findLoginLink($token) !== null,
        );
    }

    #[Post('/multitrack/license/login/{token}')]
    public function login(string $token): Redirect
    {
        $link = $this->findLoginLink($token);

        if ($link === null) {
            return $this->back(error: 'That login link has expired or was already used. Request a new one below.');
        }

        $link->usedAt = $this->now();
        $link->save();

        $this->session->set(self::SESSION_EMAIL, $link->email);
        $this->session->set(self::SESSION_UNTIL, $this->clock->seconds() + (self::SESSION_MINUTES * 60));

        return new Redirect(uri([self::class, 'manage']));
    }

    #[Get('/multitrack/license/manage')]
    public function manage(): View|Redirect
    {
        $email = $this->loggedInEmail();

        if ($email === null) {
            return $this->back(error: 'Your session has expired. Request a new login link below.');
        }

        $licenses = License::forEmail($email);

        return view(
            __DIR__ . '/license-manage.view.php',
            email: $email,
            licenses: array_map(
                fn (License $license) => ['license' => $license, 'activations' => Activation::forLicense($license)],
                $licenses,
            ),
            message: $this->session->get('multitrack_message'),
        );
    }

    #[Post('/multitrack/license/manage/{activationId}/deactivate')]
    public function deactivate(string $activationId): Redirect
    {
        $email = $this->loggedInEmail();

        if ($email === null) {
            return $this->back(error: 'Your session has expired. Request a new login link below.');
        }

        $activation = Activation::findByPublicId($activationId);

        if ($activation !== null && strcasecmp($activation->license->email, $email) === 0) {
            $activation->delete();

            $this->session->flash('multitrack_message', 'The Mac was deactivated. The app on it switches back to the free version the next time it checks its license.');
        }

        return new Redirect(uri([self::class, 'manage']));
    }

    #[Post('/multitrack/license/logout')]
    public function logout(): Redirect
    {
        $this->session->remove(self::SESSION_EMAIL);
        $this->session->remove(self::SESSION_UNTIL);

        return new Redirect(uri([self::class, 'index']));
    }

    private function findLoginLink(string $token): ?LoginLink
    {
        if (preg_match('/^[0-9a-f]{64}$/', $token) !== 1) {
            return null;
        }

        $link = LoginLink::findByTokenHash(hash('sha256', $token));

        if ($link === null || $link->usedAt !== null || $link->expiresAt->getTimestamp()->getSeconds() < $this->clock->seconds()) {
            return null;
        }

        return $link;
    }

    private function loggedInEmail(): ?string
    {
        $email = $this->session->get(self::SESSION_EMAIL);
        $until = $this->session->get(self::SESSION_UNTIL);

        if (! is_string($email) || ! is_int($until) || $until < $this->clock->seconds()) {
            return null;
        }

        return $email;
    }

    private function email(Request $request): ?string
    {
        $email = trim((string) $request->get('email', ''));

        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strlen($email) <= 255 ? $email : null;
    }

    private function back(?string $message = null, ?string $error = null): Redirect
    {
        if ($message !== null) {
            $this->session->flash('multitrack_message', $message);
        }

        if ($error !== null) {
            $this->session->flash('multitrack_error', $error);
        }

        return new Redirect(uri([self::class, 'index']));
    }

    private function now(): DateTime
    {
        return DateTime::fromTimestamp($this->clock->seconds());
    }
}
