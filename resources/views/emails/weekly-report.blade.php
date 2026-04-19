<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#0D0D1A;font-family:'Segoe UI',Arial,sans-serif;color:#fff;">
<div style="max-width:560px;margin:0 auto;padding:24px 16px;">

  <div style="background:#13132B;border:1px solid #2A2A5A;border-top:3px solid #7C3AED;border-radius:12px;padding:24px;margin-bottom:16px;text-align:center;">
    <div style="font-size:28px;margin-bottom:6px;">⚡</div>
    <div style="font-size:20px;font-weight:700;letter-spacing:4px;color:#A78BFA;">PROGREST</div>
    <div style="font-size:12px;color:#A1A1AA;margin-top:4px;">Weekly Report · {{ $report->week_start->format('M d') }} — {{ $report->week_end->format('M d, Y') }}</div>
  </div>

  <div style="background:#13132B;border:1px solid #2A2A5A;border-radius:12px;padding:24px;margin-bottom:16px;">
    <p style="font-size:18px;font-weight:700;margin-bottom:8px;">{{ $report->user->name }}, here's your weekly recap! 💪</p>
    <p style="color:#A1A1AA;font-size:13px;margin-bottom:20px;line-height:1.6;">
      Another week in the books. You are currently <strong style="color:#A78BFA;">Rank {{ $report->user->rank }}</strong>
      with <strong style="color:#FBBF24;">{{ number_format($report->user->xp) }} total XP</strong>.
      @if($report->user->nextRank())
      Only <strong style="color:#fff;">{{ number_format($report->user->xpToNextRank()) }} XP</strong> stands between you and Rank {{ $report->user->nextRank() }}. Keep pushing.
      @else
      You have reached the maximum rank. Legendary status achieved.
      @endif
    </p>

    {{-- Stats --}}
    <table style="width:100%;border-collapse:separate;border-spacing:6px;">
      <tr>
        <td style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:8px;padding:12px 8px;text-align:center;width:20%;">
          <div style="font-size:20px;font-weight:700;color:#FBBF24;">{{ $report->total_sessions }}</div>
          <div style="font-size:9px;color:#A1A1AA;text-transform:uppercase;letter-spacing:1px;margin-top:2px;">Sessions</div>
        </td>
        <td style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:8px;padding:12px 8px;text-align:center;width:20%;">
          <div style="font-size:20px;font-weight:700;color:#A78BFA;">+{{ number_format($report->total_xp_earned) }}</div>
          <div style="font-size:9px;color:#A1A1AA;text-transform:uppercase;letter-spacing:1px;margin-top:2px;">XP Earned</div>
        </td>
        <td style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:8px;padding:12px 8px;text-align:center;width:20%;">
          <div style="font-size:20px;font-weight:700;color:#fff;">{{ $report->total_sets }}</div>
          <div style="font-size:9px;color:#A1A1AA;text-transform:uppercase;letter-spacing:1px;margin-top:2px;">Total Sets</div>
        </td>
        <td style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:8px;padding:12px 8px;text-align:center;width:20%;">
          <div style="font-size:20px;font-weight:700;color:#FB923C;">{{ $report->total_calories }}</div>
          <div style="font-size:9px;color:#A1A1AA;text-transform:uppercase;letter-spacing:1px;margin-top:2px;">Calories</div>
        </td>
        <td style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:8px;padding:12px 8px;text-align:center;width:20%;">
          <div style="font-size:20px;font-weight:700;color:#38BDF8;">{{ $report->avgDurationFormatted() }}</div>
          <div style="font-size:9px;color:#A1A1AA;text-transform:uppercase;letter-spacing:1px;margin-top:2px;">Avg Dur.</div>
        </td>
      </tr>
    </table>

    @if($report->qr_code_path && Storage::disk('public')->exists($report->qr_code_path))
    <div style="text-align:center;margin-top:20px;padding:16px;background:#0D0D1A;border:1px solid #2A2A5A;border-radius:10px;">
      <div style="font-size:10px;color:#A1A1AA;text-transform:uppercase;letter-spacing:2px;margin-bottom:8px;">View full report on your phone</div>
      <img src="{{ Storage::disk('public')->url($report->qr_code_path) }}" width="90" height="90"
           style="border-radius:6px;border:2px solid #2A2A5A;background:#fff;padding:4px;" alt="QR Code">
    </div>
    @endif

    <p style="margin-top:16px;font-size:12px;color:#A1A1AA;">
      📎 Your full weekly report PDF is attached to this email.
    </p>
  </div>

  <p style="text-align:center;font-size:13px;font-style:italic;color:#A1A1AA;margin-bottom:16px;">
    "Every set you complete is a vote for the person you are becoming."
  </p>

  <div style="text-align:center;color:#A1A1AA;font-size:10px;">
    ProgRest · Weekly reports are sent every Sunday at midnight.
  </div>
</div>
</body>
</html>
