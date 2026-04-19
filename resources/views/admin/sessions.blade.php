@extends('layouts.app')
@section('title', 'Session Logs')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-silver">Admin</p>
            <h1 class="text-3xl font-bold">Session Logs</h1>
            <p class="text-brand-silver text-sm mt-2">Track completed workouts, review photos, and monitor activity in real time.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.dashboard') }}"
               class="border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg px-5 py-2.5 text-sm transition-all">
                Back to Dashboard
            </a>
        </div>
    </div>

    <div class="bg-brand-surface border border-brand-border rounded-2xl p-5">
        <div class="grid gap-4 lg:grid-cols-[1.5fr_auto] mb-6">
            <form method="GET" action="{{ route('admin.sessions') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs uppercase tracking-widest text-brand-silver mb-2">Year</label>
                    <select name="year" class="w-full bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-brand-purple">
                        <option value="">All years</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-widest text-brand-silver mb-2">Month</label>
                    <select name="month" class="w-full bg-brand-bg border border-brand-border rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-brand-purple">
                        <option value="">All months</option>
                        @foreach($months as $value => $label)
                            <option value="{{ $value }}" @selected(request('month') == $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex flex-wrap items-end gap-3">
                    <button type="submit" class="bg-brand-purple hover:bg-violet-500 text-white rounded-lg px-5 py-2.5 text-sm uppercase tracking-wide transition-all">Apply filters</button>
                    <a href="{{ route('admin.sessions') }}" class="border border-brand-border text-brand-silver hover:text-white rounded-lg px-5 py-2.5 text-sm transition-all">Reset</a>
                </div>
            </form>

            <form method="GET" action="{{ route('admin.sessions.pdf') }}" class="flex items-end justify-end">
                <input type="hidden" name="year" value="{{ request('year') }}">
                <input type="hidden" name="month" value="{{ request('month') }}">
                <button type="submit" class="bg-brand-gold hover:bg-amber-400 text-black font-semibold rounded-lg px-5 py-2.5 shadow-glow transition-all uppercase tracking-wide text-sm">
                    Download PDF
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs uppercase tracking-widest text-brand-silver border-b border-brand-border">
                        <th class="py-3 text-left">User</th>
                        <th class="py-3 text-left">Routine</th>
                        <th class="py-3 text-center">Date</th>
                        <th class="py-3 text-center">Duration</th>
                        <th class="py-3 text-center">XP</th>
                        <th class="py-3 text-center">Calories</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($sessions as $session)
                        <tr class="hover:bg-brand-surface-2 transition-colors">
                            <td class="py-3">
                                <p class="font-semibold">{{ $session->user->name }}</p>
                                <p class="text-brand-silver text-xs truncate">{{ $session->user->email }}</p>
                            </td>
                            <td class="py-3 text-sm">{{ $session->routine->name }}</td>
                            <td class="py-3 text-center text-brand-silver">{{ $session->created_at->format('M d, Y') }}</td>
                            <td class="py-3 text-center text-brand-silver">{{ $session->durationFormatted() }}</td>
                            <td class="py-3 text-center font-bold text-brand-gold">+{{ $session->xp_earned }}</td>
                            <td class="py-3 text-center text-orange-400">{{ $session->calories_burned }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-brand-silver">No session logs yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $sessions->links() }}</div>
    </div>
</div>
@endsection
