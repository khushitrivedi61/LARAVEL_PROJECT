<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Comment;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Announcement $announcement)
    {
        $user = Auth::user();
        $classroom = $announcement->classroom;

        // Authorization check
        $isTeacher = $user->isTeacher() && $classroom->teacher_id === $user->id;
        $isStudent = $user->isStudent() && $classroom->students()->where('user_id', $user->id)->exists();

        if (!$isTeacher && !$isStudent) {
            abort(403, 'You are not a member of this classroom.');
        }

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        // If parent_id provided, ensure it belongs to the same announcement
        if (!empty($validated['parent_id'])) {
            $parent = Comment::find($validated['parent_id']);
            if (!$parent || $parent->announcement_id !== $announcement->id) {
                return back()->with('error', 'Invalid parent comment.');
            }
        }

        $comment = Comment::create([
            'announcement_id' => $announcement->id,
            'user_id' => $user->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'comment' => $validated['comment'],
        ]);

        // Notifications
        if (!empty($validated['parent_id'])) {
            // Reply: notify original comment author if different from commenter
            $parentComment = Comment::find($validated['parent_id']);
            if ($parentComment && $parentComment->user_id !== $user->id) {
                $parentComment->user->notify(new NewCommentNotification($comment));
            }
        } else {
            // Top-level comment: notify teacher if student commented
            if ($user->id !== $announcement->user_id) {
                $announcement->user->notify(new NewCommentNotification($comment));
            }
        }

        return redirect()->route('announcements.show', $announcement->id . '#comment-' . $comment->id)
            ->with('success', 'Comment posted successfully.');
    }

    public function update(Request $request, Comment $comment)
    {
        $user = Auth::user();

        // Only author can edit comment text
        if ($comment->user_id !== $user->id) {
            abort(403, 'You can only edit your own comments.');
        }

        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update([
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('announcements.show', $comment->announcement_id . '#comment-' . $comment->id)
            ->with('success', 'Comment updated successfully.');
    }

    public function destroy(Comment $comment)
    {
        $user = Auth::user();
        $announcement = $comment->announcement;
        $classroom = $announcement->classroom;

        // Author can delete their own comment, OR teacher of the classroom can moderate/delete any comment
        $isAuthor = $comment->user_id === $user->id;
        $isTeacher = $user->isTeacher() && $classroom->teacher_id === $user->id;

        if (!$isAuthor && !$isTeacher) {
            abort(403, 'You do not have permission to delete this comment.');
        }

        $announcementId = $comment->announcement_id;
        $comment->delete();

        return redirect()->route('announcements.show', $announcementId)
            ->with('success', 'Comment deleted successfully.');
    }
}
