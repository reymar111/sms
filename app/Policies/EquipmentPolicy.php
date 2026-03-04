<?php

namespace App\Policies;

use App\Models\User;

class EquipmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user): bool
    {
        return $user->role === 'admin';
    }
}
