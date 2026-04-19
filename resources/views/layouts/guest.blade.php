<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ProgRest')</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg text-white font-game min-h-screen flex items-center justify-center bg-hero-pattern">

    <div class="w-full max-w-md px-4">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="text-5xl mb-3">⚡</div>
            <h1 class="text-3xl font-bold tracking-widest text-brand-purple-light uppercase">ProgRest</h1>
            <p class="text-brand-silver text-sm mt-1 tracking-wide">Rise. Grind. Ascend.</p>
        </div>

        {{-- Card --}}
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-8 shadow-glow">
            @yield('content')
        </div>

        <p class="text-center text-brand-silver text-xs mt-6">
            @yield('footer-link')
        </p>
    </div>

</body>
</html>
