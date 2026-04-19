<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionSetLog extends Model
{
    protected $fillable = [
        'workout_session_id', 'exercise_id', 'set_number',
        'reps_completed', 'weight_kg', 'skipped', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'skipped'      => 'boolean',
            'completed_at' => 'datetime',
            'weight_kg'    => 'float',
        ];
    }

    public function workoutSession(): BelongsTo
    {
        return $this->belongsTo(WorkoutSession::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
