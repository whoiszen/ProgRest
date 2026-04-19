<?php

namespace App\Jobs;

use App\Mail\WeeklyReportMail;
use App\Models\WeeklyReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWeeklyReportEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(public WeeklyReport $report) {}

    public function handle(): void
    {
        $report = $this->report->load('user');
        Mail::to($report->user->email)
            ->send(new WeeklyReportMail($report));

        $report->update(['emailed_at' => now()]);
    }
}
