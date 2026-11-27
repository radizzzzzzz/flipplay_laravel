<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * [API Resource] Format JSON yang konsisten untuk setiap objek User.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            // [whenLoaded] Field 'media' hanya disertakan jika relasi sudah di-eager-load (mencegah N+1 query)
            'media' => MediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
