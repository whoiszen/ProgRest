@extends('layouts.app')
@section('title', $routine->name)

@section('content')
@php
    $sessionExercises = $routine->routineExercises
        ->filter(fn ($routineExercise) => $routineExercise->exercise)
        ->map(function ($routineExercise) {
            $exercise = $routineExercise->exercise;

            return [
                'id' => $exercise->id,
                'name' => $exercise->name,
                'target_muscle' => $exercise->target_muscle,
                'body_part' => $exercise->body_part,
                'equipment' => $exercise->equipment,
                'gif_url' => $exercise->gif_url,
                'instructions' => $exercise->instructions ?? [],
                'pivot' => [
                    'sets' => $routineExercise->sets,
                    'reps' => $routineExercise->reps,
                    'rest_seconds' => $routineExercise->rest_seconds,
                ],
            ];
        })
        ->values();

    $timeLimitSeconds = $routine->time_limit_minutes * 60;
@endphp

<div
    x-data="sessionFlow({
        exercises: @js($sessionExercises),
        timeLimitSeconds: @js($timeLimitSeconds),
        activeMission: @js($activeMissionState),
        urls: @js($missionRoutes),
    })"
    x-init="init()"
    class="max-w-3xl mx-auto space-y-6"
>
    <div class="bg-brand-surface border border-brand-border rounded-2xl p-5">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-widest text-brand-silver mb-1">Mission Brief</p>
                <h1 class="text-2xl font-bold">{{ $routine->name }}</h1>
                <div class="flex gap-4 mt-2 text-sm text-brand-silver flex-wrap">
                    <span>{{ $routine->routineExercises->count() }} exercises</span>
                    <span>{{ $routine->time_limit_minutes }} min limit</span>
                    <span :class="saveIndicatorClass" x-text="saveStatus"></span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('missions.index') }}"
                   class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-4 py-2.5 text-sm transition-all">
                    Back to Mission Board
                </a>
                <button type="button"
                        x-show="canExitMission"
                        @click="exitMission()"
                        class="border border-red-700/50 text-red-300 hover:text-white hover:bg-red-900/30 rounded-lg px-4 py-2.5 text-sm transition-all">
                    Exit Mission
                </button>
                <div class="text-center min-w-[100px]">
                    <p class="text-xs text-brand-silver uppercase tracking-widest mb-1">Time Remaining</p>
                    <div class="text-3xl font-bold font-mono" :class="timeUp ? 'text-brand-danger animate-pulse' : 'text-brand-gold'" x-text="timerDisplay"></div>
                </div>
            </div>
        </div>

        <template x-if="hasResumedMission">
            <div class="mt-4 rounded-xl border border-brand-gold/30 bg-brand-gold/10 px-4 py-3 text-sm text-brand-gold">
                Mission restored from your last checkpoint. The timer and set progress have been resumed from the saved state.
            </div>
        </template>

        <template x-if="saveError">
            <div class="mt-4 rounded-xl border border-brand-danger/40 bg-red-900/20 px-4 py-3 text-sm text-brand-danger" x-text="saveError"></div>
        </template>

        <div class="mt-4">
            <div class="flex justify-between text-xs text-brand-silver mb-1">
                <span x-text="exercises.length ? `Exercise ${Math.min(currentExIndex + 1, exercises.length)} of ${exercises.length}` : 'No exercises loaded'"></span>
                <span x-text="`${progressPercent}% complete`"></span>
            </div>
            <div class="h-2 bg-brand-border rounded-full overflow-hidden">
                <div class="h-full bg-brand-purple rounded-full transition-all duration-500 shadow-glow-sm"
                     :style="`width: ${progressPercent}%`"></div>
            </div>
        </div>
    </div>

    <div x-show="phase === 'complete'" class="bg-brand-surface border border-brand-success/50 rounded-2xl p-8 shadow-glow text-center">
        <div class="text-6xl mb-4">Done</div>
        <h2 class="text-2xl font-bold text-brand-success uppercase tracking-wide mb-2">Mission Complete!</h2>
        <p class="text-brand-silver mb-2">Total sets: <span class="text-white font-bold" x-text="totalSetsCompleted"></span></p>
        <p class="text-brand-silver mb-2">Estimated XP: <span class="text-brand-gold font-bold text-lg" x-text="'~' + estimatedXp"></span></p>
        <p class="text-xs text-brand-silver mb-6">Your completion state stays saved until you submit the mission or choose to exit.</p>

        <form method="POST" action="{{ route('sessions.store') }}" enctype="multipart/form-data" id="session-form">
            @csrf
            <input type="hidden" name="routine_id" value="{{ $routine->id }}">
            <input type="hidden" name="started_at" :value="startedAt">
            <template x-for="(log, i) in setLogs" :key="i">
                <div>
                    <input type="hidden" :name="`set_logs[${i}][exercise_id]`" :value="log.exercise_id">
                    <input type="hidden" :name="`set_logs[${i}][set_number]`" :value="log.set_number">
                    <input type="hidden" :name="`set_logs[${i}][reps_completed]`" :value="log.reps_completed">
                    <input type="hidden" :name="`set_logs[${i}][weight_kg]`" :value="log.weight_kg || 0">
                    <input type="hidden" :name="`set_logs[${i}][skipped]`" :value="log.skipped ? 1 : 0">
                </div>
            </template>

            <div class="text-left mb-5" x-data="{ hasPhoto: false }">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-2">
                    Workout Photo <span class="text-brand-danger">*required</span>
                </label>
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                       required
                       @change="hasPhoto = $event.target.files.length > 0"
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 text-sm file:mr-3 file:bg-brand-purple file:border-0 file:text-white file:rounded file:px-3 file:py-1 file:text-xs file:cursor-pointer">
                <p class="text-xs text-brand-silver mt-1">JPG, PNG or WEBP - Max 5MB</p>
            </div>

            <div class="text-left mb-6">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-2">Notes (optional)</label>
                <textarea name="notes" rows="3" placeholder="How did the session feel?"
                          class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 text-sm resize-none focus:ring-2 focus:ring-brand-purple focus:outline-none"></textarea>
            </div>

            <button type="submit"
                    class="w-full bg-brand-purple hover:bg-violet-700 text-white font-bold rounded-xl px-8 py-4 shadow-glow transition-all uppercase tracking-widest text-base">
                Submit Mission and Claim XP
            </button>
        </form>
    </div>

    <div x-show="phase === 'exercise'" class="space-y-5">
        <template x-if="currentExercise">
            <div>
                <div class="bg-brand-surface border border-brand-border rounded-2xl overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                        <div class="bg-brand-bg flex items-center justify-center p-4 min-h-48">
                            <template x-if="currentExercise.gif_url">
                                <img :src="currentExercise.gif_url" :alt="currentExercise.name"
                                     class="max-h-56 rounded-lg object-contain">
                            </template>
                            <template x-if="!currentExercise.gif_url">
                                <div class="text-6xl">Lift</div>
                            </template>
                        </div>

                        <div class="p-6 flex flex-col justify-center">
                            <p class="text-xs uppercase tracking-widest text-brand-silver mb-1" x-text="currentExercise.target_muscle"></p>
                            <h2 class="text-xl font-bold mb-3" x-text="currentExercise.name"></h2>
                            <div class="flex gap-3 text-sm text-brand-silver flex-wrap">
                                <span class="bg-brand-bg border border-brand-border rounded px-2 py-1" x-text="`${pivot.sets} sets`"></span>
                                <span class="bg-brand-bg border border-brand-border rounded px-2 py-1" x-text="`${pivot.reps} reps`"></span>
                                <span class="bg-brand-bg border border-brand-border rounded px-2 py-1" x-text="`${pivot.rest_seconds}s rest`"></span>
                                <span class="bg-brand-bg border border-brand-border rounded px-2 py-1 capitalize" x-text="currentExercise.equipment"></span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-brand-border p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold uppercase tracking-wide text-sm text-brand-purple-light">
                                Set <span x-text="currentSet"></span> of <span x-text="pivot.sets"></span>
                            </h3>
                            <div x-show="restActive" class="flex items-center gap-2">
                                <span class="text-xs text-brand-silver uppercase tracking-wide">Rest:</span>
                                <span class="text-brand-gold font-bold font-mono text-lg" x-text="restDisplay"></span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-5">
                            <div>
                                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Reps completed</label>
                                <input type="number" x-model="currentReps" :placeholder="pivot.reps" min="0"
                                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Weight (kg) - 0 if bodyweight</label>
                                <input type="number" x-model="currentWeight" placeholder="0" min="0" step="0.5"
                                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button @click="completeSet()"
                                    :disabled="restActive || startingMission || exitingMission"
                                    class="flex-1 bg-brand-purple hover:bg-violet-700 disabled:opacity-40 disabled:cursor-not-allowed text-white font-semibold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                                Complete Set
                            </button>
                            @if($routine->user_id)
                            <button @click="skipExercise()"
                                    :disabled="startingMission || exitingMission"
                                    class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 disabled:opacity-40 disabled:cursor-not-allowed rounded-lg px-4 py-3 text-sm transition-all">
                                Skip
                            </button>
                            @endif
                        </div>
                    </div>
                </div>

                <template x-if="currentExercise.instructions && currentExercise.instructions.length">
                    <div class="bg-brand-surface border border-brand-border rounded-2xl p-5">
                        <h3 class="text-sm font-bold uppercase tracking-widest text-brand-silver mb-3">How to perform</h3>
                        <ol class="space-y-2">
                            <template x-for="(step, idx) in currentExercise.instructions" :key="idx">
                                <li class="flex gap-3 text-sm">
                                    <span class="text-brand-purple-light font-bold shrink-0" x-text="idx + 1 + '.'"></span>
                                    <span class="text-brand-silver" x-text="step"></span>
                                </li>
                            </template>
                        </ol>
                    </div>
                </template>
            </div>
        </template>
    </div>

    <div x-show="phase === 'start'" class="bg-brand-surface border border-brand-border rounded-2xl p-10 text-center">
        <div class="text-6xl mb-4">Start</div>
        <h2 class="text-2xl font-bold mb-2">Ready to begin?</h2>
        <p class="text-brand-silver mb-6">{{ $routine->routineExercises->count() }} exercises - {{ $routine->time_limit_minutes }} minute limit</p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('missions.index') }}"
               class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-xl px-6 py-4 text-sm transition-all uppercase tracking-widest">
                Back to Missions
            </a>
            <button @click="startSession()"
                    :disabled="startingMission"
                    class="bg-brand-purple hover:bg-violet-700 disabled:opacity-40 disabled:cursor-not-allowed text-white font-bold rounded-xl px-10 py-4 shadow-glow transition-all uppercase tracking-widest text-lg">
                Begin Mission
            </button>
        </div>
    </div>
</div>
@endsection
