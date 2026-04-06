<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Program;
use App\Models\Sport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = User::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($request->role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->with(['sports', 'programs'])
            ->paginate(15);

        return Inertia::render('Admin/Settings/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $request->search,
                'role' => $request->role,
                'status' => $request->status,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Settings/Users/Create', [
            'sports' => Sport::orderBy('name')->get(),
            'programs' => Program::with('department')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
            'email_verified_at' => now(),
        ]);

        if ($validated['role'] === 'coach') {
            $user->sports()->sync($validated['sport_ids'] ?? []);
            $user->programs()->sync($validated['program_ids'] ?? []);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user): Response
    {
        return Inertia::render('Admin/Settings/Users/Edit', [
            'user' => $user->load(['sports', 'programs']),
            'sports' => Sport::orderBy('name')->get(),
            'programs' => Program::with('department')->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        if ($validated['role'] === 'coach') {
            $user->sports()->sync($validated['sport_ids'] ?? []);
            $user->programs()->sync($validated['program_ids'] ?? []);
        } else {
            $user->sports()->detach();
            $user->programs()->detach();
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting the last admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() === 1) {
            return redirect()->route('admin.users.index')->with('error', 'Cannot delete the last admin account.');
        }

        // Prevent deleting a coach who is still assigned to teams
        if ($user->role === 'coach' && $user->coachedTeams()->exists()) {
            $teamNames = $user->coachedTeams()->pluck('name')->join(', ');
            return redirect()->route('admin.users.index')->with('error', "Cannot delete this coach. They are still assigned to the following team(s): {$teamNames}. Please reassign or remove the coach from those teams first.");
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
