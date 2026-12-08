<?php

namespace Tests\Multitrack;

use App\Multitrack\MultitrackConfig;
use Tempest\Testing\Test;

use function Tempest\Testing\test;

final class MultitrackConfigTest
{
    #[Test]
    public function parses_paddle_prices(): void
    {
        test(MultitrackConfig::parsePrices(null))->is([]);
        test(MultitrackConfig::parsePrices(''))->is([]);
        test(MultitrackConfig::parsePrices('pri_abc'))->is(['pri_abc' => [1]]);
        test(MultitrackConfig::parsePrices(' pri_abc:1, pri_def:2 '))->is(['pri_abc' => [1], 'pri_def' => [2]]);
        test(MultitrackConfig::parsePrices('pri_upgrade:1|2'))->is(['pri_upgrade' => [1, 2]]);
        test(MultitrackConfig::parsePrices('{"pri_abc":[1],"pri_def":2}'))->is(['pri_abc' => [1], 'pri_def' => [2]]);
    }
}
