<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs PDF</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; margin: 0; padding: 24px; }
        h1 { font-size: 20px; margin-bottom: 8px; }
        p { margin: 0 0 12px; font-size: 12px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 8px 10px; text-align: left; font-size: 11px; }
        th { background: #f3f4f6; font-weight: 700; }
        .text-right { text-align: right; }
        .small { font-size: 11px; color: #6b7280; }
    </style>
</head>
<body>
    <h1>Admin Activity Logs</h1>
    <p class="small">Generated: {{ now()->format('M d, Y H:i') }}</p>

    <table>
        <tr>
            <th>Filter</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>Year</td>
            <td>{{ $filters['year'] ?? 'All' }}</td>
        </tr>
        <tr>
            <td>Month</td>
            <td>{{ $filters['month'] ? \Illuminate\Support\Carbon::createFromDate(2000, $filters['month'], 1)->format('F') : 'All' }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Routine</th>
                <th>Date</th>
                <th class="text-right">Duration</th>
                <th class="text-right">XP</th>
                <th class="text-right">Calories</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sessions as $session)
                <tr>
                    <td>{{ $session->user->name }}<br><span class="small">{{ $session->user->email }}</span></td>
                    <td>{{ $session->routine->name }}</td>
                    <td>{{ $session->created_at->format('M d, Y') }}</td>
                    <td class="text-right">{{ $session->durationFormatted() }}</td>
                    <td class="text-right">+{{ $session->xp_earned }}</td>
                    <td class="text-right">{{ $session->calories_burned }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="small">No activity logs match the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
