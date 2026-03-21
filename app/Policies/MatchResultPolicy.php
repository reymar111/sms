<?php

namespace App\Policies;

use App\Models\GameMatch;
use App\Models\User;

class MatchResultPolicy
{
    public function create(User $user, GameMatch $match): bool
    {
        // Only admin can record scores
        return $user->role === 'admin';
    }

    public function update(User $user, GameMatch $match): bool
    {
        return $this->create($user, $match);
    }

    public function view(User $user): bool
    {
        return true;
    }
}
