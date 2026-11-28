<?php

namespace App\Notifications;

use App\Models\Announcement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAnnouncementNotification extends Notification
{
    use Queueable;

    public function __construct(public Announcement $announcement)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_announcement',
            'announcement_id' => $this->announcement->id,
            'classroom_id' => $this->announcement->classroom_id,
            'classroom_name' => $this->announcement->classroom->name,
            'title' => $this->announcement->title,
            'message' => 'New announcement posted in ' . $this->announcement->classroom->name . ': "' . $this->announcement->title . '"',
            'url' => route('announcements.show', $this->announcement->id),
            'created_at' => now()->toIso8601String(),
        ];
    }
}
