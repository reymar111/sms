<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeclareWinnerRequest;
use App\Http\Requests\EnrollTeamsRequest;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use App\Services\BracketService;
use App\Notifications\GameScheduledNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(Request $request): Response
    {
        $activeSchoolYear = SchoolYear::getActive();
        $defaultSchoolYearId = $activeSchoolYear?->id;

        $events = Event::with('sport', 'winnerTeam')
            ->withCount('games')
            ->when($request->sport_id, function ($query, $sportId) {
                $query->where('sport_id', $sportId);
            })
            ->when($request->school_year_id, function ($query, $schoolYearId) {
                $query->where('school_year_id', $schoolYearId);
            }, function ($query) use ($defaultSchoolYearId) {
                // Default to active school year if no filter provided
                if ($defaultSchoolYearId) {
                    $query->where('school_year_id', $defaultSchoolYearId);
                }
            })
            ->paginate(15);

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
            'sports' => Sport::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
            'filters' => $request->only(['sport_id', 'school_year_id']),
        ]);
    }

    public function create(): Response
    {
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Events/Create', [
            'sports' => Sport::all(),
            'teams' => Team::with('coach')->get(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        // Validate teams (exactly 2 teams required)
        $validated = $request->validate([
            'teams' => 'required|array|size:2',
            'teams.*' => 'exists:teams,id',
        ]);

        // Ensure school_year_id is set (default to active school year)
        $eventData = $request->validated();
        if (empty($eventData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $eventData['school_year_id'] = $activeSchoolYear?->id;
        }

        $event = Event::create([
            ...$eventData,
            'created_by' => auth()->id(),
        ]);

        // Validate all teams belong to the event's sport
        $teams = Team::whereIn('id', $validated['teams'])->get();
        if ($teams->count() !== count($validated['teams'])) {
            return redirect()->back()->with('error', 'Invalid team selection.');
        }

        if ($teams->where('sport_id', '!=', $event->sport_id)->count() > 0) {
            return redirect()->back()->with('error', 'All teams must belong to the event sport.');
        }

        $teamIds = $teams->pluck('id')->toArray();

        // Generate schedule (single elimination)
        (new BracketService())->generate($event, $teamIds);

        // Notify coaches of enrolled teams
        $coachIds = $teams->pluck('coach_id')->filter()->unique();
        $coaches = \App\Models\User::whereIn('id', $coachIds)->get();
        if ($coaches->count() > 0) {
            Notification::send($coaches, new GameScheduledNotification($event));
        }

        return redirect()->route('admin.events.show', $event)->with('success', 'Event created and schedule generated successfully.');
    }

    public function show(Event $event): Response
    {
        $event->load('sport', 'games.homeTeam', 'games.awayTeam', 'games.result', 'winnerTeam');

        // Group games by round and format properly
        $gamesByRound = $event->games->groupBy('round')->map(function ($games, $round) {
            return [
                'round' => $round,
                'games' => $games->map(function ($game) {
                    return [
                        'id' => $game->id,
                        'event_id' => $game->event_id,
                        'team_home_id' => $game->team_home_id,
                        'team_away_id' => $game->team_away_id,
                        'round' => $game->round,
                        'scheduled_at' => $game->scheduled_at,
                        'venue' => $game->venue,
                        'status' => $game->status,
                        'homeTeam' => $game->homeTeam ? [
                            'id' => $game->homeTeam->id,
                            'name' => $game->homeTeam->name,
                        ] : null,
                        'awayTeam' => $game->awayTeam ? [
                            'id' => $game->awayTeam->id,
                            'name' => $game->awayTeam->name,
                        ] : null,
                        'result' => $game->result,
                    ];
                })->all(),
            ];
        })->values();

        return Inertia::render('Admin/Events/Show', [
            'event' => [
                ...$event->toArray(),
                'winner_team' => $event->winnerTeam,
            ],
            'gamesByRound' => $gamesByRound,
        ]);
    }

    public function edit(Event $event): Response
    {
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Events/Create', [
            'event' => $event,
            'sports' => Sport::all(),
            'teams' => Team::with('coach')->get(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        // Guard: prevent updating if completed games exist
        if ($event->games()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot update event with completed games.');
        }

        // Ensure school_year_id is set (default to active school year if not provided)
        $eventData = $request->validated();
        if (empty($eventData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $eventData['school_year_id'] = $activeSchoolYear?->id;
        }

        $event->update($eventData);

        return redirect()->route('admin.events.show', $event)->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        // Guard: prevent deleting if completed games exist
        if ($event->games()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot delete event with completed games.');
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }

    public function enrollTeams(Event $event): Response
    {
        $teams = Team::where('sport_id', $event->sport_id)
            ->with('coach')
            ->get();

        return Inertia::render('Admin/Events/EnrollTeams', [
            'event' => $event,
            'teams' => $teams,
            'hasGames' => $event->games()->exists(),
        ]);
    }

    public function generateSchedule(Request $request, Event $event): RedirectResponse
    {
        // Guard: prevent re-generating if games already exist
        if ($event->games()->exists()) {
            return redirect()->back()->with('error', 'Schedule already generated for this event.');
        }

        // Validate teams (exactly 2 teams required)
        $validated = $request->validate([
            'teams' => 'required|array|size:2',
            'teams.*' => 'exists:teams,id',
        ]);

        // Validate all teams belong to the event's sport
        $teams = Team::whereIn('id', $validated['teams'])->get();
        if ($teams->count() !== count($validated['teams'])) {
            return redirect()->back()->with('error', 'Invalid team selection.');
        }

        if ($teams->where('sport_id', '!=', $event->sport_id)->count() > 0) {
            return redirect()->back()->with('error', 'All teams must belong to the event sport.');
        }

        $teamIds = $teams->pluck('id')->toArray();

        // Generate schedule (single elimination)
        (new BracketService())->generate($event, $teamIds);

        // Notify coaches of enrolled teams
        $coachIds = $teams->pluck('coach_id')->filter()->unique();
        $coaches = \App\Models\User::whereIn('id', $coachIds)->get();
        if ($coaches->count() > 0) {
            Notification::send($coaches, new GameScheduledNotification($event));
        }

        return redirect()->route('admin.events.show', $event)->with('success', 'Schedule generated successfully.');
    }

    public function declareWinner(Event $event): Response
    {
        $event->load('sport', 'games.homeTeam', 'games.awayTeam', 'standings.team');

        // Get all unique teams from the event's games
        $teams = collect();
        foreach ($event->games as $game) {
            if ($game->homeTeam) {
                $teams->push($game->homeTeam);
            }
            if ($game->awayTeam) {
                $teams->push($game->awayTeam);
            }
        }
        $teamsInEvent = $teams->unique('id')->sortBy('name')->values();

        // Get standings leader if standings exist
        $standingsLeader = $event->getStandingsLeader();

        return Inertia::render('Admin/Events/DeclareWinner', [
            'event' => $event,
            'teams' => $teamsInEvent,
            'standingsLeader' => $standingsLeader,
        ]);
    }

    public function storeWinner(DeclareWinnerRequest $request, Event $event): RedirectResponse
    {
        $validated = $request->validated();

        // Verify team is part of the event (check if team plays in any game)
        $teamExists = $event->games()
            ->where(function ($query) use ($validated) {
                $query->where('team_home_id', $validated['winner_team_id'])
                    ->orWhere('team_away_id', $validated['winner_team_id']);
            })
            ->exists();

        if (!$teamExists) {
            return redirect()->back()->with('error', 'Selected team is not part of this event.');
        }

        $event->update([
            'winner_team_id' => $validated['winner_team_id'],
            'winner_declared_at' => now(),
        ]);

        $winnerTeam = Team::find($validated['winner_team_id']);

        return redirect()->route('admin.events.show', $event)
            ->with('success', "Winner declared: {$winnerTeam->name}");
    }

    public function clearWinner(Event $event): RedirectResponse
    {
        $event->update([
            'winner_team_id' => null,
            'winner_declared_at' => null,
        ]);

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Event winner cleared.');
    }
}
