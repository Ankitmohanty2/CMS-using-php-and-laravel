<?php

namespace App\Http\Requests\Email;

use Illuminate\Foundation\Http\FormRequest;

class BulkEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'email_template_id' => ['nullable', 'exists:email_templates,id'],
            'recipients' => ['required', 'array', 'min:1'],
            'recipients.*.to' => ['required', 'email'],
            'recipients.*.subject' => ['nullable', 'string', 'max:255'],
            'recipients.*.body' => ['nullable', 'string'],
            'recipients.*.cc' => ['nullable', 'array'],
            'recipients.*.cc.*' => ['email'],
            'recipients.*.bcc' => ['nullable', 'array'],
            'recipients.*.bcc.*' => ['email'],
            'emailable_type' => ['nullable', 'string', 'max:255'],
            'emailable_id' => ['nullable', 'integer'],
        ];
    }
}
