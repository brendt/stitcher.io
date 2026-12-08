<?php

namespace Tests\Multitrack;

use App\Multitrack\License\Models\Activation;
use App\Multitrack\License\Signing\TokenSigner;
use App\Multitrack\MultitrackConfig;
use Tempest\Core\Environment;
use Tempest\DateTime\DateTime;
use Tempest\Http\Status;
use Tempest\Testing\Test;
use Tempest\Testing\Testers\Database\TestsDatabase;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;
use Tempest\Testing\Testers\Mail\TestsMail;

use function Tempest\Testing\test;

final class LicenseApiTest
{
    use TestsDatabase;
    use TestsHttp;
    use TestsMail;
    use HasContainer;
    use TestsLicensing;

    #[Test]
    public function activate_returns_a_signed_token_for_this_machine(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();

        $response = $this->activate($license)->assertStatus(Status::OK);
        $token = $response->body['token'];

        $payload = $this->container->get(TokenSigner::class)->verify($token);
        $now = $this->clock->seconds();

        test($payload)->isNotNull();
        test($payload['v'])->is(1);
        test($payload['kid'])->is('dev');
        test($payload['license_id'])->is($license->publicId);
        test($payload['activation_id'])->startsWith('act_');
        test($payload['machine'])->is(self::MACHINE_A);
        test($payload['plan'])->is('pro');
        test($payload['features'])->is(['unlimited_tracks', 'scenes', 'track_names', 'appearance']);
        test($payload['issued_at'])->is($now);
        test($payload['refresh_before'])->is($now + (30 * 86_400));
        test($payload['expires_at'])->isNull();
        test($payload['majors'])->is([1]);
    }

    #[Test]
    public function activate_accepts_sloppy_keys_and_0x_versions(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();
        $sloppy = strtolower(str_replace('-', ' ', $license->formattedKey));

        $this->api('activate', ['key' => " {$sloppy} ", 'machine' => self::MACHINE_A, 'app_version' => '0.9.1'])->assertStatus(Status::OK);
    }

    #[Test]
    public function activating_the_same_mac_again_reuses_its_activation(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();

        $first = $this->payload($this->activate($license)->body['token']);
        $second = $this->payload($this->activate($license, appVersion: '1.3.0')->body['token']);

        test($second['activation_id'])->is($first['activation_id']);
        $this->database->assertTableHasCount('multitrack_activations', 1);
        $this->database->assertTableHasRow('multitrack_activations', appVersion: '1.3.0');
    }

    #[Test]
    public function a_license_works_on_three_macs(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();

        $this->activate($license, self::MACHINE_A)->assertStatus(Status::OK);
        $this->activate($license, self::MACHINE_B)->assertStatus(Status::OK);
        $this->activate($license, self::MACHINE_C)->assertStatus(Status::OK);

        $this
            ->activate($license, self::MACHINE_D)
            ->assertStatus(Status::FORBIDDEN)
            ->assertJsonContains(['code' => 'activation_limit']);

        // An existing Mac can still reactivate.
        $this->activate($license, self::MACHINE_A)->assertStatus(Status::OK);
    }

    #[Test]
    public function activate_with_an_unknown_key(): void
    {
        $this->setUpLicensing();

        $response = $this
            ->api('activate', ['key' => 'AAAA-BBBB-CCCC-DDDD', 'machine' => self::MACHINE_A, 'app_version' => '1.0.0'])
            ->assertStatus(Status::NOT_FOUND)
            ->assertJsonContains(['code' => 'invalid_key'])
            ->assertHeaderContains('content-type', 'application/json');

        test($response->body['message'])->contains('/multitrack/license');
    }

    #[Test]
    public function activate_a_revoked_license(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();
        $license->revokedAt = DateTime::fromTimestamp($this->clock->seconds());
        $license->revokedReason = 'refunded';
        $license->save();

        $response = $this
            ->activate($license)
            ->assertStatus(Status::FORBIDDEN)
            ->assertJsonContains(['code' => 'revoked']);

        test($response->body['message'])->contains('refunded');
    }

