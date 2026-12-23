<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'year' => $this->year,
            'genres' => $this->genres,
            'score' => $this->score,
            'length' => $this->length_label,
            'is_binge_worthy' => $this->is_binge_worthy,
            'creator_id' => $this->creator_id,
            'cover_path' => $this->cover_path,
            'cover_url' => $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null,
            // Hanya muncul kalau relasi `users` sudah di-load (eager loading)
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
