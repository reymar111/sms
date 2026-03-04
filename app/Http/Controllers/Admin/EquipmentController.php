<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use App\Models\Equipment;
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

        $query = Equipment::with('sport');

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
            'filters' => [
                'name' => $request->string('name'),
                'sport_id' => $request->string('sport_id'),
                'condition' => $request->string('condition'),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Equipment::class);

        $sports = Sport::all();

        return Inertia::render('Admin/Equipment/Create', [
            'sports' => $sports,
        ]);
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Equipment::class);

        Equipment::create($request->validated());

        return redirect()->route('admin.equipment.index')
            ->with('success', 'Equipment added successfully.');
    }

    public function edit(Equipment $equipment): Response
    {
        $this->authorize('update', $equipment);

        $sports = Sport::all();

        return Inertia::render('Admin/Equipment/Edit', [
            'equipment' => $equipment,
            'sports' => $sports,
        ]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $this->authorize('update', $equipment);

        $equipment->update($request->validated());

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
