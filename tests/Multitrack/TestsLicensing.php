<?php

namespace Tests\Multitrack;

use App\Multitrack\License\LicenseKey;
use App\Multitrack\License\Models\License;
use App\Multitrack\License\Paddle\PaddleCustomers;
use App\Multitrack\License\PublicId;
use App\Multitrack\MultitrackConfig;
use Tempest\Clock\Clock;
use Tempest\Clock\MockClock;
use Tempest\DateTime\DateTime;
use Tempest\Http\Session\Session;
use Tempest\Testing\Testers\Http\HttpTester;
use Tempest\Testing\Testers\Http\TestResponseHelper;
use Tempest\Testing\Testers\Mail\TestingMailer;
use Tempest\View\ViewRenderer;

use function Tempest\Testing\test;

trait TestsLicensing
{
    protected const string MACHINE_A = '9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08';

    protected const string MACHINE_B = 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb';

    protected const string MACHINE_C = 'cccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccccc';

    protected const string MACHINE_D = 'dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd';

    // @mago-expect lint:no-literal-password

    protected const string WEBHOOK_SECRET = 'pdl_ntfset_test_secret';

    protected MockClock $clock;

    protected FakePaddleCustomers $paddleCustomers;

    protected function setUpLicensing(): void
    {
        $this->database->reset();

        // Tests share a process, so start from an empty session.
        $this->container->get(Session::class)->clear();

        $this->clock = new MockClock('2026-12-07 12:00:00');
        $this->container->singleton(Clock::class, $this->clock);

        $this->container->singleton(MultitrackConfig::class, new MultitrackConfig(
            paddleWebhookSecret: self::WEBHOOK_SECRET,
            paddlePrices: ['pri_mtr1' => [1], 'pri_mtr2' => [2]],
        ));

        $this->paddleCustomers = new FakePaddleCustomers();
        $this->container->singleton(PaddleCustomers::class, $this->paddleCustomers);
    }

    protected function createLicense(string $email = 'brent@example.com', array $majors = [1], ?DateTime $createdAt = null): License
    {
        return License::create(
            publicId: PublicId::generate('lic'),
            key: LicenseKey::generate(),
            majors: License::serializeMajors($majors),
            email: $email,
            createdAt: $createdAt ?? DateTime::fromTimestamp($this->clock->seconds()),
        );
    }

    protected function api(string $call, array $body): TestResponseHelper
    {
        // Like the app: JSON, no Accept header, no cookies and no Sec-Fetch-* headers.
        return new HttpTester($this->container)
            ->withoutSecFetchHeaders()
            ->post("/multitrack/api/v1/{$call}", body: json_encode($body), headers: ['content-type' => 'application/json']);
    }

    protected function activate(License $license, string $machine = self::MACHINE_A, string $appVersion = '1.2.0'): TestResponseHelper
    {
        return $this->api('activate', ['key' => $license->formattedKey, 'machine' => $machine, 'app_version' => $appVersion]);
    }

    /** @return array<string, mixed> */
    protected function payload(string $token): array
    {
        return json_decode(sodium_base642bin(explode('.', $token)[0], SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING), associative: true);
    }

    protected function sentMail(): array
    {
        return $this->container->get(TestingMailer::class)->sent;
    }

    /** Renders the HTML of the nth sent email. */
    protected function renderedMail(int $index = 0): string
    {
        $mail = $this->sentMail()[$index] ?? null;

        return $mail === null ? '' : $this->container->get(ViewRenderer::class)->render($mail->html);
    }

    protected function assertMailSentTo(string $email, int $index = 0): void
    {
        $mail = $this->sentMail()[$index] ?? null;

        test($mail)->isNotNull('No email was sent.');
        test($mail->envelope->to)->is($email);
    }
}
