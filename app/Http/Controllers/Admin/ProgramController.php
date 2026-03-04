<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProgramController extends Controller
{
    public function index(Request $request): Response
    {
        $programs = Program::with('department')
            ->when($request->department_id, fn($q, $id) => $q->where('department_id', $id))
            ->orderBy('name')
            ->get();

        return Inertia::render('Admin/Programs/Index', [
            'programs'    => $programs,
            'departments' => Department::orderBy('name')->get(),
            'filters'     => ['department_id' => $request->department_id],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'          => 'required|string|max:150',
            'department_id' => 'required|exists:departments,id',
        ]);
        Program::create($request->only('name', 'department_id'));
        return back()->with('success', 'Program created.');
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $request->validate([
            'name'          => 'required|string|max:150',
            'department_id' => 'required|exists:departments,id',
        ]);
        $program->update($request->only('name', 'department_id'));
        return back()->with('success', 'Program updated.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->athleteProfiles()->exists()) {
            return back()->with('error', 'Cannot delete program with enrolled athletes.');
        }
        $program->delete();
        return back()->with('success', 'Program deleted.');
    }
}
