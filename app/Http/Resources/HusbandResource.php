<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HusbandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'person_id' => $this->person_id,
            'status' => $this->status,
            'person' => new PersonResource($this->whenLoaded('person')),
            'marriages' => MarriageResource::collection($this->whenLoaded('marriages')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
