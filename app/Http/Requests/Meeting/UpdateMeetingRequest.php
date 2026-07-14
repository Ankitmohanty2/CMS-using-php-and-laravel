<?php

namespace App\Http\Requests\Meeting;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMeetingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'google_meet_link' => ['nullable', 'string', 'max:500'],
            'zoom_link' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', Rule::in(['scheduled', 'completed', 'cancelled'])],
            'reminder_at' => ['nullable', 'date'],
            'organizer_id' => ['nullable', 'exists:users,id'],
            'meetingable_type' => ['nullable', 'string', 'max:255'],
            'meetingable_id' => ['nullable', 'integer'],
            'attendee_ids' => ['nullable', 'array'],
            'attendee_ids.*' => ['integer', 'exists:users,id'],
        ];
    }
}
