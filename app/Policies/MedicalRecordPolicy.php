<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'nurse';
    }

    public function view(User $user, MedicalRecord $record): bool
    {
        return $user->role === 'nurse';
    }

    public function update(User $user, MedicalRecord $record): bool
    {
        return $user->role === 'nurse';
    }

    public function uploadDocument(User $user, MedicalRecord $record): bool
    {
        return $user->role === 'nurse';
    }

    public function deleteDocument(User $user, MedicalRecord $record): bool
    {
        return $user->role === 'nurse';
    }
}
