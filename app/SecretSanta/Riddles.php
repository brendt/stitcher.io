<?php

namespace App\SecretSanta;

final class Riddles
{
    /**
     * The riddles to solve, in order. Each correct answer unlocks the next one.
     *
     * @return Riddle[]
     */
    public static function all(): array
    {
        return [
            new Riddle(
                title: 'The first clue',
                question: 'I\'m born in winter, I wear a carrot nose, and come July, I\'m nothing but a… what?',
                answer: ['puddle', 'a puddle'],
                hint: 'Think about what happens to a snowman when the sun comes out.',
            ),
            new Riddle(
                title: 'Listen closely',
                question: 'Somewhere in this house, something makes exactly this sound. Track it down, and the next word will be waiting for you there.',
                answer: 'jingle',
                hint: 'Try the kitchen…',
                sound: '/clues/clue-1.m4a',
            ),
        ];
    }

    public static function get(int $index): ?Riddle
    {
        return self::all()[$index] ?? null;
    }

    public static function count(): int
    {
        return count(self::all());
    }
}
