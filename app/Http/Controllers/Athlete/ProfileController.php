<?php

namespace App\Http\Controllers\Athlete;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAthleteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $athleteProfile = $user->athleteProfile;

        return Inertia::render('Athlete/Profile/Show', [
            'athlete' => $athleteProfile,
            'user' => $user,
        ]);
    }

    public function edit(Request $request): Response
    {
        $user = $request->user();
        $athleteProfile = $user->athleteProfile;

        return Inertia::render('Athlete/Profile/Edit', [
            'athlete' => $athleteProfile,
            'user' => $user,
        ]);
    }

    public function update(UpdateAthleteRequest $request): RedirectResponse
    {
        $athleteProfile = $request->user()->athleteProfile;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $path = $file->store('athletes', 'public');
            $athleteProfile->photo = $path;
        }

        $athleteProfile->update($request->validated());

        return redirect()->route('athlete.profile.show')->with('success', 'Profile updated successfully.');
    }
}
