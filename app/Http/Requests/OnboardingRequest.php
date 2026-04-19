<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'age'            => ['required', 'integer', 'min:13', 'max:100'],
            'gender'         => ['required', 'in:male,female,prefer_not_to_say'],
            'height_cm'      => ['required', 'numeric', 'min:100', 'max:250'],
            'weight_kg'      => ['required', 'numeric', 'min:30', 'max:300'],
            'fitness_level'  => ['required', 'in:beginner,intermediate,master'],
            'goal'           => ['required', 'string', 'max:500'],
            'class_path_id'  => ['nullable', 'exists:class_paths,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'age.min'           => 'You must be at least 13 years old.',
            'class_path_id.exists' => 'Selected class path is invalid.',
        ];
    }
}
