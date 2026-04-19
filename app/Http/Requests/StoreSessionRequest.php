<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSessionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'routine_id'               => ['required', 'exists:routines,id'],
            'started_at'               => ['required', 'date'],
            'photo'                    => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'notes'                    => ['nullable', 'string', 'max:1000'],
            'set_logs'                 => ['required', 'array', 'min:1'],
            'set_logs.*.exercise_id'   => ['required', 'exists:exercises,id'],
            'set_logs.*.set_number'    => ['required', 'integer', 'min:1'],
            'set_logs.*.reps_completed'=> ['required', 'integer', 'min:0'],
            'set_logs.*.weight_kg'     => ['nullable', 'numeric', 'min:0'],
            'set_logs.*.skipped'       => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'photo.required' => 'A workout photo is required to complete your mission.',
            'photo.mimes'    => 'Photo must be a JPG, PNG, or WEBP file.',
            'photo.max'      => 'Photo must not exceed 5MB.',
        ];
    }
}
