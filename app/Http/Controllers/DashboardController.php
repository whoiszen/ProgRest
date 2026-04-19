<?php

namespace App\Http\Controllers;

use App\Models\Routine;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::user()->load(['classPath', 'activeMission.routine']);

        if (!$user->canTrain()) {
            return redirect()->route('admin.dashboard');
        }

        // Today's routine (cycles through days)
        $todayRoutine = null;
        if ($user->class_path_id) {
            $totalDays    = $user->classPath->total_days;
            $sessionCount = WorkoutSession::where('user_id', $user->id)->count();
            $dayNumber    = ($sessionCount % $totalDays) + 1;

            $todayRoutine = Routine::where('class_path_id', $user->class_path_id)
                ->where('day_number', $dayNumber)
                ->first();
        }

        // Check if already completed a session today
        $completedToday = WorkoutSession::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->exists();

        // Last 5 sessions
        $recentSessions = WorkoutSession::where('user_id', $user->id)
            ->with('routine')
            ->latest()
            ->take(5)
            ->get();

        // Top 5 leaderboard
        $leaderboard = User::topByXp(5)->get();

        // Streak
        $streak = $user->currentStreak();
        $activeMission = $user->activeMission;

        return view('dashboard.index', compact(
            'user', 'todayRoutine', 'completedToday',
            'recentSessions', 'leaderboard', 'streak', 'activeMission'
        ));
    }
}
