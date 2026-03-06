<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; font-size: 18px; margin-top: 10px; }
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
        <h2>{{ $event->name }} - Game Results</h2>
        <p style="color: #666; font-size: 12px;">
            Event: {{ $event->name }} | Sport: {{ $event->sport?->name }} | Format: {{ ucfirst(str_replace('_', ' ', $event->format)) }}
        </p>
        <div class="meta">Generated: {{ $generatedAt }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Team 1</th>
                <th>Team 2</th>
                <th>Venue</th>
                <th>Score</th>
                <th>Winner</th>
            </tr>
        </thead>
        <tbody>
            @forelse($games as $index => $game)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $game->homeTeam?->name ?? 'BYE' }}</td>
                    <td>{{ $game->awayTeam?->name ?? 'BYE' }}</td>
                    <td>{{ $game->venue ?? '—' }}</td>
                    <td style="text-align: center; font-weight: bold;">
                        @if($game->result)
                            {{ $game->result->score_home }} - {{ $game->result->score_away }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($game->result?->winner_team_id)
                            @if($game->result->winner_team_id === $game->homeTeam?->id)
                                {{ $game->homeTeam?->name }}
                            @else
                                {{ $game->awayTeam?->name }}
                            @endif
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No games found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
