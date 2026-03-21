<?php

namespace App\Notifications;

use App\Models\GameMatch;
use Illuminate\Notifications\Notification;

class ScorePostedNotification extends Notification
{
    public function __construct(private GameMatch $match)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $homeTeam = $this->match->homeTeam?->name ?? 'Home Team';
        $awayTeam = $this->match->awayTeam?->name ?? 'Away Team';

        return [
            'type' => 'score_posted',
            'message' => "Match result recorded: {$homeTeam} vs {$awayTeam}",
            'match_id' => $this->match->id,
            'game_name' => $this->match->game->name,
            'link' => '/standings',
        ];
    }
}
