<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'assigned_to' => $this->assigned_to,
            'created_by' => $this->created_by,
            'priority' => $this->priority,
            'status' => $this->status,
            'deadline' => $this->deadline?->toIso8601String(),
            'reminder_at' => $this->reminder_at?->toIso8601String(),
            'is_recurring' => $this->is_recurring,
            'recurrence_pattern' => $this->recurrence_pattern,
            'taskable_type' => $this->taskable_type,
            'taskable_id' => $this->taskable_id,
            'completed_at' => $this->completed_at?->toIso8601String(),
            'assignee' => new UserResource($this->whenLoaded('assignee')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'taskable' => $this->whenLoaded('taskable'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
