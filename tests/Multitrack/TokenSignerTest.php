<?php

namespace Tests\Multitrack;

use App\Multitrack\License\Signing\TokenSigner;
use App\Multitrack\MultitrackConfig;
use Tempest\Core\Environment;
use Tempest\Testing\Test;

use function Tempest\Testing\test;

final class TokenSignerTest
{
    private const string VECTOR_PAYLOAD = '{"v":1,"kid":"dev","license_id":"lic_test","activation_id":"act_test","machine":"9f86d081884c7d659a2feaa0c55ad015a3bf4f1b2b0b822cd15d6c15b0f00a08","plan":"pro","features":["unlimited_tracks","high_fps","scenes"],"issued_at":1800000000,"refresh_before":1802592000,"expires_at":null,"majors":[1]}';

    // @mago-expect lint:no-literal-password

    private const string VECTOR_TOKEN = 'eyJ2IjoxLCJraWQiOiJkZXYiLCJsaWNlbnNlX2lkIjoibGljX3Rlc3QiLCJhY3RpdmF0aW9uX2lkIjoiYWN0X3Rlc3QiLCJtYWNoaW5lIjoiOWY4NmQwODE4ODRjN2Q2NTlhMmZlYWEwYzU1YWQwMTVhM2JmNGYxYjJiMGI4MjJjZDE1ZDZjMTViMGYwMGEwOCIsInBsYW4iOiJwcm8iLCJmZWF0dXJlcyI6WyJ1bmxpbWl0ZWRfdHJhY2tzIiwiaGlnaF9mcHMiLCJzY2VuZXMiXSwiaXNzdWVkX2F0IjoxODAwMDAwMDAwLCJyZWZyZXNoX2JlZm9yZSI6MTgwMjU5MjAwMCwiZXhwaXJlc19hdCI6bnVsbCwibWFqb3JzIjpbMV19.AmBoL2MUX4jVghLDcR-0yQh04HbI0GySKy85hbOFeUES1IwKqb6PVyq--XvLNcruytS_OTxsDM0XW9SG7UavDA';

    #[Test]
    public function spec_test_vector_matches_byte_for_byte(): void
    {
        $signer = $this->signer();

        test($signer->signBytes(self::VECTOR_PAYLOAD))->is(self::VECTOR_TOKEN);
        test($signer->publicKey)->is('bbdfcd4116ee16b8056a59550b0a24b3ee1710c3f6bc1d421c437e30df405e4e');
    }

    #[Test]
    public function verifies_its_own_tokens(): void
    {
        $payload = $this->signer()->verify(self::VECTOR_TOKEN);

        test($payload)->isNotNull();
        test($payload['license_id'])->is('lic_test');
        test($payload['refresh_before'])->is(1_802_592_000);
    }

    #[Test]
    public function rejects_tampered_and_malformed_tokens(): void
    {
        $signer = $this->signer();
        [$payload, $signature] = explode('.', self::VECTOR_TOKEN);
        $tampered = sodium_bin2base64(str_replace('lic_test', 'lic_evil', self::VECTOR_PAYLOAD), SODIUM_BASE64_VARIANT_URLSAFE_NO_PADDING);

        test($signer->verify("{$tampered}.{$signature}"))->isNull();
        test($signer->verify($payload))->isNull();
        test($signer->verify("{$payload}.AAAA"))->isNull();
        test($signer->verify("{$payload}=.{$signature}"))->isNull();
        test($signer->verify(''))->isNull();
        test($signer->verify('not a token'))->isNull();
    }

    #[Test]
    public function rejects_tokens_from_unknown_keys(): void
    {
        $other = $this->signer(new MultitrackConfig(signingKid: 'prod-2026-1', signingSeed: str_repeat('ab', 32)));

        test($other->verify(self::VECTOR_TOKEN))->isNull();
    }

    #[Test]
    public function accepts_tokens_signed_with_a_retired_key(): void
    {
        $rotated = $this->signer(new MultitrackConfig(
            signingKid: 'prod-2026-1',
            signingSeed: str_repeat('ab', 32),
            retiredPublicKeys: ['dev' => 'bbdfcd4116ee16b8056a59550b0a24b3ee1710c3f6bc1d421c437e30df405e4e'],
        ));

        test($rotated->verify(self::VECTOR_TOKEN))->isNotNull();
    }

    #[Test]
    public function refuses_to_sign_with_the_dev_key_in_production(): void
    {
        $signer = new TokenSigner(new MultitrackConfig(), Environment::PRODUCTION);

        test(fn () => $signer->signBytes('{}'))->exceptionThrown(\RuntimeException::class);
    }

    private function signer(?MultitrackConfig $config = null): TokenSigner
    {
        return new TokenSigner($config ?? new MultitrackConfig(), Environment::TESTING);
    }
}
