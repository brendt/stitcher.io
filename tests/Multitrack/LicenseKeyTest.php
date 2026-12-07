<?php

namespace Tests\Multitrack;

use App\Multitrack\License\AppVersion;
use App\Multitrack\License\LicenseKey;
use Tempest\Testing\Test;

use function Tempest\Testing\test;

final class LicenseKeyTest
{
    #[Test]
    public function generates_16_characters_of_crockford_base32(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $key = LicenseKey::generate();

            test(strlen($key))->is(16);
            test(LicenseKey::isValid($key))->isTrue();
            test(preg_match('/[ILOU]/', $key))->is(0);
        }

        test(LicenseKey::generate())->isNot(LicenseKey::generate());
    }

    #[Test]
    public function normalizes_user_input(): void
    {
        test(LicenseKey::normalize(' abcd-efgh-jkmn-pqrs '))->is('ABCDEFGHJKMNPQRS');
        test(LicenseKey::normalize('0OIL-1111 2222 3333'))->is('0011111122223333');
        test(LicenseKey::format('ABCDEFGHJKMNPQRS'))->is('ABCD-EFGH-JKMN-PQRS');
        test(LicenseKey::isValid('ABCD'))->isFalse();
        test(LicenseKey::isValid('ABCDEFGHJKMNPQRU'))->isFalse();
    }

    #[Test]
    public function parses_major_versions(): void
    {
        test(AppVersion::major('1.2.0'))->is(1);
        test(AppVersion::major('0.9.3'))->is(1);
        test(AppVersion::major('2.0'))->is(2);
        test(AppVersion::major('12'))->is(12);
        test(AppVersion::major('beta'))->isNull();
    }
}
