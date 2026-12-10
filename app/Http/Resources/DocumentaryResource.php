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
            'photos' => \App\Support\MediaUrl::list($this->photos ?? []),
            'video_url' => \App\Support\MediaUrl::toAbsolute($this->video_url),
            'document' => \App\Support\MediaUrl::toAbsolute($this->document),
            'published_date' => $this->published_date?->format('Y-m-d'),
            'status' => $this->status,
            'person' => new PersonResource($this->whenLoaded('person')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
