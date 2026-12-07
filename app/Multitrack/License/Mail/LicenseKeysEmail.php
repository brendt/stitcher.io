<?php

declare(strict_types=1);

namespace App\Multitrack\License\Mail;

use App\Multitrack\License\Customer\CustomerController;
use App\Multitrack\License\Models\License;
use App\Multitrack\MultitrackController;
use Tempest\Mail\Email;
use Tempest\Mail\Envelope;
use Tempest\View\View;

use function Tempest\Router\uri;
use function Tempest\View\view;

/** Sends one or more license keys: right after a purchase, or when someone asks for their keys on the customer page. */
final class LicenseKeysEmail implements Email
{
    /** @param License[] $licenses */
    public function __construct(
        private readonly string $to,
        private readonly array $licenses,
        private readonly bool $afterPurchase,
    ) {}

    public Envelope $envelope {
        get => new Envelope(
            subject: match (true) {
                $this->afterPurchase && count($this->licenses) > 1 => 'Your Multitrack Recorder Pro license keys',
                $this->afterPurchase => 'Your Multitrack Recorder Pro license key',
                default => 'Your Multitrack Recorder license keys',
            },
            to: $this->to,
        );
    }

    public string|View $html {
        get => view(
            __DIR__ . '/license-keys-mail.view.php',
            licenses: $this->licenses,
            afterPurchase: $this->afterPurchase,
            downloadUrl: MultitrackController::DOWNLOAD_URL,
            customerPageUrl: uri([CustomerController::class, 'index']),
        );
    }
}
