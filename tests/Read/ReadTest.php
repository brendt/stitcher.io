<?php

namespace Tests\Read;

use Tempest\Testing\Test;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;

final class ReadTest
{
    use TestsHttp;
    use HasContainer;

    #[Test]
    public function the_speed_reader_renders(): void
    {
        $this->http
            ->get('/read')
            ->assertOk()
            ->assertSee('id="read-text"')
            ->assertSee('id="read-start"')
            ->assertSee('data-pace-step="25"')
            ->assertSee('id="read-scrubber"')
            ->assertSee('wordElement.replaceChildren(')
            ->assertSee("localStorage.getItem(STORAGE_TEXT) ?? ''");
    }
}
