<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollTeamsRequest;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\Sport;
use App\Models\Team;
use App\Services\BracketService;
use App\Services\RoundRobinService;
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
        $events = Event::with('sport')
            ->withCount('games')
            ->when($request->sport_id, function ($query, $sportId) {
                $query->where('sport_id', $sportId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->paginate(15);

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
            'sports' => Sport::all(),
            'filters' => $request->only(['sport_id', 'status']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Events/Create', [
            'sports' => Sport::all(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $event = Event::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.events.enrollTeams', $event);
    }

    public function show(Event $event): Response
    {
        $event->load('sport', 'games.homeTeam', 'games.awayTeam', 'games.result');

        // Group games by round
        $gamesByRound = $event->games->groupBy('round')->map(function ($games, $round) {
            return [
                'round' => $round,
                'games' => $games->toArray(),
            ];
        })->values();

        return Inertia::render('Admin/Events/Show', [
            'event' => $event,
            'gamesByRound' => $gamesByRound,
        ]);
    }

    public function edit(Event $event): Response
    {
        return Inertia::render('Admin/Events/Create', [
            'event' => $event,
            'sports' => Sport::all(),
        ]);
    }

    public function update(StoreEventRequest $request, Event $event): RedirectResponse
    {
        // Guard: prevent updating if completed games exist
        if ($event->games()->where('status', 'completed')->exists()) {
            return redirect()->back()->with('error', 'Cannot update event with completed games.');
        }

        $event->update($request->validated());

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

        // Validate teams
        $validated = $request->validate([
            'teams' => 'required|array|min:2',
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

        // Generate schedule based on format
        if ($event->format === 'single_elimination') {
            (new BracketService())->generate($event, $teamIds);
        } else {
            (new RoundRobinService())->generate($event, $teamIds);
        }

        // Notify all athletes in enrolled teams + coaches
        $users = \App\Models\User::whereHas('teams', fn($q) => $q->whereIn('teams.id', $teamIds))
            ->orWhereIn('id', $teams->pluck('coach_id')->filter()->unique())
            ->get();
        Notification::send($users, new GameScheduledNotification($event));

        return redirect()->route('admin.events.show', $event)->with('success', 'Schedule generated successfully.');
    }
}
