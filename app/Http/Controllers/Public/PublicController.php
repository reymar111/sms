<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AthleteProfile;
use App\Models\Event;
use App\Models\Standing;
use App\Models\Team;
use Illuminate\Http\Request;
use Inertia\Response;

class PublicController extends Controller
{
    /**
     * Home page with announcements, ongoing events, and statistics.
     */
    public function home(): Response
    {
        return inertia('Public/Home', [
            'latestAnnouncements' => Announcement::latest('published_at')
                ->take(3)->get(),
            'ongoingEvents' => Event::with('sport')
                ->where('status', 'ongoing')
                ->get(),
            'stats' => [
                'totalAthletes' => AthleteProfile::where('status', 'approved')->count(),
                'totalTeams' => Team::count(),
                'activeEvents' => Event::whereIn('status', ['upcoming', 'ongoing'])->count(),
            ],
        ]);
    }

    /**
     * Schedule page with all games grouped by event.
     */
    public function schedule(): Response
    {
        $events = Event::with(['games' => function ($q) {
            $q->with('homeTeam', 'awayTeam', 'result')
                ->orderBy('round')
                ->orderBy('scheduled_at');
        }])
            ->whereIn('status', ['upcoming', 'ongoing', 'completed'])
            ->orderBy('start_date')
            ->get();

        return inertia('Public/Schedule', [
            'events' => $events,
        ]);
    }

    /**
     * Standings page with event selector and standings/bracket display.
     */
    public function standings(Request $request): Response
    {
        $events = Event::with('sport')
            ->whereIn('status', ['ongoing', 'completed'])
            ->orderByDesc('start_date')
            ->get();

        $selectedId = $request->integer('event_id', $events->first()?->id);
        $selectedEvent = $events->firstWhere('id', $selectedId);

        $standings = [];
        $gamesByRound = [];

        if ($selectedEvent) {
            $standings = Standing::with('team')
                ->where('event_id', $selectedId)
                ->orderByDesc('points')
                ->orderByRaw('(goals_for - goals_against) DESC')
                ->orderByDesc('goals_for')
                ->get();

            $gamesByRound = $selectedEvent
                ->games()
                ->with('homeTeam', 'awayTeam', 'result')
                ->orderBy('round')
                ->get()
                ->groupBy('round')
                ->map(fn($games, $round) => ['round' => $round, 'games' => $games->toArray()])
                ->values();
        }

        return inertia('Public/Standings', [
            'events' => $events,
            'selectedEventId' => $selectedId,
            'selectedEvent' => $selectedEvent,
            'standings' => $standings,
            'gamesByRound' => $gamesByRound,
        ]);
    }

    /**
     * Teams list page.
     */
    public function teams(): Response
    {
        $teams = Team::with('sport', 'coach')
            ->withCount('athletes')
            ->get();

        return inertia('Public/Teams/Index', [
            'teams' => $teams,
        ]);
    }

    /**
     * Team detail page with roster.
     */
    public function teamShow(Team $team): Response
    {
        $team->load([
            'sport',
            'coach:id,name',
            'athletes' => function ($q) {
                $q->select('users.id', 'users.name')
                    ->with([
                        'athleteProfile' => function ($p) {
                            $p->select('user_id', 'photo', 'year_level', 'program_id')
                                ->with('program:id,name,department_id', 'program.department:id,name');
                        },
                    ]);
            },
        ]);

        return inertia('Public/Teams/Show', [
            'team' => $team,
        ]);
    }
}
