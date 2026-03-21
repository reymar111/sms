<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\Game;
use App\Models\Program;
use App\Models\Standing;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

class PublicController extends Controller
{
    public function home(): Response
    {
        $today = now()->toDateString();

        return inertia('Public/Home', [
            'latestAnnouncements' => Announcement::latest('published_at')
                ->take(3)->get(),
            'ongoingGames' => Game::with([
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
                'activeGames' => Game::whereIn('status', ['upcoming', 'ongoing'])->count(),
            ],
        ]);
    }

    public function schedule(): Response
    {
        $games = Game::with([
            'sport' => fn($q) => $q->select('id', 'name'),
            'matches' => function ($q) {
                $q->with('homeTeam', 'awayTeam', 'result')
                    ->orderBy('round')
                    ->orderBy('scheduled_at');
            },
        ])
            ->whereIn('status', ['upcoming', 'ongoing', 'completed'])
            ->orderBy('start_date')
            ->get();

        return inertia('Public/Schedule', [
            'games' => $games,
        ]);
    }

    public function standings(): Response
    {
        $programs = Program::with('department')
            ->get();

        $programLeaderboard = [];

        foreach ($programs as $program) {
            $athleteIds = Athlete::where('program_id', $program->id)
                ->pluck('id');

            if ($athleteIds->isEmpty()) {
                continue;
            }

            $teamIds = DB::table('team_athletes')
                ->whereIn('athlete_id', $athleteIds)
                ->distinct()
                ->pluck('team_id');

            if ($teamIds->isEmpty()) {
                continue;
            }

            $stats = Standing::whereIn('team_id', $teamIds)
                ->selectRaw('SUM(wins) as total_wins, SUM(losses) as total_losses, SUM(draws) as total_draws, SUM(played) as total_played')
                ->first();

            $programLeaderboard[] = [
                'id' => $program->id,
                'name' => $program->name,
                'department' => $program->department,
                'total_wins' => $stats->total_wins ?? 0,
                'total_losses' => $stats->total_losses ?? 0,
                'total_draws' => $stats->total_draws ?? 0,
                'total_played' => $stats->total_played ?? 0,
            ];
        }

        // Sort by total_wins descending
        usort($programLeaderboard, function ($a, $b) {
            return $b['total_wins'] <=> $a['total_wins'];
        });

        return inertia('Public/Standings', [
            'programLeaderboard' => $programLeaderboard,
        ]);
    }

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
