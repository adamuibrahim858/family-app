<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventParticipantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->event_id,
            'person_id' => $this->person_id,
            'role' => $this->role,
            'person' => $this->whenLoaded('person', function () {
                return [
                    'id' => $this->person->id,
                    'first_name' => $this->person->first_name,
                    'last_name' => $this->person->last_name,
                    'gender' => $this->person->gender,
                    'passport' => $this->person->passport,
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
