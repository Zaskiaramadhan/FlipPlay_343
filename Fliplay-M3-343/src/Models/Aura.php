<?php

declare(strict_types=1);

namespace App\Models;

class Aura
{
    public function __construct(
        private string $name,
        private string $description,
        private array $genres = [],
        private bool $bingeOnly = false,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function matches(Media $media): bool
    {
        if ($this->bingeOnly) {
            return $media->isBingeWorthy();
        }

        return $media->hasAnyGenre($this->genres);
    }
}