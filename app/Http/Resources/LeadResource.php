<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company_name' => $this->company_name,
            'customer_id' => $this->customer_id,
            'company_id' => $this->company_id,
            'source' => $this->source,
            'status' => $this->status,
            'score' => $this->score,
            'estimated_value' => $this->estimated_value,
            'owner_id' => $this->owner_id,
            'notes' => $this->notes,
            'follow_up_date' => $this->follow_up_date?->toDateString(),
            'converted_at' => $this->converted_at?->toIso8601String(),
            'owner' => new UserResource($this->whenLoaded('owner')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
