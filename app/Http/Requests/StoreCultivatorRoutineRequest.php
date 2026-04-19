<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCultivatorRoutineRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only cultivator users (no class path) can create routines
        return Auth::user()->isCultivator();
    }

    public function rules(): array
    {
        return [
            'name'                       => ['required', 'string', 'max:100'],
            'day_number'                 => ['nullable', 'integer', 'min:1'],
            'time_limit_minutes'         => ['nullable', 'integer', 'min:10', 'max:300'],
            'exercises'                  => ['required', 'array', 'min:1'],
            'exercises.*.exercise_id'    => ['required', 'exists:exercises,id'],
            'exercises.*.sets'           => ['required', 'integer', 'min:1', 'max:20'],
            'exercises.*.reps'           => ['required', 'integer', 'min:1', 'max:100'],
            'exercises.*.rest_seconds'   => ['required', 'integer', 'min:0', 'max:600'],
        ];
    }
}
