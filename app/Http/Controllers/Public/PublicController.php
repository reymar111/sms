<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Athlete;
use App\Models\Game;
use App\Models\Program;
use App\Models\SchoolYear;
use App\Models\Standing;
use App\Models\Team;
use App\Services\LeaderboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

class PublicController extends Controller
{
    public function home(): Response
    {
        $today = now()->toDateString();
        $activeSchoolYear = SchoolYear::getActive();
        $leaderboard = (new LeaderboardService())->getLeaderboard($activeSchoolYear?->id);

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
            'leaderboard' => $leaderboard->take(4)->values(),
            'overallChampion' => $leaderboard->first(),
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

    public function standings(Request $request): Response
    {
        $activeSchoolYear = SchoolYear::getActive();
        $schoolYearId = $request->school_year_id ?? $activeSchoolYear?->id;
        $eventType = $request->event_type;

        $leaderboard = (new LeaderboardService())->getLeaderboard($schoolYearId, $eventType ?: null);
        $overallChampion = $leaderboard->first();

        return inertia('Public/Standings', [
            'leaderboard' => $leaderboard,
            'overallChampion' => $overallChampion,
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'filters' => [
                'school_year_id' => $schoolYearId,
                'event_type' => $eventType,
            ],
        ]);
    }

    public function leaderboard(Request $request): Response
    {
        return $this->standings($request);
    }

    public function tallyBoard(Request $request): Response
    {
        $activeSchoolYear = SchoolYear::getActive();
        $schoolYearId = $request->school_year_id ?? $activeSchoolYear?->id;
        $eventType = $request->event_type;

        $service = new LeaderboardService();

        $perSportTally = $service->getPerSportMedalTally($schoolYearId, $eventType ?: null);
        $scoreMatrix = $service->getScoreMatrix($schoolYearId, $eventType ?: null);

        return inertia('Public/TallyBoard', [
            'perSportTally' => $perSportTally,
            'scoreMatrix' => $scoreMatrix,
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'filters' => [
                'school_year_id' => $schoolYearId,
                'event_type' => $eventType,
            ],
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
