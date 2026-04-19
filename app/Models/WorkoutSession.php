<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class WorkoutSession extends Model
{
    protected $fillable = [
        'user_id', 'routine_id', 'started_at', 'completed_at',
        'duration_seconds', 'photo_path', 'xp_earned', 'notes',
        'total_sets_completed', 'calories_burned',
    ];

    protected function casts(): array
    {
        return [
            'started_at'   => 'datetime',
            'completed_at' => 'datetime',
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

    public function setLogs(): HasMany
    {
        return $this->hasMany(SessionSetLog::class);
    }

    // ─── XP Formula ──────────────────────────────────────────────
    public static function calculateXp(
        int $totalSets,
        int $durationSeconds,
        int $timeLimitMinutes,
        string $fitnessLevel
    ): int {
        $baseXp    = 100;
        $setBonus  = $totalSets * 2;
        $actualMin = $durationSeconds / 60;
        $earlyBonus = max(0, (int) ($timeLimitMinutes - $actualMin));

        $multiplier = match ($fitnessLevel) {
            'intermediate' => 1.25,
            'master'       => 1.5,
            default        => 1.0,
        };

        return (int) round(($baseXp + $setBonus + $earlyBonus) * $multiplier);
    }

    // ─── Calorie estimate (MET-based approximation) ───────────────
    public static function estimateCalories(
        int $totalSets,
        int $durationSeconds,
        float $weightKg
    ): int {
        // MET ~5 for moderate resistance training
        $met     = 5.0;
        $hours   = $durationSeconds / 3600;
        $calories = $met * $weightKg * $hours;
        return max(0, (int) round($calories));
    }

    public function durationFormatted(): string
    {
        if (!$this->duration_seconds) return '—';
        $m = intdiv($this->duration_seconds, 60);
        $s = $this->duration_seconds % 60;
        return sprintf('%d:%02d', $m, $s);
    }

    // ─── Complex Query Scope ──────────────────────────────────────
    public static function weeklyStats(int $userId, Carbon $start, Carbon $end): array
    {
        $row = static::where('user_id', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('
                COUNT(*) as total_sessions,
                COALESCE(SUM(xp_earned), 0) as total_xp,
                COALESCE(SUM(total_sets_completed), 0) as total_sets,
                COALESCE(SUM(calories_burned), 0) as total_calories,
                COALESCE(AVG(duration_seconds), 0) as avg_duration_seconds
            ')
            ->first();

        return [
            'total_sessions'       => (int) ($row->total_sessions ?? 0),
            'total_xp'             => (int) ($row->total_xp ?? 0),
            'total_sets'           => (int) ($row->total_sets ?? 0),
            'total_calories'       => (int) ($row->total_calories ?? 0),
            'avg_duration_seconds' => (int) ($row->avg_duration_seconds ?? 0),
        ];
    }

    public function scopePendingEmail(Builder $query): Builder
    {
        return $query->whereNull('emailed_at');
    }
}
