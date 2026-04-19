<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActiveMission extends Model
{
    protected $fillable = [
        'user_id',
        'routine_id',
        'started_at',
        'phase',
        'timer_seconds',
        'current_ex_index',
        'current_set',
        'rest_seconds',
        'rest_active',
        'total_sets_completed',
        'current_reps',
        'current_weight',
        'set_logs',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'last_synced_at' => 'datetime',
            'rest_active' => 'boolean',
            'current_weight' => 'float',
            'set_logs' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
    }
}
