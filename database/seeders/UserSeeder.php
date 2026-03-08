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
        $badminton   = Sport::firstOrCreate(['name' => 'Badminton'],   ['description' => null]);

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
            'password'          => Hash::make('12345678'),
            'role'              => 'admin',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Create coaches with realistic names and sport associations
        $coachData = [
            [
                'name' => 'Ramon Gutierrez',
                'email' => 'ramon.gutierrez@slcb.edu.ph',
                'sport' => 'Basketball',
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria.santos@slcb.edu.ph',
                'sport' => 'Volleyball',
            ],
            [
                'name' => 'Carlos Reyes',
                'email' => 'carlos.reyes@slcb.edu.ph',
                'sport' => 'Badminton',
            ],
        ];

        $coaches = [];
        foreach ($coachData as $data) {
            $coaches[] = User::create([
                'name'              => $data['name'],
                'email'             => $data['email'],
                'password'          => Hash::make('12345678'),
                'role'              => 'coach',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);
        }

        // Assign coaches to programs (create teams)
        $sports = [$basketball, $volleyball, $badminton];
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

        // Realistic Filipino names
        $firstNames = [
            'Maria', 'Juan', 'Francisco', 'Rosa', 'Antonio', 'Angelina', 'Miguel', 'Carmen',
            'Fernando', 'Lucia', 'Manuel', 'Elena', 'Carlos', 'Josephine', 'Ramon', 'Victoria',
            'Luis', 'Margarita', 'Pedro', 'Francisca', 'Diego', 'Rosario', 'Angel', 'Lourdes',
            'Eduardo', 'Soledad', 'Roberto', 'Pilar', 'Ricardo', 'Consuelo', 'Salvador', 'Amparo',
            'Ruben', 'Dolores', 'Hector', 'Concepcion', 'Arturo', 'Juana', 'Gilberto', 'Matilda',
            'Julio', 'Antonia', 'Benito', 'Francisca', 'Enrique', 'Magdalena', 'Emilio', 'Estela',
            'Vicente', 'Aurelia', 'Alejandro', 'Esperanza', 'Leonardo', 'Perpetua', 'Moises', 'Salvadora',
            'Pablo', 'Remedios', 'Sergio', 'Merced', 'Andres', 'Mariana', 'Oscar', 'Trinidad',
        ];

        $lastNames = [
            'Santos', 'Garcia', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Perez',
            'Fernandez', 'Cruz', 'Moreno', 'Gutierrez', 'Soto', 'Dominguez', 'Medina', 'Flores',
            'Jimenez', 'Ramos', 'Castillo', 'Ramirez', 'Vargas', 'Reyes', 'Cortes', 'Suarez',
            'Vega', 'Cabrera', 'Molina', 'Rojas', 'Quintero', 'Pena', 'Navarro', 'Salazar',
            'Delgado', 'Herrera', 'Acosta', 'Sanchez', 'Deleon', 'Guerrero', 'Campos', 'Ochoa',
            'Pacheco', 'Guzman', 'Salinas', 'Velasco', 'Ibarra', 'Murillo', 'Aguilar', 'Otero',
        ];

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
                $firstName = $firstNames[array_rand($firstNames)];
                $lastName = $lastNames[array_rand($lastNames)];
                $athleteName = "{$firstName} {$lastName}";
                $emailBase = strtolower(str_replace(' ', '', $athleteName));

                $athlete = Athlete::create([
                    'name'           => $athleteName,
                    'email'          => "{$emailBase}{$athleteCounter}@slcb.edu.ph",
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
