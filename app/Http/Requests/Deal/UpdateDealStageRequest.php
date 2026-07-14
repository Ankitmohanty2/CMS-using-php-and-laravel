<?php

namespace App\Http\Requests\Deal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDealStageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stage' => ['required', Rule::in([
                'new', 'qualified', 'proposal', 'negotiation', 'won', 'lost',
            ])],
            'order' => ['nullable', 'integer', 'min:0'],
            'lost_reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
