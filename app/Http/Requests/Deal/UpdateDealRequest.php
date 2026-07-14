<?php

namespace App\Http\Requests\Deal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'stage' => ['nullable', Rule::in([
                'new', 'qualified', 'proposal', 'negotiation', 'won', 'lost',
            ])],
            'expected_revenue' => ['nullable', 'numeric', 'min:0'],
            'probability' => ['nullable', 'integer', 'min:0', 'max:100'],
            'closing_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'pipeline_order' => ['nullable', 'integer', 'min:0'],
            'lost_reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
