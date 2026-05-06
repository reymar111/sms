<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->role === 'nurse';
    }

    public function rules(): array
    {
        return [
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-,unknown',
            'height_cm' => 'nullable|numeric|min:0|max:300',
            'weight_kg' => 'nullable|numeric|min:0|max:500',
            'allergies' => 'nullable|string|max:2000',
            'medical_conditions' => 'nullable|string|max:2000',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'clearance_status' => 'required|in:cleared,pending,restricted',
            'clearance_notes' => 'nullable|string|max:1000',
            'last_checkup_at' => 'nullable|date|before_or_equal:today',
        ];
    }
}
