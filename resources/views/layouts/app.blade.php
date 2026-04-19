<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ProgRest') - Rise. Grind. Ascend.</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg text-white font-game min-h-screen flex">
    @php($navUser = auth()->user())

    <aside class="w-64 min-h-screen bg-brand-surface border-r border-brand-border flex flex-col fixed top-0 left-0 z-40">
        <div class="p-6 border-b border-brand-border">
            <a href="{{ $navUser->hasRole('admin') ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-3">
                <span class="text-2xl">PR</span>
                <span class="text-xl font-bold tracking-widest text-brand-purple-light uppercase">ProgRest</span>
            </a>
        </div>

        <div class="p-4 border-b border-brand-border">
            <div class="flex items-center gap-3">
                @if($navUser->profile_photo)
                    <img src="{{ Storage::url($navUser->profile_photo) }}" class="w-10 h-10 rounded-full object-cover border border-brand-border" alt="">
                @else
                    <div class="w-10 h-10 rounded-full bg-brand-purple-dim flex items-center justify-center text-sm font-bold text-brand-purple-light border border-brand-border">
                        {{ strtoupper(substr($navUser->name, 0, 2)) }}
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate">{{ $navUser->name }}</p>
                    @if($navUser->hasRole('admin'))
                        <span class="text-xs px-2 py-0.5 rounded font-bold bg-red-900 text-red-300">ADMIN</span>
                    @else
                        <span class="text-xs px-2 py-0.5 rounded font-bold {{ $navUser->rankBadgeClasses() }}">
                            RANK {{ $navUser->rank }}
                        </span>
                    @endif
                </div>
            </div>

            @if($navUser->canTrain())
                <div class="mt-3">
                    <div class="flex justify-between text-xs text-brand-silver mb-1">
                        <span>{{ number_format($navUser->xp) }} XP</span>
                        @if($navUser->nextRank())
                            <span>{{ number_format($navUser->xpToNextRank()) }} to {{ $navUser->nextRank() }}</span>
                        @else
                            <span>MAX RANK</span>
                        @endif
                    </div>
                    <div class="h-1.5 bg-brand-border rounded-full overflow-hidden">
                        <div class="h-full bg-brand-purple rounded-full shadow-glow-sm transition-all duration-700"
                             style="width: {{ $navUser->xpProgressPercent() }}%"></div>
                    </div>
                </div>
            @else

            @endif
        </div>

        <nav class="flex-1 p-4 space-y-1">
            <a href="{{ $navUser->hasRole('admin') ? route('admin.dashboard') : route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                      {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                <span>🏠</span> {{ $navUser->hasRole('admin') ? 'Dashboard' : 'Home' }}
            </a>

            @if($navUser->canTrain())
                <a href="{{ route('missions.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                          {{ request()->routeIs('missions.*') || request()->routeIs('routines.start') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                    <span>🚀</span> Missions
                </a>

                @if($navUser->isCultivator())
                    <a href="{{ route('cultivator.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                              {{ request()->routeIs('cultivator.*') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                        <span>🧪</span> Cultivator
                    </a>
                    <a href="{{ route('cultivator.quick') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all text-brand-silver hover:bg-brand-surface-2 hover:text-white pl-9">
                        <span>⚡</span> Quick Session
                    </a>
                @endif

                <a href="{{ route('reports.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                          {{ request()->routeIs('reports.*') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                    <span>📈</span> Reports
                </a>
            @endif

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                      {{ request()->routeIs('profile.*') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                <span>👤</span> Profile
            </a>

            @role('admin')

                <a href="{{ route('admin.users') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                          {{ request()->routeIs('admin.users') || request()->routeIs('admin.users.show') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                    <span>👥</span> Users
                </a>
                <a href="{{ route('admin.sessions') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all
                          {{ request()->routeIs('admin.sessions') ? 'bg-brand-purple text-white shadow-glow-sm' : 'text-brand-silver hover:bg-brand-surface-2 hover:text-white' }}">
                    <span>🧾</span> Activity Logs
                </a>
            </div>
            @endrole
        </nav>

        <div class="p-4 border-t border-brand-border">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-brand-silver hover:bg-red-900/40 hover:text-red-400 transition-all">
                    <span><?xml version="1.0" encoding="utf-8"?><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="20px" height="20px" viewBox="0 0 91.839 122.88" enable-background="new 0 0 91.839 122.88" xml:space="preserve"><g><path d="M81.75,64.617H41.365c-1.738,0-3.147-1.423-3.147-3.178c0-1.756,1.409-3.179,3.147-3.179h40.383L68.559,43.155 c-1.146-1.31-1.025-3.311,0.271-4.469c1.297-1.159,3.278-1.037,4.425,0.273l17.798,20.383c1.065,1.216,1.037,3.029-0.011,4.21 L73.254,83.92c-1.146,1.311-3.128,1.433-4.425,0.273c-1.296-1.158-1.417-3.16-0.271-4.47L81.75,64.617L81.75,64.617z M70.841,99.629c0-1.756,1.423-3.179,3.178-3.179c1.756,0,3.179,1.423,3.179,3.179v14.242c0,2.475-1.017,4.729-2.648,6.36 c-1.633,1.632-3.887,2.648-6.36,2.648H9.009c-2.475,0-4.73-1.014-6.363-2.646C1.016,118.603,0,116.352,0,113.871V9.009 c0-2.48,1.013-4.733,2.644-6.365C4.275,1.013,6.528,0,9.009,0h59.18c2.479,0,4.731,1.016,6.362,2.646 c1.633,1.633,2.646,3.889,2.646,6.363V23.25c0,1.755-1.423,3.178-3.179,3.178c-1.755,0-3.178-1.423-3.178-3.178V9.009 c0-0.722-0.301-1.385-0.785-1.869c-0.482-0.482-1.144-0.783-1.867-0.783H9.009c-0.726,0-1.389,0.3-1.87,0.782 C6.656,7.62,6.357,8.283,6.357,9.009v104.862c0,0.724,0.301,1.385,0.783,1.867c0.484,0.484,1.147,0.785,1.869,0.785h59.18 c0.72,0,1.381-0.302,1.865-0.786c0.485-0.484,0.787-1.146,0.787-1.866V99.629L70.841,99.629z"/></g></svg></span> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 min-h-screen">
        @if(session('success'))
            <div class="fixed top-4 right-4 z-50 bg-brand-surface border border-brand-success/50 text-brand-success rounded-xl px-5 py-3 text-sm font-medium shadow-lg animate-slide-up" x-data x-init="setTimeout(() => $el.remove(), 4000)">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="fixed top-4 right-4 z-50 bg-brand-surface border border-brand-danger/50 text-brand-danger rounded-xl px-5 py-3 text-sm font-medium shadow-lg animate-slide-up">
                {{ session('error') }}
            </div>
        @endif

        <div class="p-6 lg:p-8">
            @yield('content')
        </div>
    </main>
</body>
</html>
