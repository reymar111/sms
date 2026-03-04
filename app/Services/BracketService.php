<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Game;
use Illuminate\Support\Facades\DB;

class BracketService
{
    public function generate(Event $event, array $teamIds): void
    {
        // Shuffle teams for random seeding
        shuffle($teamIds);

        // If odd number of teams, add null (BYE)
        if (count($teamIds) % 2 !== 0) {
            $teamIds[] = null;
        }

        // Create Round 1 games by pairing teams
        $games = [];
        for ($i = 0; $i < count($teamIds); $i += 2) {
            $homeTeamId = $teamIds[$i];
            $awayTeamId = $teamIds[$i + 1];

            // Check if this is a BYE matchup (one team is null)
            $isBye = is_null($homeTeamId) || is_null($awayTeamId);
            $winnerTeamId = $isBye ? ($homeTeamId ?? $awayTeamId) : null;

            $games[] = [
                'event_id' => $event->id,
                'team_home_id' => $homeTeamId,
                'team_away_id' => $awayTeamId,
                'round' => 1,
                'status' => $isBye ? 'completed' : 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::transaction(function () use ($games) {
            Game::insert($games);
        });
    }

    public function advanceWinner(Game $game): void
    {
        (new StandingsService())->advanceWinner($game);
    }
}

