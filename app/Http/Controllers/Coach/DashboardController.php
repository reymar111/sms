<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\Event;
use App\Models\Game;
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

        $upcomingGames = Game::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->where('status', 'scheduled')
            ->with('homeTeam', 'awayTeam', 'event')
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        $recentResults = Game::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->where('status', 'completed')
            ->with('homeTeam', 'awayTeam', 'event', 'result')
            ->orderByDesc('updated_at')
            ->limit(5)
            ->get();

        $activeEvents = Event::whereHas('games', function ($q) use ($teamIds) {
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
            'upcomingGames' => $upcomingGames,
            'recentResults' => $recentResults,
            'activeEvents' => $activeEvents,
        ]);
    }

    public function schedule(): Response
    {
        $coach = auth()->user();
        $teamIds = Team::where('coach_id', $coach->id)->pluck('id');

        $games = Game::where(function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->with('homeTeam', 'awayTeam', 'event', 'result')
            ->orderBy('scheduled_at')
            ->get();

        $events = $games->pluck('event')->unique('id')->values();

        return Inertia::render('Coach/Schedule', [
            'games' => $games,
            'events' => $events,
        ]);
    }

    public function standings(Request $request): Response
    {
        $coach = auth()->user();
        $teamIds = Team::where('coach_id', $coach->id)->pluck('id');

        $events = Event::whereHas('games', function ($q) use ($teamIds) {
                $q->whereIn('team_home_id', $teamIds)
                  ->orWhereIn('team_away_id', $teamIds);
            })
            ->with('sport')
            ->orderByDesc('start_date')
            ->get();

        $selectedEventId = $request->event_id ?: $events->first()?->id;
        $standings = [];
        $selectedEvent = null;
        $gamesByRound = [];

        if ($selectedEventId) {
            $selectedEvent = Event::with('sport')->find($selectedEventId);

            $standings = Standing::where('event_id', $selectedEventId)
                ->with('team')
                ->orderByDesc('points')
                ->orderByRaw('(goals_for - goals_against) desc')
                ->orderByDesc('goals_for')
                ->get();

            $gamesByRound = Game::where('event_id', $selectedEventId)
                ->with('homeTeam', 'awayTeam', 'result')
                ->orderBy('round')
                ->orderBy('id')
                ->get()
                ->groupBy('round')
                ->map(fn ($games) => [
                    'round' => $games->first()->round,
                    'games' => $games->values(),
                ])
                ->values();
        }

        return Inertia::render('Coach/Standings', [
            'events' => $events,
            'selectedEvent' => $selectedEvent,
            'standings' => $standings,
            'gamesByRound' => $gamesByRound,
            'filters' => ['event_id' => $selectedEventId],
        ]);
    }
}
