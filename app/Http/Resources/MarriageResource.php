<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarriageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'husband_id' => $this->husband_id,
            'wife_id' => $this->wife_id,
            'husband' => new HusbandResource($this->whenLoaded('husband')),
            'wife' => new WifeResource($this->whenLoaded('wife')),
            'marriage_type' => $this->marriage_type,
            'status' => $this->status,
            'marriage_date' => $this->marriage_date?->format('Y-m-d'),
            'marriage_place' => $this->marriage_place,
            'divorce_date' => $this->divorce_date?->format('Y-m-d'),
            'dowry' => $this->dowry,
            'marriage_certificate' => $this->marriage_certificate,
            'remarks' => $this->remarks,
            'children' => ChildResource::collection($this->whenLoaded('children')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
