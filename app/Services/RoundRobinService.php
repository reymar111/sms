<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Game;
use Illuminate\Support\Facades\DB;

class RoundRobinService
{
    public function generate(Event $event, array $teamIds): void
    {
        $n = count($teamIds);

        // If odd number of teams, add null (BYE)
        if ($n % 2 !== 0) {
            $teamIds[] = null;
            $n++;
        }

        $games = [];

        // Round-robin: $n - 1 rounds for $n teams
        for ($round = 1; $round < $n; $round++) {
            // Fix first team, rotate the rest
            $rotated = $this->rotateTeams($teamIds, $round);

            // Pair up teams for this round
            for ($i = 0; $i < $n / 2; $i++) {
                $homeTeamId = $rotated[$i];
                $awayTeamId = $rotated[$n - 1 - $i];

                // Skip BYE matchups (where one or both are null)
                if (!is_null($homeTeamId) && !is_null($awayTeamId)) {
                    $games[] = [
                        'event_id' => $event->id,
                        'team_home_id' => $homeTeamId,
                        'team_away_id' => $awayTeamId,
                        'round' => $round,
                        'status' => 'scheduled',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        DB::transaction(function () use ($games) {
            Game::insert($games);
        });
    }

    private function rotateTeams(array $teams, int $round): array
    {
        $n = count($teams);

        // First element stays fixed
        $fixed = [$teams[0]];

        // Rotate the rest
        $rest = array_slice($teams, 1);

        // Rotate left by ($round - 1) positions
        $rotateBy = ($round - 1) % ($n - 1);
        $rest = array_merge(
            array_slice($rest, $rotateBy),
            array_slice($rest, 0, $rotateBy)
        );

        return array_merge($fixed, $rest);
    }
}
