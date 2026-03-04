<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Notifications\Notification;

class NewAnnouncementNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(private Announcement $announcement)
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
        $excerpt = substr($this->announcement->body, 0, 100);

        return [
            'type' => 'announcement',
            'title' => $this->announcement->title,
            'message' => $excerpt,
            'announcement_id' => $this->announcement->id,
            'link' => '/',
        ];
    }
}
