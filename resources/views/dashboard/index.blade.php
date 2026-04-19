@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6 shadow-glow">
        <div class="flex flex-col lg:flex-row lg:items-center gap-6">
            <div class="flex-1">
                <p class="text-brand-silver text-sm uppercase tracking-widest mb-1">Welcome back,</p>
                <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                <div class="flex items-center gap-3 mt-3">
                    <span class="text-3xl font-bold px-4 py-1 rounded-lg {{ $user->rankBadgeClasses() }}">
                        RANK {{ $user->rank }}
                    </span>
                    @if($user->nextRank())
                        <span class="text-brand-silver text-sm">Next: <span class="text-brand-purple-light font-semibold">{{ $user->nextRank() }}</span></span>
                    @else
                        <span class="text-brand-gold text-sm font-semibold">Maximum Rank Achieved</span>
                    @endif
                </div>
            </div>
            <div class="lg:w-80">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-brand-gold font-semibold">{{ number_format($user->xp) }} XP</span>
                    @if($user->nextRank())
                        <span class="text-brand-silver">{{ number_format($user->xpToNextRank()) }} to {{ $user->nextRank() }}</span>
                    @endif
                </div>
                <div class="h-3 bg-brand-border rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-brand-purple to-violet-400 rounded-full shadow-glow animate-pulse-glow transition-all duration-1000"
                         style="width: {{ $user->xpProgressPercent() }}%"></div>
                </div>
                <div class="flex justify-between text-xs text-brand-silver mt-1">
                    <span>{{ $user->xpProgressPercent() }}% to next rank</span>
                    <span>{{ $streak }} week streak</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-brand-surface border border-brand-border rounded-2xl p-6">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="text-lg font-bold uppercase tracking-wide text-brand-purple-light">Mission Control</h2>
                <a href="{{ route('missions.index') }}" class="text-xs text-brand-silver hover:text-brand-purple-light transition-colors uppercase tracking-wide">
                    Mission Board
                </a>
            </div>

            @if($activeMission)
                <div class="bg-brand-bg border border-brand-gold/30 rounded-xl p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-brand-gold mb-1">Active Mission</p>
                            <h3 class="text-xl font-bold">{{ $activeMission->routine->name }}</h3>
                            <div class="flex items-center gap-4 mt-2 text-sm text-brand-silver flex-wrap">
                                <span>{{ floor($activeMission->timer_seconds / 60) }}:{{ str_pad($activeMission->timer_seconds % 60, 2, '0', STR_PAD_LEFT) }} saved</span>
                                <span>{{ $activeMission->total_sets_completed }} completed sets</span>
                                @if($activeMission->last_synced_at)
                                    <span>Saved {{ $activeMission->last_synced_at->diffForHumans() }}</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('routines.start', $activeMission->routine) }}"
                           class="shrink-0 bg-brand-gold hover:bg-amber-400 text-black font-bold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                            Resume
                        </a>
                    </div>
                </div>
            @elseif($completedToday)
                <div class="text-center py-10">
                    <div class="text-5xl mb-3">Done</div>
                    <p class="text-brand-success font-bold text-lg">Mission Complete!</p>
                    <p class="text-brand-silver text-sm mt-1">You've already conquered today's challenge. Rest and recover.</p>
                    <a href="{{ route('missions.index') }}"
                       class="inline-flex items-center justify-center mt-5 border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-5 py-2.5 text-sm transition-all">
                        Browse Missions
                    </a>
                </div>
            @elseif($todayRoutine)
                <div class="bg-brand-bg border border-brand-border rounded-xl p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-brand-silver mb-1">{{ $user->classPath->name ?? 'Your Routine' }}</p>
                            <h3 class="text-xl font-bold">{{ $todayRoutine->name }}</h3>
                            <div class="flex items-center gap-4 mt-2 text-sm text-brand-silver flex-wrap">
                                <span>{{ $todayRoutine->time_limit_minutes }} min limit</span>
                                <span>{{ $todayRoutine->totalExercises() }} exercises</span>
                            </div>
                        </div>
                        <a href="{{ route('routines.start', $todayRoutine) }}"
                           class="shrink-0 bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-6 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                            Start
                        </a>
                    </div>
                </div>
            @elseif($user->isCultivator())
                <div class="text-center py-8">
                    <div class="text-4xl mb-3">Build</div>
                    <p class="font-semibold mb-2">Your Mission Board Is Ready</p>
                    <p class="text-brand-silver text-sm mb-4">Choose a saved routine, resume an active mission, or jump into a quick session.</p>
                    <div class="flex justify-center gap-3">
                        <a href="{{ route('missions.index') }}" class="bg-brand-purple hover:bg-violet-700 text-white rounded-lg px-5 py-2.5 text-sm font-semibold shadow-glow transition-all">Open Missions</a>
                        <a href="{{ route('cultivator.quick') }}" class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-5 py-2.5 text-sm transition-all">Quick Session</a>
                    </div>
                </div>
            @else
                <div class="text-center py-8 text-brand-silver">
                    <p>No routine available. Complete onboarding to get started.</p>
                </div>
            @endif
        </div>

        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <h2 class="text-lg font-bold uppercase tracking-wide mb-4 text-brand-gold">Leaderboard</h2>
            <div class="space-y-3">
                @foreach($leaderboard as $i => $player)
                <div class="flex items-center gap-3 {{ $player->id === $user->id ? 'bg-brand-purple-dim rounded-lg px-2 py-1' : '' }}">
                    <span class="text-brand-silver text-sm w-5 text-center font-bold
                                 {{ $i === 0 ? 'text-brand-gold' : ($i === 1 ? 'text-zinc-300' : ($i === 2 ? 'text-orange-400' : '')) }}">
                        {{ $i + 1 }}
                    </span>
                    <div class="w-8 h-8 rounded-full bg-brand-border flex items-center justify-center text-xs font-bold text-brand-silver shrink-0">
                        {{ strtoupper(substr($player->name, 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate">{{ $player->name }}</p>
                        <p class="text-xs text-brand-silver">{{ number_format($player->xp) }} XP</p>
                    </div>
                    <span class="text-xs px-1.5 py-0.5 rounded font-bold {{ $player->rankBadgeClasses() }}">{{ $player->rank }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-bold uppercase tracking-wide text-brand-purple-light">Recent Sessions</h2>
            <a href="{{ route('reports.index') }}" class="text-xs text-brand-silver hover:text-brand-purple-light transition-colors">View all reports</a>
        </div>
        @if($recentSessions->isEmpty())
            <p class="text-brand-silver text-sm text-center py-6">No sessions yet. Start your first mission!</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs uppercase tracking-widest text-brand-silver border-b border-brand-border">
                        <th class="pb-3 text-left">Routine</th>
                        <th class="pb-3 text-left">Date</th>
                        <th class="pb-3 text-center">Duration</th>
                        <th class="pb-3 text-center">Sets</th>
                        <th class="pb-3 text-center">Calories</th>
                        <th class="pb-3 text-right">XP</th>
                        <th class="pb-3 text-center">Photo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($recentSessions as $session)
                    <tr class="hover:bg-brand-surface-2 transition-colors">
                        <td class="py-3 font-semibold">{{ $session->routine->name }}</td>
                        <td class="py-3 text-brand-silver">{{ $session->created_at->format('M d, Y') }}</td>
                        <td class="py-3 text-center text-brand-silver">{{ $session->durationFormatted() }}</td>
                        <td class="py-3 text-center text-brand-silver">{{ $session->total_sets_completed }}</td>
                        <td class="py-3 text-center text-brand-silver">{{ $session->calories_burned }} kcal</td>
                        <td class="py-3 text-right font-bold text-brand-gold">+{{ $session->xp_earned }}</td>
                        <td class="py-3 text-center">
                            <img src="{{ Storage::url($session->photo_path) }}" class="w-10 h-10 rounded-lg object-cover border border-brand-border mx-auto" alt="session photo">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>
@endsection
