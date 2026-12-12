<?php

namespace Tests\Maths;

use App\Support\Authentication\AuthController;
use App\Support\Authentication\Profile;
use App\Support\Authentication\Role;
use App\Support\Authentication\User;
use Tempest\Auth\Authentication\Authenticator;
use Tempest\Testing\Test;
use Tempest\Testing\Testers\Database\TestsDatabase;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;

use function Tempest\Router\uri;

final class MathsTest
{
    use TestsDatabase;
    use TestsHttp;
    use HasContainer;

    #[Test]
    public function the_maths_trainer_requires_a_login(): void
    {
        $this->http
            ->get('/wiskunde')
            ->assertRedirect(uri([AuthController::class, 'auth']));
    }

    #[Test]
    public function the_maths_trainer_renders(): void
    {
        $user = User::create(name: 'Brent', email: 'brent@example.com', role: Role::ADMIN, profile: Profile::create(name: 'Brent'));
        $this->container->get(Authenticator::class)->authenticate($user);

        $this->http
            ->get('/wiskunde')
            ->assertOk()
            ->assertSee('data-maths-tab="paper"')
            ->assertSee('data-maths-table="2"')
            ->assertSee('data-maths-table="10"')
            ->assertSee('data-maths-sticker="🦄"')
            ->assertSee('data-price="40"')
            ->assertSee('data-maths-xl-slot="2"')
            ->assertSee('maths-xl-tag')
            ->assertSee('id="maths-paper"')
            ->assertSee("localStorage.getItem(STORAGE) ?? '{}'");
    }
}
