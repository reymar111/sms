<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameMatch;
use Illuminate\Support\Facades\DB;

class BracketService
{
    public function generate(Game $game, array $teamIds): void
    {
        // Shuffle teams for random seeding
        shuffle($teamIds);

        // If odd number of teams, add null (BYE)
        if (count($teamIds) % 2 !== 0) {
            $teamIds[] = null;
        }

        // Create Round 1 matches by pairing teams
        $matches = [];
        $scheduleTime = $game->start_date ? clone $game->start_date : now();

        for ($i = 0; $i < count($teamIds); $i += 2) {
            $homeTeamId = $teamIds[$i];
            $awayTeamId = $teamIds[$i + 1];

            // Check if this is a BYE matchup (one team is null)
            $isBye = is_null($homeTeamId) || is_null($awayTeamId);
            $winnerTeamId = $isBye ? ($homeTeamId ?? $awayTeamId) : null;

            // Space out matches by 2 hours each
            $matchScheduleTime = (clone $scheduleTime)->addHours(($i / 2) * 2);

            $matches[] = [
                'game_id' => $game->id,
                'team_home_id' => $homeTeamId,
                'team_away_id' => $awayTeamId,
                'round' => 1,
                'scheduled_at' => $matchScheduleTime,
                'venue' => $game->venue,
                'status' => $isBye ? 'completed' : 'scheduled',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::transaction(function () use ($matches) {
            GameMatch::insert($matches);
        });
    }

    public function advanceWinner(GameMatch $match): void
    {
        (new StandingsService())->advanceWinner($match);
    }
}
