<?php

namespace App\SecretSanta;

final readonly class Riddle
{
    /** @var string[] */
    public array $answers;

    /**
     * @param string|string[] $answer One or more accepted answers, compared case- and accent-insensitive
     */
    public function __construct(
        public string $title,
        public string $question,
        string|array $answer,
        public ?string $hint = null,
    ) {
        $this->answers = is_array($answer) ? $answer : [$answer];
    }

    /**
     * The amount of letters of the first answer, shown as empty tiles to help the solver.
     */
    public function length(): int
    {
        return mb_strlen(self::normalize($this->answers[0]));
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
