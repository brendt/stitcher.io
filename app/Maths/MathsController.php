<?php

declare(strict_types=1);

namespace App\Maths;

use App\Support\Authentication\Admin;
use Tempest\Router\Get;
use Tempest\View\View;

use function Tempest\View\view;

#[Admin]
final readonly class MathsController
{
    #[Get('/wiskunde')]
    public function __invoke(): View
    {
        return view(
            'maths.view.php',
            stickers: Sticker::all(),
            xlPool: json_encode(Sticker::xlPool(), JSON_UNESCAPED_UNICODE),
            xlPrice: Sticker::XL_PRICE,
            xlSlots: range(0, Sticker::XL_SHOP_SIZE - 1),
        );
    }
}
