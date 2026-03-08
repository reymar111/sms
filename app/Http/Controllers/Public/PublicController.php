<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\Event;
use App\Models\Program;
use App\Models\Standing;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

class PublicController extends Controller
{
    /**
     * Home page with announcements, ongoing events, and statistics.
     */
    public function home(): Response
    {
        $today = now()->toDateString();

        return inertia('Public/Home', [
            'latestAnnouncements' => Announcement::latest('published_at')
                ->take(3)->get(),
            'ongoingEvents' => Event::with([
                'sport' => fn($q) => $q->select('id', 'name'),
                'standings' => fn($q) => $q->with(['team' => fn($t) => $t->select('id', 'name')]),
            ])
                ->where(function ($q) use ($today) {
                    $q->whereIn('status', ['upcoming', 'ongoing'])
                        ->orWhere(function ($subQ) use ($today) {
                            $subQ->whereDate('start_date', '<=', $today)
                                ->whereDate('end_date', '>=', $today);
                        });
                })
                ->get(),
            'stats' => [
                'totalAthletes' => Athlete::count(),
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
        $events = Event::with([
            'sport' => fn($q) => $q->select('id', 'name'),
            'games' => function ($q) {
                $q->with('homeTeam', 'awayTeam', 'result')
                    ->orderBy('round')
                    ->orderBy('scheduled_at');
            },
        ])
            ->whereIn('status', ['upcoming', 'ongoing', 'completed'])
            ->orderBy('start_date')
            ->get();

        return inertia('Public/Schedule', [
            'events' => $events,
        ]);
    }

    /**
     * Leaderboard page with cumulative standings grouped by program.
     */
    public function standings(): Response
    {
        // Get all programs with their departments
        $programs = Program::with('department')
            ->orderBy('department_id')
            ->orderBy('name')
            ->get();

        // Build leaderboards per program
        $leaderboardsByProgram = [];

        foreach ($programs as $program) {
            // Get all athletes in this program
            $athleteIds = Athlete::where('program_id', $program->id)
                ->pluck('id');

            if ($athleteIds->isEmpty()) {
                continue; // Skip program with no athletes
            }

            // Get all teams with athletes from this program
            $teamIds = DB::table('team_athletes')
                ->whereIn('athlete_id', $athleteIds)
                ->distinct()
                ->pluck('team_id');

            if ($teamIds->isEmpty()) {
                continue; // Skip program with no teams
            }

            // Calculate cumulative standings for each team
            $cumulativeStandings = Standing::whereIn('team_id', $teamIds)
                ->with(['team' => fn($q) => $q->select('id', 'name')])
                ->selectRaw('team_id, SUM(points) as total_points, SUM(wins) as total_wins, SUM(losses) as total_losses, SUM(draws) as total_draws, SUM(played) as total_played, SUM(goals_for) as total_goals_for, SUM(goals_against) as total_goals_against')
                ->groupBy('team_id')
                ->orderByDesc('total_points')
                ->orderByRaw('(SUM(goals_for) - SUM(goals_against)) DESC')
                ->orderByRaw('SUM(goals_for) DESC')
                ->get();

            if ($cumulativeStandings->isNotEmpty()) {
                $leaderboardsByProgram[] = [
                    'program' => $program,
                    'standings' => $cumulativeStandings,
                ];
            }
        }

        return inertia('Public/Standings', [
            'leaderboardsByProgram' => $leaderboardsByProgram,
        ]);
    }

    /**
     * Teams list page with athletes per team.
     */
    public function teams(): Response
    {
        $teams = Team::with([
            'sport:id,name',
            'coach:id,name',
            'athletes' => function ($q) {
                $q->select('athletes.id', 'athletes.name', 'athletes.year_level', 'athletes.program_id', 'athletes.photo')
                    ->with('program:id,name,department_id', 'program.department:id,name');
            },
        ])->get();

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
                $q->select('athletes.id', 'athletes.name', 'athletes.year_level', 'athletes.program_id', 'athletes.photo')
                    ->with('program:id,name,department_id', 'program.department:id,name');
            },
        ]);

        return inertia('Public/Teams/Show', [
            'team' => $team,
        ]);
    }
}
