<?php

namespace App\Observers;

use App\Jobs\GenerateWeeklyReportPdfJob;
use App\Models\WeeklyReport;

class WeeklyReportObserver
{
    public function created(WeeklyReport $report): void
    {
        // Generate PDF + QR, then email — all chained in the job
        GenerateWeeklyReportPdfJob::dispatch($report)->afterCommit();
    }
}
