<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PersonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'date_of_death' => $this->date_of_death?->format('Y-m-d'),
            'place_of_birth' => $this->place_of_birth,
            'nationality' => $this->nationality,
            'state' => $this->state,
            'lga' => $this->lga,
            'village' => $this->village,
            'home_address' => $this->home_address,
            'current_address' => $this->current_address,
            'occupation' => $this->occupation,
            'company' => $this->company,
            'phone' => $this->phone,
            'email' => $this->email,
            'religion' => $this->religion,
            'tribe' => $this->tribe,
            'marital_status' => $this->marital_status,
            'blood_group' => $this->blood_group,
            'genotype' => $this->genotype,
            'biography' => $this->biography,
            'passport' => \App\Support\MediaUrl::toAbsolute($this->passport),
            'father_id' => $this->father_id,
            'mother_id' => $this->mother_id,
            'father' => new PersonResource($this->whenLoaded('father')),
            'mother' => new PersonResource($this->whenLoaded('mother')),
            'created_by' => $this->created_by,
            'status' => $this->status,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
