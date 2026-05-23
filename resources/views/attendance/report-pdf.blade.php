<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; background: #f8fafc; margin: 0; padding: 24px; }
        .header { margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 28px; }
        .header .meta { margin-top: 8px; color: #4b5563; }
        .card { border-radius: 18px; background: #111827; color: #f8fafc; padding: 18px; margin-bottom: 16px; }
        .metrics { display: flex; gap: 16px; flex-wrap: wrap; }
        .metric { flex: 1 1 180px; border-radius: 14px; background: #1f2937; padding: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { padding: 12px 14px; border: 1px solid #374151; }
        th { background: #111827; color: #f8fafc; text-transform: uppercase; letter-spacing: .04em; font-size: 11px; }
        td { background: #1f2937; color: #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Attendance Report</h1>
        <div class="meta">{{ $user->name }} • {{ now()->format('F Y') }}</div>
    </div>

    <div class="metrics">
        <div class="metric"><strong>Present:</strong> {{ $reportSummary['present'] }}</div>
        <div class="metric"><strong>Late:</strong> {{ $reportSummary['late'] }}</div>
        <div class="metric"><strong>Absent:</strong> {{ $reportSummary['absent'] }}</div>
        <div class="metric"><strong>On Leave:</strong> {{ $reportSummary['on_leave'] }}</div>
        <div class="metric"><strong>Hours:</strong> {{ number_format($reportSummary['hours'], 2) }}h</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Hours</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            @php
                $hours = $record->check_in && $record->check_out ? round(\Illuminate\Support\Carbon::parse($record->check_in)->diffInMinutes(\Illuminate\Support\Carbon::parse($record->check_out)) / 60, 2) : '—';
            @endphp
            <tr>
                <td>{{ $record->date->format('M d, Y') }}</td>
                <td>{{ str_replace('_', ' ', $record->status) }}</td>
                <td>{{ $record->check_in ?? '—' }}</td>
                <td>{{ $record->check_out ?? '—' }}</td>
                <td>{{ is_numeric($hours) ? $hours . 'h' : $hours }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
