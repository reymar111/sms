<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAthleteRequest;
use App\Http\Requests\UpdateAthleteRequest;
use App\Models\AthleteProfile;
use App\Models\Department;
use App\Models\Program;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $athleteProfile = $user->athleteProfile;

        if (!$athleteProfile) {
            return redirect()->route('athlete.profile.create');
        }

        return Inertia::render('Athlete/Profile/Show', [
            'athlete' => $athleteProfile->load('sport', 'program.department'),
            'user' => $user,
        ]);
    }

    public function create(Request $request): Response|RedirectResponse
    {
        if ($request->user()->athleteProfile) {
            return redirect()->route('athlete.profile.show');
        }

        return Inertia::render('Athlete/Profile/Create', [
            'sports'      => Sport::all(),
            'departments' => Department::orderBy('name')->get(),
            'programs'    => Program::orderBy('name')->get(),
        ]);
    }

    public function store(StoreAthleteRequest $request): RedirectResponse
    {
        if ($request->user()->athleteProfile) {
            return redirect()->route('athlete.profile.show');
        }

        $data = $request->safe()->except('photo');
        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('athletes', 'public');
        }

        AthleteProfile::create($data);

        return redirect()->route('athlete.profile.show')->with('success', 'Profile created! Awaiting admin approval.');
    }

    public function edit(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $athleteProfile = $user->athleteProfile;

        if (!$athleteProfile) {
            return redirect()->route('athlete.profile.create');
        }

        return Inertia::render('Athlete/Profile/Edit', [
            'athlete'     => $athleteProfile->load('sport', 'program.department'),
            'user'        => $user,
            'sports'      => Sport::all(),
            'departments' => Department::orderBy('name')->get(),
            'programs'    => Program::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateAthleteRequest $request): RedirectResponse
    {
        $athleteProfile = $request->user()->athleteProfile;

        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('athletes', 'public');
        }

        $athleteProfile->update($data);

        return redirect()->route('athlete.profile.show')->with('success', 'Profile updated successfully.');
    }
}
