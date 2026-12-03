<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'duration' => $this->duration,
            'duration_formatted' => $this->duration_formatted,
            'status' => $this->status,
            'published_at' => $this->published_at,
            'listener' => new ListenerResource($this->whenLoaded('listener')),
            'genre' => new GenreResource($this->whenLoaded('genre')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