    #[Test]
    public function activate_with_the_wrong_major_version(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense(majors: [1]);

        $response = $this
            ->activate($license, appVersion: '2.0.0')
            ->assertStatus(Status::FORBIDDEN)
            ->assertJsonContains(['code' => 'wrong_version']);

        test($response->body['message'])->contains('Multitrack Recorder 1');
        $this->database->assertTableEmpty('multitrack_activations');
    }

    #[Test]
    public function invalid_requests(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();

        $this
            ->api('activate', ['key' => $license->formattedKey, 'machine' => 'not-a-hash', 'app_version' => '1.0.0'])
            ->assertStatus(Status::BAD_REQUEST)
            ->assertJsonContains(['code' => 'invalid_request']);

        $this->api('activate', ['key' => $license->formattedKey, 'machine' => self::MACHINE_A])
            ->assertStatus(Status::BAD_REQUEST);

        $this->http
            ->withoutSecFetchHeaders()
            ->post('/multitrack/api/v1/activate', body: 'garbage', headers: ['content-type' => 'application/json'])
            ->assertStatus(Status::BAD_REQUEST)
            ->assertJsonContains(['code' => 'invalid_request']);
    }

    #[Test]
    public function refresh_issues_a_fresh_token(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();
        $token = $this->activate($license)->body['token'];

        // Way past refresh_before and the grace period: a Mac that was offline must be able to come back.
        $this->clock->plus(\Tempest\DateTime\Duration::days(50));

        $fresh = $this->api('refresh', ['token' => $token])->assertStatus(Status::OK)->body['token'];
        $payload = $this->payload($fresh);

        test($payload['activation_id'])->is($this->payload($token)['activation_id']);
        test($payload['machine'])->is(self::MACHINE_A);
        test($payload['issued_at'])->is($this->clock->seconds());
        test($payload['refresh_before'])->is($this->clock->seconds() + (30 * 86_400));

        $activation = Activation::select()->first();
        test($activation->lastSeenAt->getTimestamp()->getSeconds())->is($this->clock->seconds());
    }

    #[Test]
    public function tokens_become_permanent_60_days_after_purchase(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense(createdAt: DateTime::fromTimestamp($this->clock->seconds() - (61 * 86_400)));

        $payload = $this->payload($this->activate($license)->body['token']);

        test($payload['refresh_before'])->isNull();
        test($payload['expires_at'])->isNull();
    }

    #[Test]
    public function refresh_after_a_refund(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();
        $token = $this->activate($license)->body['token'];

        $license->revokedAt = DateTime::fromTimestamp($this->clock->seconds());
        $license->revokedReason = 'chargeback';
        $license->save();

        $this
            ->api('refresh', ['token' => $token])
            ->assertStatus(Status::FORBIDDEN)
            ->assertJsonContains(['code' => 'revoked']);
    }

    #[Test]
    public function refresh_with_an_invalid_token(): void
    {
        $this->setUpLicensing();

        // A well-formed token with a signature that isn't ours.
        $forged = sodium_bin2base64('{"v":1,"kid":"dev"}', SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING) . '.' . str_repeat('A', 86);

        $this
            ->api('refresh', ['token' => $forged])
            ->assertStatus(Status::UNAUTHORIZED)
            ->assertJsonContains(['code' => 'invalid_token']);
    }

    #[Test]
    public function deactivate_frees_up_the_mac(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();
        $token = $this->activate($license)->body['token'];

        $response = $this->api('deactivate', ['token' => $token])->assertStatus(Status::OK);
        test(json_encode($response->body))->is('{}');
        $this->database->assertTableEmpty('multitrack_activations');

        $this
            ->api('deactivate', ['token' => $token])
            ->assertStatus(Status::NOT_FOUND)
            ->assertJsonContains(['code' => 'activation_not_found']);

        $this
            ->api('refresh', ['token' => $token])
            ->assertStatus(Status::NOT_FOUND)
            ->assertJsonContains(['code' => 'activation_not_found']);
    }

