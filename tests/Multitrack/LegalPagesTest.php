<?php

namespace Tests\Multitrack;

use Tempest\Testing\Test;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;

final class LegalPagesTest
{
    use TestsHttp;
    use HasContainer;

    #[Test]
    public function the_legal_pages_render(): void
    {
        $this->http
            ->get('/multitrack/terms')
            ->assertOk()
            ->assertSee('Terms and Conditions')
            ->assertSee('Merchant of Record')
            ->assertSee('30 days');
        $this->http->get('/multitrack/privacy')->assertOk()->assertSee('Privacy Policy')->assertSee('one-way hash');
        $this->http->get('/multitrack/refunds')->assertOk()->assertSee('Refund Policy')->assertSee('full refund within 30 days');
    }

    #[Test]
    public function the_product_page_links_to_them(): void
    {
        $this->http
            ->get('/multitrack')
            ->assertOk()
            ->assertSee('href="/multitrack/terms"')
            ->assertSee('href="/multitrack/privacy"')
            ->assertSee('href="/multitrack/refunds"');
    }
}
