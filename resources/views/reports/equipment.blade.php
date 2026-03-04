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
        <h2>Equipment Inventory Report</h2>
        <div class="meta">Generated: {{ $generatedAt }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Sport</th>
                <th>Quantity</th>
                <th>Condition</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse($equipment as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->sport?->name ?? 'General' }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td>{{ ucfirst($item->condition) }}</td>
                    <td>{{ $item->description ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #999;">No equipment found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