    #[Test]
    public function trial_once_per_machine_per_major(): void
    {
        $this->setUpLicensing();

        $token = $this->api('trial', ['machine' => self::MACHINE_A, 'app_version' => '1.2.0'])->assertStatus(Status::OK)->body['token'];
        $payload = $this->container->get(TokenSigner::class)->verify($token);
        $now = $this->clock->seconds();

        test($payload['plan'])->is('trial');
        test($payload['license_id'])->startsWith('trial_');
        test($payload['activation_id'])->is($payload['license_id']);
        test($payload['machine'])->is(self::MACHINE_A);
        test($payload['features'])->is(['unlimited_tracks', 'scenes', 'track_names', 'appearance']);
        test($payload['majors'])->is([1]);
        test($payload['refresh_before'])->isNull();
        test($payload['expires_at'])->is($now + (14 * 86_400));

        $this
            ->api('trial', ['machine' => self::MACHINE_A, 'app_version' => '1.3.0'])
            ->assertStatus(Status::FORBIDDEN)
            ->assertJsonContains(['code' => 'trial_used']);

        $this->api('trial', ['machine' => self::MACHINE_A, 'app_version' => '2.0.0'])->assertStatus(Status::OK);
        $this->api('trial', ['machine' => self::MACHINE_B, 'app_version' => '1.2.0'])->assertStatus(Status::OK);
    }

    #[Test]
    public function activate_and_trial_are_rate_limited(): void
    {
        $this->setUpLicensing();

        for ($i = 0; $i < 10; $i++) {
            $this->api('activate', ['key' => 'AAAA-BBBB-CCCC-DDDD', 'machine' => self::MACHINE_A, 'app_version' => '1.0.0'])->assertStatus(Status::NOT_FOUND);
        }

        $this
            ->api('activate', ['key' => 'AAAA-BBBB-CCCC-DDDD', 'machine' => self::MACHINE_A, 'app_version' => '1.0.0'])
            ->assertStatus(Status::TOO_MANY_REQUESTS)
            ->assertJsonContains(['code' => 'rate_limited']);

        // A new minute, a new window.
        $this->clock->plus(\Tempest\DateTime\Duration::minutes(1));

        $this->api('activate', ['key' => 'AAAA-BBBB-CCCC-DDDD', 'machine' => self::MACHINE_A, 'app_version' => '1.0.0'])->assertStatus(Status::NOT_FOUND);
    }

    #[Test]
    public function our_own_trouble_is_a_5xx_never_a_4xx(): void
    {
        $this->setUpLicensing();
        $license = $this->createLicense();
        $token = $this->activate($license)->body['token'];

        // A broken signing key setup: refresh must not tell the app its license is gone.
        $this->container->singleton(MultitrackConfig::class, new MultitrackConfig(signingSeed: 'broken'));

        $this
            ->api('refresh', ['token' => $token])
            ->assertStatus(Status::SERVICE_UNAVAILABLE)
            ->assertHeaderContains('content-type', 'application/json')
            ->assertJsonContains(['code' => 'server_error']);
    }

    #[Test]
    public function a_trial_that_could_not_be_signed_is_not_used_up(): void
    {
        $this->setUpLicensing();

        // Production refuses to sign with the dev key.
        $this->container->singleton(Environment::class, Environment::PRODUCTION);

        $this->api('trial', ['machine' => self::MACHINE_A, 'app_version' => '1.0.0'])->assertStatus(Status::SERVICE_UNAVAILABLE);
        $this->database->assertTableEmpty('multitrack_trials');

        $this->container->singleton(Environment::class, Environment::TESTING);

        $this->api('trial', ['machine' => self::MACHINE_A, 'app_version' => '1.0.0'])->assertStatus(Status::OK);
    }

    #[Test]
    public function unknown_api_routes_are_a_5xx(): void
    {
        $this->setUpLicensing();

        $this->api('nope', [])->assertServerError();
    }
}
