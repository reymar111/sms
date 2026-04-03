<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\Game;
use App\Models\GameMatch;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use App\Services\LeaderboardService;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAthletes = Athlete::count();
        $totalTeams = Team::count();
        $totalGames = Game::count();
        $totalMatchesPlayed = GameMatch::where('status', 'completed')->count();

        $athletesPerSport = Sport::withCount(['athletes as athletes_count'])->get();
        $athletesPerSportData = [
            'labels' => $athletesPerSport->pluck('name')->toArray(),
            'data' => $athletesPerSport->pluck('athletes_count')->toArray(),
        ];

        $gamesPerMonth = Game::selectRaw('MONTH(start_date) as month, COUNT(*) as count')
            ->whereYear('start_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $allMonths = array_fill(1, 12, 0);
        foreach ($gamesPerMonth as $month => $count) {
            $allMonths[$month] = $count;
        }

        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $gamesPerMonthData = [
            'labels' => $monthLabels,
            'data' => array_values($allMonths),
        ];

        $matchesByStatus = GameMatch::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $matchesByStatusData = [
            'labels' => array_keys($matchesByStatus),
            'data' => array_values($matchesByStatus),
        ];

        // Department leaderboard for dashboard summary
        $activeSchoolYear = SchoolYear::getActive();
        $leaderboard = (new LeaderboardService())->getLeaderboard($activeSchoolYear?->id);
        $overallChampion = $leaderboard->first();

        return Inertia::render('Admin/Dashboard', [
            'totalAthletes' => $totalAthletes,
            'totalTeams' => $totalTeams,
            'totalEvents' => $totalGames,
            'totalGamesPlayed' => $totalMatchesPlayed,
            'athletesPerSport' => $athletesPerSportData,
            'eventsPerMonth' => $gamesPerMonthData,
            'gamesByStatus' => $matchesByStatusData,
            'leaderboard' => $leaderboard->take(4)->values(),
            'overallChampion' => $overallChampion,
        ]);
    }
}
