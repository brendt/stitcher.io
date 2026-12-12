<?php

namespace Tests\Maths;

use App\Support\Authentication\AuthController;
use App\Support\Authentication\Profile;
use App\Support\Authentication\Role;
use App\Support\Authentication\User;
use Tempest\Auth\Authentication\Authenticator;
use Tempest\Http\Status;
use Tempest\Testing\Test;
use Tempest\Testing\Testers\Database\TestsDatabase;
use Tempest\Testing\Testers\HasContainer;
use Tempest\Testing\Testers\Http\TestsHttp;

use function Tempest\Router\uri;
use function Tempest\Testing\test;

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
        $this->database->reset();
        $user = User::create(name: 'Brent', email: 'brent@example.com', role: Role::ADMIN, profile: Profile::create(name: 'Brent'));
        $this->container->get(Authenticator::class)->authenticate($user);

        $this->http
            ->get('/wiskunde')
            ->assertOk()
            ->assertSee('data-maths-tab="paper"')
            ->assertSee('data-maths-table="2"')
            ->assertSee('data-maths-table="10"')
            ->assertSee('data-shop-item="tier-40"')
            ->assertSee('data-shop-item="xl"')
            ->assertSee('data-shop-item="glitter"')
            ->assertSee('data-shop-item="pet"')
            ->assertSee('data-shop-item="food"')
            ->assertSee('id="maths-pets"')
            ->assertSee('id="maths-paper"')
            ->assertSee('data-maths-save="');
    }

    #[Test]
    public function progress_is_saved_on_the_profile(): void
    {
        $this->database->reset();
        $profile = Profile::create(name: 'Brent');
        $user = User::create(name: 'Brent', email: 'brent@example.com', role: Role::ADMIN, profile: $profile);
        $this->container->get(Authenticator::class)->authenticate($user);

        $this->http
            ->post('/wiskunde/state', body: ['points' => 12, 'stickers' => [['emoji' => '🦄', 'kind' => 'glitter']]])
            ->assertOk();

        $state = json_decode(Profile::get($profile->id)->mathsState, associative: true);

        test($state['points'])->is(12);
        test($state['stickers'][0]['emoji'])->is('🦄');
    }

    #[Test]
    public function an_empty_state_is_not_saved(): void
    {
        $this->database->reset();
        $profile = Profile::create(name: 'Brent');
        $user = User::create(name: 'Brent', email: 'brent@example.com', role: Role::ADMIN, profile: $profile);
        $this->container->get(Authenticator::class)->authenticate($user);

        $this->http
            ->post('/wiskunde/state', body: [])
            ->assertStatus(Status::BAD_REQUEST);

        test(Profile::get($profile->id)->mathsState)->isNull();
    }
}
