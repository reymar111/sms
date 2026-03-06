<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSchoolYearRequest;
use App\Models\SchoolYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SchoolYearController extends Controller
{
    public function index(): Response
    {
        $schoolYears = SchoolYear::orderByDesc('start_year')->get();

        return Inertia::render('Admin/SchoolYears/Index', [
            'schoolYears' => $schoolYears,
        ]);
    }

    public function store(StoreSchoolYearRequest $request): RedirectResponse
    {
        SchoolYear::create($request->validated());

        return redirect()->back()->with('success', 'School year created successfully.');
    }

    public function destroy(SchoolYear $schoolYear): RedirectResponse
    {
        // Check if school year has linked records
        if (
            $schoolYear->events()->exists() ||
            $schoolYear->equipment()->exists() ||
            $schoolYear->athletes()->exists() ||
            $schoolYear->teams()->exists()
        ) {
            return redirect()->back()->with('error', 'Cannot delete school year with linked records.');
        }

        $schoolYear->delete();

        return redirect()->back()->with('success', 'School year deleted successfully.');
    }

    public function setActive(SchoolYear $schoolYear): RedirectResponse
    {
        DB::transaction(function () use ($schoolYear) {
            // Deactivate all school years
            SchoolYear::query()->update(['is_active' => false]);

            // Activate the selected school year
            $schoolYear->update(['is_active' => true]);
        });

        return redirect()->back()->with('success', "School year '{$schoolYear->name}' set as active.");
    }
}
