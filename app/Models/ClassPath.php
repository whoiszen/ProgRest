<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class ClassPath extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'flavor_text',
        'mapped_program', 'icon_emoji', 'total_days',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function routines(): HasMany
    {
        return $this->hasMany(Routine::class)->orderBy('day_number');
    }

    public function scopeWithEngagementStats(Builder $query): Builder
    {
        return $query->withCount('users')
            ->withCount(['users as active_users_count' => function (Builder $q) {
                $q->whereHas('workoutSessions', function (Builder $sq) {
                    $sq->where('created_at', '>=', now()->startOfWeek());
                });
            }]);
    }
}
