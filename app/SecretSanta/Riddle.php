<?php

namespace App\SecretSanta;

final readonly class Riddle
{
    /** @var string[] */
    public array $answers;

    /**
     * @param string|string[] $answer One or more accepted answers, compared case- and accent-insensitive. A dash in the first answer starts a new row of letter tiles, it's ignored when checking an answer
     * @param string|null $sound A sound to play, relative to the public directory, for riddles where the solver has to find where in the house that sound comes from
     */
    public function __construct(
        public string $question,
        string|array $answer,
        public ?string $hint = null,
        public ?string $sound = null,
    ) {
        $this->answers = is_array($answer) ? $answer : [$answer];
    }

    /**
     * The amount of letters of the first answer, shown as empty tiles to help the solver.
     */
    public function length(): int
    {
        return array_sum($this->rows());
    }

    /**
     * The amount of letter tiles on each row, rows are split by a dash in the first answer.
     *
     * @return int[]
     */
    public function rows(): array
    {
        $rows = array_map(
            static fn (string $part) => mb_strlen(self::normalize($part)),
            explode('-', $this->answers[0]),
        );

        return array_values(array_filter($rows));
    }

    public function matches(string $input): bool
    {
        $input = self::normalize($input);

        if ($input === '') {
            return false;
        }

        return array_any(
            $this->answers,
            static fn (string $answer) => self::normalize($answer) === $input,
        );
    }

    private static function normalize(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = iconv('UTF-8', 'ASCII//TRANSLIT', $value) ?: $value;

        return preg_replace('/[^a-z0-9]/', '', $value) ?? '';
    }
}
