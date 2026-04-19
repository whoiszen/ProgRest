<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class WeeklyReport extends Model
{
    protected $fillable = [
        'user_id', 'week_start', 'week_end',
        'total_sessions', 'total_xp_earned', 'total_sets',
        'total_calories', 'avg_session_duration_seconds',
        'pdf_path', 'qr_code_path', 'emailed_at',
    ];

    protected function casts(): array
    {
        return [
            'week_start' => 'date',
            'week_end'   => 'date',
            'emailed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePendingEmail(Builder $query): Builder
    {
        return $query->whereNull('emailed_at')->whereNotNull('pdf_path');
    }

    public function publicDiskPath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return preg_replace('#^public/#', '', $path);
    }

    public function getHasPdfAttribute(): bool
    {
        $path = $this->publicDiskPath($this->pdf_path);
        return $path ? Storage::disk('public')->exists($path) : false;
    }

    public function avgDurationFormatted(): string
    {
        $s = $this->avg_session_duration_seconds;
        if (!$s) return '0:00';
        return sprintf('%d:%02d', intdiv($s, 60), $s % 60);
    }
}
