<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeclareWinnerRequest;
use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Department;
use App\Models\Game;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use App\Services\BracketService;
use App\Services\DoubleEliminationService;
use App\Services\LeaderboardService;
use App\Services\StandingsService;
use App\Notifications\GameScheduledNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class GameController extends Controller
{
    public function index(Request $request): Response
    {
        $activeSchoolYear = SchoolYear::getActive();
        $defaultSchoolYearId = $activeSchoolYear?->id;

        $games = Game::with('sport', 'winnerTeam')
            ->withCount('matches')
            ->when($request->sport_id, function ($query, $sportId) {
                $query->where('sport_id', $sportId);
            })
            ->when($request->event_type, function ($query, $eventType) {
                $query->where('event_type', $eventType);
            })
            ->when($request->school_year_id, function ($query, $schoolYearId) {
                $query->where('school_year_id', $schoolYearId);
            }, function ($query) use ($defaultSchoolYearId) {
                if ($defaultSchoolYearId) {
                    $query->where('school_year_id', $defaultSchoolYearId);
                }
            })
            ->paginate(15);

        return Inertia::render('Admin/Games/Index', [
            'games' => $games,
            'sports' => Sport::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
            'filters' => $request->only(['sport_id', 'school_year_id', 'event_type']),
        ]);
    }

    public function create(): Response
    {
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Games/Create', [
            'sports' => Sport::all(),
            'teams' => Team::with('coach', 'department')->get(),
            'departments' => Department::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function store(StoreGameRequest $request): RedirectResponse
    {
        $validated = $request->validate([
            'teams' => 'required|array|size:4',
            'teams.*' => 'exists:teams,id',
        ]);

        $gameData = $request->validated();
        if (empty($gameData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $gameData['school_year_id'] = $activeSchoolYear?->id;
        }

        $game = Game::create([
            ...$gameData,
            'created_by' => auth()->id(),
        ]);

        $teams = Team::whereIn('id', $validated['teams'])->get();
        if ($teams->count() !== count($validated['teams'])) {
            return redirect()->back()->with('error', 'Invalid team selection.');
        }

        if ($teams->where('sport_id', '!=', $game->sport_id)->count() > 0) {
            return redirect()->back()->with('error', 'All teams must belong to the game sport.');
        }

        $teamIds = $teams->pluck('id')->toArray();

        $sport = $game->sport()->first();
        $isSingleElim = $sport && $sport->format === 'single_elimination';

        if ($isSingleElim) {
            (new BracketService())->generate($game, $teamIds);
        } else {
            (new DoubleEliminationService())->generate($game, $teamIds);
        }

        $coachIds = $teams->pluck('coach_id')->filter()->unique();
        $coaches = \App\Models\User::whereIn('id', $coachIds)->get();
        if ($coaches->count() > 0) {
            Notification::send($coaches, new GameScheduledNotification($game));
        }

        $formatLabel = $isSingleElim ? 'single elimination' : 'double elimination';

        return redirect()->route('admin.games.show', $game)->with('success', "Game created and {$formatLabel} bracket generated successfully.");
    }

    public function show(Game $game): Response
    {
        $game->load('sport', 'matches.homeTeam', 'matches.awayTeam', 'matches.result', 'winnerTeam', 'placements.department');

        // Group matches by bracket type, then by round
        $matchesByBracket = [
            'winners' => [],
            'losers' => [],
            'grand_final' => [],
        ];

        foreach ($game->matches->sortBy('match_number') as $match) {
            $bracket = $match->bracket ?? 'winners';
            $matchData = [
                'id' => $match->id,
                'game_id' => $match->game_id,
                'team_home_id' => $match->team_home_id,
                'team_away_id' => $match->team_away_id,
                'round' => $match->round,
                'bracket' => $bracket,
                'match_number' => $match->match_number,
                'scheduled_at' => $match->scheduled_at,
                'venue' => $match->venue,
                'status' => $match->status,
                'homeTeam' => $match->homeTeam ? [
                    'id' => $match->homeTeam->id,
                    'name' => $match->homeTeam->name,
                ] : null,
                'awayTeam' => $match->awayTeam ? [
                    'id' => $match->awayTeam->id,
                    'name' => $match->awayTeam->name,
                ] : null,
                'result' => $match->result,
            ];

            $matchesByBracket[$bracket][] = $matchData;
        }

        return Inertia::render('Admin/Games/Show', [
            'game' => [
                ...$game->toArray(),
                'winner_team' => $game->winnerTeam,
            ],
            'matchesByBracket' => $matchesByBracket,
            // Keep legacy field for backwards compat
            'matchesByRound' => $game->matches->sortBy('match_number')->groupBy('round')->map(function ($matches, $round) {
                return [
                    'round' => $round,
                    'matches' => $matches->map(fn($m) => [
                        'id' => $m->id,
                        'game_id' => $m->game_id,
                        'team_home_id' => $m->team_home_id,
                        'team_away_id' => $m->team_away_id,
                        'round' => $m->round,
                        'bracket' => $m->bracket,
                        'match_number' => $m->match_number,
                        'scheduled_at' => $m->scheduled_at,
                        'venue' => $m->venue,
                        'status' => $m->status,
                        'homeTeam' => $m->homeTeam ? ['id' => $m->homeTeam->id, 'name' => $m->homeTeam->name] : null,
                        'awayTeam' => $m->awayTeam ? ['id' => $m->awayTeam->id, 'name' => $m->awayTeam->name] : null,
                        'result' => $m->result,
                    ])->values()->all(),
                ];
            })->values(),
        ]);
    }

    public function edit(Game $game): Response
    {
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Games/Create', [
            'game' => $game,
            'sports' => Sport::all(),
            'teams' => Team::with('coach', 'department')->get(),
            'departments' => Department::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function update(UpdateGameRequest $request, Game $game): RedirectResponse
    {
        if ($game->matches()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot update game with completed matches.');
        }

        $gameData = $request->validated();
        if (empty($gameData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $gameData['school_year_id'] = $activeSchoolYear?->id;
        }

        $startDateChanged = isset($gameData['start_date']) && $game->start_date != $gameData['start_date'];
        $venueChanged = isset($gameData['venue']) && $game->venue != $gameData['venue'];

        $game->update($gameData);

        if ($startDateChanged || $venueChanged) {
            $game->updateMatchSchedules();
        }

        return redirect()->route('admin.games.show', $game)->with('success', 'Game updated successfully.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        if ($game->matches()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot delete game with completed matches.');
        }

        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game deleted successfully.');
    }

    public function enrollTeams(Game $game): Response
    {
        $teams = Team::where('sport_id', $game->sport_id)
            ->with('coach', 'department')
            ->get();

        return Inertia::render('Admin/Games/EnrollTeams', [
            'game' => $game,
            'teams' => $teams,
            'hasMatches' => $game->matches()->exists(),
        ]);
    }

    public function generateSchedule(Request $request, Game $game): RedirectResponse
    {
        if ($game->matches()->exists()) {
            return redirect()->back()->with('error', 'Schedule already generated for this game.');
        }

        $validated = $request->validate([
            'teams' => 'required|array|size:4',
            'teams.*' => 'exists:teams,id',
        ]);

        $teams = Team::whereIn('id', $validated['teams'])->get();
        if ($teams->count() !== count($validated['teams'])) {
            return redirect()->back()->with('error', 'Invalid team selection.');
        }

        if ($teams->where('sport_id', '!=', $game->sport_id)->count() > 0) {
            return redirect()->back()->with('error', 'All teams must belong to the game sport.');
        }

        $teamIds = $teams->pluck('id')->toArray();

        $sport = $game->sport()->first();
        $isSingleElim = $sport && $sport->format === 'single_elimination';

        if ($isSingleElim) {
            (new BracketService())->generate($game, $teamIds);
        } else {
            (new DoubleEliminationService())->generate($game, $teamIds);
        }

        $coachIds = $teams->pluck('coach_id')->filter()->unique();
        $coaches = \App\Models\User::whereIn('id', $coachIds)->get();
        if ($coaches->count() > 0) {
            Notification::send($coaches, new GameScheduledNotification($game));
        }

        $formatLabel = $isSingleElim ? 'Single elimination' : 'Double elimination';

        return redirect()->route('admin.games.show', $game)->with('success', "{$formatLabel} schedule generated successfully.");
    }

    public function declareWinner(Game $game): Response
    {
        $game->load('sport', 'matches.homeTeam', 'matches.awayTeam', 'standings.team');

        $teams = collect();
        foreach ($game->matches as $match) {
            if ($match->homeTeam) {
                $teams->push($match->homeTeam);
            }
            if ($match->awayTeam) {
                $teams->push($match->awayTeam);
            }
        }
        $teamsInGame = $teams->unique('id')->sortBy('name')->values();

        $standingsLeader = $game->getStandingsLeader();

        return Inertia::render('Admin/Games/DeclareWinner', [
            'game' => $game,
            'teams' => $teamsInGame,
            'standingsLeader' => $standingsLeader,
        ]);
    }

    public function storeWinner(DeclareWinnerRequest $request, Game $game): RedirectResponse
    {
        $validated = $request->validated();

        $teamExists = $game->matches()
            ->where(function ($query) use ($validated) {
                $query->where('team_home_id', $validated['winner_team_id'])
                    ->orWhere('team_away_id', $validated['winner_team_id']);
            })
            ->exists();

        if (!$teamExists) {
            return redirect()->back()->with('error', 'Selected team is not part of this game.');
        }

        $game->update([
            'winner_team_id' => $validated['winner_team_id'],
            'winner_declared_at' => now(),
        ]);

        (new StandingsService())->recalculate($game);
        (new LeaderboardService())->recordPlacements($game);

        $winnerTeam = Team::find($validated['winner_team_id']);

        return redirect()->route('admin.games.show', $game)
            ->with('success', "Winner declared: {$winnerTeam->name}");
    }

    public function clearWinner(Game $game): RedirectResponse
    {
        $game->update([
            'winner_team_id' => null,
            'winner_declared_at' => null,
        ]);

        (new StandingsService())->recalculate($game);

        return redirect()->route('admin.games.show', $game)
            ->with('success', 'Game winner cleared.');
    }
}
