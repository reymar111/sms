<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\CoachStoreAthleteRequest;
use App\Models\Athlete;
use App\Models\Program;
use App\Models\SchoolYear;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class AthleteController extends Controller
{
    public function create(): Response
    {
        $coach = auth()->user();
        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Coach/Athletes/Create', [
            'sports' => Sport::all(),
            'programs' => Program::orderBy('name')->get(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
            'coachProgram' => $coach->program ? $coach->program->load('department') : null,
        ]);
    }

    public function store(CoachStoreAthleteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('athletes', 'public');
        }

        $schoolYearId = $validated['school_year_id'] ?? null;
        if (empty($schoolYearId)) {
            $activeSchoolYear = SchoolYear::getActive();
            $schoolYearId = $activeSchoolYear?->id;
        }

        $athlete = Athlete::create([
            'name' => $validated['name'],
            'program_id' => $validated['program_id'],
            'year_level' => $validated['year_level'],
            'photo' => $photoPath,
            'school_year_id' => $schoolYearId,
        ]);

        if (!empty($validated['sport_ids'])) {
            $athlete->sports()->attach($validated['sport_ids']);
        }

        return redirect()->route('coach.team.index')->with('success', 'Athlete created successfully.');
    }
}
