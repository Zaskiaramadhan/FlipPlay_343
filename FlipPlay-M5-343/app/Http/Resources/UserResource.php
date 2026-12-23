<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // Hanya muncul kalau di-query dengan withCount('media')
            'collection_count' => $this->whenCounted('media'),
            // Hanya muncul kalau relasi `media` sudah di-load
            'collection' => MediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
