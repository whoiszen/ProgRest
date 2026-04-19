<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSessionRequest;
use App\Models\ActiveMission;
use App\Models\Routine;
use App\Models\SessionSetLog;
use App\Models\User;
use App\Models\WorkoutSession;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SessionController extends Controller
{
    use AuthorizesRequests;

    public function index(): View|RedirectResponse
    {
        $user = Auth::user()->load(['classPath', 'activeMission.routine']);

        if (!$user->canTrain()) {
            return redirect()->route('admin.dashboard');
        }

        $activeMission = $user->activeMission;
        $todayRoutine = $this->resolveTodayRoutine($user);
        $routines = collect();

        if ($user->isCultivator()) {
            $routines = Routine::where('user_id', $user->id)
                ->where('is_quick_session', false)
                ->with('routineExercises.exercise')
                ->latest()
                ->get();
        }

        return view('routines.index', compact('user', 'activeMission', 'todayRoutine', 'routines'));
    }

    public function start(Routine $routine): View|RedirectResponse
    {
        $user = Auth::user();

        if (!$user->canTrain()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Admin accounts cannot start workout missions.');
        }

        $this->authorize('view', $routine);
        $routine->load('routineExercises.exercise');

        $activeMission = $user->activeMission()->first();
        if ($activeMission && $activeMission->routine_id !== $routine->id) {
            $activeMission->load('routine');

            return redirect()->route('routines.start', $activeMission->routine)
                ->with('error', 'Resume or exit your active mission before starting another one.');
        }

        return view('routines.start', [
            'routine' => $routine,
            'activeMissionState' => $activeMission ? $this->transformMission($activeMission) : null,
            'missionRoutes' => [
                'activate' => route('missions.activate', $routine),
                'save' => route('missions.progress', $routine),
                'abandon' => route('missions.abandon', $routine),
                'missionsIndex' => route('missions.index'),
            ],
        ]);
    }

    public function activate(Request $request, Routine $routine): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canTrain()) {
            return response()->json([
                'message' => 'Admin accounts cannot start workout missions.',
            ], 403);
        }

        $this->authorize('view', $routine);

        $activeMission = $user->activeMission()->first();
        if ($activeMission && $activeMission->routine_id !== $routine->id) {
            $activeMission->load('routine');

            return response()->json([
                'message' => 'Another mission is already active for this user.',
                'redirect_url' => route('routines.start', $activeMission->routine),
            ], 409);
        }

        if ($activeMission) {
            return response()->json([
                'mission' => $this->transformMission($activeMission),
            ]);
        }

        $startedAt = $request->filled('started_at')
            ? Carbon::parse($request->input('started_at'))
            : now();

        $activeMission = ActiveMission::create([
            'user_id' => $user->id,
            'routine_id' => $routine->id,
            'started_at' => $startedAt,
            'phase' => 'exercise',
            'timer_seconds' => $routine->time_limit_minutes * 60,
            'current_ex_index' => 0,
            'current_set' => 1,
            'rest_seconds' => 0,
            'rest_active' => false,
            'total_sets_completed' => 0,
            'current_reps' => null,
            'current_weight' => null,
            'set_logs' => [],
            'last_synced_at' => now(),
        ]);

        return response()->json([
            'mission' => $this->transformMission($activeMission),
        ], 201);
    }

    public function saveProgress(Request $request, Routine $routine): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canTrain()) {
            return response()->json([
                'message' => 'Admin accounts cannot save workout progress.',
            ], 403);
        }

        $this->authorize('view', $routine);

        $payload = $request->validate([
            'phase' => ['required', 'in:start,exercise,complete'],
            'started_at' => ['nullable', 'date'],
            'timer_seconds' => ['required', 'integer', 'min:0'],
            'current_ex_index' => ['required', 'integer', 'min:0'],
            'current_set' => ['required', 'integer', 'min:1'],
            'current_reps' => ['nullable', 'integer', 'min:0'],
            'current_weight' => ['nullable', 'numeric', 'min:0'],
            'rest_seconds' => ['required', 'integer', 'min:0'],
            'rest_active' => ['required', 'boolean'],
            'total_sets_completed' => ['required', 'integer', 'min:0'],
            'set_logs' => ['required', 'array'],
            'set_logs.*.exercise_id' => ['required', 'exists:exercises,id'],
            'set_logs.*.set_number' => ['required', 'integer', 'min:1'],
            'set_logs.*.reps_completed' => ['required', 'integer', 'min:0'],
            'set_logs.*.weight_kg' => ['nullable', 'numeric', 'min:0'],
            'set_logs.*.skipped' => ['required', 'boolean'],
        ]);

        $activeMission = $user->activeMission()->first();
        if ($activeMission && $activeMission->routine_id !== $routine->id) {
            $activeMission->load('routine');

            return response()->json([
                'message' => 'Another mission is already active for this user.',
                'redirect_url' => route('routines.start', $activeMission->routine),
            ], 409);
        }

        $activeMission ??= new ActiveMission([
            'user_id' => $user->id,
        ]);

        $activeMission->fill([
            'routine_id' => $routine->id,
            'started_at' => $payload['started_at']
                ? Carbon::parse($payload['started_at'])
                : ($activeMission->started_at ?? now()),
            'phase' => $payload['phase'],
            'timer_seconds' => $payload['timer_seconds'],
            'current_ex_index' => $payload['current_ex_index'],
            'current_set' => $payload['current_set'],
            'current_reps' => $payload['current_reps'] ?? null,
            'current_weight' => $payload['current_weight'] ?? null,
            'rest_seconds' => $payload['rest_seconds'],
            'rest_active' => $payload['rest_active'],
            'total_sets_completed' => $payload['total_sets_completed'],
            'set_logs' => $payload['set_logs'],
            'last_synced_at' => now(),
        ]);
        $activeMission->save();

        return response()->json([
            'mission' => $this->transformMission($activeMission),
        ]);
    }

    public function abandon(Request $request, Routine $routine): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        if (!$user->canTrain()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Admin accounts cannot manage missions.'], 403)
                : redirect()->route('admin.dashboard');
        }

        $this->authorize('view', $routine);

        ActiveMission::where('user_id', $user->id)
            ->where('routine_id', $routine->id)
            ->delete();

        if ($request->expectsJson()) {
            return response()->json(['status' => 'abandoned']);
        }

        return redirect()->route('missions.index')
            ->with('success', 'Mission exited. Your saved progress has been cleared.');
    }

    public function store(StoreSessionRequest $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->canTrain()) {
            abort(403, 'Admin accounts cannot complete workout missions.');
        }

        $routine = Routine::findOrFail($request->routine_id);
        $this->authorize('view', $routine);

        DB::transaction(function () use ($request, $user, $routine) {
            $photoPath = Storage::disk('public')->putFile(
                "sessions/{$user->id}",
                $request->file('photo')
            );

            $startedAt = Carbon::parse($request->started_at);
            $completedAt = now();
            $duration = $completedAt->diffInSeconds($startedAt);

            $setLogs = collect($request->set_logs ?? []);
            $totalSets = $setLogs->where('skipped', false)->count();

            $xpEarned = WorkoutSession::calculateXp(
                $totalSets,
                $duration,
                $routine->time_limit_minutes,
                $user->fitness_level
            );

            $calories = WorkoutSession::estimateCalories(
                $totalSets,
                $duration,
                (float) ($user->weight_kg ?? 70)
            );

            $session = WorkoutSession::create([
                'user_id' => $user->id,
                'routine_id' => $routine->id,
                'started_at' => $startedAt,
                'completed_at' => $completedAt,
                'duration_seconds' => $duration,
                'photo_path' => $photoPath,
                'xp_earned' => $xpEarned,
                'notes' => $request->notes,
                'total_sets_completed' => $totalSets,
                'calories_burned' => $calories,
            ]);

            foreach ($setLogs as $log) {
                SessionSetLog::create([
                    'workout_session_id' => $session->id,
                    'exercise_id' => $log['exercise_id'],
                    'set_number' => $log['set_number'],
                    'reps_completed' => $log['reps_completed'] ?? 0,
                    'weight_kg' => $log['weight_kg'] ?? null,
                    'skipped' => $log['skipped'] ?? false,
                    'completed_at' => now(),
                ]);
            }

            ActiveMission::where('user_id', $user->id)
                ->where('routine_id', $routine->id)
                ->delete();
        });

        return redirect()->route('dashboard')
            ->with('success', 'Mission complete! XP has been awarded.');
    }

    private function resolveTodayRoutine(User $user): ?Routine
    {
        if (!$user->class_path_id || !$user->classPath) {
            return null;
        }

        $totalDays = $user->classPath->total_days;
        $sessionCount = WorkoutSession::where('user_id', $user->id)->count();
        $dayNumber = ($sessionCount % $totalDays) + 1;

        return Routine::where('class_path_id', $user->class_path_id)
            ->where('day_number', $dayNumber)
            ->first();
    }

    private function transformMission(ActiveMission $activeMission): array
    {
        return [
            'routine_id' => $activeMission->routine_id,
            'phase' => $activeMission->phase,
            'started_at' => $activeMission->started_at?->toISOString(),
            'timer_seconds' => $activeMission->timer_seconds,
            'current_ex_index' => $activeMission->current_ex_index,
            'current_set' => $activeMission->current_set,
            'current_reps' => $activeMission->current_reps,
            'current_weight' => $activeMission->current_weight,
            'rest_seconds' => $activeMission->rest_seconds,
            'rest_active' => $activeMission->rest_active,
            'total_sets_completed' => $activeMission->total_sets_completed,
            'set_logs' => $activeMission->set_logs ?? [],
            'last_synced_at' => $activeMission->last_synced_at?->toISOString(),
        ];
    }
}
