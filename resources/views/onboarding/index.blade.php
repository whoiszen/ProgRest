<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Choose Your Path — ProgRest</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-bg text-white font-game min-h-screen bg-hero-pattern">
<div class="max-w-3xl mx-auto px-4 py-10" x-data="onboarding()" x-init="init()">

    {{-- Header --}}
    <div class="text-center mb-8">
        <div class="text-4xl mb-2">⚡</div>
        <h1 class="text-3xl font-bold tracking-widest uppercase text-brand-purple-light">ProgRest</h1>
        <p class="text-brand-silver mt-1">Complete your profile to begin your ascent</p>
    </div>

    {{-- Step progress bar --}}
    <div class="flex items-center gap-2 mb-10">
        @foreach(['Identity', 'Level', 'Goal', 'Path'] as $i => $label)
            <div class="flex-1 text-center">
                <div class="text-xs uppercase tracking-widest mb-2"
                     :class="step >= {{ $i + 1 }} ? 'text-brand-purple-light' : 'text-brand-border'">
                    {{ $label }}
                </div>
                <div class="h-1 rounded-full transition-all duration-500"
                     :class="step >= {{ $i + 1 }} ? 'bg-brand-purple shadow-glow-sm' : 'bg-brand-border'"></div>
            </div>
            @if($i < 3)<div class="w-4 text-brand-border text-xs">—</div>@endif
        @endforeach
    </div>

    @if($errors->any())
        <div class="bg-red-900/40 border border-red-500/40 rounded-xl p-4 mb-6 text-sm text-red-400">
            @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('onboarding') }}">
    @csrf

    {{-- STEP 1: Identity --}}
    <div x-show="step === 1" class="bg-brand-surface border border-brand-border rounded-2xl p-8 shadow-glow animate-slide-up">
        <h2 class="text-xl font-bold uppercase tracking-wide mb-6 text-brand-purple-light">⚔️ Step 1 — Identity</h2>
        <div class="grid grid-cols-2 gap-5">
            <div class="col-span-2">
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Age</label>
                <input type="number" name="age" x-model="age" min="13" max="100" required
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Gender</label>
                <select name="gender" class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
                    <option value="">Select…</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="prefer_not_to_say">Prefer not to say</option>
                </select>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Height (cm)</label>
                <input type="number" name="height_cm" x-model="height" step="0.1" min="100" max="250" required
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-brand-silver mb-1.5">Weight (kg)</label>
                <input type="number" name="weight_kg" x-model="weight" step="0.1" min="30" max="300" required
                       class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm">
            </div>
            {{-- Live BMI display --}}
            <div class="col-span-2 bg-brand-bg border border-brand-border rounded-xl p-4" x-show="bmi > 0">
                <div class="flex items-center justify-between">
                    <span class="text-xs uppercase tracking-widest text-brand-silver">Your BMI</span>
                    <div class="flex items-center gap-3">
                        <span class="text-2xl font-bold text-brand-gold" x-text="bmi.toFixed(1)"></span>
                        <span class="text-xs px-2 py-1 rounded-full font-semibold"
                              :class="bmiCategory.color" x-text="bmiCategory.label"></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="button" @click="step = 2"
                    class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-8 py-2.5 shadow-glow transition-all uppercase tracking-widest text-sm">
                Next →
            </button>
        </div>
    </div>

    {{-- STEP 2: Fitness Level --}}
    <div x-show="step === 2" class="bg-brand-surface border border-brand-border rounded-2xl p-8 shadow-glow animate-slide-up">
        <h2 class="text-xl font-bold uppercase tracking-wide mb-6 text-brand-purple-light">💪 Step 2 — Combat Level</h2>
        <div class="grid grid-cols-3 gap-4">
            @foreach([
                ['value'=>'beginner','label'=>'Beginner','icon'=>'🌱','desc'=>'New to training or returning after a long break. Less than 6 months experience.'],
                ['value'=>'intermediate','label'=>'Intermediate','icon'=>'⚡','desc'=>'Consistent training for 6–24 months. Familiar with major lifts and form.'],
                ['value'=>'master','label'=>'Master','icon'=>'🔥','desc'=>'2+ years of serious training. Comfortable with heavy compound lifts.'],
            ] as $level)
            <label class="cursor-pointer">
                <input type="radio" name="fitness_level" value="{{ $level['value'] }}" class="sr-only peer" x-model="fitnessLevel">
                <div class="border border-brand-border rounded-xl p-4 text-center transition-all duration-200
                            peer-checked:border-brand-purple peer-checked:shadow-glow peer-checked:bg-brand-purple-dim
                            hover:border-brand-purple/50 hover:bg-brand-surface-2">
                    <div class="text-3xl mb-2">{{ $level['icon'] }}</div>
                    <div class="font-bold uppercase tracking-wide text-sm mb-2">{{ $level['label'] }}</div>
                    <div class="text-xs text-brand-silver leading-relaxed">{{ $level['desc'] }}</div>
                </div>
            </label>
            @endforeach
        </div>
        <div class="mt-6 flex justify-between">
            <button type="button" @click="step = 1" class="text-brand-silver hover:text-white text-sm transition-colors">← Back</button>
            <button type="button" @click="step = 3"
                    class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-8 py-2.5 shadow-glow transition-all uppercase tracking-widest text-sm">
                Next →
            </button>
        </div>
    </div>

    {{-- STEP 3: Goal --}}
    <div x-show="step === 3" class="bg-brand-surface border border-brand-border rounded-2xl p-8 shadow-glow animate-slide-up">
        <h2 class="text-xl font-bold uppercase tracking-wide mb-6 text-brand-purple-light">🎯 Step 3 — Define Your Quest</h2>
        <label class="block text-xs uppercase tracking-widest text-brand-silver mb-2">What is your fitness goal?</label>
        <textarea name="goal" rows="4" required
                  placeholder="e.g., Build muscle and increase strength, lose 10kg over 6 months, improve my endurance for hiking…"
                  class="w-full bg-brand-bg border border-brand-border text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-brand-purple focus:outline-none text-sm resize-none"></textarea>
        <div class="mt-6 flex justify-between">
            <button type="button" @click="step = 2" class="text-brand-silver hover:text-white text-sm transition-colors">← Back</button>
            <button type="button" @click="step = 4"
                    class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-8 py-2.5 shadow-glow transition-all uppercase tracking-widest text-sm">
                Next →
            </button>
        </div>
    </div>

    {{-- STEP 4: Choose Path --}}
    <div x-show="step === 4" class="bg-brand-surface border border-brand-border rounded-2xl p-8 shadow-glow animate-slide-up">
        <h2 class="text-xl font-bold uppercase tracking-wide mb-2 text-brand-purple-light">⚔️ Step 4 — Choose Your Path</h2>
        <p class="text-brand-silver text-sm mb-6">Your path determines your pre-defined missions. Choose wisely.</p>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            @foreach($classPaths as $cp)
            <label class="cursor-pointer">
                <input type="radio" name="class_path_id" value="{{ $cp->id }}" class="sr-only peer" x-model="selectedPath">
                <div class="border border-brand-border rounded-xl p-4 text-center h-full transition-all duration-200
                            peer-checked:border-brand-purple peer-checked:shadow-glow peer-checked:bg-brand-purple-dim
                            hover:border-brand-purple/50 hover:bg-brand-surface-2">
                    <div class="text-3xl mb-2">{{ $cp->icon_emoji }}</div>
                    <div class="font-bold uppercase tracking-wide text-sm">{{ $cp->name }}</div>
                    <div class="text-xs text-brand-purple-light mt-1">{{ $cp->mapped_program }}</div>
                    <div class="text-xs text-brand-silver mt-2 leading-relaxed">{{ $cp->flavor_text }}</div>
                    <div class="text-xs text-brand-gold mt-2">{{ $cp->total_days }} days/week</div>
                </div>
            </label>
            @endforeach

            {{-- Cultivator --}}
            <label class="cursor-pointer">
                <input type="radio" name="class_path_id" value="" class="sr-only peer" x-model="selectedPath">
                <div class="border border-brand-border rounded-xl p-4 text-center h-full transition-all duration-200
                            peer-checked:border-brand-gold peer-checked:shadow-glow-gold peer-checked:bg-yellow-900/20
                            hover:border-brand-gold/50 hover:bg-brand-surface-2">
                    <div class="text-3xl mb-2">🧪</div>
                    <div class="font-bold uppercase tracking-wide text-sm text-brand-gold">Cultivator</div>
                    <div class="text-xs text-brand-purple-light mt-1">Custom Path</div>
                    <div class="text-xs text-brand-silver mt-2 leading-relaxed">No pre-defined missions. Forge your own routines from scratch.</div>
                    <div class="text-xs text-brand-gold mt-2">Unlimited freedom</div>
                </div>
            </label>
        </div>

        <div class="mt-6 flex justify-between">
            <button type="button" @click="step = 3" class="text-brand-silver hover:text-white text-sm transition-colors">← Back</button>
            <button type="submit"
                    class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-8 py-3 shadow-glow transition-all uppercase tracking-widest text-sm">
                ⚡ Begin Ascent
            </button>
        </div>
    </div>

    </form>
</div>

<script>
function onboarding() {
    return {
        step: 1,
        age: '',
        height: '',
        weight: '',
        fitnessLevel: 'beginner',
        selectedPath: '',
        get bmi() {
            if (!this.height || !this.weight) return 0;
            const h = parseFloat(this.height) / 100;
            return parseFloat(this.weight) / (h * h);
        },
        get bmiCategory() {
            const b = this.bmi;
            if (b < 18.5) return { label: 'Underweight', color: 'bg-blue-900 text-blue-300' };
            if (b < 25)   return { label: 'Normal',      color: 'bg-green-900 text-green-300' };
            if (b < 30)   return { label: 'Overweight',  color: 'bg-yellow-900 text-yellow-300' };
            return             { label: 'Obese',         color: 'bg-red-900 text-red-300' };
        },
        init() {
            // Pre-fill step if old input exists
        }
    }
}
</script>
</body>
</html>
