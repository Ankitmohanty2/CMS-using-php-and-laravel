<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeetingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'location' => $this->location,
            'google_meet_link' => $this->google_meet_link,
            'zoom_link' => $this->zoom_link,
            'status' => $this->status,
            'reminder_at' => $this->reminder_at?->toIso8601String(),
            'organizer_id' => $this->organizer_id,
            'meetingable_type' => $this->meetingable_type,
            'meetingable_id' => $this->meetingable_id,
            'organizer' => new UserResource($this->whenLoaded('organizer')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'meetingable' => $this->whenLoaded('meetingable'),
            'attendees' => UserResource::collection($this->whenLoaded('attendees')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
