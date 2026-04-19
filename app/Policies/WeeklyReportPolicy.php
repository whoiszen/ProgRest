<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WeeklyReport;

class WeeklyReportPolicy
{
    public function view(User $user, WeeklyReport $report): bool
    {
        return $user->hasRole('admin') || $report->user_id === $user->id;
    }
}
