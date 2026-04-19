@extends('layouts.app')
@section('title', 'Admin Users')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-silver">Admin</p>
            <h1 class="text-3xl font-bold">User Management</h1>
            <p class="text-brand-silver text-sm mt-2">Search, filter, and review user activity from a single place.</p>
        </div>
        <form method="GET" action="{{ route('admin.users') }}" class="flex gap-2">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email"
                   class="bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-purple focus:outline-none">
            <button type="submit"
                    class="bg-brand-purple hover:bg-violet-700 text-white rounded-lg px-5 py-2.5 text-sm font-semibold uppercase tracking-wide transition-all">
                Search
            </button>
        </form>
    </div>

    <div class="bg-brand-surface border border-brand-border rounded-2xl p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs uppercase tracking-widest text-brand-silver border-b border-brand-border">
                        <th class="py-3 text-left">Name</th>
                        <th class="py-3 text-left">Email</th>
                        <th class="py-3 text-center">Class Path</th>
                        <th class="py-3 text-center">Rank</th>
                        <th class="py-3 text-center">Sessions</th>
                        <th class="py-3 text-center">Joined</th>
                        <th class="py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @forelse($users as $user)
                        <tr class="hover:bg-brand-surface-2 transition-colors">
                            <td class="py-3">
                                <p class="font-semibold truncate">{{ $user->name }}</p>
                            </td>
                            <td class="py-3 text-brand-silver truncate">{{ $user->email }}</td>
                            <td class="py-3 text-center text-brand-silver">{{ $user->classPath->name ?? 'Cultivator' }}</td>
                            <td class="py-3 text-center">
                                <span class="text-xs px-2 py-1 rounded {{ $user->rankBadgeClasses() }}">{{ $user->rank }}</span>
                            </td>
                            <td class="py-3 text-center text-brand-silver">{{ $user->workout_sessions_count }}</td>
                            <td class="py-3 text-center text-brand-silver">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold rounded-lg bg-brand-purple text-white hover:bg-violet-700 transition-all">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-brand-silver">No users match your search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
