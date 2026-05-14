<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $connection = 'sqlite';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'location',
        'latitude',
        'longitude',
        'starts_at',
        'ends_at',
        'image',
        'likes_count',
        'comments_count',
        'attendees_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->with('user')->latest();
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(EventAttendee::class);
    }

    public function isLikedBy(User $user): bool
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }

    public function attendanceStatusFor(User $user): ?string
    {
        $attendee = $this->attendees()->where('user_id', $user->id)->first();

        return $attendee?->status;
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            return Storage::url($this->image);
        }

        return 'https://picsum.photos/seed/'.$this->id.'/800/400';
    }

    /**
     * Scope for nearby events using MongoDB geospatial queries.
     * Note: MongoDB requires a 2dsphere index on latitude/longitude or a location array.
     */
    public function scopeNearby(Builder $query, float $latitude, float $longitude, float $radiusKm = 50): Builder
    {
        // MongoDB distance calculation is different. 
        // For simple lat/lng fields, we can use $near with a maxDistance in radians or meters.
        // For now, I'll use a simplified range check as a fallback if index is not ready, 
        // but the correct way is geospatial.
        return $query->where('latitude', '>', $latitude - ($radiusKm/111))
                     ->where('latitude', '<', $latitude + ($radiusKm/111))
                     ->where('longitude', '>', $longitude - ($radiusKm/111))
                     ->where('longitude', '<', $longitude + ($radiusKm/111));
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeTrending(Builder $query): Builder
    {
        return $query->orderBy('likes_count', 'desc')->orderBy('comments_count', 'desc');
    }
}
