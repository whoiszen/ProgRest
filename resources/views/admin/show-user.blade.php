@extends('layouts.app')
@section('title', 'User Detail')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-silver">Admin</p>
            <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
            <p class="text-brand-silver text-sm mt-2">Profile details, recent sessions, and report status.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('admin.reports.generate', $user) }}">
                @csrf
                <button type="submit"
                        class="bg-brand-gold hover:bg-amber-400 text-black font-semibold rounded-lg px-5 py-2.5 shadow-glow transition-all uppercase tracking-wide text-sm"
                        @if($reportExists) disabled @endif>
                    {{ $reportExists ? 'Report Exists' : 'Generate Week Report' }}
                </button>
            </form>
            <a href="{{ route('admin.users') }}"
               class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-5 py-2.5 text-sm transition-all">
                Back to Users
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">User Info</p>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-brand-silver">Email</p>
                    <p class="font-semibold">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-brand-silver">Class Path</p>
                    <p class="font-semibold">{{ $user->classPath->name ?? 'Cultivator' }}</p>
                </div>
                <div>
                    <p class="text-sm text-brand-silver">Rank</p>
                    <p class="font-semibold uppercase"><span class="text-xs px-2 py-1 rounded {{ $user->rankBadgeClasses() }}">{{ $user->rank }}</span></p>
                </div>
                <div>
                    <p class="text-sm text-brand-silver">Joined</p>
                    <p class="font-semibold">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-brand-silver">Last session</p>
                    <p class="font-semibold">{{ $lastSession ? $lastSession->created_at->diffForHumans() : 'No sessions yet' }}</p>
                </div>
            </div>
        </div>

        <div class="xl:col-span-3 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
                <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">Weekly XP</p>
                <p class="text-3xl font-bold text-brand-gold">+{{ number_format($stats['total_xp']) }}</p>
                <p class="text-brand-silver text-sm mt-2">From {{ $stats['total_sessions'] }} sessions this week.</p>
            </div>
            <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
                <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">Session Count</p>
                <p class="text-3xl font-bold text-white">{{ $stats['total_sessions'] }}</p>
                <p class="text-brand-silver text-sm mt-2">Sessions completed between {{ now()->startOfWeek()->format('M d') }} and {{ now()->endOfWeek()->format('M d') }}.</p>
            </div>
            <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
                <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">Estimated Calories</p>
                <p class="text-3xl font-bold text-orange-400">{{ number_format($stats['total_calories']) }}</p>
                <p class="text-brand-silver text-sm mt-2">This week's logged training load.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold uppercase tracking-wide text-brand-purple-light">Recent Sessions</h2>
                <span class="text-xs text-brand-silver">Showing latest 10</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs uppercase tracking-widest text-brand-silver border-b border-brand-border">
                            <th class="py-3 text-left">Routine</th>
                            <th class="py-3 text-center">Date</th>
                            <th class="py-3 text-center">Sets</th>
                            <th class="py-3 text-center">XP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($sessions as $session)
                            <tr class="hover:bg-brand-surface-2 transition-colors">
                                <td class="py-3 font-semibold">{{ $session->routine->name }}</td>
                                <td class="py-3 text-center text-brand-silver">{{ $session->created_at->format('M d') }}</td>
                                <td class="py-3 text-center text-brand-silver">{{ $session->total_sets_completed }}</td>
                                <td class="py-3 text-center font-bold text-brand-gold">+{{ $session->xp_earned }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-brand-silver">No sessions found for this user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $sessions->links() }}</div>
        </div>

        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <h2 class="text-lg font-bold uppercase tracking-wide text-brand-purple-light mb-4">Weekly Reports</h2>
            @if($user->weeklyReports->isEmpty())
                <p class="text-brand-silver text-sm">No weekly reports have been generated yet for this user.</p>
            @else
                <div class="space-y-3">
                    @foreach($user->weeklyReports->take(5) as $report)
                        <div class="bg-brand-bg border border-brand-border rounded-xl p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold">Week of {{ $report->week_start->format('M d') }}</p>
                                    <p class="text-xs text-brand-silver">{{ $report->total_sessions }} sessions · +{{ number_format($report->total_xp_earned) }} XP</p>
                                </div>
                                @if($report->has_pdf)
                                    <span class="text-xs bg-green-900/50 text-green-400 border border-green-700/50 px-2 py-0.5 rounded">PDF ready</span>
                                @else
                                    <span class="text-xs bg-brand-bg text-brand-silver border border-brand-border px-2 py-0.5 rounded">Pending</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
