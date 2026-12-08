<?php

namespace Tests\Multitrack;

use App\Multitrack\License\Customer\CustomerController;
use App\Multitrack\License\Mail\LicenseKeysEmail;
use App\Multitrack\License\Mail\LoginLinkEmail;
use App\Multitrack\License\Models\LoginLink;
use App\Multitrack\MultitrackConfig;
use Tempest\DateTime\Duration;
use Tempest\Testing\Test;
use Tempest\Testing\Testers\Database\TestsDatabase;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;
use Tempest\Testing\Testers\Mail\TestsMail;

use function Tempest\Router\uri;
use function Tempest\Testing\test;

final class CustomerPageTest
{
    use TestsDatabase;
    use TestsHttp;
    use TestsMail;
    use HasContainer;
    use TestsLicensing;

    #[Test]
    public function the_page_renders(): void
    {
        $this->setUpLicensing();

        $this->http
            ->get('/multitrack/license')
            ->assertOk()
            ->assertSee('Find my license key')
            ->assertSee('Manage my Macs');
    }

    #[Test]
    public function the_product_page_has_a_buy_anchor(): void
    {
        $this->setUpLicensing();

        $this->http->get('/multitrack')->assertOk()->assertSee('id="buy"')->assertNotSee('paddle.js');
    }

    #[Test]
    public function the_buy_button_opens_paddle_checkout(): void
    {
        $this->setUpLicensing();
        // @mago-expect lint:no-literal-password
        $clientToken = 'test_client_token';

        $this->container->singleton(MultitrackConfig::class, new MultitrackConfig(
            paddleClientToken: $clientToken,
            checkoutPriceId: 'pri_mtr1',
            priceLabel: '$59',
        ));

        $this->http
            ->get('/multitrack')
            ->assertOk()
            ->assertSee('id="buy"')
            ->assertSee('data-paddle-price="pri_mtr1"')
            ->assertSee('data-paddle-sandbox="true"')
            ->assertSee('https://cdn.paddle.com/paddle/v2/paddle.js')
            ->assertSee('Paddle.Checkout.open')
            ->assertSee('$59');
    }

    #[Test]
    public function find_my_license_emails_the_keys(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense('brent@example.com');

        $this->http->post('/multitrack/license/find', body: ['email' => 'brent@example.com'])->assertRedirect();

        $this->mailer->assertSent(LicenseKeysEmail::class);
        $this->assertMailSentTo('brent@example.com');
        test($this->renderedMail())->contains($license->formattedKey);
    }

    #[Test]
    public function find_my_license_does_not_reveal_who_is_a_customer(): void
    {
        $this->setUpLicensing();

        $this->http->post('/multitrack/license/find', body: ['email' => 'nobody@example.com'])->assertRedirect();

        test($this->sentMail())->hasCount(0);
    }

    #[Test]
    public function manage_my_macs_with_a_one_time_login_link(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense('brent@example.com');
        $activationId = $this->payload($this->activate($license)->body['token'])['activation_id'];
        $other = $this->createLicense('someone-else@example.com');
        $otherActivationId = $this->payload($this->activate($other, self::MACHINE_B)->body['token'])['activation_id'];

        $this->http->post('/multitrack/license/login', body: ['email' => 'brent@example.com'])->assertRedirect();

        $this->mailer->assertSent(LoginLinkEmail::class);
        preg_match('#/multitrack/license/login/([0-9a-f]{64})#', (string) $this->renderedMail(), $matches);
        $token = $matches[1] ?? null;
        test($token)->isNotNull();
        $this->database->assertTableHasCount('multitrack_login_links', 1);
        test(LoginLink::select()->first()->tokenHash)->isNot($token);

        // Opening the link doesn't use it up: link scanners open links too.
        $this->http->get("/multitrack/license/login/{$token}")->assertOk()->assertSee('Continue');
        $this->http->get("/multitrack/license/login/{$token}")->assertOk()->assertSee('Continue');

        $this->http->post("/multitrack/license/login/{$token}")->assertRedirect(uri([CustomerController::class, 'manage']));

        $this->http
            ->get('/multitrack/license/manage')
            ->assertOk()
            ->assertSee($license->formattedKey)
            ->assertNotSee($other->formattedKey);

        // Someone else's activation can't be deactivated.
        $this->http->post("/multitrack/license/manage/{$otherActivationId}/deactivate")->assertRedirect();
        $this->database->assertTableHasCount('multitrack_activations', 2);

        $this->http->post("/multitrack/license/manage/{$activationId}/deactivate")->assertRedirect();
        $this->database->assertTableHasCount('multitrack_activations', 1);

        // The link only works once.
        $this->http->get("/multitrack/license/login/{$token}")->assertOk()->assertSee('no longer works');
    }

    #[Test]
    public function login_links_expire(): void
    {
        $this->setUpLicensing();
        $this->createLicense('brent@example.com');

        $this->http->post('/multitrack/license/login', body: ['email' => 'brent@example.com']);
        preg_match('#/multitrack/license/login/([0-9a-f]{64})#', (string) $this->renderedMail(), $matches);

        $this->clock->plus(Duration::minutes(31));

        $this->http->get("/multitrack/license/login/{$matches[1]}")->assertOk()->assertSee('no longer works');
    }

    #[Test]
    public function manage_requires_a_login(): void
    {
        $this->setUpLicensing();

        $this->http->get('/multitrack/license/manage')->assertRedirect(uri([CustomerController::class, 'index']));
    }
}
