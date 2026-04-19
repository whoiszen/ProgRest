<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;

class Exercise extends Model
{
    protected $fillable = [
        'external_id', 'name', 'body_part', 'target_muscle',
        'equipment', 'gif_url', 'instructions', 'category',
    ];

    protected function casts(): array
    {
        return [
            'instructions' => 'array',
        ];
    }

    public function routines(): BelongsToMany
    {
        return $this->belongsToMany(Routine::class, 'routine_exercises')
            ->withPivot(['sets', 'reps', 'rest_seconds', 'order_index'])
            ->orderByPivot('order_index');
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('body_part', 'like', "%{$term}%")
              ->orWhere('target_muscle', 'like', "%{$term}%")
              ->orWhere('equipment', 'like', "%{$term}%");
        });
    }
}
