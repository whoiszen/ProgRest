<?php

namespace App\Jobs;

use App\Models\WeeklyReport;
use App\Models\WorkoutSession;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\URL;

class GenerateWeeklyReportPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    public function __construct(public WeeklyReport $report, public bool $dispatchEmail = true) {}

    public function handle(): void
    {
        $report = $this->report->load('user');
        $user   = $report->user;

        // Fetch sessions for this week
        $sessions = WorkoutSession::where('user_id', $user->id)
            ->whereBetween('created_at', [$report->week_start, $report->week_end->endOfDay()])
            ->with(['routine', 'setLogs.exercise'])
            ->get();

        // Generate QR code → signed URL valid 30 days
        $signedUrl = URL::temporarySignedRoute(
            'reports.mobile',
            now()->addDays(30),
            ['report' => $report->id]
        );

        $qrDir  = "qrcodes/{$user->id}";
        $qrFile = "week_{$report->week_start->format('Y-m-d')}.svg";
        Storage::disk('public')->makeDirectory($qrDir);

        $qrSvg = QrCode::format('svg')->size(200)->generate($signedUrl);
        Storage::disk('public')->put("{$qrDir}/{$qrFile}", $qrSvg);
        $qrPath = "{$qrDir}/{$qrFile}";

        // Build photo thumbnails (max 4, base64 for PDF)
        $photos = $sessions->whereNotNull('photo_path')->take(4)->map(function ($s) {
            $path = Storage::disk('public')->path($s->photo_path);
            if (file_exists($path)) {
                $data = base64_encode(file_get_contents($path));
                $mime = mime_content_type($path);
                return "data:{$mime};base64,{$data}";
            }
            return null;
        })->filter()->values();

        // Render PDF
        $pdf = Pdf::loadView('reports.weekly-pdf', [
            'report'   => $report,
            'user'     => $user,
            'sessions' => $sessions,
            'photos'   => $photos,
            'qrBase64' => 'data:image/svg+xml;base64,' . base64_encode($qrSvg),
        ])->setPaper('a4', 'portrait');

        $pdfDir  = "reports/{$user->id}";
        $pdfFile = "week_{$report->week_start->format('Y-m-d')}.pdf";
        Storage::disk('public')->makeDirectory($pdfDir);
        Storage::disk('public')->put("{$pdfDir}/{$pdfFile}", $pdf->output());

        // Update report record
        $report->update([
            'pdf_path'     => "{$pdfDir}/{$pdfFile}",
            'qr_code_path' => $qrPath,
        ]);

        if ($this->dispatchEmail) {
            SendWeeklyReportEmailJob::dispatch($report->fresh());
        }
    }
}
