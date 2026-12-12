<?php

declare(strict_types=1);

namespace App\Maths;

final readonly class Sticker
{
    // XL stickers are big and rare: only a few are for sale at once, and a new one only shows up when one is bought.
    public const int XL_PRICE = 75;

    public const int XL_SHOP_SIZE = 3;

    public function __construct(
        public string $emoji,
        public int $price,
    ) {}

    /** @return self[] */
    public static function all(): array
    {
        $prices = [
            2 => ['⭐', '🍎', '🌸', '🍓', '🎈', '🐞'],
            5 => ['🐶', '🐱', '🐸', '🐢', '🍕', '🍦', '⚽', '🌈'],
            10 => ['🦊', '🐼', '🦁', '🐙', '🚗', '🎸', '🍩'],
            20 => ['🦖', '🐬', '🚂', '🏰', '🎁'],
            40 => ['🦄', '🐉', '🚀', '👑', '🏆'],
        ];

        $stickers = [];

        foreach ($prices as $price => $emojis) {
            foreach ($emojis as $emoji) {
                $stickers[] = new self($emoji, $price);
            }
        }

        return $stickers;
    }

    /** @return string[] */
    public static function xlPool(): array
    {
        return ['🦕', '🐳', '🦒', '🐘', '🦋', '🐲', '🌋', '🎡', '🛸', '🏴‍☠️', '🧜', '🦩', '🐙', '🌻', '🍉', '🎂', '🚒', '⛵', '🦚', '🪐'];
    }
}
