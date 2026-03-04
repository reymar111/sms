<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Game;
use App\Models\Standing;
use Illuminate\Support\Facades\DB;

class StandingsService
{
    public function recalculate(Event $event): void
    {
        DB::transaction(function () use ($event) {
            // Reset standings for this event
            Standing::where('event_id', $event->id)->delete();

            // Get all teams that participated in this event
            $teamIds = $event->games()
                ->whereNotNull('team_home_id')
                ->orWhereNotNull('team_away_id')
                ->pluck('team_home_id')
                ->merge($event->games()->pluck('team_away_id'))
                ->filter()
                ->unique()
                ->values();

            // Initialize standings for all teams
            $standings = [];
            foreach ($teamIds as $teamId) {
                $standings[$teamId] = [
                    'event_id' => $event->id,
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

            // Get all completed games with results
            $completedGames = $event->games()
                ->where('status', 'completed')
                ->with('result')
                ->get();

            foreach ($completedGames as $game) {
                if (!$game->result) {
                    continue;
                }

                $homeTeamId = $game->team_home_id;
                $awayTeamId = $game->team_away_id;
                $scoreHome = $game->result->score_home;
                $scoreAway = $game->result->score_away;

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
                    ['event_id' => $standing['event_id'], 'team_id' => $standing['team_id']],
                    $standing
                );
            }
        });
    }

    public function advanceWinner(Game $game): void
    {
        // Only for single elimination bracket
        if ($game->event->format !== 'single_elimination') {
            return;
        }

        if (!$game->result || !$game->result->winner_team_id) {
            return;
        }

        DB::transaction(function () use ($game) {
            // Get all games for this event, sorted by round and id
            $allGames = $game->event->games()
                ->orderBy('round', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            // Find current game's index within its round
            $roundGames = $allGames->filter(fn ($g) => $g->round === $game->round);
            $gameIndexInRound = $roundGames->search(fn ($g) => $g->id === $game->id);

            if ($gameIndexInRound === false) {
                return;
            }

            // Calculate target round and position
            $targetRound = $game->round + 1;
            $targetPosition = intval($gameIndexInRound / 2);
            $isAwaySlot = $gameIndexInRound % 2 === 1;

            // Find or create the next round game at this position
            $nextRoundGames = $allGames->filter(fn ($g) => $g->round === $targetRound);
            $nextGame = $nextRoundGames->get($targetPosition);

            if (!$nextGame) {
                // Create the next round game
                $nextGame = Game::create([
                    'event_id' => $game->event_id,
                    'team_home_id' => null,
                    'team_away_id' => null,
                    'round' => $targetRound,
                    'status' => 'scheduled',
                ]);
            }

            // Assign winner to the appropriate slot
            if ($isAwaySlot) {
                $nextGame->update(['team_away_id' => $game->result->winner_team_id]);
            } else {
                $nextGame->update(['team_home_id' => $game->result->winner_team_id]);
            }

            // If both slots are filled, set status to scheduled
            if ($nextGame->team_home_id && $nextGame->team_away_id) {
                $nextGame->update(['status' => 'scheduled']);
            }
        });
    }
}
