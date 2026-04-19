<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:100'],
            'age'           => ['nullable', 'integer', 'min:13', 'max:100'],
            'gender'        => ['nullable', 'in:male,female,prefer_not_to_say'],
            'height_cm'     => ['nullable', 'numeric', 'min:100', 'max:250'],
            'weight_kg'     => ['nullable', 'numeric', 'min:30', 'max:300'],
            'fitness_level' => ['nullable', 'in:beginner,intermediate,master'],
            'goal'          => ['nullable', 'string', 'max:500'],
            'profile_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
