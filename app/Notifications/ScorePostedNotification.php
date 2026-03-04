<?php

namespace App\Notifications;

use App\Models\Game;
use Illuminate\Notifications\Notification;

class ScorePostedNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(private Game $game)
    {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $homeTeam = $this->game->homeTeam?->name ?? 'Home Team';
        $awayTeam = $this->game->awayTeam?->name ?? 'Away Team';

        return [
            'type' => 'score_posted',
            'message' => "Game result recorded: {$homeTeam} vs {$awayTeam}",
            'game_id' => $this->game->id,
            'event_name' => $this->game->event->name,
            'link' => '/standings',
        ];
    }
}
