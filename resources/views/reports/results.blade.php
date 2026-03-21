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
        <h2>{{ $game->name }} - Match Results</h2>
        <p style="color: #666; font-size: 12px;">
            Game: {{ $game->name }} | Sport: {{ $game->sport?->name }}
        </p>
        <div class="meta">Generated: {{ $generatedAt }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Team 1</th>
                <th></th>
                <th>Team 2</th>
                <th>Venue</th>
                <th>Score</th>
                <th>Winner</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matches as $index => $match)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $match->homeTeam?->name ?? '' }}</td>
                    <td>vs</td>
                    <td>{{ $match->awayTeam?->name ?? '' }}</td>
                    <td>{{ $match->venue ?? '—' }}</td>
                    <td style="text-align: center; font-weight: bold;">
                        @if($match->result)
                            {{ $match->result->score_home }} - {{ $match->result->score_away }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($match->result?->winner_team_id)
                            @if($match->result->winner_team_id === $match->homeTeam?->id)
                                {{ $match->homeTeam?->name }}
                            @else
                                {{ $match->awayTeam?->name }}
                            @endif
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">No matches found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
