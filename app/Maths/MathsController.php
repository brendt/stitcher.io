<?php

declare(strict_types=1);

namespace App\Maths;

use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\View\view;

final readonly class MathsController
{
    #[Get('/maths')]
    public function __invoke(): View
    {
        return view('maths.view.php', stickers: Sticker::all());
    }
}
