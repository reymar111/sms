<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = Game::all();

        foreach ($games as $game) {
            // Get teams for this sport
            $teamsForSport = Team::where('sport_id', $game->sport_id)->get();

            if ($teamsForSport->count() < 2) {
                continue; // Need at least 2 teams
            }

            // Get 2 random teams from the sport
            $selectedTeams = $teamsForSport->random(2);
            $homeTeam = $selectedTeams[0];
            $awayTeam = $selectedTeams[1];

            // Create a single match for this game
            GameMatch::create([
                'game_id' => $game->id,
                'team_home_id' => $homeTeam->id,
                'team_away_id' => $awayTeam->id,
                'round' => 1,
                'scheduled_at' => $game->start_date,
                'venue' => $game->venue,
                'status' => 'scheduled',
            ]);
        }
    }
}
