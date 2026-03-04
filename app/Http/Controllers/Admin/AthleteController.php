<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AthleteProfile;
use App\Models\Department;
use App\Models\Program;
use App\Models\Sport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class AthleteController extends Controller
{
    public function index(Request $request): Response
    {
        $athletes = User::where('role', 'athlete')
            ->with('athleteProfile.sport', 'athleteProfile.program.department')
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

    public function create(): Response
    {
        return Inertia::render('Admin/Athletes/Create', [
            'sports'      => Sport::all(),
            'departments' => Department::orderBy('name')->get(),
            'programs'    => Program::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:8|confirmed',
            'program_id'    => 'required|exists:programs,id',
            'year_level'    => 'required|in:1st,2nd,3rd,4th',
            'sport_id'      => 'required|exists:sports,id',
            'status'        => 'required|in:pending,approved,rejected,inactive',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $user = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'role'              => 'athlete',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]);

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('athletes', 'public');
            }

            AthleteProfile::create([
                'user_id'    => $user->id,
                'program_id' => $validated['program_id'],
                'year_level' => $validated['year_level'],
                'sport_id'   => $validated['sport_id'],
                'status'     => $validated['status'],
                'photo'      => $photoPath,
            ]);
        });

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete created successfully.');
    }

    public function show(User $athlete): Response
    {
        $athlete->load('athleteProfile.sport', 'athleteProfile.program.department');

        $this->authorize('view', $athlete->athleteProfile ?? AthleteProfile::class);

        return Inertia::render('Admin/Athletes/Show', [
            'athlete' => $athlete,
        ]);
    }

    public function approve(User $athlete): RedirectResponse
    {
        $this->authorize('approve', $athlete->athleteProfile ?? AthleteProfile::class);

        $athlete->athleteProfile->update(['status' => 'approved']);

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete approved successfully.');
    }

    public function reject(User $athlete): RedirectResponse
    {
        $this->authorize('reject', $athlete->athleteProfile ?? AthleteProfile::class);

        $athlete->athleteProfile->update(['status' => 'rejected']);

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete rejected.');
    }

    public function destroy(User $athlete): RedirectResponse
    {
        $this->authorize('delete', $athlete->athleteProfile ?? AthleteProfile::class);

        $athlete->athleteProfile->update(['status' => 'inactive']);

        return redirect()->route('admin.athletes.index')->with('success', 'Athlete deactivated.');
    }
}
