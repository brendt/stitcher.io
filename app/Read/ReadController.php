<?php

declare(strict_types=1);

namespace App\Read;

use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\View\view;

final readonly class ReadController
{
    #[Get('/read')]
    public function __invoke(): View
    {
        return view('read.view.php');
    }
}
