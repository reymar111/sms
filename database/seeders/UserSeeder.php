<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Department;
use App\Models\Program;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create departments
        $departments = [
            'cics' => Department::firstOrCreate(['name' => 'College of Information and Computing Sciences']),
            'cba'  => Department::firstOrCreate(['name' => 'College of Arts and Sciences']),
            'coed' => Department::firstOrCreate(['name' => 'College of Education']),
            'ccje' => Department::firstOrCreate(['name' => 'College of Criminal Justice Education']),
            'gs'   => Department::firstOrCreate(['name' => 'Graduate School']),
        ];

        // Create programs (only extract variables for those used in athlete creation)
        $bsit = Program::firstOrCreate(
            ['name' => 'BSIT - Bachelor of Science in Information Technology'],
            ['department_id' => $departments['cics']->id]
        );
        $bsba = Program::firstOrCreate(
            ['name' => 'AB-POLSCI - Bachelor of Arts in Political Science'],
            ['department_id' => $departments['cba']->id]
        );
        $bsn = Program::firstOrCreate(
            ['name' => 'BSED major in Biological Sciences'],
            ['department_id' => $departments['coed']->id]
        );

        // Batch create remaining programs
        foreach ([
            ['name' => 'AB-ENG - Bachelor of Arts in English', 'dept' => 'cba'],
            ['name' => 'BSED major in English', 'dept' => 'coed'],
            ['name' => 'BSED major in Filipino', 'dept' => 'coed'],
            ['name' => 'BSED major in Mathematics', 'dept' => 'coed'],
            ['name' => 'Unit Earners', 'dept' => 'coed'],
            ['name' => 'BSCRIM - Bachelor of Science in Criminology', 'dept' => 'ccje'],
            ['name' => 'MAED - Administration and Supervision', 'dept' => 'gs'],
            ['name' => 'MAED - English', 'dept' => 'gs'],
            ['name' => 'MAED - Filipino', 'dept' => 'gs'],
            ['name' => 'MPA - Master in Public Administration', 'dept' => 'gs'],
        ] as $prog) {
            Program::firstOrCreate(['name' => $prog['name']], ['department_id' => $departments[$prog['dept']]->id]);
        }

        // Create sample sports (only if none exist)
        $basketball = Sport::firstOrCreate(['name' => 'Basketball'], ['description' => null]);
        $volleyball = Sport::firstOrCreate(['name' => 'Volleyball'], ['description' => null]);
        $football   = Sport::firstOrCreate(['name' => 'Football'],   ['description' => null]);

        // Create school years
        SchoolYear::create([
            'name' => '2024-2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        SchoolYear::create([
            'name' => '2025-2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        // Create 1 admin user
        User::create([
            'name'              => 'Admin User',
            'email'             => 'admin@slcb.edu.ph',
            'password'          => Hash::make('admin1234'),
            'role'              => 'admin',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 2 coach users
        $coach1 = User::create([
            'name'              => 'Coach One',
            'email'             => 'coach1@slcb.edu.ph',
            'password'          => Hash::make('coach1234'),
            'role'              => 'coach',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        $coach2 = User::create([
            'name'              => 'Coach Two',
            'email'             => 'coach2@slcb.edu.ph',
            'password'          => Hash::make('coach1234'),
            'role'              => 'coach',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Assign 1 coach to each program (create teams)
        $coaches = [$coach1, $coach2];
        $sports = [$basketball, $volleyball, $football];
        $programs = Program::all();
        $coachIndex = 0;

        foreach ($programs as $program) {
            $coach = $coaches[$coachIndex % count($coaches)];
            $sport = $sports[$coachIndex % count($sports)];

            Team::create([
                'name' => "{$program->name} Team",
                'sport_id' => $sport->id,
                'coach_id' => $coach->id,
                'description' => "Team for {$program->name} program",
            ]);

            $coachIndex++;
        }

        // Get the active school year for athletes
        $activeSchoolYear = SchoolYear::where('is_active', true)->first();

        // Create 5 athletes per program and assign to teams
        $yearLevels = ['1st', '2nd', '3rd', '4th'];
        $statuses = ['approved', 'approved', 'approved', 'pending'];
        $athleteCounter = 0;

        foreach ($programs as $index => $program) {
            // Get the team for this program
            $team = Team::where('name', "{$program->name} Team")->first();
            if (!$team) continue;

            // Create 5 athletes per program
            for ($i = 1; $i <= 5; $i++) {
                $athleteCounter++;
                $athlete = Athlete::create([
                    'name'           => "Student {$athleteCounter} ({$program->name})",
                    'email'          => "student{$athleteCounter}@slcb.edu.ph",
                    'program_id'     => $program->id,
                    'year_level'     => $yearLevels[($athleteCounter - 1) % count($yearLevels)],
                    'status'         => $statuses[($athleteCounter - 1) % count($statuses)],
                    'school_year_id' => $activeSchoolYear->id,
                ]);

                // Assign to team's sport + randomly 1 additional sport (50% chance)
                $athleteSports = [$team->sport_id];
                if (rand(0, 1) === 1) {
                    $randomSport = $sports[array_rand($sports)];
                    if ($randomSport->id !== $team->sport_id) {
                        $athleteSports[] = $randomSport->id;
                    }
                }
                $athlete->sports()->attach($athleteSports);

                // Assign to team
                $team->athletes()->attach($athlete->id);
            }
        }
    }
}
