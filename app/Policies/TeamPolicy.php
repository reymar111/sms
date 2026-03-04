<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Team $team): bool
    {
        return $user->role === 'admin' || ($user->role === 'coach' && $user->id === $team->coach_id);
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Team $team): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Team $team): bool
    {
        return $user->role === 'admin';
    }
}
