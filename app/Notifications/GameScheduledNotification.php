<?php

namespace App\Notifications;

use App\Models\Game;
use Illuminate\Notifications\Notification;

class GameScheduledNotification extends Notification
{
    public function __construct(private Game $game)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'game_scheduled',
            'message' => 'New matches have been scheduled for ' . $this->game->name,
            'game_id' => $this->game->id,
            'link' => '/schedule',
        ];
    }
}
