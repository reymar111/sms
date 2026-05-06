<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SportController extends Controller
{
    public function index(): Response
    {
        $sports = Sport::withCount('teams')->get();
        return Inertia::render('Admin/Settings/Sports/Index', [
            'sports' => $sports,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:sports,name',
            'description' => 'nullable|string',
            'format' => 'required|in:single_elimination,double_elimination',
        ]);

        Sport::create($validated);
        return redirect()->route('admin.sports.index')->with('success', 'Sport created successfully.');
    }

    public function update(Request $request, Sport $sport): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:sports,name,' . $sport->id,
            'description' => 'nullable|string',
            'format' => 'required|in:single_elimination,double_elimination',
        ]);

        $sport->update($validated);
        return redirect()->route('admin.sports.index')->with('success', 'Sport updated successfully.');
    }

    public function destroy(Sport $sport): RedirectResponse
    {
        if ($sport->teams()->exists()) {
            return redirect()->route('admin.sports.index')->with('error', 'Cannot delete sport with existing teams.');
        }

        $sport->delete();
        return redirect()->route('admin.sports.index')->with('success', 'Sport deleted successfully.');
    }
}
