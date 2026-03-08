<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Game;
use App\Models\GameResult;
use App\Models\Standing;
use App\Models\User;
use Illuminate\Database\Seeder;

class GameResultSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) return;

        // Get only completed events
        $completedEvents = Event::where('status', 'completed')->get();

        foreach ($completedEvents as $event) {
            $this->generateResultForEvent($event, $admin->id);
        }
    }

    private function generateResultForEvent(Event $event, int $adminId): void
    {
        // Each event has only 1 game
        $game = Game::where('event_id', $event->id)->first();
        if (!$game || $game->result) {
            return; // No game or already has result
        }

        // Generate realistic scores (0-4 goals)
        $scoreHome = rand(0, 4);
        $scoreAway = rand(0, 4);

        // Determine winner
        $winnerTeamId = null;
        if ($scoreHome > $scoreAway) {
            $winnerTeamId = $game->team_home_id;
        } elseif ($scoreAway > $scoreHome) {
            $winnerTeamId = $game->team_away_id;
        }

        // Create game result
        GameResult::create([
            'game_id' => $game->id,
            'score_home' => $scoreHome,
            'score_away' => $scoreAway,
            'winner_team_id' => $winnerTeamId,
            'recorded_by' => $adminId,
            'notes' => 'Seeded game result',
        ]);

        // Update game status to completed
        $game->update(['status' => 'completed']);

        // Create standings for both teams
        Standing::updateOrCreate(
            ['event_id' => $event->id, 'team_id' => $game->team_home_id],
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
            ['event_id' => $event->id, 'team_id' => $game->team_away_id],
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

        // Set event winner to the team with more points (or home team if draw)
        $eventWinnerId = $scoreHome > $scoreAway ? $game->team_home_id : $game->team_away_id;

        $event->update([
            'winner_team_id' => $eventWinnerId,
            'winner_declared_at' => now()->subDays(rand(1, 5)),
        ]);
    }
}
