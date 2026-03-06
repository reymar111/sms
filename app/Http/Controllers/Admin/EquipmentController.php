<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Equipment;
use App\Models\SchoolYear;
use App\Models\Sport;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class EquipmentController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Equipment::class);

        $activeSchoolYear = SchoolYear::getActive();
        $query = Equipment::with('sport');

        // Filter by school year
        if ($request->filled('school_year_id')) {
            $query->where('school_year_id', $request->string('school_year_id'));
        } elseif ($activeSchoolYear) {
            $query->where('school_year_id', $activeSchoolYear->id);
        }

        // Filter by name
        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->string('name') . '%');
        }

        // Filter by sport
        if ($request->filled('sport_id')) {
            $query->where('sport_id', $request->string('sport_id'));
        }

        // Filter by condition
        if ($request->filled('condition')) {
            $query->where('condition', $request->string('condition'));
        }

        $equipment = $query->paginate(15);
        $sports = Sport::all();

        return Inertia::render('Admin/Equipment/Index', [
            'equipment' => $equipment,
            'sports' => $sports,
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
            'filters' => [
                'name' => $request->string('name'),
                'sport_id' => $request->string('sport_id'),
                'condition' => $request->string('condition'),
                'school_year_id' => $request->string('school_year_id'),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Equipment::class);

        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Equipment/Create', [
            'sports' => Sport::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Equipment::class);

        // Ensure school_year_id is set (default to active school year)
        $equipmentData = $request->validated();
        if (empty($equipmentData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $equipmentData['school_year_id'] = $activeSchoolYear?->id;
        }

        Equipment::create($equipmentData);

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment added successfully.');
    }

    public function edit(Equipment $equipment): Response
    {
        $this->authorize('update', $equipment);

        $activeSchoolYear = SchoolYear::getActive();

        return Inertia::render('Admin/Equipment/Edit', [
            'equipment' => $equipment,
            'sports' => Sport::all(),
            'schoolYears' => SchoolYear::orderByDesc('start_year')->get(),
            'activeSchoolYear' => $activeSchoolYear,
        ]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $this->authorize('update', $equipment);

        // Ensure school_year_id is set (default to active school year if not provided)
        $equipmentData = $request->validated();
        if (empty($equipmentData['school_year_id'])) {
            $activeSchoolYear = SchoolYear::getActive();
            $equipmentData['school_year_id'] = $activeSchoolYear?->id;
        }

        $equipment->update($equipmentData);

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->authorize('delete', $equipment);

        $equipment->delete();

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment deleted successfully.');
    }
}
