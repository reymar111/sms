<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) return;

        $activeSchoolYear = SchoolYear::where('is_active', true)->first();
        if (!$activeSchoolYear) return;

        $sports = Sport::all();
        if ($sports->isEmpty()) return;

        $teams = Team::with('sport')->get();
        if ($teams->isEmpty()) return;

        // Define 10 games with mixed statuses
        $gameData = [
            // Upcoming Games (3)
            [
                'name' => 'Basketball Championship 2026',
                'status' => 'upcoming',
                'start_date' => now()->addDays(30)->toDateString(),
                'end_date' => now()->addDays(35)->toDateString(),
                'venue' => 'SLCB Main Gym',
                'sport_name' => 'Basketball',
            ],
            [
                'name' => 'Volleyball Tournament Spring',
                'status' => 'upcoming',
                'start_date' => now()->addDays(45)->toDateString(),
                'end_date' => now()->addDays(52)->toDateString(),
                'venue' => 'SLCB Volleyball Court',
                'sport_name' => 'Volleyball',
            ],
            [
                'name' => 'Badminton',
                'status' => 'upcoming',
                'start_date' => now()->addDays(60)->toDateString(),
                'end_date' => now()->addDays(67)->toDateString(),
                'venue' => 'SLCB Sports Field',
                'sport_name' => 'Badminton',
            ],
            [
                'name' => 'Basketball Invitational',
                'status' => 'upcoming',
                'start_date' => now()->addDays(75)->toDateString(),
                'end_date' => now()->addDays(82)->toDateString(),
                'venue' => 'SLCB Main Gym',
                'sport_name' => 'Basketball',
            ],

            // Ongoing Games (3)
            [
                'name' => 'Volleyball League March',
                'status' => 'ongoing',
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->addDays(10)->toDateString(),
                'venue' => 'SLCB Volleyball Court',
                'sport_name' => 'Volleyball',
            ],
            [
                'name' => 'Badminton Open Tournament',
                'status' => 'ongoing',
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->addDays(5)->toDateString(),
                'venue' => 'SLCB Sports Field',
                'sport_name' => 'Badminton',
            ],
            [
                'name' => 'Basketball Friendly',
                'status' => 'ongoing',
                'start_date' => now()->subDays(3)->toDateString(),
                'end_date' => now()->addDays(12)->toDateString(),
                'venue' => 'SLCB Main Gym',
                'sport_name' => 'Basketball',
            ],

            // Completed Games (3)
            [
                'name' => 'Inter-Department Basketball',
                'status' => 'completed',
                'start_date' => now()->subDays(60)->toDateString(),
                'end_date' => now()->subDays(55)->toDateString(),
                'venue' => 'SLCB Main Gym',
                'sport_name' => 'Basketball',
            ],
            [
                'name' => 'Volleyball Championship 2025',
                'status' => 'completed',
                'start_date' => now()->subDays(45)->toDateString(),
                'end_date' => now()->subDays(38)->toDateString(),
                'venue' => 'SLCB Volleyball Court',
                'sport_name' => 'Volleyball',
            ],
            [
                'name' => 'Badminton Winter Cup',
                'status' => 'completed',
                'start_date' => now()->subDays(30)->toDateString(),
                'end_date' => now()->subDays(25)->toDateString(),
                'venue' => 'SLCB Sports Field',
                'sport_name' => 'Badminton',
            ],
        ];

        // Create games
        foreach ($gameData as $gameItem) {
            $sport = $sports->firstWhere('name', $gameItem['sport_name']);
            if (!$sport) continue;

            $createdGame = Game::create([
                'name' => $gameItem['name'],
                'sport_id' => $sport->id,
                'start_date' => $gameItem['start_date'],
                'end_date' => $gameItem['end_date'],
                'venue' => $gameItem['venue'],
                'status' => $gameItem['status'],
                'created_by' => $admin->id,
                'school_year_id' => $activeSchoolYear->id,
            ]);

            // Assign winner for completed games
            if ($gameItem['status'] === 'completed') {
                $teamWithSport = $teams->where('sport_id', $sport->id)->random();
                $createdGame->update([
                    'winner_team_id' => $teamWithSport->id,
                    'winner_declared_at' => now()->subDays(rand(1, 5)),
                ]);
            }
        }
    }
}
