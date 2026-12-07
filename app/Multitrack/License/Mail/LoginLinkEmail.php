<?php

declare(strict_types=1);

namespace App\Multitrack\License\Mail;

use Tempest\Mail\Email;
use Tempest\Mail\Envelope;
use Tempest\View\View;

use function Tempest\View\view;

final class LoginLinkEmail implements Email
{
    public function __construct(
        private readonly string $to,
        private readonly string $url,
        private readonly int $validForMinutes,
    ) {}

    public Envelope $envelope {
        get => new Envelope(
            subject: 'Manage your Multitrack Recorder Macs',
            to: $this->to,
        );
    }

    public string|View $html {
        get => view(
            __DIR__ . '/login-link-mail.view.php',
            url: $this->url,
            validForMinutes: $this->validForMinutes,
        );
    }
}
