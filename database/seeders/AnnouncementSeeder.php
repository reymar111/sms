<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) return;

        $announcements = [
            [
                'title' => 'Welcome to SLCB Sports Management System',
                'body' => 'Dear Athletes and Coaches, welcome to the new SLCB Sports Management System! This platform has been designed to streamline all sports-related activities including event scheduling, score recording, and standings management. We encourage all participants to familiarize themselves with the system and reach out if you have any questions or concerns.',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Upcoming Basketball Championship 2026',
                'body' => 'The highly anticipated Basketball Championship 2026 will be held from April 7-12 at the SLCB Main Gym. All participating teams are required to submit their final rosters by March 28. The tournament will follow a single elimination format. Good luck to all teams, and we look forward to an exciting competition!',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Maintenance Update: System Downtime Notice',
                'body' => 'Please note that the SLCB Sports Management System will undergo scheduled maintenance on March 15, 2026, from 2:00 AM to 4:00 AM. During this time, the system will be temporarily unavailable. We apologize for any inconvenience this may cause and thank you for your patience.',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Volleyball League Results and Next Matches',
                'body' => 'Congratulations to all teams that participated in the Volleyball League this month! The standings are now updated with the latest results. Check the Leaderboard section to see your team\'s current ranking. Next matches are scheduled for March 20-22. All participants are reminded to follow proper athletic protocols and maintain sportsmanship throughout the competition.',
                'published_at' => now()->subHours(12),
            ],
        ];

        foreach ($announcements as $data) {
            Announcement::create([
                'title' => $data['title'],
                'body' => $data['body'],
                'created_by' => $admin->id,
                'published_at' => $data['published_at'],
            ]);
        }
    }
}
