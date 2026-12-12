<?php

declare(strict_types=1);

namespace App\Maths;

/**
 * One slot in the shop. The emoji for sale is drawn from the slot's pool, and redrawn whenever it's bought.
 */
final readonly class ShopItem
{
    /**
     * @param string $id Used in the saved state, so it shouldn't change
     * @param string $kind sticker, xl, glitter, pet or food
     * @param string[] $pool The emojis this slot is drawn from
     * @param string|null $tag Shown on the item in the shop
     */
    public function __construct(
        public string $id,
        public string $kind,
        public int $price,
        public array $pool,
        public ?string $tag = null,
    ) {}

    /**
     * The stickers that end up on the paper: one of every normal tier, one XL and one glitter sticker.
     *
     * @return self[]
     */
    public static function stickers(): array
    {
        return [
            new self('tier-2', 'sticker', 2, ['⭐', '🍎', '🌸', '🍓', '🎈', '🐞']),
            new self('tier-5', 'sticker', 5, ['🐶', '🐱', '🐸', '🐢', '🍕', '🍦', '⚽', '🌈']),
            new self('tier-10', 'sticker', 10, ['🦊', '🐼', '🦁', '🐙', '🚗', '🎸', '🍩']),
            new self('tier-20', 'sticker', 20, ['🦖', '🐬', '🚂', '🏰', '🎁']),
            new self('tier-40', 'sticker', 40, ['🦄', '🐉', '🚀', '👑', '🏆']),
            // Big stickers
            new self('xl', 'xl', 75, ['🦕', '🐳', '🦒', '🐘', '🦋', '🐲', '🌋', '🎡', '🛸', '🏴‍☠️', '🧜', '🦩', '🐙', '🌻', '🍉', '🎂', '🚒', '⛵', '🦚', '🪐'], 'XL'),
            // Sparkly stickers with shifting colours
            new self('glitter', 'glitter', 150, ['🦄', '🌈', '💎', '🧚', '🐠', '🍭', '🎠', '👑', '🌟', '🐬', '🪅', '🦜'], 'Glitter'),
        ];
    }

    /**
     * Pets live at the bottom of the screen instead of on the paper, and treats give them energy.
     *
     * @return self[]
     */
    public static function pets(): array
    {
        return [
            new self('pet', 'pet', 60, ['🐕', '🐈', '🐇', '🐹', '🐢', '🦔', '🐿️', '🐁', '🦜', '🐧', '🦆', '🐖'], 'Huisdier'),
            new self('food', 'food', 10, ['🦴']),
        ];
    }

    public function poolJson(): string
    {
        return json_encode($this->pool, JSON_UNESCAPED_UNICODE) ?: '[]';
    }
}
