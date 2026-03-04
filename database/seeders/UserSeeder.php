<?php

namespace Database\Seeders;

use App\Models\AthleteProfile;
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

        // Create 1 admin
        User::create([
            'name'              => 'Admin User',
            'email'             => 'admin@slcb.edu',
            'password'          => Hash::make('admin1234'),
            'role'              => 'admin',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 2 coaches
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

        // Create 3 athletes with profiles
        $athlete1 = User::create([
            'name'              => 'Athlete One',
            'email'             => 'athlete1@slcb.edu',
            'password'          => Hash::make('athlete1234'),
            'role'              => 'athlete',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);
        AthleteProfile::create([
            'user_id'    => $athlete1->id,
            'program_id' => $bsit->id,
            'year_level' => '2nd',
            'sport_id'   => $basketball->id,
            'status'     => 'approved',
        ]);

        $athlete2 = User::create([
            'name'              => 'Athlete Two',
            'email'             => 'athlete2@slcb.edu',
            'password'          => Hash::make('athlete1234'),
            'role'              => 'athlete',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);
        AthleteProfile::create([
            'user_id'    => $athlete2->id,
            'program_id' => $bsba->id,
            'year_level' => '3rd',
            'sport_id'   => $volleyball->id,
            'status'     => 'approved',
        ]);

        $athlete3 = User::create([
            'name'              => 'Athlete Three',
            'email'             => 'athlete3@slcb.edu',
            'password'          => Hash::make('athlete1234'),
            'role'              => 'athlete',
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);
        AthleteProfile::create([
            'user_id'    => $athlete3->id,
            'program_id' => $bsn->id,
            'year_level' => '1st',
            'sport_id'   => $football->id,
            'status'     => 'pending',
        ]);
    }
}
