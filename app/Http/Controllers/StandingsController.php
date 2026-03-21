<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameMatch;
use Inertia\Inertia;
use Inertia\Response;

class StandingsController extends Controller
{
    public function show(Game $game): Response
    {
        $standings = $game->standings()
            ->with('team')
            ->orderBy('points', 'desc')
            ->orderByRaw('(goals_for - goals_against) desc')
            ->orderBy('goals_for', 'desc')
            ->get();

        $matchesByRound = $game->matches()
            ->with('homeTeam', 'awayTeam', 'result')
            ->orderBy('round', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('round')
            ->map(fn ($matches) => [
                'round' => $matches->first()->round,
                'matches' => $matches->values(),
            ])
            ->values();

        return Inertia::render('Games/Standings', [
            'game' => $game->load('sport'),
            'standings' => $standings,
            'matchesByRound' => $matchesByRound,
        ]);
    }
}
