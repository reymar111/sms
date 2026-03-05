<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAthleteRequest;
use App\Http\Requests\UpdateAthleteRequest;
use App\Models\Athlete;
use App\Models\Program;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AthleteController extends Controller
{
    public function index(Request $request): Response
    {
        $athletes = Athlete::query()
            ->with('sports', 'program.department')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate(15);

        return Inertia::render('Admin/Athletes/Index', [
            'athletes' => $athletes,
            'filters' => [
                'search' => $request->search,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Athletes/Create', [
            'sports'   => Sport::all(),
            'programs' => Program::orderBy('name')->get(),
        ]);
    }

    public function store(StoreAthleteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('athletes', 'public');
        }

        $athlete = Athlete::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'program_id' => $validated['program_id'],
            'year_level' => $validated['year_level'],
            'status' => $validated['status'] ?? 'pending',
            'photo' => $photoPath,
        ]);

        // Attach selected sports to the athlete
        if (!empty($validated['sport_ids'])) {
            $athlete->sports()->attach($validated['sport_ids']);
        }

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete created successfully.');
    }

    public function show(Athlete $athlete): Response
    {
        $athlete->load('sports', 'program.department');

        return Inertia::render('Admin/Athletes/Show', [
            'athlete' => $athlete,
        ]);
    }

    public function edit(Athlete $athlete): Response
    {
        $athlete->load('sports', 'program.department');

        return Inertia::render('Admin/Athletes/Edit', [
            'athlete' => $athlete,
            'sports' => Sport::all(),
            'programs' => Program::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateAthleteRequest $request, Athlete $athlete): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = $athlete->photo;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('athletes', 'public');
        }

        $athlete->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'program_id' => $validated['program_id'],
            'year_level' => $validated['year_level'],
            'status' => $validated['status'] ?? $athlete->status,
            'photo' => $photoPath,
        ]);

        // Sync selected sports with the athlete
        if (!empty($validated['sport_ids'])) {
            $athlete->sports()->sync($validated['sport_ids']);
        }

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete updated successfully.');
    }

    public function approve(Athlete $athlete): RedirectResponse
    {
        $athlete->update(['status' => 'approved']);

        return redirect()->route('admin.athletes.show', $athlete)->with('success', 'Athlete approved.');
    }

    public function reject(Athlete $athlete): RedirectResponse
    {
        $athlete->update(['status' => 'rejected']);

        return redirect()->route('admin.athletes.show', $athlete)->with('success', 'Athlete rejected.');
    }

    public function destroy(Athlete $athlete): RedirectResponse
    {
        $athlete->delete();

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete deleted.');
    }
}
