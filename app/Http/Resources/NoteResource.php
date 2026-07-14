<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'is_private' => $this->is_private,
            'user_id' => $this->user_id,
            'notable_type' => $this->notable_type,
            'notable_id' => $this->notable_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'notable' => $this->whenLoaded('notable'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
