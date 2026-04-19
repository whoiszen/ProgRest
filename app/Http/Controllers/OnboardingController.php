<?php

namespace App\Http\Controllers;

use App\Http\Requests\OnboardingRequest;
use App\Models\ClassPath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (Auth::user()->onboarding_complete) {
            return redirect()->route('dashboard');
        }
        $classPaths = ClassPath::all();
        return view('onboarding.index', compact('classPaths'));
    }

    public function store(OnboardingRequest $request): RedirectResponse
    {
        $user = Auth::user();

        $user->update([
            'age'                => $request->age,
            'gender'             => $request->gender,
            'height_cm'          => $request->height_cm,
            'weight_kg'          => $request->weight_kg,
            'fitness_level'      => $request->fitness_level,
            'goal'               => $request->goal,
            'class_path_id'      => $request->class_path_id ?? null,
            'onboarding_complete' => true,
        ]);

        // BMI computed by UserObserver on saving

        if ($request->class_path_id === null) {
            return redirect()->route('cultivator.index')
                ->with('success', 'Welcome, Cultivator! Forge your own path.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Your path has been chosen. Begin your ascent!');
    }
}
