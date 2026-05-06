<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicalRecord extends Model
{
    protected $fillable = [
        'athlete_id',
        'nurse_id',
        'blood_type',
        'height_cm',
        'weight_kg',
        'allergies',
        'medical_conditions',
        'emergency_contact_name',
        'emergency_contact_phone',
        'clearance_status',
        'clearance_notes',
        'last_checkup_at',
    ];

    protected $casts = [
        'last_checkup_at' => 'date',
        'height_cm' => 'decimal:2',
        'weight_kg' => 'decimal:2',
    ];

    public function athlete(): BelongsTo
    {
        return $this->belongsTo(Athlete::class);
    }

    public function nurse(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MedicalRecordDocument::class);
    }
}
