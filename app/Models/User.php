<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'age', 'gender',
        'height_cm', 'weight_kg', 'bmi', 'fitness_level',
        'goal', 'profile_photo', 'xp', 'rank',
        'class_path_id', 'onboarding_complete',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'onboarding_complete' => 'boolean',
            'xp'                => 'integer',
            'bmi'               => 'float',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────
    public function classPath(): BelongsTo
    {
        return $this->belongsTo(ClassPath::class);
    }

    public function workoutSessions(): HasMany
    {
        return $this->hasMany(WorkoutSession::class);
    }

    public function routines(): HasMany
    {
        return $this->hasMany(Routine::class);
    }

    public function weeklyReports(): HasMany
    {
        return $this->hasMany(WeeklyReport::class);
    }

    public function activeMission(): HasOne
    {
        return $this->hasOne(ActiveMission::class);
    }

    // ─── XP & Rank helpers ────────────────────────────────────────
    public static array $rankThresholds = [
        'E'   => 0,
        'D'   => 500,
        'C'   => 1500,
        'B'   => 3500,
        'A'   => 7000,
        'S'   => 12000,
        'SS'  => 20000,
        'SSS' => 35000,
    ];

    public function recalculateRank(): void
    {
        $rank = 'E';
        foreach (self::$rankThresholds as $r => $threshold) {
            if ($this->xp >= $threshold) {
                $rank = $r;
            }
        }
        if ($this->rank !== $rank) {
            $this->rank = $rank;
            $this->saveQuietly();
        }
    }

    public function xpToNextRank(): int
    {
        $ranks = array_keys(self::$rankThresholds);
        $thresholds = array_values(self::$rankThresholds);
        $currentIndex = array_search($this->rank, $ranks);

        if ($currentIndex === false || $currentIndex >= count($ranks) - 1) {
            return 0; // already SSS
        }

        return $thresholds[$currentIndex + 1] - $this->xp;
    }

    public function nextRank(): ?string
    {
        $ranks = array_keys(self::$rankThresholds);
        $currentIndex = array_search($this->rank, $ranks);
        if ($currentIndex === false || $currentIndex >= count($ranks) - 1) {
            return null;
        }
        return $ranks[$currentIndex + 1];
    }

    public function xpProgressPercent(): int
    {
        $ranks = array_keys(self::$rankThresholds);
        $thresholds = array_values(self::$rankThresholds);
        $currentIndex = array_search($this->rank, $ranks);

        if ($currentIndex === false || $currentIndex >= count($ranks) - 1) {
            return 100;
        }

        $currentMin = $thresholds[$currentIndex];
        $nextMin    = $thresholds[$currentIndex + 1];
        $range      = $nextMin - $currentMin;
        $earned     = $this->xp - $currentMin;

        return $range > 0 ? min(100, (int) round(($earned / $range) * 100)) : 100;
    }

    public function currentStreak(): int
    {
        $streak = 0;
        $week = Carbon::now()->startOfWeek();

        while (true) {
            $hasSession = $this->workoutSessions()
                ->whereBetween('created_at', [$week, $week->copy()->endOfWeek()])
                ->exists();

            if (!$hasSession) break;
            $streak++;
            $week = $week->subWeek();
        }

        return $streak;
    }

    public function rankBadgeClasses(): string
    {
        return match ($this->rank) {
            'E'   => 'bg-zinc-700 text-zinc-300',
            'D'   => 'bg-green-900 text-green-400',
            'C'   => 'bg-blue-900 text-blue-400',
            'B'   => 'bg-violet-900 text-violet-400',
            'A'   => 'bg-yellow-900 text-yellow-400',
            'S'   => 'bg-orange-900 text-orange-400',
            'SS'  => 'bg-red-900 text-red-400',
            'SSS' => 'bg-gradient-to-r from-yellow-500 to-purple-600 text-white font-bold',
            default => 'bg-zinc-700 text-zinc-300',
        };
    }

    public function isCultivator(): bool
    {
        return !$this->hasRole('admin') && is_null($this->class_path_id);
    }

    public function canTrain(): bool
    {
        return !$this->hasRole('admin');
    }

    // ─── Complex Query Scopes ─────────────────────────────────────
    public function scopeTopByXp(Builder $query, int $limit = 10): Builder
    {
        return $query->role('user')->orderByDesc('xp')->limit($limit);
    }

    public function scopeInactive(Builder $query, int $days = 7): Builder
    {
        return $query->role('user')
            ->whereDoesntHave('workoutSessions', function (Builder $q) use ($days) {
                $q->where('created_at', '>=', now()->subDays($days));
            })
            ->where('onboarding_complete', true);
    }
}
