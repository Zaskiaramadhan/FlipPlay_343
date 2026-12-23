<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    public const TYPES = ['Anime', 'Manga', 'Light Novel'];

    // Ditulis eksplisit supaya tidak bergantung pada tebakan bentuk jamak Laravel
    protected $table = 'media';

    protected $fillable = [
        'title',
        'type',
        'year',
        'genres',
        'score',
        'episodes',
        'chapters',
        'volumes',
        'cover_path',
    ];

    // Nilai awal agar `score` tetap muncul di response setelah create()
    protected $attributes = [
        'score' => 0,
    ];

    protected function casts(): array
    {
        return [
            'genres' => 'array',
            'year' => 'integer',
            'score' => 'float',
            'episodes' => 'integer',
            'chapters' => 'integer',
            'volumes' => 'integer',
        ];
    }

    /* ------------------------------------------------------------------
     | Relasi: satu Media bisa dikoleksi banyak User (many-to-many)
     * ------------------------------------------------------------------ */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user', 'media_id', 'user_id')
            ->withTimestamps();
    }

    /* ------------------------------------------------------------------
     | Accessor: pengganti getLengthLabel() & isBingeWorthy() di Modul 3
     * ------------------------------------------------------------------ */
    protected function lengthLabel(): Attribute
    {
        return Attribute::make(
            get: fn (): string => match ($this->type) {
                'Anime' => "{$this->episodes} episode",
                'Manga' => "{$this->chapters} chapter, {$this->volumes} volume",
                'Light Novel' => "{$this->volumes} volume",
                default => '-',
            }
        );
    }

    protected function isBingeWorthy(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => match ($this->type) {
                'Anime' => ($this->episodes ?? 0) >= 24,
                'Manga' => ($this->chapters ?? 0) >= 100 || ($this->volumes ?? 0) >= 10,
                'Light Novel' => ($this->volumes ?? 0) >= 10,
                default => false,
            }
        );
    }

    /* ------------------------------------------------------------------
     | Query scope: pengganti searchByTitle() & filterByType() di Library
     * ------------------------------------------------------------------ */
    public function scopeSearchTitle(Builder $query, mixed $keyword): Builder
    {
        if (! is_string($keyword) || trim($keyword) === '') {
            return $query;
        }

        return $query->where('title', 'like', '%' . trim($keyword) . '%');
    }

    public function scopeOfType(Builder $query, mixed $type): Builder
    {
        if (! is_string($type) || trim($type) === '') {
            return $query;
        }

        return $query->where('type', trim($type));
    }
}
