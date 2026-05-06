<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMedicalRecordRequest;
use App\Models\Athlete;
use App\Models\MedicalRecord;
use App\Models\MedicalRecordDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalRecordController extends Controller
{
    public function update(UpdateMedicalRecordRequest $request, Athlete $athlete): RedirectResponse
    {
        $data = $request->validated();
        $data['nurse_id'] = $request->user()->id;

        MedicalRecord::updateOrCreate(
            ['athlete_id' => $athlete->id],
            $data
        );

        return redirect()->route('nurse.athletes.show', $athlete)
            ->with('success', 'Medical record saved.');
    }

    public function storeDocument(Request $request, Athlete $athlete): RedirectResponse
    {
        $validated = $request->validate([
            'label' => 'required|string|max:150',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $record = MedicalRecord::firstOrCreate(
            ['athlete_id' => $athlete->id],
            ['blood_type' => 'unknown', 'clearance_status' => 'pending']
        );

        $file = $validated['document'];
        $path = $file->store("medical-records/{$athlete->id}", 'public');

        MedicalRecordDocument::create([
            'medical_record_id' => $record->id,
            'label' => $validated['label'],
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('nurse.athletes.show', $athlete)
            ->with('success', 'Document uploaded.');
    }

    public function destroyDocument(MedicalRecordDocument $document): RedirectResponse
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $athleteId = $document->medicalRecord?->athlete_id;
        $document->delete();

        if ($athleteId) {
            return redirect()->route('nurse.athletes.show', $athleteId)
                ->with('success', 'Document deleted.');
        }

        return redirect()->route('nurse.athletes.index')
            ->with('success', 'Document deleted.');
    }
}
