<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'person_id' => $this->person_id,
            'title' => $this->title,
            'content' => $this->content,
            'photos' => $this->photos ?? [],
            'video_url' => $this->video_url,
            'document' => $this->document,
            'published_date' => $this->published_date?->format('Y-m-d'),
            'status' => $this->status,
            'person' => new PersonResource($this->whenLoaded('person')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
