<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DepartmentController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Departments/Index', [
            'departments' => Department::withCount('programs')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['name' => 'required|string|max:150|unique:departments,name']);
        Department::create(['name' => $request->name]);
        return back()->with('success', 'Department created.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $request->validate(['name' => 'required|string|max:150|unique:departments,name,' . $department->id]);
        $department->update(['name' => $request->name]);
        return back()->with('success', 'Department updated.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        if ($department->programs()->exists()) {
            return back()->with('error', 'Cannot delete department with existing programs.');
        }
        $department->delete();
        return back()->with('success', 'Department deleted.');
    }
}
