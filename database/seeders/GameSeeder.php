<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Game;
use App\Models\Team;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $events = Event::all();

        foreach ($events as $event) {
            // Get teams for this sport
            $teamsForSport = Team::where('sport_id', $event->sport_id)->get();

            if ($teamsForSport->count() < 2) {
                continue; // Need at least 2 teams
            }

            // Get 2 random teams from the sport
            $selectedTeams = $teamsForSport->random(2);
            $homeTeam = $selectedTeams[0];
            $awayTeam = $selectedTeams[1];

            // Create a single game for this event
            Game::create([
                'event_id' => $event->id,
                'team_home_id' => $homeTeam->id,
                'team_away_id' => $awayTeam->id,
                'round' => 1,
                'scheduled_at' => $event->start_date,
                'venue' => $event->venue,
                'status' => 'scheduled',
            ]);
        }
    }
}
