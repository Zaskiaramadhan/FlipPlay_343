<?php

declare(strict_types=1);

namespace App\Models;

class LightNovel extends Media
{
    public function __construct(
        string $title,
        int $year,
        array $genres,
        float $score,
        private int $volumes,
    ) {
        parent::__construct($title, $year, $genres, $score);
    }

    public function getType(): string
    {
        return 'Light Novel';
    }

    public function getLengthLabel(): string
    {
        return "{$this->volumes} volume";
    }

    public function isBingeWorthy(): bool
    {
        return $this->volumes >= 10;
    }
}