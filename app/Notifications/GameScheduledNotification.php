<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Notifications\Notification;

class GameScheduledNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(private Event $event)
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
        return [
            'type' => 'game_scheduled',
            'message' => 'New games have been scheduled for ' . $this->event->name,
            'event_id' => $this->event->id,
            'link' => '/schedule',
        ];
    }
}
