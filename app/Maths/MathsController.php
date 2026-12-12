<?php

declare(strict_types=1);

namespace App\Maths;

use App\Support\Authentication\Admin;
use App\Support\Authentication\Profile;
use App\Support\Authentication\User;
use Tempest\Auth\Authentication\Authenticator;
use Tempest\Http\Request;
use Tempest\Http\Response;
use Tempest\Http\Responses\Json;
use Tempest\Http\Status;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\View\View;

use function Tempest\Database\query;
use function Tempest\Router\uri;
use function Tempest\View\view;

#[Admin]
final readonly class MathsController
{
    // Generous for a few hundred stickers, but keeps a misbehaving client from storing anything huge
    private const int MAX_STATE_BYTES = 200_000;

    public function __construct(
        private Authenticator $authenticator,
    ) {}

    #[Get('/wiskunde')]
    public function index(): View
    {
        return view(
            'maths.view.php',
            stickerItems: ShopItem::stickers(),
            petItems: ShopItem::pets(),
            state: $this->profile()->mathsState,
            saveUri: uri([self::class, 'save']),
        );
    }

    /**
     * The page sends its whole state after every change; the last one wins.
     */
    #[Post('/wiskunde/state')]
    public function save(Request $request): Response
    {
        $state = json_encode($request->body, JSON_UNESCAPED_UNICODE);

        if ($request->body === [] || $state === false || strlen($state) > self::MAX_STATE_BYTES) {
            return new Json(['saved' => false])->setStatus(Status::BAD_REQUEST);
        }

        query('profiles')
            ->update(mathsState: $state)
            ->where('id = ?', $this->profile()->id->value)
            ->execute();

        return new Json(['saved' => true]);
    }

    private function profile(): Profile
    {
        /** @var User $user */
        $user = $this->authenticator->current();

        return $user->load('profile')->profile;
    }
}
