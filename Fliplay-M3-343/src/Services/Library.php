<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Aura;
use App\Models\Media;
use InvalidArgumentException;

class Library
{
    private array $items = [];
    private array $auras = [];

    public function addMedia(Media $media): void
    {
        $this->items[$media->getId()] = $media;
    }

    public function registerAura(Aura $aura): void
    {
        $this->auras[strtolower($aura->getName())] = $aura;
    }

    public function getAll(): array
    {
        return array_values($this->items);
    }

    public function getAuras(): array
    {
        return array_values($this->auras);
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function findById(int $id): ?Media
    {
        return $this->items[$id] ?? null;
    }

    public function searchByTitle(string $keyword): array
    {
        return array_values(array_filter(
            $this->items,
            fn (Media $media): bool => stripos($media->getTitle(), $keyword) !== false
        ));
    }

    public function filterByType(string $type): array
    {
        return array_values(array_filter(
            $this->items,
            fn (Media $media): bool => strcasecmp($media->getType(), $type) === 0
        ));
    }

    public function filterByAura(string $auraName): array
    {
        $key = strtolower($auraName);

        if (!isset($this->auras[$key])) {
            throw new InvalidArgumentException("Aura \"{$auraName}\" tidak terdaftar.");
        }

        $aura = $this->auras[$key];

        return array_values(array_filter(
            $this->items,
            fn (Media $media): bool => $aura->matches($media)
        ));
    }

    public function getTopRated(int $limit = 3): array
    {
        $sorted = $this->getAll();
        usort($sorted, fn (Media $a, Media $b): int => $b->getScore() <=> $a->getScore());

        return array_slice($sorted, 0, $limit);
    }
}