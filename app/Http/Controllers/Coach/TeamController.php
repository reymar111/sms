<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\CoachStoreTeamRequest;
use App\Http\Requests\CoachUpdateTeamRequest;
use App\Models\Athlete;
use App\Models\SchoolYear;
use App\Models\Sport;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    public function index(Request $request): Response
    {
        $coach = $request->user();
        $teams = Team::with(['sport', 'athletes' => function ($q) {
                $q->select('athletes.id', 'athletes.name', 'athletes.photo', 'athletes.year_level', 'athletes.program_id')
                    ->with('program:id,name');
            }])
            ->withCount('athletes')
            ->where('coach_id', $coach->id)
            ->paginate(15);

        return Inertia::render('Coach/Team/Index', [
            'teams' => $teams,
        ]);
    }

    public function create(): Response
    {
        $coach = auth()->user();
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Coach/Team/Create', [
            'sports' => Sport::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
            'coachPrograms' => $coach->programs()->with('department')->orderBy('name')->get(),
        ]);
    }

    public function store(CoachStoreTeamRequest $request): RedirectResponse
    {
        $coach = $request->user();
        $teamData = $request->validated();
        $teamData['coach_id'] = $coach->id;

        if (empty($teamData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $teamData['school_year_id'] = $activeSchoolYear?->id;
        }

        Team::create($teamData);

        return redirect()->route('coach.team.index')->with('success', 'Team created successfully.');
    }

    public function edit(Team $team): Response
    {
        $coach = auth()->user();

        if ($team->coach_id !== $coach->id) {
            abort(403, 'You can only edit your own teams.');
        }

        $team->load([
            'sport',
            'athletes' => function ($q) {
                $q->select('athletes.id', 'athletes.name', 'athletes.photo', 'athletes.year_level', 'athletes.program_id')
                    ->with('program:id,name,department_id', 'program.department:id,name');
            },
        ]);

        $coachProgramIds = $coach->programs()->pluck('programs.id')->toArray();

        $availableAthletes = Athlete::whereIn('program_id', $coachProgramIds)
            ->whereDoesntHave('teams', function ($query) use ($team) {
                $query->where('teams.id', $team->id);
            })
            ->with('program:id,name')
            ->get();

        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Coach/Team/Edit', [
            'team' => $team,
            'sports' => Sport::all(),
            'athletes' => $team->athletes,
            'availableAthletes' => $availableAthletes,
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function update(CoachUpdateTeamRequest $request, Team $team): RedirectResponse
    {
        $coach = $request->user();

        if ($team->coach_id !== $coach->id) {
            abort(403, 'You can only update your own teams.');
        }

        $teamData = $request->validated();
        if (empty($teamData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $teamData['school_year_id'] = $activeSchoolYear?->id;
        }

        $team->update($teamData);

        return redirect()->route('coach.team.index')->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $coach = auth()->user();

        if ($team->coach_id !== $coach->id) {
            abort(403, 'You can only delete your own teams.');
        }

        if ($team->isUsedInSystem()) {
            return redirect()->route('coach.team.index')
                ->with('error', "Cannot delete \"{$team->name}\" — this team is enrolled in one or more games. Remove the team from all games first.");
        }

        $team->delete();

        return redirect()->route('coach.team.index')->with('success', 'Team deleted successfully.');
    }

    public function addAthlete(Request $request, Team $team): RedirectResponse
    {
        $coach = $request->user();

        if ($team->coach_id !== $coach->id) {
            abort(403, 'You can only manage your own teams.');
        }

        $request->validate([
            'athlete_id' => 'required|exists:athletes,id',
        ]);

        $athlete = Athlete::findOrFail($request->athlete_id);

        $coachProgramIds = $coach->programs()->pluck('programs.id')->toArray();

        if (!empty($coachProgramIds) && !in_array($athlete->program_id, $coachProgramIds)) {
            return redirect()->back()->with('error', 'You can only add athletes from your assigned programs.');
        }

        if ($team->athletes()->where('athlete_id', $athlete->id)->exists()) {
            return redirect()->back()->with('error', 'Athlete is already on this team.');
        }

        $team->athletes()->attach($athlete->id);

        return redirect()->back()->with('success', 'Athlete added to team.');
    }

    public function removeAthlete(Team $team, Athlete $athlete): RedirectResponse
    {
        $coach = auth()->user();

        if ($team->coach_id !== $coach->id) {
            abort(403, 'You can only manage your own teams.');
        }

        $team->athletes()->detach($athlete->id);

        return redirect()->back()->with('success', 'Athlete removed from team.');
    }
}
