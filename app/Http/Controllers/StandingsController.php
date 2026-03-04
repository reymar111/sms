<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Inertia\Inertia;
use Inertia\Response;

class StandingsController extends Controller
{
    public function show(Event $event): Response
    {
        // Load event with standings and games grouped by round
        $standings = $event->standings()
            ->with('team')
            ->orderBy('points', 'desc')
            ->orderByRaw('(goals_for - goals_against) desc')
            ->orderBy('goals_for', 'desc')
            ->get();

        // Group games by round for bracket view
        $gamesByRound = $event->games()
            ->with('homeTeam', 'awayTeam', 'result')
            ->orderBy('round', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('round')
            ->map(fn ($games) => [
                'round' => $games->first()->round,
                'games' => $games->values(),
            ])
            ->values();

        return Inertia::render('Events/Standings', [
            'event' => $event->load('sport'),
            'standings' => $standings,
            'gamesByRound' => $gamesByRound,
        ]);
    }
}
