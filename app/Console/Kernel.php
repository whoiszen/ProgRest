<?php

namespace App\Console;

use App\Jobs\GenerateAllWeeklyReportsJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Generate weekly reports every Sunday at 23:59
        $schedule->job(new GenerateAllWeeklyReportsJob)
            ->weekly()
            ->sundays()
            ->at('23:59')
            ->name('generate-weekly-reports')
            ->withoutOverlapping();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
