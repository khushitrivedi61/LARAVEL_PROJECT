<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewCommentNotification extends Notification
{
    use Queueable;

    public function __construct(public Comment $comment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $announcement = $this->comment->announcement;
        $authorName = $this->comment->user->name;
        $isReply = $this->comment->parent_id !== null;

        return [
            'type' => $isReply ? 'new_reply' : 'new_comment',
            'comment_id' => $this->comment->id,
            'announcement_id' => $announcement->id,
            'classroom_id' => $announcement->classroom_id,
            'title' => $isReply ? 'New reply to comment' : 'New comment on announcement',
            'message' => $authorName . ($isReply ? ' replied to a comment on: ' : ' commented on: ') . '"' . $announcement->title . '"',
            'url' => route('announcements.show', $announcement->id),
            'created_at' => now()->toIso8601String(),
        ];
    }
}
