<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $connection = 'sqlite';

    protected $fillable = [
        'name',
        'username',
        'email',
        'email_verified_at',
        'password',
        'bio',
        'profile_picture',
        'location',
        'latitude',
        'longitude',
        'is_admin',
        'is_blocked',
        'last_seen_at',
        'otp_code',
        'otp_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_blocked' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
            'otp_code' => 'string',
            'otp_expires_at' => 'datetime',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function attendingEvents(): HasMany
    {
        return $this->hasMany(EventAttendee::class);
    }

    public function userFollowers(): HasMany
    {
        return $this->hasMany(Follow::class, 'following_id');
    }

    public function userFollowing(): HasMany
    {
        return $this->hasMany(Follow::class, 'follower_id');
    }

    public function followers()
    {
        return User::whereIn('id', $this->userFollowers()->pluck('follower_id'))->get();
    }

    public function following()
    {
        return User::whereIn('id', $this->userFollowing()->pluck('following_id'))->get();
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function isFollowing(User $user): bool
    {
        return $this->userFollowing()->where('following_id', $user->id)->exists();
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at && $this->last_seen_at->diffInMinutes(now()) < 5;
    }

    public function getProfilePictureUrlAttribute(): string
    {
        if ($this->profile_picture) {
            return asset('storage/'.$this->profile_picture);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=6366f1&color=fff';
    }

    public function getFollowersCountAttribute(): int
    {
        return $this->userFollowers()->count();
    }

    public function getFollowingCountAttribute(): int
    {
        return $this->userFollowing()->count();
    }

    public function getEventsCountAttribute(): int
    {
        return $this->events()->count();
    }
}
