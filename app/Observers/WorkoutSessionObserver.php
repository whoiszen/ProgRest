<?php

namespace App\Observers;

use App\Jobs\SendSessionEmailJob;
use App\Models\WorkoutSession;

class WorkoutSessionObserver
{
    public function created(WorkoutSession $session): void
    {
        // Award XP to user
        $session->user->increment('xp', $session->xp_earned);

        // Dispatch completion email (queued)
        SendSessionEmailJob::dispatch($session)->afterCommit();
    }
}
