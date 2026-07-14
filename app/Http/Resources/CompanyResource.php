<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'website' => $this->website,
            'industry' => $this->industry,
            'employees' => $this->employees,
            'revenue' => $this->revenue,
            'country' => $this->country,
            'city' => $this->city,
            'address' => $this->address,
            'logo' => $this->logo,
            'description' => $this->description,
            'status' => $this->status,
            'creator' => new UserResource($this->whenLoaded('creator')),
            'customers_count' => $this->whenCounted('customers'),
            'leads_count' => $this->whenCounted('leads'),
            'deals_count' => $this->whenCounted('deals'),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
