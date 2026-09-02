<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChildResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'marriage_id' => $this->marriage_id,
            'person_id' => $this->person_id,
            'person' => new PersonResource($this->whenLoaded('person')),
            'wedlock' => $this->wedlock,
            'birth_order' => $this->birth_order,
            'adopted' => $this->adopted,
            'status' => $this->status,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
