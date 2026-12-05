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
                question: 'Ergens in huis hoor je dit geluid. Vind de juiste plek, en dan geraak je er wel uit.',
                answer: ['kook-plaat'],
                hint: 'De keuken, Rein. De keuken.',
                sound: '/clues/clue-1.m4a',
            ),
            new Riddle(
                question: 'Een bedje vol met stro? Of toch iets anders? Het kan maar zo. Met dat op deze foto, wie geniet het meest? Denk goed na, is het mens of is het beest?',
                answer: ['jip'],
                hint: 'Een van onze huisgenoten speelt hier graag mee.',
                image: '/clues/clue-2.jpg',
            ),
            new Riddle(
                question: 'Dit zijn geen gewone boeken; we hebben er best wat. Je zal even moeten zoeken, naar Leanne\'s ware schat. Het zijn er meer dan een of twee, tel en deel het aantal mee.',
                answer: ['32'],
                hint: 'Een macht van twee',
            ),
            new Riddle(
                question: 'Dit geluid gaat vaak gepaard, met eten van dagelijkse aard. De Heer geeft het keer op keer, Leanne bakt het telkens weer.',
                answer: ['brood'],
                hint: 'De keuken, Rein. De keuken.',
                sound: '/clues/clue-3.m4a',
            ),
            new Riddle(
                question: 'Hoeveel rode duploblokjes tel je hier vandaag? Geef alvast aan iemand anders een cadeau, anders gaat het veel te traag.',
                answer: ['veel'],
                hint: 'Goed gek als je telt, het zijn er veel. Veel te veel',
            ),
            new Riddle(
                question: 'Sinds dit jaar prijkt een piano bij ons thuis, vaak is er muziek in huis. Luister goed naar dit akkoord, welke letter heb jij gehoord?',
                answer: ['s'],
                hint: 'Denk out of the box',
                sound: '/clues/clue-4.m4a',
            ),
            new Riddle(
                question: 'Een laatste taak die op jou wacht, is raden welk cadeau de kerstman heeft gebracht. Vier letters zijn jou zeker niet ongekend, dicht bij huis en toch wereldwijd bekend.',
                answer: ['lego'],
                hint: 'Het is een merk van speelgoed, jou welgekend.',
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
