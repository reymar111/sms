<?php

namespace App\Policies;

use App\Models\AthleteProfile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AthletePolicy
{
    /**
     * Admin bypasses all policy checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->role === 'admin') {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AthleteProfile $athleteProfile): bool
    {
        return $user->id === $athleteProfile->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AthleteProfile $athleteProfile): bool
    {
        return $user->id === $athleteProfile->user_id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AthleteProfile $athleteProfile): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can approve an athlete.
     */
    public function approve(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can reject an athlete.
     */
    public function reject(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AthleteProfile $athleteProfile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AthleteProfile $athleteProfile): bool
    {
        return false;
    }
}
