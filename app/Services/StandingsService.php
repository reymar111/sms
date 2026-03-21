<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Standing;
use Illuminate\Support\Facades\DB;

class StandingsService
{
    public function recalculate(Game $game): void
    {
        DB::transaction(function () use ($game) {
            // Reset standings for this game
            Standing::where('game_id', $game->id)->delete();

            // Get all teams that participated in this game
            $teamIds = $game->matches()
                ->whereNotNull('team_home_id')
                ->orWhereNotNull('team_away_id')
                ->pluck('team_home_id')
                ->merge($game->matches()->pluck('team_away_id'))
                ->filter()
                ->unique()
                ->values();

            // Initialize standings for all teams
            $standings = [];
            foreach ($teamIds as $teamId) {
                $standings[$teamId] = [
                    'game_id' => $game->id,
                    'team_id' => $teamId,
                    'played' => 0,
                    'wins' => 0,
                    'losses' => 0,
                    'draws' => 0,
                    'points' => 0,
                    'goals_for' => 0,
                    'goals_against' => 0,
                ];
            }

            // Get all completed matches with results
            $completedMatches = $game->matches()
                ->where('status', 'completed')
                ->with('result')
                ->get();

            foreach ($completedMatches as $match) {
                if (!$match->result) {
                    continue;
                }

                $homeTeamId = $match->team_home_id;
                $awayTeamId = $match->team_away_id;
                $scoreHome = $match->result->score_home;
                $scoreAway = $match->result->score_away;

                // Update home team
                if ($homeTeamId && isset($standings[$homeTeamId])) {
                    $standings[$homeTeamId]['played']++;
                    $standings[$homeTeamId]['goals_for'] += $scoreHome;
                    $standings[$homeTeamId]['goals_against'] += $scoreAway;

                    if ($scoreHome > $scoreAway) {
                        $standings[$homeTeamId]['wins']++;
                        $standings[$homeTeamId]['points'] += 3;
                    } elseif ($scoreHome < $scoreAway) {
                        $standings[$homeTeamId]['losses']++;
                    } else {
                        $standings[$homeTeamId]['draws']++;
                        $standings[$homeTeamId]['points'] += 1;
                    }
                }

                // Update away team
                if ($awayTeamId && isset($standings[$awayTeamId])) {
                    $standings[$awayTeamId]['played']++;
                    $standings[$awayTeamId]['goals_for'] += $scoreAway;
                    $standings[$awayTeamId]['goals_against'] += $scoreHome;

                    if ($scoreAway > $scoreHome) {
                        $standings[$awayTeamId]['wins']++;
                        $standings[$awayTeamId]['points'] += 3;
                    } elseif ($scoreAway < $scoreHome) {
                        $standings[$awayTeamId]['losses']++;
                    } else {
                        $standings[$awayTeamId]['draws']++;
                        $standings[$awayTeamId]['points'] += 1;
                    }
                }
            }

            // Upsert all standings
            foreach ($standings as $standing) {
                Standing::updateOrCreate(
                    ['game_id' => $standing['game_id'], 'team_id' => $standing['team_id']],
                    $standing
                );
            }
        });
    }

    public function advanceWinner(GameMatch $match): void
    {
        // Only advance if match has a winner
        if (!$match->result || !$match->result->winner_team_id) {
            return;
        }

        DB::transaction(function () use ($match) {
            // Get all matches for this game, sorted by round and id
            $allMatches = $match->game->matches()
                ->orderBy('round', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            // Find current match's index within its round
            $roundMatches = $allMatches->filter(fn ($m) => $m->round === $match->round);
            $matchIndexInRound = $roundMatches->search(fn ($m) => $m->id === $match->id);

            if ($matchIndexInRound === false) {
                return;
            }

            // Calculate target round and position
            $targetRound = $match->round + 1;
            $targetPosition = intval($matchIndexInRound / 2);
            $isAwaySlot = $matchIndexInRound % 2 === 1;

            // Find or create the next round match at this position
            $nextRoundMatches = $allMatches->filter(fn ($m) => $m->round === $targetRound);
            $nextMatch = $nextRoundMatches->get($targetPosition);

            if (!$nextMatch) {
                // Create the next round match
                $nextMatch = GameMatch::create([
                    'game_id' => $match->game_id,
                    'team_home_id' => null,
                    'team_away_id' => null,
                    'round' => $targetRound,
                    'status' => 'scheduled',
                ]);
            }

            // Assign winner to the appropriate slot
            if ($isAwaySlot) {
                $nextMatch->update(['team_away_id' => $match->result->winner_team_id]);
            } else {
                $nextMatch->update(['team_home_id' => $match->result->winner_team_id]);
            }

            // If both slots are filled, set status to scheduled
            if ($nextMatch->team_home_id && $nextMatch->team_away_id) {
                $nextMatch->update(['status' => 'scheduled']);
            }
        });
    }
}
