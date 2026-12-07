<?php

declare(strict_types=1);

namespace App\Multitrack\License\Commands;

use App\Multitrack\License\LicenseKey;
use App\Multitrack\License\Mail\LicenseKeysEmail;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\PublicId;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\HasConsole;
use Tempest\DateTime\DateTime;
use Tempest\Mail\Mailer;

final class MultitrackLicenseCreateCommand
{
    use HasConsole;

    public function __construct(
        private readonly Mailer $mailer,
    ) {}

    #[ConsoleCommand(name: 'multitrack:license-create', description: 'Create a Multitrack Recorder license by hand, outside of Paddle (for testing, or to give one away)')]
    public function __invoke(string $email, int $major = 1, bool $sendEmail = false): void
    {
        $license = License::create(
            publicId: PublicId::generate('lic'),
            key: LicenseKey::generate(),
            majors: License::serializeMajors([$major]),
            email: $email,
            createdAt: DateTime::now(),
        );

        $this->success(sprintf('Created license %s for %s: %s', $license->publicId, $email, $license->formattedKey));

        if ($sendEmail) {
            $this->mailer->send(new LicenseKeysEmail(to: $email, licenses: [$license], afterPurchase: true));
            $this->info('Sent the license email.');
        }
    }
}
