<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_PENDING = 'pending';

    protected $fillable = [
        'owner_id',
        'name',
        'description',
        'property_type',
        'address',
        'city',
        'province',
        'postal_code',
        'maps_link',
        'latitude',
        'longitude',
        'price_per_night',
        'guest_capacity',
        'room_count',
        'bed_count',
        'bath_count',
        'facilities',
        'rules',
        'status',
        'rating_avg',
        'rating_count',
    ];

    protected $casts = [
        'facilities' => 'array',
        'price_per_night' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'guest_capacity' => 'integer',
        'room_count' => 'integer',
        'bed_count' => 'integer',
        'bath_count' => 'integer',
        'rating_avg' => 'float',
        'rating_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $property): void {
            $property->status = match ($property->status) {
                'approved', 'active' => self::STATUS_ACTIVE,
                'submitted', 'pending' => self::STATUS_PENDING,
                'rejected', 'draft', 'inactive' => self::STATUS_INACTIVE,
                default => $property->status ?: self::STATUS_PENDING,
            };
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->propertyReviews();
    }

    public function propertyReviews(): HasMany
    {
        return $this->hasMany(PropertyReview::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_ACTIVE)
            ->whereHas('owner', fn (Builder $ownerQuery) => $ownerQuery->where('status', User::STATUS_ACTIVE));
    }

    public function isBookable(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && $this->owner !== null
            && $this->owner->isActive();
    }
}
