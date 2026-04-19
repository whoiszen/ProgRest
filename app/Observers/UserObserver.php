<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    public function saving(User $user): void
    {
        // Auto-compute BMI when height/weight present
        if ($user->height_cm && $user->weight_kg) {
            $heightM = $user->height_cm / 100;
            $user->bmi = round($user->weight_kg / ($heightM * $heightM), 2);
        }
    }

    public function saved(User $user): void
    {
        // Recalculate rank only when XP changed
        if ($user->wasChanged('xp')) {
            $user->recalculateRank();
        }
    }
}
