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
        // Create the 4 competing departments
        $departments = [
            'cics' => Department::firstOrCreate(['name' => 'College of Information and Computing Sciences']),
            'coed'  => Department::firstOrCreate(['name' => 'College of Education']),
            'ccje'  => Department::firstOrCreate(['name' => 'College of Criminal Justice Education']),
            'cas'  => Department::firstOrCreate(['name' => 'College of Arts and Sciences']),
            'gsp'  => Department::firstOrCreate(['name' => 'Graduate School Programs']),
        ];

        // Create programs
        Program::firstOrCreate(
            ['name' => 'BSIT - Bachelor of Science in Information Technology'],
            ['department_id' => $departments['cics']->id]
        );
        Program::firstOrCreate(
            ['name' => 'BSED - Bachelor of Secondary Education'],
            ['department_id' => $departments['coed']->id]
        );
        Program::firstOrCreate(
            ['name' => 'BEED - Bachelor Elementary Education'],
            ['department_id' => $departments['coed']->id]
        );
        Program::firstOrCreate(
            ['name' => 'UE - Unit Earners'],
            ['department_id' => $departments['coed']->id]
        );
        Program::firstOrCreate(
            ['name' => 'BSN - Bachelor of Science in Criminology'],
            ['department_id' => $departments['ccje']->id]
        );
        Program::firstOrCreate(
            ['name' => 'AB-ENG - Bachelor of Arts Major in English'],
            ['department_id' => $departments['cas']->id]
        );
        Program::firstOrCreate(
            ['name' => 'AB-POLSCI - Bachelor of Arts Major in Political Science'],
            ['department_id' => $departments['cas']->id]
        );
        Program::firstOrCreate(
            ['name' => 'MAED - Master of Arts in Education'],
            ['department_id' => $departments['gsp']->id]
        );
        Program::firstOrCreate(
            ['name' => 'MAED - Master of in Public Administration'],
            ['department_id' => $departments['gsp']->id]
        );

        // Create sports with max_athletes
        $mobileLegends = Sport::firstOrCreate(['name' => 'Mobile Legends'], ['description' => null, 'max_athletes' => 5]);
        $volleyball    = Sport::firstOrCreate(['name' => 'Volleyball'],     ['description' => null, 'max_athletes' => 5]);
        $runner        = Sport::firstOrCreate(['name' => 'Runner'],         ['description' => null, 'max_athletes' => 5]);
        $highJump      = Sport::firstOrCreate(['name' => 'High Jump'],      ['description' => null, 'max_athletes' => 5]);

        // Ensure max_athletes is set on existing records
        Sport::whereIn('name', ['Mobile Legends', 'Volleyball', 'Runner', 'High Jump'])
            ->where(function ($q) { $q->whereNull('max_athletes')->orWhere('max_athletes', 0); })
            ->update(['max_athletes' => 5]);

        $sports = [$mobileLegends, $volleyball, $runner, $highJump];

        // Create school years
        SchoolYear::firstOrCreate(
            ['name' => '2024-2025'],
            ['start_year' => 2024, 'end_year' => 2025, 'is_active' => false]
        );

        $activeSchoolYear = SchoolYear::firstOrCreate(
            ['name' => '2025-2026'],
            ['start_year' => 2025, 'end_year' => 2026, 'is_active' => true]
        );

        // Create 1 admin user
        User::firstOrCreate(
            ['email' => 'admin@slcb.edu.ph'],
            [
                'name'              => 'Admin User',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Create 1 nurse user
        User::firstOrCreate(
            ['email' => 'nurse@slcb.edu.ph'],
            [
                'name'              => 'Nurse User',
                'password'          => Hash::make('password'),
                'role'              => 'nurse',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Realistic coach names
        $coachFirstNames = [
            'Ramon', 'Maria', 'Carlos', 'Juan', 'Francisco', 'Rosa', 'Antonio', 'Angelina',
            'Miguel', 'Carmen', 'Fernando', 'Lucia', 'Manuel', 'Elena', 'Luis', 'Margarita',
        ];

        $coachLastNames = [
            'Gutierrez', 'Santos', 'Reyes', 'Garcia', 'Rodriguez', 'Martinez', 'Hernandez',
            'Lopez', 'Gonzalez', 'Perez', 'Fernandez', 'Cruz', 'Moreno', 'Soto', 'Dominguez',
        ];

        // Create 1 coach per department
        $deptKeys = array_keys($departments);
        $coachCounter = 0;

        $deptCoaches = [];
        foreach ($deptKeys as $deptKey) {
            $coachCounter++;
            $firstName = $coachFirstNames[($coachCounter - 1) % count($coachFirstNames)];
            $lastName  = $coachLastNames[($coachCounter - 1) % count($coachLastNames)];
            $coachEmail = "{$deptKey}_coach@slcb.edu.ph";

            $coach = User::firstOrCreate(
                ['email' => $coachEmail],
                [
                    'name'              => "{$firstName} {$lastName}",
                    'password'          => Hash::make('password'),
                    'role'              => 'coach',
                    'status'            => 'active',
                    'email_verified_at' => now(),
                ]
            );

            // Assign all sports to each coach
            $coach->sports()->sync(collect($sports)->pluck('id')->toArray());

            // Assign all programs in the coach's department to the coach
            $deptPrograms = Program::where('department_id', $departments[$deptKey]->id)->pluck('id')->toArray();
            $coach->programs()->sync($deptPrograms);

            $deptCoaches[$deptKey] = $coach;
        }

        // Create 1 team per sport per department
        foreach ($sports as $sport) {
            foreach ($deptKeys as $deptKey) {
                $dept  = $departments[$deptKey];
                $coach = $deptCoaches[$deptKey];
                $teamName = "{$dept->name} {$sport->name} Team";

                Team::firstOrCreate(
                    ['name' => $teamName],
                    [
                        'sport_id'       => $sport->id,
                        'coach_id'       => $coach->id,
                        'department_id'  => $dept->id,
                        'school_year_id' => $activeSchoolYear->id,
                        'description'    => "{$dept->name} team for {$sport->name}",
                    ]
                );
            }
        }

    }
}
