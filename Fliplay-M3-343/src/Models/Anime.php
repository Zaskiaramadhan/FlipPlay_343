<?php

declare(strict_types=1);

namespace App\Models;

class Anime extends Media
{
    public function __construct(
        string $title,
        int $year,
        array $genres,
        float $score,
        private int $episodes,
    ) {
        parent::__construct($title, $year, $genres, $score);
    }

    public function getType(): string
    {
        return 'Anime';
    }

    public function getLengthLabel(): string
    {
        return "{$this->episodes} episode";
    }

    // Anime dianggap "binge" jika 24 episode atau lebih
    public function isBingeWorthy(): bool
    {
        return $this->episodes >= 24;
    }
}