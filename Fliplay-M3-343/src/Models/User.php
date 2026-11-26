<?php

declare(strict_types=1);

namespace App\Models;

class User
{
    private array $collection = [];

    public function __construct(private string $name)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function hasInCollection(Media $media): bool
    {
        return isset($this->collection[$media->getId()]);
    }

    public function addToCollection(Media $media): bool
    {
        if ($this->hasInCollection($media)) {
            return false;
        }

        $this->collection[$media->getId()] = $media;
        return true;
    }

    public function removeFromCollection(Media $media): bool
    {
        if (!$this->hasInCollection($media)) {
            return false;
        }

        unset($this->collection[$media->getId()]);
        return true;
    }

    public function getCollection(): array
    {
        return array_values($this->collection);
    }

    public function countCollection(): int
    {
        return count($this->collection);
    }
}