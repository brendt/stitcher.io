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
                question: 'Beste kerstekind, nee, dit is niet de kerstman of de sint. Wie dan wel? Dat weet jij denk ik snel. Antwoord nu dan maar, dan zijn we hopelijk vlug klaar.',
                answer: ['Brent'],
                hint: 'Gewoon een naam, Rein. Gewoon een naam. Kijk naar de website.',
            ),
            new Riddle(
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
