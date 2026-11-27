<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * [API Resource] Format JSON yang konsisten untuk setiap objek Media.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'release_year' => $this->release_year,
            'description' => $this->description,
            // [whenLoaded] Field 'users' hanya disertakan jika relasi sudah di-eager-load (mencegah N+1 query)
            'users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
