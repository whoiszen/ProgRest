@extends('layouts.app')
@section('title', 'Edit Profile')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold uppercase tracking-wide text-brand-purple-light">👤 Profile</h1>
        <p class="text-brand-silver text-sm mt-1">Update your personal information</p>
    </div>

    @if($errors->any())
        <div class="bg-red-900/40 border border-brand-danger/50 rounded-xl p-4 text-sm text-red-400">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
    @endif

    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="grid grid-cols-2 gap-5">
            <div class="col-span-2">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Profile Photo</label>
                @if($user->profile_photo)
                    <img src="{{ Storage::url($user->profile_photo) }}" class="w-16 h-16 rounded-full object-cover border-2 border-brand-purple mb-3">
                @endif
                <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp"
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 text-sm file:mr-3 file:bg-brand-purple file:border-0 file:text-white file:rounded file:px-3 file:py-1 file:text-xs file:cursor-pointer">
            </div>

            <div class="col-span-2">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Age</label>
                <input type="number" name="age" value="{{ old('age', $user->age) }}" min="13" max="100"
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Gender</label>
                <select name="gender" class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                    <option value="">Select…</option>
                    @foreach(['male'=>'Male','female'=>'Female','prefer_not_to_say'=>'Prefer not to say'] as $v => $l)
                        <option value="{{ $v }}" {{ old('gender', $user->gender) === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Height (cm)</label>
                <input type="number" name="height_cm" value="{{ old('height_cm', $user->height_cm) }}" step="0.1"
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Weight (kg)</label>
                <input type="number" name="weight_kg" value="{{ old('weight_kg', $user->weight_kg) }}" step="0.1"
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            @if($user->bmi)
            <div class="col-span-2 bg-brand-bg border border-brand-border rounded-xl p-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs uppercase tracking-widest text-brand-silver">Current BMI</span>
                    <span class="text-brand-gold font-bold text-xl">{{ $user->bmi }}</span>
                </div>
            </div>
            @endif
            <div class="col-span-2">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Fitness Level</label>
                <select name="fitness_level" class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                    @foreach(['beginner'=>'Beginner','intermediate'=>'Intermediate','master'=>'Master'] as $v => $l)
                        <option value="{{ $v }}" {{ old('fitness_level', $user->fitness_level) === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Goal</label>
                <textarea name="goal" rows="3"
                          class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm resize-none">{{ old('goal', $user->goal) }}</textarea>
            </div>
        </div>

        <button type="submit"
                class="mt-6 w-full bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
            Save Changes
        </button>
        </form>
    </div>
</div>
@endsection
