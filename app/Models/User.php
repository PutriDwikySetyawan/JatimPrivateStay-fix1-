<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected static function booted(): void
    {
        static::creating(function (self $user): void {
            if (in_array($user->role, ['customer', 'admin'], true) && empty($user->status)) {
                $user->status = self::STATUS_ACTIVE;
            }
        });

        static::saving(function (self $user): void {
            $user->status = match ($user->status) {
                'approved', 'active' => self::STATUS_ACTIVE,
                'rejected', 'pending', 'inactive' => self::STATUS_INACTIVE,
                default => $user->status ?: self::STATUS_ACTIVE,
            };
        });
    }

    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar',
        'status',
        'phone',
        'profile_photo',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'balance',
        'role',
        'password',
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
            'balance' => 'decimal:2',
        ];
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedProperties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'wishlists')->withTimestamps();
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

    public function platformReviews(): HasMany
    {
        return $this->hasMany(PlatformReview::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'owner_id');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isInactive(): bool
    {
        return $this->status === self::STATUS_INACTIVE;
    }
}
