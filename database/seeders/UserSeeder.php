<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 1 admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@slcb.edu',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 2 coaches
        User::create([
            'name' => 'Coach One',
            'email' => 'coach1@slcb.edu',
            'password' => Hash::make('coach1234'),
            'role' => 'coach',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Coach Two',
            'email' => 'coach2@slcb.edu',
            'password' => Hash::make('coach1234'),
            'role' => 'coach',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create 3 athletes
        User::create([
            'name' => 'Athlete One',
            'email' => 'athlete1@slcb.edu',
            'password' => Hash::make('athlete1234'),
            'role' => 'athlete',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Athlete Two',
            'email' => 'athlete2@slcb.edu',
            'password' => Hash::make('athlete1234'),
            'role' => 'athlete',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Athlete Three',
            'email' => 'athlete3@slcb.edu',
            'password' => Hash::make('athlete1234'),
            'role' => 'athlete',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}
