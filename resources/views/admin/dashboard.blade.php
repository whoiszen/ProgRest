@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-bold uppercase tracking-wide text-brand-purple-light">🛡️ Admin Dashboard</h1>
        <p class="text-brand-silver text-sm mt-1">System overview and user management</p>
    </div>

    {{-- Stats row --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        @foreach([
            ['label'=>'Total Users',      'value'=>$totalUsers,        'color'=>'text-white'],
            ['label'=>'New This Week',     'value'=>$newThisWeek,       'color'=>'text-brand-success'],
            ['label'=>'Sessions This Week','value'=>$sessionsThisWeek,  'color'=>'text-brand-gold'],
            ['label'=>'XP Awarded',        'value'=>number_format($xpThisWeek),'color'=>'text-brand-purple-light'],
            ['label'=>'Pending Emails',    'value'=>$pendingEmails,     'color'=>'text-orange-400'],
        ] as $stat)
        <div class="bg-brand-surface border border-brand-border rounded-xl p-4 text-center">
            <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
            <p class="text-xs text-brand-silver uppercase tracking-wide mt-1">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('admin.users') }}" class="bg-brand-surface border border-brand-border rounded-2xl p-5 hover:border-brand-purple/50 hover:shadow-glow-sm transition-all">
            <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">👥 User Management</p>
            <h2 class="text-xl font-bold">Browse customers, view ranks, and manage status.</h2>
        </a>
        <a href="{{ route('admin.sessions') }}" class="bg-brand-surface border border-brand-border rounded-2xl p-5 hover:border-brand-purple/50 hover:shadow-glow-sm transition-all">
            <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">🧾 Activity Logs</p>
            <h2 class="text-xl font-bold">Review session history and monitor training activity.</h2>
        </a>
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-5">
            <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">⚡ System Actions</p>
            <h2 class="text-xl font-bold mb-3">Weekly report queue</h2>
            <p class="text-sm text-brand-silver">Run or audit generated reports for active members.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Inactive users --}}
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <h2 class="text-lg font-bold uppercase tracking-wide mb-4 text-brand-danger">⚠️ Inactive Users (7 days)</h2>
            @if($inactiveUsers->isEmpty())
                <p class="text-brand-silver text-sm text-center py-4">All users are active. 💪</p>
            @else
                <div class="space-y-2">
                    @foreach($inactiveUsers as $u)
                    <div class="flex items-center justify-between bg-brand-bg border border-brand-border rounded-xl p-3">
                        <div>
                            <p class="text-sm font-semibold">{{ $u->name }}</p>
                            <p class="text-xs text-brand-silver">{{ $u->email }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs px-1.5 py-0.5 rounded font-bold {{ $u->rankBadgeClasses() }}">{{ $u->rank }}</span>
                            <a href="{{ route('admin.users.show', $u) }}" class="text-xs text-brand-purple-light hover:underline">View →</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Class path engagement --}}
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
            <h2 class="text-lg font-bold uppercase tracking-wide mb-4 text-brand-gold">📊 Class Path Engagement</h2>
            <div class="space-y-3">
                @foreach($classPaths as $cp)
                <div class="bg-brand-bg border border-brand-border rounded-xl p-3">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-semibold text-sm">{{ $cp->icon_emoji }} {{ $cp->name }}</span>
                        <span class="text-xs text-brand-silver">{{ $cp->users_count }} members</span>
                    </div>
                    @if($cp->users_count > 0)
                    <div class="h-1.5 bg-brand-border rounded-full overflow-hidden">
                        <div class="h-full bg-brand-purple rounded-full"
                             style="width: {{ min(100, round(($cp->active_users_count / max(1,$cp->users_count)) * 100)) }}%"></div>
                    </div>
                    <p class="text-xs text-brand-silver mt-1">{{ $cp->active_users_count }} active this week</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent sessions table --}}
    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-bold uppercase tracking-wide text-brand-purple-light">📋 Recent Sessions (All Users)</h2>
            <a href="{{ route('admin.sessions') }}" class="text-xs text-brand-silver hover:text-brand-purple-light">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs uppercase tracking-widest text-brand-silver border-b border-brand-border">
                        <th class="pb-3 text-left">User</th>
                        <th class="pb-3 text-left">Routine</th>
                        <th class="pb-3 text-center">Date</th>
                        <th class="pb-3 text-center">Sets</th>
                        <th class="pb-3 text-center">Calories</th>
                        <th class="pb-3 text-right">XP</th>
                        <th class="pb-3 text-center">Photo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($recentSessions as $s)
                    <tr class="hover:bg-brand-surface-2 transition-colors">
                        <td class="py-3">
                            <p class="font-semibold text-xs">{{ $s->user->name }}</p>
                            <p class="text-brand-silver text-xs">{{ $s->user->email }}</p>
                        </td>
                        <td class="py-3 text-sm">{{ $s->routine->name }}</td>
                        <td class="py-3 text-center text-brand-silver text-xs">{{ $s->created_at->format('M d') }}</td>
                        <td class="py-3 text-center text-brand-silver">{{ $s->total_sets_completed }}</td>
                        <td class="py-3 text-center text-orange-400">{{ $s->calories_burned }}</td>
                        <td class="py-3 text-right font-bold text-brand-gold text-sm">+{{ $s->xp_earned }}</td>
                        <td class="py-3 text-center">
                            <img src="{{ Storage::url($s->photo_path) }}" class="w-9 h-9 rounded-lg object-cover border border-brand-border mx-auto">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $recentSessions->links() }}</div>
    </div>
</div>
@endsection
