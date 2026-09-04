<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = auth('sanctum')->user() ?? $request->user();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'description' => $this->description,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'location' => $this->location,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'creator' => $this->whenLoaded('creator', function () {
                return [
                    'id' => $this->creator->id,
                    'name' => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),
            'rsvp_summary' => [
                'attending' => $this->relationLoaded('attendees') ? $this->attendees->where('status', 'attending')->count() : $this->attendees()->where('status', 'attending')->count(),
                'maybe' => $this->relationLoaded('attendees') ? $this->attendees->where('status', 'maybe')->count() : $this->attendees()->where('status', 'maybe')->count(),
                'declined' => $this->relationLoaded('attendees') ? $this->attendees->where('status', 'declined')->count() : $this->attendees()->where('status', 'declined')->count(),
                'total' => $this->relationLoaded('attendees') ? $this->attendees->count() : $this->attendees()->count(),
            ],
            'user_rsvp_status' => $user
                ? ($this->relationLoaded('attendees')
                    ? $this->attendees->firstWhere('user_id', $user->id)?->status
                    : $this->attendees()->where('user_id', $user->id)->value('status'))
                : null,
            'participants' => EventParticipantResource::collection($this->whenLoaded('participants')),
            'attendees' => EventAttendeeResource::collection($this->whenLoaded('attendees')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
