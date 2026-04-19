@extends('layouts.guest')
@section('title', 'Register — ProgRest')

@section('content')
<h2 class="text-2xl font-bold text-center mb-6 tracking-wide uppercase">Create Account</h2>

@if($errors->any())
    <div class="bg-red-900/40 border border-brand-danger/50 rounded-lg p-3 mb-5 text-sm text-red-400">
        @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
    </div>
@endif

<form method="POST" action="{{ route('register', [], false) }}" class="space-y-5">
    @csrf
    <div>
        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required
               class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
    </div>
    <div>
        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required
               class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
    </div>
    <div>
        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Password</label>
        <input type="password" name="password" required
               class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
    </div>
    <div>
        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Confirm Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
    </div>
    <button type="submit"
            class="w-full bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-5 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
        Forge My Account
    </button>
</form>
@endsection

@section('footer-link')
    Already have an account? <a href="{{ route('login') }}" class="text-brand-purple-light hover:underline">Login here</a>
@endsection
