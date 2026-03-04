<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AthleteProfile;
use App\Models\Sport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AthleteController extends Controller
{
    public function index(Request $request): Response
    {
        $athletes = User::where('role', 'athlete')
            ->with('athleteProfile.sport')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->sport_id, function ($query, $sport_id) {
                $query->whereHas('athleteProfile', function ($q) use ($sport_id) {
                    $q->where('sport_id', $sport_id);
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->whereHas('athleteProfile', function ($q) use ($status) {
                    $q->where('status', $status);
                });
            })
            ->paginate(15);

        $sports = Sport::all();

        return Inertia::render('Admin/Athletes/Index', [
            'athletes' => $athletes,
            'sports' => $sports,
            'filters' => [
                'search' => $request->search,
                'sport_id' => $request->sport_id,
                'status' => $request->status,
            ],
        ]);
    }

    public function show(User $athlete): Response
    {
        $this->authorize('view', $athlete->athleteProfile);

        $athlete->load('athleteProfile.sport');

        return Inertia::render('Admin/Athletes/Show', [
            'athlete' => $athlete,
        ]);
    }

    public function approve(User $athlete): RedirectResponse
    {
        $this->authorize('approve', $athlete->athleteProfile);

        $athlete->athleteProfile->update(['status' => 'approved']);

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete approved successfully.');
    }

    public function reject(User $athlete): RedirectResponse
    {
        $this->authorize('reject', $athlete->athleteProfile);

        $athlete->athleteProfile->update(['status' => 'rejected']);

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete rejected.');
    }

    public function destroy(User $athlete): RedirectResponse
    {
        $this->authorize('delete', $athlete->athleteProfile);

        $athlete->athleteProfile->update(['status' => 'inactive']);

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete deactivated.');
    }
}
