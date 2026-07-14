<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'customer_id' => $this->customer_id,
            'company_id' => $this->company_id,
            'lead_id' => $this->lead_id,
            'owner_id' => $this->owner_id,
            'stage' => $this->stage,
            'expected_revenue' => $this->expected_revenue,
            'probability' => $this->probability,
            'closing_date' => $this->closing_date?->toDateString(),
            'description' => $this->description,
            'pipeline_order' => $this->pipeline_order,
            'won_at' => $this->won_at?->toIso8601String(),
            'lost_at' => $this->lost_at?->toIso8601String(),
            'lost_reason' => $this->lost_reason,
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'owner' => new UserResource($this->whenLoaded('owner')),
            'lead' => new LeadResource($this->whenLoaded('lead')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
