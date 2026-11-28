<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'user_id',
        'category_id',
        'title',
        'content',
        'publication_date',
        'due_date',
        'is_pinned',
    ];

    protected function casts(): array
    {
        return [
            'publication_date' => 'date',
            'due_date' => 'datetime',
            'is_pinned' => 'boolean',
        ];
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(AnnouncementAttachment::class);
    }

    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    // Top-level comments only
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->latest();
    }

    // All comments
    public function allComments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function isReadBy(?User $user): bool
    {
        if (!$user) return false;
        return $this->reads()->where('user_id', $user->id)->exists();
    }

    public function scopePinnedFirst($query)
    {
        return $query->orderBy('is_pinned', 'desc')->orderBy('publication_date', 'desc')->orderBy('id', 'desc');
    }

    public function getDueStatusAttribute(): ?string
    {
        if (!$this->due_date) {
            return null;
        }

        $now = Carbon::now();
        if ($this->due_date->isPast()) {
            return 'overdue';
        }

        if ($this->due_date->diffInHours($now) <= 48) {
            return 'approaching';
        }

        return 'upcoming';
    }
}
