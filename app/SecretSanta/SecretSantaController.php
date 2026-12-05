<?php

namespace App\SecretSanta;

use Tempest\Core\Environment;
use Tempest\Http\Request;
use Tempest\Http\Responses\Redirect;
use Tempest\Http\Session\Session;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\View\View;

use function Tempest\Router\uri;
use function Tempest\View\view;

final readonly class SecretSantaController
{
    private const string PROGRESS = 'secret_santa_progress';

    private const string ATTEMPTS = 'secret_santa_attempts';

    /**
     * The amount of wrong guesses on a riddle before its hint is shown.
     */
    private const int ATTEMPTS_BEFORE_HINT = 3;

    public function __construct(
        private Session $session,
    ) {}

    #[Get('/secret-santa')]
    public function index(): View
    {
        return view(
            'secret-santa.view.php',
            ...$this->state(),
        );
    }

    #[Post('/secret-santa/answer')]
    public function answer(Request $request): View
    {
        $progress = $this->progress();
        $riddle = Riddles::get($progress);

        if ($riddle === null) {
            return $this->render();
        }

        if (! $riddle->matches((string) $request->get('answer', ''))) {
            $this->session->set(self::ATTEMPTS, $this->attempts() + 1);

            return $this->render(wrong: true);
        }

        $this->session->set(self::PROGRESS, $progress + 1);
        $this->session->set(self::ATTEMPTS, 0);

        return $this->render(solved: true);
    }

    /**
     * Starts over from the first riddle, only available while testing locally.
     */
    #[Get('/secret-santa/reset')]
    public function reset(Environment $environment): Redirect
    {
        if (! $environment->isProduction()) {
            $this->session->remove(self::PROGRESS);
            $this->session->remove(self::ATTEMPTS);
        }

        return new Redirect(uri([self::class, 'index']));
    }

    private function render(bool $wrong = false, bool $solved = false): View
    {
        return view(
            'x-secret-santa-riddle.view.php',
            ...$this->state(),
            wrong: $wrong,
            solved: $solved,
        );
    }

    /**
     * @return array{riddle: ?Riddle, progress: int, total: int, showHint: bool}
     */
    private function state(): array
    {
        $progress = $this->progress();

        return [
            'riddle' => Riddles::get($progress),
            'progress' => $progress,
            'total' => Riddles::count(),
            'showHint' => $this->attempts() >= self::ATTEMPTS_BEFORE_HINT,
        ];
    }

    private function progress(): int
    {
        return (int) $this->session->get(self::PROGRESS, 0);
    }

    private function attempts(): int
    {
        return (int) $this->session->get(self::ATTEMPTS, 0);
    }
}
