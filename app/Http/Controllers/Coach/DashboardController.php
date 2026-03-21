<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\Game;
use App\Models\GameMatch;
use App\Models\Standing;
use App\Models\Team;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $coach = auth()->user();
        $teams = Team::where('coach_id', $coach->id)->with('sport')->withCount('athletes')->get();
        $teamIds = $teams->pluck('id');

        $totalAthletes = Athlete::whereHas('teams', function ($q) use ($teamIds) {
            $q->whereIn('teams.id', $teamIds);
        })->count();

        $upcomingMatches = GameMatch::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->where('status', 'scheduled')
            ->with('homeTeam', 'awayTeam', 'game')
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        $recentResults = GameMatch::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->where('status', 'completed')
            ->with('homeTeam', 'awayTeam', 'game', 'result')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $activeGames = Game::whereHas('matches', function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->whereIn('status', ['upcoming', 'ongoing'])
            ->with('sport')
            ->get();

        return Inertia::render('Coach/Dashboard', [
            'teams' => $teams,
            'totalAthletes' => $totalAthletes,
            'totalTeams' => $teams->count(),
            'upcomingMatches' => $upcomingMatches,
            'recentResults' => $recentResults,
            'activeGames' => $activeGames,
        ]);
    }

    public function schedule(): Response
    {
        $coach = auth()->user();
        $teamIds = Team::where('coach_id', $coach->id)->pluck('id');

        $matches = GameMatch::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->with('homeTeam', 'awayTeam', 'game.sport', 'result')
            ->orderBy('scheduled_at')
            ->get();

        $games = $matches->pluck('game')->unique('id')->values();
        $sports = $matches->pluck('game.sport')->unique('id')->values();

        return Inertia::render('Coach/Schedule', [
            'matches' => $matches,
            'games' => $games,
            'sports' => $sports,
        ]);
    }

    public function standings(Request $request): Response
    {
        $coach = auth()->user();
        $teamIds = Team::where('coach_id', $coach->id)->pluck('id');

        $matches = GameMatch::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->with('homeTeam', 'awayTeam', 'game.sport', 'result')
            ->orderBy('round')
            ->orderBy('scheduled_at')
            ->get();

        $sports = $matches->pluck('game.sport')->unique('id')->values();

        return Inertia::render('Coach/Standings', [
            'matches' => $matches,
            'sports' => $sports,
        ]);
    }
}
