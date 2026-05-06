<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AthleteController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Athlete::with(['program.department', 'sports'])
            ->leftJoin('medical_records', 'athletes.id', '=', 'medical_records.athlete_id')
            ->select('athletes.*', 'medical_records.clearance_status as clearance_status');

        if ($request->filled('search')) {
            $query->where('athletes.name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('clearance_status')) {
            if ($request->clearance_status === 'unprofiled') {
                $query->whereNull('medical_records.id');
            } else {
                $query->where('medical_records.clearance_status', $request->clearance_status);
            }
        }

        $athletes = $query->orderBy('athletes.name')->paginate(20)->withQueryString();

        return Inertia::render('Nurse/Athletes/Index', [
            'athletes' => $athletes,
            'filters' => $request->only(['search', 'clearance_status']),
        ]);
    }

    public function show(Athlete $athlete): Response
    {
        $athlete->load(['program.department', 'sports']);

        $record = MedicalRecord::with(['documents', 'nurse:id,name'])
            ->firstOrCreate(
                ['athlete_id' => $athlete->id],
                ['blood_type' => 'unknown', 'clearance_status' => 'pending']
            );

        return Inertia::render('Nurse/Athletes/Show', [
            'athlete' => [
                'id' => $athlete->id,
                'name' => $athlete->name,
                'photo_url' => $athlete->photo_url,
                'year_level' => $athlete->year_level,
                'program' => $athlete->program ? [
                    'id' => $athlete->program->id,
                    'name' => $athlete->program->name,
                    'department' => $athlete->program->department ? [
                        'id' => $athlete->program->department->id,
                        'name' => $athlete->program->department->name,
                    ] : null,
                ] : null,
                'sports' => $athlete->sports->map(fn($s) => ['id' => $s->id, 'name' => $s->name]),
            ],
            'record' => [
                'id' => $record->id,
                'blood_type' => $record->blood_type,
                'height_cm' => $record->height_cm,
                'weight_kg' => $record->weight_kg,
                'allergies' => $record->allergies,
                'medical_conditions' => $record->medical_conditions,
                'emergency_contact_name' => $record->emergency_contact_name,
                'emergency_contact_phone' => $record->emergency_contact_phone,
                'clearance_status' => $record->clearance_status,
                'clearance_notes' => $record->clearance_notes,
                'last_checkup_at' => $record->last_checkup_at?->format('Y-m-d'),
                'updated_at' => $record->updated_at?->diffForHumans(),
                'nurse_name' => $record->nurse?->name,
                'documents' => $record->documents->map(fn($d) => [
                    'id' => $d->id,
                    'label' => $d->label,
                    'file_url' => $d->file_url,
                    'mime_type' => $d->mime_type,
                    'file_size' => $d->file_size,
                    'created_at' => $d->created_at->diffForHumans(),
                ]),
            ],
        ]);
    }
}
