<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>
<body style="margin:0;padding:0;background:#0D0D1A;font-family:'Segoe UI',Arial,sans-serif;color:#fff;">
<div style="max-width:560px;margin:0 auto;padding:24px 16px;">

  {{-- Header --}}
  <div style="background:#13132B;border:1px solid #2A2A5A;border-top:3px solid #7C3AED;border-radius:12px;padding:24px;margin-bottom:16px;text-align:center;">
    <div style="font-size:28px;margin-bottom:6px;">⚡</div>
    <div style="font-size:20px;font-weight:700;letter-spacing:4px;color:#A78BFA;">PROGREST</div>
    <div style="font-size:12px;color:#A1A1AA;margin-top:4px;">Mission Complete</div>
  </div>

  {{-- Body --}}
  <div style="background:#13132B;border:1px solid #2A2A5A;border-radius:12px;padding:24px;margin-bottom:16px;">
    <p style="font-size:18px;font-weight:700;margin-bottom:4px;">
      Well done, {{ $session->user->name }}! 🏆
    </p>
    <p style="color:#A1A1AA;font-size:13px;margin-bottom:20px;">
      You have completed your mission. Your power grows stronger.
    </p>

    {{-- Mission info --}}
    <div style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:10px;padding:16px;margin-bottom:16px;">
      <div style="font-size:10px;text-transform:uppercase;letter-spacing:2px;color:#A78BFA;margin-bottom:8px;">Mission Details</div>
      <table style="width:100%;border-collapse:collapse;">
        <tr>
          <td style="padding:5px 0;color:#A1A1AA;font-size:13px;">Routine</td>
          <td style="padding:5px 0;text-align:right;font-weight:600;font-size:13px;">{{ $session->routine->name }}</td>
        </tr>
        <tr>
          <td style="padding:5px 0;color:#A1A1AA;font-size:13px;">Date</td>
          <td style="padding:5px 0;text-align:right;font-size:13px;">{{ $session->completed_at?->format('M d, Y · g:i A') }}</td>
        </tr>
        <tr>
          <td style="padding:5px 0;color:#A1A1AA;font-size:13px;">Duration</td>
          <td style="padding:5px 0;text-align:right;font-size:13px;">{{ $session->durationFormatted() }}</td>
        </tr>
        <tr>
          <td style="padding:5px 0;color:#A1A1AA;font-size:13px;">Sets Completed</td>
          <td style="padding:5px 0;text-align:right;font-size:13px;">{{ $session->total_sets_completed }}</td>
        </tr>
        <tr>
          <td style="padding:5px 0;color:#A1A1AA;font-size:13px;">Calories Burned</td>
          <td style="padding:5px 0;text-align:right;color:#FB923C;font-weight:700;font-size:13px;">{{ $session->calories_burned }} kcal</td>
        </tr>
      </table>
    </div>

    {{-- XP block --}}
    <div style="background:#0D0D1A;border:1px solid #2A2A5A;border-radius:10px;padding:16px;text-align:center;">
      <div style="font-size:10px;text-transform:uppercase;letter-spacing:2px;color:#A1A1AA;margin-bottom:8px;">XP Awarded</div>
      <div style="font-size:32px;font-weight:700;color:#FBBF24;">+{{ $session->xp_earned }}</div>
      <div style="font-size:12px;color:#A1A1AA;margin-top:4px;">
        Total XP: <strong style="color:#fff;">{{ number_format($session->user->xp) }}</strong>
        &nbsp;·&nbsp;
        Rank: <strong style="color:#A78BFA;">{{ $session->user->rank }}</strong>
      </div>
      @if($session->user->nextRank())
      <div style="font-size:11px;color:#A1A1AA;margin-top:6px;">
        {{ number_format($session->user->xpToNextRank()) }} XP until Rank {{ $session->user->nextRank() }}
      </div>
      @endif
    </div>
  </div>

  <p style="text-align:center;font-size:13px;font-style:italic;color:#A1A1AA;margin-bottom:16px;">
    "The path of a thousand miles begins with a single rep."
  </p>

  <div style="text-align:center;color:#A1A1AA;font-size:10px;">
    ProgRest · You received this because you completed a workout session.
  </div>
</div>
</body>
</html>
