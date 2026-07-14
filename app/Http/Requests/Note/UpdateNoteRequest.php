<?php

namespace App\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['sometimes', 'required', 'string'],
            'is_private' => ['nullable', 'boolean'],
            'notable_type' => ['sometimes', 'required', 'string', 'max:255'],
            'notable_id' => ['sometimes', 'required', 'integer'],
        ];
    }
}
