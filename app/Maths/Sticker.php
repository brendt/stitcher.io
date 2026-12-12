<?php

declare(strict_types=1);

namespace App\Maths;

final readonly class Sticker
{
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
}
