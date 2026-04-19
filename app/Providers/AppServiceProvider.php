<?php

namespace App\Providers;

use App\Models\Routine;
use App\Models\User;
use App\Models\WeeklyReport;
use App\Models\WorkoutSession;
use App\Observers\UserObserver;
use App\Observers\WeeklyReportObserver;
use App\Observers\WorkoutSessionObserver;
use App\Policies\RoutinePolicy;
use App\Policies\WeeklyReportPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Observers
        User::observe(UserObserver::class);
        WorkoutSession::observe(WorkoutSessionObserver::class);
        WeeklyReport::observe(WeeklyReportObserver::class);

        // Policies
        Gate::policy(Routine::class, RoutinePolicy::class);
        Gate::policy(WeeklyReport::class, WeeklyReportPolicy::class);
    }
}
