<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: DejaVu Sans, sans-serif; background: #0D0D1A; color: #fff; font-size: 11px; }
  .header { background: #13132B; border-bottom: 2px solid #7C3AED; padding: 18px 24px; display: table; width: 100%; }
  .header-left  { display: table-cell; vertical-align: middle; }
  .header-right { display: table-cell; vertical-align: middle; text-align: right; }
  .logo { font-size: 22px; font-weight: 700; color: #A78BFA; letter-spacing: 4px; }
  .week-label { font-size: 11px; color: #A1A1AA; margin-top: 3px; }
  .user-name { font-size: 16px; font-weight: 700; }
  .rank-pill { display: inline-block; background: #4C1D95; color: #A78BFA; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 4px; margin-top: 3px; }
  .stats-row { display: table; width: 100%; margin: 16px 0; border-collapse: separate; border-spacing: 6px; }
  .stat-cell { display: table-cell; background: #13132B; border: 1px solid #2A2A5A; border-radius: 8px; padding: 12px 8px; text-align: center; width: 20%; }
  .stat-val { font-size: 18px; font-weight: 700; }
  .stat-lbl { font-size: 9px; color: #A1A1AA; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; }
  .section-title { font-size: 10px; text-transform: uppercase; letter-spacing: 2px; color: #A78BFA; font-weight: 700; margin: 14px 0 8px; padding: 0 24px; }
  table.sessions { width: calc(100% - 48px); margin: 0 24px; border-collapse: collapse; }
  table.sessions th { background: #13132B; color: #A1A1AA; font-size: 9px; text-transform: uppercase; letter-spacing: 1px; padding: 8px 6px; text-align: left; border-bottom: 1px solid #2A2A5A; }
  table.sessions td { padding: 7px 6px; border-bottom: 1px solid #1A1A3A; }
  table.sessions tr:nth-child(even) td { background: #0f0f22; }
  .gold   { color: #FBBF24; font-weight: 700; }
  .purple { color: #A78BFA; font-weight: 700; }
  .orange { color: #FB923C; }
  .silver { color: #A1A1AA; }
  .photos-row { display: table; width: calc(100% - 48px); margin: 0 24px; border-spacing: 6px; border-collapse: separate; }
  .photo-cell { display: table-cell; width: 25%; }
  .photo-cell img { width: 100%; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #2A2A5A; }
  .qr-section { text-align: center; margin: 16px 24px 0; padding: 14px; background: #13132B; border: 1px solid #2A2A5A; border-radius: 10px; }
  .footer { text-align: center; color: #A1A1AA; font-size: 9px; margin-top: 14px; padding-bottom: 10px; }
</style>
</head>
<body>

{{-- Header --}}
<div class="header">
  <div class="header-left">
    <div class="logo">⚡ PROGREST</div>
    <div class="week-label">Weekly Report · {{ $report->week_start->format('M d') }} — {{ $report->week_end->format('M d, Y') }}</div>
  </div>
  <div class="header-right">
    <div class="user-name">{{ $user->name }}</div>
    <div class="rank-pill">RANK {{ $user->rank }} · {{ number_format($user->xp) }} XP</div>
  </div>
</div>

{{-- Stats --}}
<div style="padding: 0 24px;">
  <div class="stats-row">
    <div class="stat-cell"><div class="stat-val gold">{{ $report->total_sessions }}</div><div class="stat-lbl">Sessions</div></div>
    <div class="stat-cell"><div class="stat-val purple">+{{ number_format($report->total_xp_earned) }}</div><div class="stat-lbl">XP Earned</div></div>
    <div class="stat-cell"><div class="stat-val">{{ $report->total_sets }}</div><div class="stat-lbl">Total Sets</div></div>
    <div class="stat-cell"><div class="stat-val orange">{{ $report->total_calories }}</div><div class="stat-lbl">Calories</div></div>
    <div class="stat-cell"><div class="stat-val silver">{{ $report->avgDurationFormatted() }}</div><div class="stat-lbl">Avg Duration</div></div>
  </div>
</div>

{{-- Session table --}}
<div class="section-title">Session Breakdown</div>
<table class="sessions">
  <thead>
    <tr>
      <th>Routine</th><th>Date</th><th>Duration</th><th>Sets</th><th>Calories</th><th>XP</th>
    </tr>
  </thead>
  <tbody>
    @forelse($sessions as $s)
    <tr>
      <td>{{ $s->routine->name }}</td>
      <td class="silver">{{ $s->created_at->format('M d') }}</td>
      <td class="silver">{{ $s->durationFormatted() }}</td>
      <td class="silver">{{ $s->total_sets_completed }}</td>
      <td class="orange">{{ $s->calories_burned }}</td>
      <td class="gold">+{{ $s->xp_earned }}</td>
    </tr>
    @empty
    <tr><td colspan="6" style="text-align:center;color:#A1A1AA;padding:12px;">No sessions this week.</td></tr>
    @endforelse
  </tbody>
</table>

{{-- Photos --}}
@if($photos->isNotEmpty())
<div class="section-title">Workout Photos</div>
<div class="photos-row">
  @foreach($photos as $src)
  <div class="photo-cell"><img src="{{ $src }}" alt="Workout"></div>
  @endforeach
</div>
@endif

{{-- QR Code --}}
<div class="qr-section">
  <div style="font-size:10px;color:#A1A1AA;text-transform:uppercase;letter-spacing:2px;margin-bottom:8px;">Scan to view on your phone</div>
  <img src="{{ $qrBase64 }}" width="100" height="100" style="border-radius:6px;border:2px solid #2A2A5A;background:#fff;padding:4px;">
</div>

<div class="footer">Generated by ProgRest · {{ now()->format('M d, Y') }} · Report valid 30 days</div>

</body>
</html>
