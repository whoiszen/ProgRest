@extends('layouts.app')
@section('title', 'Missions')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-silver">Mission Board</p>
            <h1 class="text-3xl font-bold">Choose Your Next Workout</h1>
            <p class="text-brand-silver text-sm mt-2">
                {{ $user->isCultivator() ? 'Resume an active mission or launch one of your saved routines.' : 'Your class path mission hub with automatic resume support.' }}
            </p>
        </div>
        @if($user->isCultivator())
            <div class="flex gap-3">
                <a href="{{ route('cultivator.index') }}"
                   class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-4 py-2.5 text-sm transition-all">
                    Manage Routines
                </a>
                <a href="{{ route('cultivator.quick') }}"
                   class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-5 py-2.5 shadow-glow transition-all text-sm uppercase tracking-wide">
                    Quick Session
                </a>
            </div>
        @endif
    </div>

    @if($activeMission)
        <div class="bg-brand-surface border border-brand-gold/40 rounded-2xl p-6 shadow-glow">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-widest text-brand-gold mb-1">Active Mission</p>
                    <h2 class="text-2xl font-bold">{{ $activeMission->routine->name }}</h2>
                    <div class="flex flex-wrap gap-4 mt-2 text-sm text-brand-silver">
                        <span>Saved timer: {{ floor($activeMission->timer_seconds / 60) }}:{{ str_pad($activeMission->timer_seconds % 60, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>Completed sets: {{ $activeMission->total_sets_completed }}</span>
                        @if($activeMission->last_synced_at)
                            <span>Last synced {{ $activeMission->last_synced_at->diffForHumans() }}</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('routines.start', $activeMission->routine) }}"
                   class="shrink-0 bg-brand-gold hover:bg-amber-400 text-black font-bold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                    Resume Mission
                </a>
            </div>
        </div>
    @endif

    @if($todayRoutine)
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-widest text-brand-silver mb-1">
                        {{ $user->classPath->name ?? 'Class Path Mission' }}
                    </p>
                    <h2 class="text-2xl font-bold">{{ $todayRoutine->name }}</h2>
                    <div class="flex flex-wrap gap-4 mt-2 text-sm text-brand-silver">
                        <span>{{ $todayRoutine->totalExercises() }} exercises</span>
                        <span>{{ $todayRoutine->time_limit_minutes }} minute limit</span>
                    </div>
                </div>
                <a href="{{ route('routines.start', $todayRoutine) }}"
                   class="shrink-0 bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                    {{ $activeMission && $activeMission->routine_id === $todayRoutine->id ? 'Resume Mission' : 'Open Mission' }}
                </a>
            </div>
        </div>
    @endif

    @if($user->isCultivator())
        @if($routines->isEmpty())
            <div class="bg-brand-surface border border-brand-border rounded-2xl p-12 text-center">
                <div class="text-5xl mb-4">Build</div>
                <h2 class="text-xl font-bold mb-2">No Routines Ready Yet</h2>
                <p class="text-brand-silver mb-6">Build a routine first, then come back here to launch missions.</p>
                <a href="{{ route('cultivator.index') }}"
                   class="inline-flex items-center justify-center bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                    Build Routine
                </a>
            </div>
        @else
            <div class="space-y-4">
                <div>
                    <p class="text-xs uppercase tracking-widest text-brand-silver mb-1">Saved Missions</p>
                    <h2 class="text-2xl font-bold">Launch From Your Routine Library</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($routines as $routine)
                        @php
                            $isActiveRoutine = $activeMission && $activeMission->routine_id === $routine->id;
                            $blockedByOtherMission = $activeMission && !$isActiveRoutine;
                        @endphp
                        <div class="bg-brand-surface border border-brand-border rounded-2xl p-5 hover:shadow-glow-sm hover:border-brand-purple/40 transition-all">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="font-bold text-lg">{{ $routine->name }}</h3>
                                    <p class="text-xs text-brand-silver mt-1">
                                        {{ $routine->routineExercises->count() }} exercises - {{ $routine->time_limit_minutes }} min limit
                                    </p>
                                </div>
                                @if($isActiveRoutine)
                                    <span class="text-xs bg-brand-gold/20 text-brand-gold border border-brand-gold/30 px-2 py-0.5 rounded">Active</span>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-1 mb-5">
                                @foreach($routine->routineExercises->take(4) as $routineExercise)
                                    <span class="text-xs bg-brand-bg border border-brand-border rounded px-2 py-0.5 text-brand-silver truncate max-w-[110px]">
                                        {{ $routineExercise->exercise->name }}
                                    </span>
                                @endforeach
                            </div>

                            <a href="{{ $blockedByOtherMission ? route('routines.start', $activeMission->routine) : route('routines.start', $routine) }}"
                               class="block w-full text-center {{ $blockedByOtherMission ? 'border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50' : 'bg-brand-purple hover:bg-violet-700 text-white shadow-glow-sm' }} font-semibold rounded-lg py-2.5 transition-all text-sm uppercase tracking-wide">
                                {{ $isActiveRoutine ? 'Resume Mission' : ($blockedByOtherMission ? 'View Active Mission' : 'Start Mission') }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
