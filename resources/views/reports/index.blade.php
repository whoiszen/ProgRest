@extends('layouts.app')
@section('title', 'My Reports')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold uppercase tracking-wide text-brand-purple-light">📊 Weekly Reports</h1>
        <p class="text-brand-silver text-sm mt-1">Your progress, documented week by week</p>
    </div>

    @if($reports->isEmpty())
        <div class="bg-brand-surface border border-brand-border rounded-2xl p-12 text-center">
            <div class="text-5xl mb-4">📊</div>
            <h2 class="text-xl font-bold mb-2">No Reports Yet</h2>
            <p class="text-brand-silver">Reports are generated automatically every Sunday. Keep training!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($reports as $report)
            <div class="bg-brand-surface border border-brand-border rounded-2xl p-5 hover:shadow-glow-sm hover:border-brand-purple/40 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-brand-silver">Week of</p>
                        <h3 class="font-bold text-base">{{ $report->week_start->format('M d') }} — {{ $report->week_end->format('M d, Y') }}</h3>
                    </div>
                    @if($report->emailed_at)
                        <span class="text-xs bg-green-900/50 text-green-400 border border-green-700/50 px-2 py-0.5 rounded">✓ Emailed</span>
                    @else
                        <span class="text-xs bg-brand-bg text-brand-silver border border-brand-border px-2 py-0.5 rounded">Pending</span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-brand-bg rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-brand-gold">{{ $report->total_sessions }}</p>
                        <p class="text-xs text-brand-silver uppercase tracking-wide">Sessions</p>
                    </div>
                    <div class="bg-brand-bg rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-brand-purple-light">+{{ number_format($report->total_xp_earned) }}</p>
                        <p class="text-xs text-brand-silver uppercase tracking-wide">XP Earned</p>
                    </div>
                    <div class="bg-brand-bg rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-white">{{ $report->total_sets }}</p>
                        <p class="text-xs text-brand-silver uppercase tracking-wide">Total Sets</p>
                    </div>
                    <div class="bg-brand-bg rounded-lg p-3 text-center">
                        <p class="text-xl font-bold text-orange-400">{{ $report->total_calories }}</p>
                        <p class="text-xs text-brand-silver uppercase tracking-wide">Calories</p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('reports.show', $report) }}"
                       class="flex-1 text-center bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg py-2 text-sm shadow-glow-sm transition-all">
                        View
                    </a>
                    @if($report->has_pdf)
                    <a href="{{ route('reports.show', $report) }}"
                       class="text-center flex-1 border border-brand-border text-brand-silver hover:text-white hover:border-brand-purple/50 rounded-lg py-2 text-sm transition-all">
                        ↓ PDF
                    </a>
                    <form method="POST" action="{{ route('reports.email', $report) }}" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full bg-brand-gold hover:bg-amber-400 text-black font-semibold rounded-lg py-2 text-sm uppercase tracking-wide transition-all">
                            ✉️ Email
                        </button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('reports.generate-pdf', $report) }}" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg py-2 text-sm uppercase tracking-wide transition-all">
                            ⚙️ Generate PDF
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $reports->links() }}</div>
    @endif
</div>
@endsection
