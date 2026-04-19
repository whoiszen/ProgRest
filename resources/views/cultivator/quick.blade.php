@extends('layouts.app')
@section('title', 'Quick Session')

@section('content')
<div x-data="quickSession()" class="max-w-2xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold uppercase tracking-wide text-brand-gold">⚡ Quick Session</h1>
        <p class="text-brand-silver text-sm mt-1">Pick exercises on the fly — no routine needed</p>
    </div>

    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
        <form method="POST" action="{{ route('cultivator.store') }}" id="quick-form">
        @csrf

        <input type="hidden" name="name" :value="`Quick Session — ${today}`">
        <input type="hidden" name="time_limit_minutes" value="60">
        <input type="hidden" name="is_quick_session" value="1">

        <div class="space-y-5">
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Search Exercises</label>
                <input type="text" x-model="searchQuery" @input.debounce.400ms="searchExercises()"
                       placeholder="e.g., push up, deadlift, core…"
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>

            <div x-show="searchResults.length > 0" class="bg-brand-bg border border-brand-border rounded-xl max-h-52 overflow-y-auto divide-y divide-brand-border">
                <template x-for="ex in searchResults" :key="ex.id">
                    <div class="flex items-center justify-between px-4 py-2.5 hover:bg-brand-surface-2 cursor-pointer" @click="addExercise(ex)">
                        <div>
                            <p class="text-sm font-medium" x-text="ex.name"></p>
                            <p class="text-xs text-brand-silver" x-text="`${ex.body_part} · ${ex.equipment}`"></p>
                        </div>
                        <span class="text-brand-purple-light text-lg">+</span>
                    </div>
                </template>
            </div>

            <div x-show="selected.length > 0">
                <p class="text-xs uppercase tracking-widest text-brand-silver mb-3">Your session (<span x-text="selected.length"></span> exercises)</p>
                <div class="space-y-2">
                    <template x-for="(ex, idx) in selected" :key="idx">
                        <div class="bg-brand-bg border border-brand-border rounded-xl p-3">
                            <input type="hidden" :name="`exercises[${idx}][exercise_id]`" :value="ex.id">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold" x-text="ex.name"></span>
                                <button type="button" @click="selected.splice(idx,1)" class="text-brand-silver hover:text-brand-danger text-xs">✕</button>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="text-xs text-brand-silver">Sets</label>
                                    <input type="number" :name="`exercises[${idx}][sets]`" x-model="ex.sets" min="1"
                                           class="w-full bg-brand-surface border border-brand-border text-white rounded px-2 py-1 text-sm focus:outline-none">
                                </div>
                                <div>
                                    <label class="text-xs text-brand-silver">Reps</label>
                                    <input type="number" :name="`exercises[${idx}][reps]`" x-model="ex.reps" min="1"
                                           class="w-full bg-brand-surface border border-brand-border text-white rounded px-2 py-1 text-sm focus:outline-none">
                                </div>
                                <div>
                                    <label class="text-xs text-brand-silver">Rest (s)</label>
                                    <input type="number" :name="`exercises[${idx}][rest_seconds]`" x-model="ex.rest_seconds" min="0"
                                           class="w-full bg-brand-surface border border-brand-border text-white rounded px-2 py-1 text-sm focus:outline-none">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <button type="submit" :disabled="selected.length === 0"
                    class="w-full bg-brand-purple hover:bg-violet-700 disabled:opacity-40 disabled:cursor-not-allowed text-white font-semibold rounded-lg py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                ⚡ Save & Start Session
            </button>
        </div>
        </form>
    </div>
</div>

<script>
function quickSession() {
    return {
        searchQuery: '',
        searchResults: [],
        selected: [],
        today: new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),

        async searchExercises() {
            if (this.searchQuery.length < 2) { this.searchResults = []; return; }
            const res = await fetch(`{{ route('cultivator.exercises.search') }}?q=${encodeURIComponent(this.searchQuery)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            this.searchResults = await res.json();
        },

        addExercise(ex) {
            if (this.selected.find(e => e.id === ex.id)) return;
            this.selected.push({ ...ex, sets: 3, reps: 10, rest_seconds: 60 });
            this.searchResults = [];
            this.searchQuery   = '';
        },
    };
}
</script>
@endsection
