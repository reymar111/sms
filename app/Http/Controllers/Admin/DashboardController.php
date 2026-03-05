<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\Team;
use App\Models\Event;
use App\Models\Game;
use App\Models\Sport;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Total approved athletes
        $totalAthletes = Athlete::count();

        // Total teams
        $totalTeams = Team::count();

        // Total events
        $totalEvents = Event::count();

        // Total completed games
        $totalGamesPlayed = Game::where('status', 'completed')->count();

        // Athletes per sport
        $athletesPerSport = Sport::withCount(['athletes as athletes_count'])->get();

        $athletesPerSportData = [
            'labels' => $athletesPerSport->pluck('name')->toArray(),
            'data' => $athletesPerSport->pluck('athletes_count')->toArray(),
        ];

        // Events per month (current year)
        $eventsPerMonth = Event::selectRaw('MONTH(start_date) as month, COUNT(*) as count')
            ->whereYear('start_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Fill all 12 months with 0s for missing months
        $allMonths = array_fill(1, 12, 0);
        foreach ($eventsPerMonth as $month => $count) {
            $allMonths[$month] = $count;
        }

        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $eventsPerMonthData = [
            'labels' => $monthLabels,
            'data' => array_values($allMonths),
        ];

        // Games by status
        $gamesByStatus = Game::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $gamesByStatusData = [
            'labels' => array_keys($gamesByStatus),
            'data' => array_values($gamesByStatus),
        ];

        return Inertia::render('Admin/Dashboard', [
            'totalAthletes' => $totalAthletes,
            'totalTeams' => $totalTeams,
            'totalEvents' => $totalEvents,
            'totalGamesPlayed' => $totalGamesPlayed,
            'athletesPerSport' => $athletesPerSportData,
            'eventsPerMonth' => $eventsPerMonthData,
            'gamesByStatus' => $gamesByStatusData,
        ]);
    }
}
