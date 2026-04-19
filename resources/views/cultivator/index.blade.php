@extends('layouts.app')
@section('title', 'Cultivator')

@section('content')
<div x-data="cultivator()" class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold uppercase tracking-wide text-brand-gold">Cultivator</h1>
            <p class="text-brand-silver text-sm mt-1">Forge your own training path</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('missions.index') }}"
               class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-4 py-2 text-sm transition-all">
                Mission Board
            </a>
            <a href="{{ route('cultivator.quick') }}"
               class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-4 py-2 text-sm transition-all">
                Quick Session
            </a>
            <button @click="showBuilder = true"
                    class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-5 py-2 shadow-glow transition-all text-sm uppercase tracking-wide">
                + New Routine
            </button>
        </div>
    </div>

    @if($activeMission)
        <div class="bg-brand-surface border border-brand-gold/40 rounded-2xl p-5 shadow-glow">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-widest text-brand-gold mb-1">Active Mission</p>
                    <h2 class="text-xl font-bold">{{ $activeMission->routine->name }}</h2>
                    <div class="flex flex-wrap gap-4 mt-2 text-sm text-brand-silver">
                        <span>Saved timer: {{ floor($activeMission->timer_seconds / 60) }}:{{ str_pad($activeMission->timer_seconds % 60, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>Completed sets: {{ $activeMission->total_sets_completed }}</span>
                    </div>
                </div>
                <a href="{{ route('routines.start', $activeMission->routine) }}"
                   class="shrink-0 bg-brand-gold hover:bg-amber-400 text-black font-bold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                    Resume Mission
                </a>
            </div>
        </div>
    @endif

    @if($routines->isEmpty())
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-12 text-center">
            <div class="text-5xl mb-4">Build</div>
            <h2 class="text-xl font-bold mb-2">No Routines Yet</h2>
            <p class="text-brand-silver mb-6">Build your first custom routine or jump into a quick session.</p>
            <button @click="showBuilder = true"
                    class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                Create First Routine
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($routines as $routine)
                @php
                    $isActiveRoutine = $activeMission && $activeMission->routine_id === $routine->id;
                    $blockedByOtherMission = $activeMission && !$isActiveRoutine;
                @endphp
                <div class="bg-brand-surface border border-brand-border rounded-2xl p-5 hover:shadow-glow-sm hover:border-brand-purple/40 transition-all">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <h3 class="font-bold text-base">{{ $routine->name }}</h3>
                            <p class="text-xs text-brand-silver mt-1">
                                {{ $routine->routineExercises->count() }} exercises - {{ $routine->time_limit_minutes }}min limit
                            </p>
                        </div>
                        <form method="POST" action="{{ route('cultivator.destroy', $routine) }}" onsubmit="return confirm('Delete this routine?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-brand-silver hover:text-brand-danger text-xs transition-colors">Delete</button>
                        </form>
                    </div>
                    <div class="flex flex-wrap gap-1 mb-4">
                        @foreach($routine->routineExercises->take(4) as $re)
                            <span class="text-xs bg-brand-bg border border-brand-border rounded px-2 py-0.5 text-brand-silver truncate max-w-[100px]">
                                {{ $re->exercise->name }}
                            </span>
                        @endforeach
                        @if($routine->routineExercises->count() > 4)
                            <span class="text-xs text-brand-silver">+{{ $routine->routineExercises->count() - 4 }} more</span>
                        @endif
                    </div>
                    <a href="{{ $blockedByOtherMission ? route('routines.start', $activeMission->routine) : route('routines.start', $routine) }}"
                       class="block w-full text-center {{ $blockedByOtherMission ? 'border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50' : 'bg-brand-purple hover:bg-violet-700 text-white shadow-glow-sm' }} font-semibold rounded-lg py-2.5 transition-all text-sm uppercase tracking-wide">
                        {{ $isActiveRoutine ? 'Resume Mission' : ($blockedByOtherMission ? 'View Active Mission' : 'Start Mission') }}
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <div x-show="showBuilder" x-transition class="fixed inset-0 z-50 flex items-start justify-center bg-black/70 backdrop-blur-sm py-10 px-4 overflow-y-auto">
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6 w-full max-w-2xl shadow-glow">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold uppercase tracking-wide text-brand-purple-light">Build Routine</h2>
                <button @click="showBuilder = false; resetBuilder()" class="text-brand-silver hover:text-white">Close</button>
            </div>

            <form method="POST" action="{{ route('cultivator.store') }}" id="routine-form">
            @csrf
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Routine Name</label>
                        <input type="text" name="name" required placeholder="e.g., Day 1 - Push"
                               class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Time Limit (min)</label>
                        <input type="number" name="time_limit_minutes" value="60" min="10" max="300"
                               class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Search Exercises</label>
                    <input type="text" x-model="searchQuery" @input.debounce.400ms="searchExercises()"
                           placeholder="e.g., bench press, squat, biceps..."
                           class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                </div>

                <div x-show="searchResults.length > 0" class="bg-brand-bg border border-brand-border rounded-xl max-h-52 overflow-y-auto divide-y divide-brand-border">
                    <template x-for="ex in searchResults" :key="ex.id">
                        <div class="flex items-center justify-between px-4 py-2.5 hover:bg-brand-surface-2 cursor-pointer"
                             @click="addExercise(ex)">
                            <div>
                                <p class="text-sm font-medium" x-text="ex.name"></p>
                                <p class="text-xs text-brand-silver" x-text="`${ex.body_part} - ${ex.target_muscle}`"></p>
                            </div>
                            <span class="text-brand-purple-light text-lg">+</span>
                        </div>
                    </template>
                </div>

                <div x-show="selectedExercises.length > 0">
                    <p class="text-xs uppercase tracking-widest text-brand-silver mb-2">Exercises in this routine</p>
                    <div class="space-y-2">
                        <template x-for="(ex, idx) in selectedExercises" :key="idx">
                            <div class="bg-brand-bg border border-brand-border rounded-xl p-3">
                                <input type="hidden" :name="`exercises[${idx}][exercise_id]`" :value="ex.id">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold" x-text="ex.name"></span>
                                    <button type="button" @click="removeExercise(idx)" class="text-brand-silver hover:text-brand-danger text-xs">Remove</button>
                                </div>
                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="text-xs text-brand-silver">Sets</label>
                                        <input type="number" :name="`exercises[${idx}][sets]`" x-model="ex.sets" min="1" max="20"
                                               class="w-full bg-brand-surface border border-brand-border text-white rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-brand-purple">
                                    </div>
                                    <div>
                                        <label class="text-xs text-brand-silver">Reps</label>
                                        <input type="number" :name="`exercises[${idx}][reps]`" x-model="ex.reps" min="1" max="100"
                                               class="w-full bg-brand-surface border border-brand-border text-white rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-brand-purple">
                                    </div>
                                    <div>
                                        <label class="text-xs text-brand-silver">Rest (s)</label>
                                        <input type="number" :name="`exercises[${idx}][rest_seconds]`" x-model="ex.rest_seconds" min="0" max="600"
                                               class="w-full bg-brand-surface border border-brand-border text-white rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-brand-purple">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <button type="submit" :disabled="selectedExercises.length === 0"
                        class="w-full bg-brand-purple hover:bg-violet-700 disabled:opacity-40 disabled:cursor-not-allowed text-white font-semibold rounded-lg py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                    Save Routine
                </button>
            </div>
            </form>
        </div>
    </div>

</div>

<script>
function cultivator() {
    return {
        showBuilder: false,
        searchQuery: '',
        searchResults: [],
        selectedExercises: [],

        async searchExercises() {
            if (this.searchQuery.length < 2) { this.searchResults = []; return; }
            const res = await fetch(`{{ route('cultivator.exercises.search') }}?q=${encodeURIComponent(this.searchQuery)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            this.searchResults = await res.json();
        },

        addExercise(ex) {
            if (this.selectedExercises.find(e => e.id === ex.id)) return;
            this.selectedExercises.push({ ...ex, sets: 3, reps: 10, rest_seconds: 60 });
            this.searchResults = [];
            this.searchQuery   = '';
        },

        removeExercise(idx) {
            this.selectedExercises.splice(idx, 1);
        },

        resetBuilder() {
            this.searchQuery       = '';
            this.searchResults     = [];
            this.selectedExercises = [];
        },
    };
}
</script>
@endsection
