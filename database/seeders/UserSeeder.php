<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Department;
use App\Models\Program;
use App\Models\Sport;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create departments
        $cics = Department::create(['name' => 'College of Information and Computing Sciences']);
        $cba  = Department::create(['name' => 'College of Business Administration']);
        $con  = Department::create(['name' => 'College of Nursing']);

        // Create programs
        $bsit = Program::create(['name' => 'BSIT', 'department_id' => $cics->id]);
        $bscs = Program::create(['name' => 'BSCS', 'department_id' => $cics->id]);
        $bsba = Program::create(['name' => 'BSBA', 'department_id' => $cba->id]);
        $bsn  = Program::create(['name' => 'BSN',  'department_id' => $con->id]);

        // Create sample sports (only if none exist)
        $basketball = Sport::firstOrCreate(['name' => 'Basketball'], ['description' => null]);
        $volleyball = Sport::firstOrCreate(['name' => 'Volleyball'], ['description' => null]);
        $football   = Sport::firstOrCreate(['name' => 'Football'],   ['description' => null]);

        // Create 1 admin user
        User::create([
            'name'              => 'Admin User',
            'email'             => 'admin@slcb.edu',
            'password'          => Hash::make('admin1234'),
            'role'              => 'admin',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 2 coach users
        User::create([
            'name'              => 'Coach One',
            'email'             => 'coach1@slcb.edu',
            'password'          => Hash::make('coach1234'),
            'role'              => 'coach',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name'              => 'Coach Two',
            'email'             => 'coach2@slcb.edu',
            'password'          => Hash::make('coach1234'),
            'role'              => 'coach',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 3 standalone athlete records (NO user accounts)
        $athleteOne = Athlete::create([
            'name'       => 'Athlete One',
            'email'      => 'athlete1@slcb.edu',
            'program_id' => $bsit->id,
            'year_level' => '2nd',
            'status'     => 'approved',
        ]);
        $athleteOne->sports()->attach([$basketball->id]);

        $athleteTwo = Athlete::create([
            'name'       => 'Athlete Two',
            'email'      => 'athlete2@slcb.edu',
            'program_id' => $bsba->id,
            'year_level' => '3rd',
            'status'     => 'approved',
        ]);
        $athleteTwo->sports()->attach([$volleyball->id]);

        $athleteThree = Athlete::create([
            'name'       => 'Athlete Three',
            'email'      => 'athlete3@slcb.edu',
            'program_id' => $bsn->id,
            'year_level' => '1st',
            'status'     => 'pending',
        ]);
        $athleteThree->sports()->attach([$football->id, $basketball->id]); // Multiple sports
    }
}
