<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; font-size: 18px; margin-top: 20px; }
        .meta { color: #666; font-size: 12px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        thead { background-color: #f5f5f5; }
        th { padding: 10px; text-align: left; border: 1px solid #ddd; font-weight: bold; }
        td { padding: 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SLCB Sports Management System</h1>
        <h2>Athlete Report</h2>
        <div class="meta">Generated: {{ $generatedAt }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Year Level</th>
                <th>Sport</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($athletes as $athlete)
                <tr>
                    <td>{{ $athlete->user->name }}</td>
                    <td>{{ $athlete->user->email }}</td>
                    <td>{{ $athlete->department }}</td>
                    <td>{{ $athlete->year_level }}</td>
                    <td>{{ $athlete->sport?->name ?? '—' }}</td>
                    <td>{{ ucfirst($athlete->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No athletes found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
