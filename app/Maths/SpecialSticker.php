<?php

declare(strict_types=1);

namespace App\Maths;

/**
 * Special stickers are rare: only a few of a kind are for sale at once, each at a random spot in the shop,
 * and a new one only shows up when one is bought.
 */
final readonly class SpecialSticker
{
    /**
     * @param string $kind Used in the saved state and in CSS class names
     * @param string $tag Shown on the sticker in the shop
     * @param string[] $pool The emojis this kind is drawn from
     */
    public function __construct(
        public string $kind,
        public string $tag,
        public int $price,
        public int $slots,
        public array $pool,
    ) {}

    /** @return self[] */
    public static function all(): array
    {
        return [
            // Big stickers
            new self(
                kind: 'xl',
                tag: 'XL',
                price: 75,
                slots: 1,
                pool: ['🦕', '🐳', '🦒', '🐘', '🦋', '🐲', '🌋', '🎡', '🛸', '🏴‍☠️', '🧜', '🦩', '🐙', '🌻', '🍉', '🎂', '🚒', '⛵', '🦚', '🪐'],
            ),
            // Sparkly stickers with shifting colours
            new self(
                kind: 'glitter',
                tag: 'Glitter',
                price: 150,
                slots: 1,
                pool: ['🦄', '🌈', '💎', '🧚', '🐠', '🍭', '🎠', '👑', '🌟', '🐬', '🪅', '🦜'],
            ),
        ];
    }

    /** @return int[] */
    public function slotNumbers(): array
    {
        return range(0, $this->slots - 1);
    }

    public function poolJson(): string
    {
        return json_encode($this->pool, JSON_UNESCAPED_UNICODE) ?: '[]';
    }
}
