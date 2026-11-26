<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

abstract class Media
{
    private static int $nextId = 1;
    private float $score = 0.0;
    protected int $id;

    public function __construct(
        protected string $title,
        protected int $year,
        protected array $genres,
        float $score = 0.0,
    ) {
        $this->id = self::$nextId++;
        $this->setScore($score);
    }

    abstract public function getType(): string;
    abstract public function getLengthLabel(): string;
    abstract public function isBingeWorthy(): bool;

 
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function getGenres(): array
    {
        return $this->genres;
    }

    public function getScore(): float
    {
        return $this->score;
    }

    public function setScore(float $score): void
    {
        if ($score < 0 || $score > 10) {
            throw new InvalidArgumentException(
                "Skor \"{$score}\" tidak valid untuk \"{$this->title}\". Harus 0 - 10."
            );
        }

        $this->score = $score;
    }

    public function hasAnyGenre(array $genres): bool
    {
        return count(array_intersect($this->genres, $genres)) > 0;
    }

    public function getSummary(): string
    {
        return sprintf(
            '#%-2d [%-11s] %-32s %d  skor %.1f',
            $this->id,
            $this->getType(),
            $this->title,
            $this->year,
            $this->score
        );
    }

    public function getDetail(): string
    {
        $lines = [
            "Judul   : {$this->title}",
            "Jenis   : {$this->getType()}",
            "Tahun   : {$this->year}",
            "Panjang : {$this->getLengthLabel()}",
            'Genre   : ' . implode(', ', $this->genres),
            'Skor    : ' . number_format($this->score, 1),
            'Binge   : ' . ($this->isBingeWorthy() ? 'Ya' : 'Tidak'),
        ];

        return implode(PHP_EOL, $lines);
    }
}