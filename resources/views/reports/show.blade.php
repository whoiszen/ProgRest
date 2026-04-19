@extends('layouts.app')
@section('title', 'Weekly Report')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-widest text-brand-silver">Weekly Report</p>
            <h1 class="text-2xl font-bold">{{ $report->week_start->format('M d') }} — {{ $report->week_end->format('M d, Y') }}</h1>
        </div>
        <div class="flex gap-3">
            @if($report->has_pdf)
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('reports.email', $report) }}">
                    @csrf
                    <button type="submit"
                            class="bg-brand-gold hover:bg-amber-400 text-black font-semibold rounded-lg px-5 py-2.5 shadow-glow transition-all text-sm uppercase tracking-wide">
                        {{ $report->emailed_at ? '↻ Resend Email' : '✉️ Send Email' }}
                    </button>
                </form>
                <a href="{{ route('reports.download', $report) }}"
                   class="bg-brand-purple hover:bg-violet-700 text-white font-semibold rounded-lg px-5 py-2.5 shadow-glow transition-all text-sm uppercase tracking-wide">
                    ↓ Download PDF
                </a>
            </div>
            @endif
            <a href="{{ route('reports.index') }}"
               class="border border-brand-border text-brand-silver hover:text-white rounded-lg px-5 py-2.5 text-sm transition-all">
                ← All Reports
            </a>
        </div>
    </div>

    {{-- Stats grid --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        @foreach([
            ['label'=>'Sessions',    'value'=>$report->total_sessions,                    'color'=>'text-brand-gold'],
            ['label'=>'XP Earned',   'value'=>'+'.number_format($report->total_xp_earned),'color'=>'text-brand-purple-light'],
            ['label'=>'Total Sets',  'value'=>$report->total_sets,                        'color'=>'text-white'],
            ['label'=>'Calories',    'value'=>$report->total_calories.' kcal',            'color'=>'text-orange-400'],
            ['label'=>'Avg Duration','value'=>$report->avgDurationFormatted(),            'color'=>'text-brand-info'],
        ] as $stat)
        <div class="bg-brand-surface border border-brand-border rounded-xl p-4 text-center">
            <p class="text-xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
            <p class="text-xs text-brand-silver uppercase tracking-wide mt-1">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Session breakdown --}}
    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
        <h2 class="text-lg font-bold uppercase tracking-wide mb-5 text-brand-purple-light">Session Breakdown</h2>
        @if($sessions->isEmpty())
            <p class="text-brand-silver text-sm text-center py-4">No sessions this week.</p>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs uppercase tracking-widest text-brand-silver border-b border-brand-border">
                        <th class="pb-3 text-left">Routine</th>
                        <th class="pb-3 text-left">Date</th>
                        <th class="pb-3 text-center">Duration</th>
                        <th class="pb-3 text-center">Sets</th>
                        <th class="pb-3 text-center">Calories</th>
                        <th class="pb-3 text-right">XP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border">
                    @foreach($sessions as $s)
                    <tr class="hover:bg-brand-surface-2 transition-colors">
                        <td class="py-3 font-semibold">{{ $s->routine->name }}</td>
                        <td class="py-3 text-brand-silver">{{ $s->created_at->format('M d') }}</td>
                        <td class="py-3 text-center text-brand-silver">{{ $s->durationFormatted() }}</td>
                        <td class="py-3 text-center text-brand-silver">{{ $s->total_sets_completed }}</td>
                        <td class="py-3 text-center text-orange-400">{{ $s->calories_burned }}</td>
                        <td class="py-3 text-right font-bold text-brand-gold">+{{ $s->xp_earned }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Workout Photos --}}
    @php $photos = $sessions->whereNotNull('photo_path')->take(4); @endphp
    @if($photos->isNotEmpty())
    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6">
        <h2 class="text-lg font-bold uppercase tracking-wide mb-4 text-brand-purple-light">📸 Workout Photos</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach($photos as $s)
            <img src="{{ Storage::url($s->photo_path) }}"
                 class="w-full h-32 object-cover rounded-xl border border-brand-border hover:border-brand-purple/50 transition-all"
                 alt="Workout photo">
            @endforeach
        </div>
    </div>
    @endif

    {{-- QR Code --}}
    @php $qrPath = $report->publicDiskPath($report->qr_code_path); @endphp
    @if($qrPath && Storage::disk('public')->exists($qrPath))
    <div class="bg-brand-surface border border-brand-border rounded-2xl p-6 text-center">
        <h2 class="text-lg font-bold uppercase tracking-wide mb-3 text-brand-purple-light">📱 View on Mobile</h2>
        <p class="text-brand-silver text-sm mb-4">Scan this QR code to view your report on your phone</p>
        <img src="{{ Storage::disk('public')->url($qrPath) }}"
             class="w-36 h-36 mx-auto rounded-xl border-4 border-brand-border bg-white p-2"
             alt="QR Code">
    </div>
    @endif

</div>
@endsection
