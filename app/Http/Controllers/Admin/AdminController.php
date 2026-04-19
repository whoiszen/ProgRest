<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassPath;
use App\Models\User;
use App\Models\WeeklyReport;
use App\Models\WorkoutSession;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $totalUsers       = User::role('user')->count();
        $newThisWeek      = User::role('user')->where('created_at', '>=', now()->startOfWeek())->count();
        $sessionsThisWeek = WorkoutSession::where('created_at', '>=', now()->startOfWeek())->count();
        $xpThisWeek       = WorkoutSession::where('created_at', '>=', now()->startOfWeek())->sum('xp_earned');
        $pendingEmails    = WeeklyReport::pendingEmail()->count();
        $inactiveUsers    = User::inactive(7)->with('classPath')->take(10)->get();
        $classPaths       = ClassPath::withEngagementStats()->get();

        $recentSessions = WorkoutSession::with(['user', 'routine'])
            ->latest()
            ->paginate(15);

        return view('admin.dashboard', compact(
            'totalUsers', 'newThisWeek', 'sessionsThisWeek',
            'xpThisWeek', 'pendingEmails', 'inactiveUsers',
            'classPaths', 'recentSessions'
        ));
    }

    public function users(Request $request): View
    {
        $query = User::role('user')
            ->with('classPath')
            ->withCount('workoutSessions');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function showUser(User $user): View
    {
        $user->load('classPath', 'weeklyReports');
        $sessions = WorkoutSession::where('user_id', $user->id)
            ->with('routine')
            ->latest()
            ->paginate(10);

        $stats = WorkoutSession::weeklyStats(
            $user->id,
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        );

        $reportExists = $user->weeklyReports()
            ->where('week_start', Carbon::now()->startOfWeek()->toDateString())
            ->exists();

        $lastSession = WorkoutSession::where('user_id', $user->id)
            ->latest('created_at')
            ->first();

        return view('admin.show-user', compact('user', 'sessions', 'stats', 'reportExists', 'lastSession'));
    }

    public function sessions(Request $request): View
    {
        $query = WorkoutSession::with(['user', 'routine']);

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        $years = WorkoutSession::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $months = collect(range(1, 12))->mapWithKeys(function ($month) {
            return [sprintf('%02d', $month) => Carbon::createFromDate(2000, $month, 1)->format('F')];
        });

        $sessions = $query->latest()->paginate(15)->withQueryString();

        return view('admin.sessions', compact('sessions', 'years', 'months'));
    }

    public function downloadSessionsPdf(Request $request)
    {
        $query = WorkoutSession::with(['user', 'routine']);

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        $sessions = $query->latest()->get();
        $filters = [
            'year' => $request->year,
            'month' => $request->month,
        ];

        $fileName = 'activity-logs';
        if ($request->filled('month')) {
            $fileName .= '-'.$request->year.'-'.$request->month;
        } elseif ($request->filled('year')) {
            $fileName .= '-'.$request->year;
        } else {
            $fileName .= '-all';
        }
        $fileName .= '.pdf';

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.sessions-pdf', compact('sessions', 'filters'));

        return $pdf->download($fileName);
    }

    public function generateReport(User $user): RedirectResponse
    {
        $weekStart = Carbon::now()->startOfWeek()->toDateString();
        $weekEnd = Carbon::now()->endOfWeek()->toDateString();

        if (WeeklyReport::where('user_id', $user->id)->where('week_start', $weekStart)->exists()) {
            return back()->with('error', "This week's report already exists for {$user->name}.");
        }

        $stats = WorkoutSession::weeklyStats(
            $user->id,
            Carbon::parse($weekStart),
            Carbon::parse($weekEnd)
        );

        WeeklyReport::create([
            'user_id' => $user->id,
            'week_start' => $weekStart,
            'week_end' => $weekEnd,
            'total_sessions' => $stats['total_sessions'],
            'total_xp_earned' => $stats['total_xp'],
            'total_sets' => $stats['total_sets'],
            'total_calories' => $stats['total_calories'],
            'avg_session_duration_seconds' => $stats['avg_duration_seconds'],
        ]);

        return back()->with('success', "Weekly report generation queued for {$user->name}.");
    }
}
