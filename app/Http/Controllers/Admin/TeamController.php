<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddAthleteToTeamRequest;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Athlete;
use App\Models\Department;
use App\Models\SchoolYear;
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
        $activeSchoolYear = SchoolYear::getActive();
        $teams = Team::with('sport', 'coach')
            ->withCount('athletes')
            ->when($request->sport_id, function ($query, $sportId) {
                $query->where('sport_id', $sportId);
            })
            ->when($request->school_year_id, function ($query, $schoolYearId) {
                $query->where('school_year_id', $schoolYearId);
            }, function ($query) use ($activeSchoolYear) {
                if ($activeSchoolYear) {
                    $query->where('school_year_id', $activeSchoolYear->id);
                }
            })
            ->paginate(15);

        return Inertia::render('Admin/Teams/Index', [
            'teams' => $teams,
            'sports' => Sport::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
            'filters' => $request->only(['sport_id', 'school_year_id']),
        ]);
    }

    public function create(): Response
    {
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Teams/Create', [
            'sports' => Sport::all(),
            'coaches' => User::where('role', 'coach')->get(),
            'departments' => Department::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function store(StoreTeamRequest $request): RedirectResponse
    {
        // Ensure school_year_id is set (default to active school year)
        $teamData = $request->validated();
        if (empty($teamData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $teamData['school_year_id'] = $activeSchoolYear?->id;
        }

        Team::create($teamData);
        return redirect()->route('admin.teams.index')->with('success', 'Team created successfully.');
    }

    public function edit(Team $team): Response
    {
        $team->load([
            'athletes' => function ($q) {
                $q->select('athletes.id', 'athletes.name', 'athletes.photo', 'athletes.year_level', 'athletes.program_id')
                    ->with('program:id,name,department_id', 'program.department:id,name');
            },
        ]);
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Teams/Edit', [
            'team' => $team->load('sport', 'coach', 'department'),
            'sports' => Sport::all(),
            'coaches' => User::where('role', 'coach')->get(),
            'departments' => Department::all(),
            'athletes' => $team->athletes,
            'availableAthletes' => Athlete::whereDoesntHave('teams', function ($query) use ($team) {
                    $query->where('teams.id', $team->id);
                })
                ->with('program:id,name')
                ->get(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function update(UpdateTeamRequest $request, Team $team): RedirectResponse
    {
        // Ensure school_year_id is set (default to active school year if not provided)
        $teamData = $request->validated();
        if (empty($teamData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $teamData['school_year_id'] = $activeSchoolYear?->id;
        }

        $team->update($teamData);
        return redirect()->route('admin.teams.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        if ($team->athletes()->exists()) {
            $count = $team->athletes()->count();
            return redirect()->route('admin.teams.index')->with('error', "Cannot delete this team. It still has {$count} athlete(s) assigned. Please remove all athletes from the team first.");
        }

        $team->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Team deleted successfully.');
    }

    public function addAthlete(AddAthleteToTeamRequest $request, Team $team): RedirectResponse
    {
        $athlete = Athlete::findOrFail($request->athlete_id);

        if ($team->athletes()->where('athlete_id', $athlete->id)->exists()) {
            return redirect()->back()->with('error', 'Athlete is already on this team.');
        }

        $team->athletes()->attach($athlete->id);
        return redirect()->back()->with('success', 'Athlete added to team.');
    }

    public function removeAthlete(Team $team, Athlete $athlete): RedirectResponse
    {
        $team->athletes()->detach($athlete->id);
        return redirect()->back()->with('success', 'Athlete removed from team.');
    }
}
