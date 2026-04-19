<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateWeeklyReportPdfJob;
use App\Jobs\SendWeeklyReportEmailJob;
use App\Models\WeeklyReport;
use App\Models\WorkoutSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ReportController extends Controller
{
    use AuthorizesRequests;
    public function index(): View
    {
        $reports = WeeklyReport::where('user_id', Auth::id())
            ->latest('week_start')
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    public function show(WeeklyReport $report): View
    {
        $this->authorize('view', $report);
        $report->load('user');

        $sessions = WorkoutSession::where('user_id', $report->user_id)
            ->whereBetween('created_at', [$report->week_start, $report->week_end->endOfDay()])
            ->with('routine')
            ->get();

        return view('reports.show', compact('report', 'sessions'));
    }

    public function download(WeeklyReport $report): Response
    {
        $this->authorize('view', $report);

        $pdfPath = $report->publicDiskPath($report->pdf_path);
        if (!$pdfPath || !Storage::disk('public')->exists($pdfPath)) {
            abort(404, 'PDF not yet generated.');
        }

        return response(Storage::disk('public')->get($pdfPath), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="ProgRest-Weekly-Report.pdf"',
        ]);
    }

    public function email(WeeklyReport $report): RedirectResponse
    {
        $this->authorize('view', $report);

        $pdfPath = $report->publicDiskPath($report->pdf_path);
        if (!$pdfPath || !Storage::disk('public')->exists($pdfPath)) {
            return back()->with('error', 'This report PDF has not been generated yet.');
        }

        SendWeeklyReportEmailJob::dispatch($report->fresh());

        return back()->with('success', 'Your weekly report email has been queued successfully.');
    }

    public function generatePdf(WeeklyReport $report): RedirectResponse
    {
        $this->authorize('view', $report);

        if ($report->has_pdf) {
            return back()->with('error', 'PDF already generated for this report.');
        }

        GenerateWeeklyReportPdfJob::dispatch($report->fresh());

        return back()->with('success', 'PDF generation queued. It may take a few moments to complete.');
    }

    public function mobile(Request $request, WeeklyReport $report): View
    {
        // Signed URL validated by middleware
        $report->load('user');
        $sessions = WorkoutSession::where('user_id', $report->user_id)
            ->whereBetween('created_at', [$report->week_start, $report->week_end->endOfDay()])
            ->with('routine')
            ->get();

        return view('reports.mobile', compact('report', 'sessions'));
    }
}
