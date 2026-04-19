<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Routine extends Model
{
    protected $fillable = [
        'class_path_id', 'user_id', 'name',
        'day_number', 'time_limit_minutes', 'is_quick_session',
    ];

    protected function casts(): array
    {
        return [
            'is_quick_session' => 'boolean',
        ];
    }

    public function classPath(): BelongsTo
    {
        return $this->belongsTo(ClassPath::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(Exercise::class, 'routine_exercises')
            ->withPivot(['id', 'sets', 'reps', 'rest_seconds', 'order_index'])
            ->orderByPivot('order_index');
    }

    public function routineExercises(): HasMany
    {
        return $this->hasMany(RoutineExercise::class)->orderBy('order_index');
    }

    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }

    public function isClassPathRoutine(): bool
    {
        return !is_null($this->class_path_id);
    }

    public function totalExercises(): int
    {
        return $this->routineExercises()->count();
    }
}
