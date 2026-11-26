<?php

declare(strict_types=1);

namespace App\Models;

class Manga extends Media
{
    public function __construct(
        string $title,
        int $year,
        array $genres,
        float $score,
        private int $chapters,
        private int $volumes,
    ) {
        parent::__construct($title, $year, $genres, $score);
    }

    public function getType(): string
    {
        return 'Manga';
    }

    public function getLengthLabel(): string
    {
        return "{$this->chapters} chapter, {$this->volumes} volume";
    }

    public function isBingeWorthy(): bool
    {
        return $this->chapters >= 100 || $this->volumes >= 10;
    }
}