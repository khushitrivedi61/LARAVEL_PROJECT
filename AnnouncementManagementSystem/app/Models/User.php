<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    // Classrooms taught by this user (teacher)
    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class, 'teacher_id');
    }

    // Classrooms joined by this user (student)
    public function joinedClassrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class, 'classroom_user', 'user_id', 'classroom_id')
                    ->withPivot('joined_at')
                    ->withTimestamps();
    }

    // Announcements created by this user
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'user_id');
    }

    // Read records by this student
    public function announcementReads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class, 'user_id');
    }

    // Comments written by this user
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'user_id');
    }
}
