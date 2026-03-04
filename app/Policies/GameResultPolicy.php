<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

class GameResultPolicy
{
    public function create(User $user, Game $game): bool
    {
        // Admin can record any game
        if ($user->role === 'admin') {
            return true;
        }

        // Coach can only record for their own team's games
        if ($user->role === 'coach') {
            return $game->homeTeam?->coach_id === $user->id || $game->awayTeam?->coach_id === $user->id;
        }

        return false;
    }

    public function update(User $user, Game $game): bool
    {
        return $this->create($user, $game);
    }

    public function view(User $user): bool
    {
        return true;
    }
}
