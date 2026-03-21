<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\MatchResult;
use App\Models\Standing;
use App\Models\User;
use Illuminate\Database\Seeder;

class GameResultSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) return;

        // Get only completed games
        $completedGames = Game::where('status', 'completed')->get();

        foreach ($completedGames as $game) {
            $this->generateResultForGame($game, $admin->id);
        }
    }

    private function generateResultForGame(Game $game, int $adminId): void
    {
        // Each game has only 1 match
        $match = GameMatch::where('game_id', $game->id)->first();
        if (!$match || $match->result) {
            return; // No match or already has result
        }

        // Generate realistic scores (0-4 goals)
        $scoreHome = rand(0, 4);
        $scoreAway = rand(0, 4);

        // Determine winner
        $winnerTeamId = null;
        if ($scoreHome > $scoreAway) {
            $winnerTeamId = $match->team_home_id;
        } elseif ($scoreAway > $scoreHome) {
            $winnerTeamId = $match->team_away_id;
        }

        // Create match result
        MatchResult::create([
            'match_id' => $match->id,
            'score_home' => $scoreHome,
            'score_away' => $scoreAway,
            'winner_team_id' => $winnerTeamId,
            'recorded_by' => $adminId,
            'notes' => 'Seeded match result',
        ]);

        // Update match status to completed
        $match->update(['status' => 'completed']);

        // Create standings for both teams
        Standing::updateOrCreate(
            ['game_id' => $game->id, 'team_id' => $match->team_home_id],
            [
                'played' => 1,
                'wins' => $scoreHome > $scoreAway ? 1 : 0,
                'losses' => $scoreHome < $scoreAway ? 1 : 0,
                'draws' => $scoreHome === $scoreAway ? 1 : 0,
                'points' => $scoreHome > $scoreAway ? 3 : ($scoreHome === $scoreAway ? 1 : 0),
                'goals_for' => $scoreHome,
                'goals_against' => $scoreAway,
            ]
        );

        Standing::updateOrCreate(
            ['game_id' => $game->id, 'team_id' => $match->team_away_id],
            [
                'played' => 1,
                'wins' => $scoreAway > $scoreHome ? 1 : 0,
                'losses' => $scoreAway < $scoreHome ? 1 : 0,
                'draws' => $scoreAway === $scoreHome ? 1 : 0,
                'points' => $scoreAway > $scoreHome ? 3 : ($scoreAway === $scoreHome ? 1 : 0),
                'goals_for' => $scoreAway,
                'goals_against' => $scoreHome,
            ]
        );

        // Set game winner to the team with more points (or home team if draw)
        $gameWinnerId = $scoreHome > $scoreAway ? $match->team_home_id : $match->team_away_id;

        $game->update([
            'winner_team_id' => $gameWinnerId,
            'winner_declared_at' => now()->subDays(rand(1, 5)),
        ]);
    }
}
