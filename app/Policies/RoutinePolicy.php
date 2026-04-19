<?php

namespace App\Policies;

use App\Models\Routine;
use App\Models\User;

class RoutinePolicy
{
    public function view(User $user, Routine $routine): bool
    {
        if ($user->hasRole('admin')) return true;
        // Class path routines — any authenticated user may view/start
        if ($routine->class_path_id) return true;
        // Cultivator routines — only the owner
        return $routine->user_id === $user->id;
    }

    public function update(User $user, Routine $routine): bool
    {
        if ($user->hasRole('admin')) return true;
        // Class path routines are read-only for everyone except admin
        if ($routine->class_path_id) return false;
        return $routine->user_id === $user->id;
    }

    public function delete(User $user, Routine $routine): bool
    {
        if ($user->hasRole('admin')) return true;
        if ($routine->class_path_id) return false;
        return $routine->user_id === $user->id;
    }
}
