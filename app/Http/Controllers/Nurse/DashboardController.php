<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Athlete;
use App\Models\MedicalRecord;
use App\Models\MedicalRecordDocument;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $totalAthletes = Athlete::count();
        $cleared = MedicalRecord::where('clearance_status', 'cleared')->count();
        $pending = MedicalRecord::where('clearance_status', 'pending')->count();
        $restricted = MedicalRecord::where('clearance_status', 'restricted')->count();
        $unprofiled = $totalAthletes - MedicalRecord::count();

        $recentUploads = MedicalRecordDocument::with('medicalRecord.athlete')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'label' => $doc->label,
                    'athlete_name' => $doc->medicalRecord?->athlete?->name ?? '—',
                    'athlete_id' => $doc->medicalRecord?->athlete_id,
                    'mime_type' => $doc->mime_type,
                    'created_at' => $doc->created_at->diffForHumans(),
                ];
            });

        return Inertia::render('Nurse/Dashboard', [
            'stats' => [
                'totalAthletes' => $totalAthletes,
                'cleared' => $cleared,
                'pending' => $pending,
                'restricted' => $restricted,
                'unprofiled' => max(0, $unprofiled),
            ],
            'recentUploads' => $recentUploads,
        ]);
    }
}
