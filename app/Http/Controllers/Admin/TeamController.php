<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddAthleteToTeamRequest;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Sport;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    public function index(Request $request): Response
    {
        $teams = Team::with('sport', 'coach')
            ->withCount('athletes')
            ->when($request->sport_id, function ($query, $sportId) {
                $query->where('sport_id', $sportId);
            })
            ->paginate(15);

        return Inertia::render('Admin/Teams/Index', [
            'teams' => $teams,
            'sports' => Sport::all(),
            'filters' => $request->only(['sport_id']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Teams/Create', [
            'sports' => Sport::all(),
            'coaches' => User::where('role', 'coach')->get(),
        ]);
    }

    public function store(StoreTeamRequest $request): RedirectResponse
    {
        Team::create($request->validated());
        return redirect()->route('admin.teams.index')->with('success', 'Team created successfully.');
    }

    public function edit(Team $team): Response
    {
        $team->load([
            'athletes' => function ($q) {
                $q->with([
                    'athleteProfile' => function ($p) {
                        $p->select('user_id', 'photo', 'year_level', 'program_id')
                            ->with('program:id,name,department_id', 'program.department:id,name');
                    },
                ]);
            },
        ]);

        return Inertia::render('Admin/Teams/Edit', [
            'team' => $team->load('sport', 'coach'),
            'sports' => Sport::all(),
            'coaches' => User::where('role', 'coach')->get(),
            'athletes' => $team->athletes,
            'availableAthletes' => User::where('role', 'athlete')
                ->whereHas('athleteProfile', function ($query) {
                    $query->where('status', 'approved');
                })
                ->whereDoesntHave('teams', function ($query) use ($team) {
                    $query->where('teams.id', $team->id);
                })
                ->get(),
        ]);
    }

    public function update(UpdateTeamRequest $request, Team $team): RedirectResponse
    {
        $team->update($request->validated());
        return redirect()->route('admin.teams.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $team->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Team deleted successfully.');
    }

    public function addAthlete(AddAthleteToTeamRequest $request, Team $team): RedirectResponse
    {
        $athlete = User::findOrFail($request->athlete_id);

        if ($team->athletes()->where('athlete_id', $athlete->id)->exists()) {
            return redirect()->back()->with('error', 'Athlete is already on this team.');
        }

        $team->athletes()->attach($athlete->id);
        return redirect()->back()->with('success', 'Athlete added to team.');
    }

    public function removeAthlete(Team $team, User $athlete): RedirectResponse
    {
        $team->athletes()->detach($athlete->id);
        return redirect()->back()->with('success', 'Athlete removed from team.');
    }
}
