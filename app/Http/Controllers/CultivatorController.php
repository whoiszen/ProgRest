<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCultivatorRoutineRequest;
use App\Models\Exercise;
use App\Models\Routine;
use App\Models\RoutineExercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CultivatorController extends Controller
{
    public function index(): View
    {
        $user     = Auth::user();
        abort_unless($user->isCultivator(), 403);

        $routines = Routine::where('user_id', $user->id)
            ->where('is_quick_session', false)
            ->with('routineExercises.exercise')
            ->latest()
            ->get();
        $activeMission = $user->activeMission()->with('routine')->first();

        return view('cultivator.index', compact('routines', 'activeMission'));
    }

    public function store(StoreCultivatorRoutineRequest $request): RedirectResponse
    {
        $user    = Auth::user();
        $routine = Routine::create([
            'user_id'            => $user->id,
            'class_path_id'      => null,
            'name'               => $request->name,
            'day_number'         => $request->day_number ?? null,
            'time_limit_minutes' => $request->time_limit_minutes ?? 60,
            'is_quick_session'   => false,
        ]);

        foreach ($request->exercises as $index => $ex) {
            RoutineExercise::create([
                'routine_id'  => $routine->id,
                'exercise_id' => $ex['exercise_id'],
                'sets'        => $ex['sets'] ?? 3,
                'reps'        => $ex['reps'] ?? 10,
                'rest_seconds' => $ex['rest_seconds'] ?? 60,
                'order_index' => $index,
            ]);
        }

        return redirect()->route('cultivator.index')
            ->with('success', 'Routine created successfully.');
    }

    public function update(StoreCultivatorRoutineRequest $request, Routine $routine): RedirectResponse
    {
        $this->authorize('update', $routine);

        $routine->update([
            'name'               => $request->name,
            'time_limit_minutes' => $request->time_limit_minutes ?? 60,
        ]);

        // Replace exercises
        $routine->routineExercises()->delete();
        foreach ($request->exercises as $index => $ex) {
            RoutineExercise::create([
                'routine_id'   => $routine->id,
                'exercise_id'  => $ex['exercise_id'],
                'sets'         => $ex['sets'] ?? 3,
                'reps'         => $ex['reps'] ?? 10,
                'rest_seconds' => $ex['rest_seconds'] ?? 60,
                'order_index'  => $index,
            ]);
        }

        return redirect()->route('cultivator.index')
            ->with('success', 'Routine updated.');
    }

    public function destroy(Routine $routine): RedirectResponse
    {
        $this->authorize('delete', $routine);
        $routine->delete();
        return redirect()->route('cultivator.index')
            ->with('success', 'Routine deleted.');
    }

    public function quick(): View
    {
        abort_unless(Auth::user()->isCultivator(), 403);
        return view('cultivator.quick');
    }

    public function search(Request $request): JsonResponse
    {
        abort_unless(Auth::user()->isCultivator(), 403);

        $term      = $request->get('q', '');
        $bodyPart  = $request->get('body_part');

        $exercises = Exercise::search($term)
            ->when($bodyPart, fn($q) => $q->where('body_part', $bodyPart))
            ->limit(20)
            ->get(['id', 'name', 'body_part', 'target_muscle', 'equipment', 'gif_url']);

        return response()->json($exercises);
    }
}
