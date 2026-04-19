<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\WeeklyReport;
use App\Models\WorkoutSession;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateAllWeeklyReportsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $weekStart = Carbon::now()->startOfWeek()->toDateString();
        $weekEnd   = Carbon::now()->endOfWeek()->toDateString();

        User::role('user')
            ->where('onboarding_complete', true)
            ->chunk(50, function ($users) use ($weekStart, $weekEnd) {
                foreach ($users as $user) {
                    // Skip if report already exists for this week
                    if (WeeklyReport::where('user_id', $user->id)
                            ->where('week_start', $weekStart)->exists()) {
                        continue;
                    }

                    $stats = WorkoutSession::weeklyStats(
                        $user->id,
                        Carbon::parse($weekStart),
                        Carbon::parse($weekEnd)
                    );

                    $report = WeeklyReport::create([
                        'user_id'                    => $user->id,
                        'week_start'                 => $weekStart,
                        'week_end'                   => $weekEnd,
                        'total_sessions'             => $stats['total_sessions'],
                        'total_xp_earned'            => $stats['total_xp'],
                        'total_sets'                 => $stats['total_sets'],
                        'total_calories'             => $stats['total_calories'],
                        'avg_session_duration_seconds' => $stats['avg_duration_seconds'],
                    ]);
                    // Observer will dispatch GenerateWeeklyReportPdfJob
                }
            });
    }
}
