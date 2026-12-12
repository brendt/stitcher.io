<?php

namespace Tests\Maths;

use Tempest\Testing\Test;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;

final class MathsTest
{
    use TestsHttp;
    use HasContainer;

    #[Test]
    public function the_maths_trainer_renders(): void
    {
        $this->http
            ->get('/maths')
            ->assertOk()
            ->assertSee('data-maths-tab="paper"')
            ->assertSee('data-maths-table="2"')
            ->assertSee('data-maths-table="10"')
            ->assertSee('data-maths-key="check"')
            ->assertSee('data-maths-sticker="🦄"')
            ->assertSee('data-price="40"')
            ->assertSee('id="maths-paper"')
            ->assertSee("localStorage.getItem(STORAGE) ?? '{}'");
    }
}
