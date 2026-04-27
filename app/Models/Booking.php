<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Booking extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_ONGOING = 'ongoing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CONFIRMED = 'approved';
    public const STATUS_LEGACY_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'property_id',
        'check_in',
        'check_out',
        'night_count',
        'checkin_datetime',
        'checkout_datetime',
        'subtotal',
        'total_price',
        'total_payment',
        'service_fee',
        'owner_income',
        'payment_proof',
        'payment_method',
        'checkout_reminder_sent_at',
        'completed_at',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'checkin_datetime' => 'datetime',
        'checkout_datetime' => 'datetime',
        'checkout_reminder_sent_at' => 'datetime',
        'completed_at' => 'datetime',
        'night_count' => 'integer',
        'subtotal' => 'decimal:2',
        'total_price' => 'decimal:2',
        'total_payment' => 'decimal:2',
        'service_fee' => 'decimal:2',
        'owner_income' => 'decimal:2',
    ];

    protected $appends = [
        'subtotal_amount',
        'service_fee_amount',
        'total_payment_amount',
        'owner_income_amount',
        'checkin_date_label',
        'checkin_time_label',
        'checkout_date_label',
        'checkout_time_label',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $booking): void {
            if ($booking->checkin_datetime instanceof Carbon) {
                $booking->check_in = $booking->checkin_datetime->copy()->toDateString();
            }

            if ($booking->checkout_datetime instanceof Carbon) {
                $booking->check_out = $booking->checkout_datetime->copy()->toDateString();
            }

            if ($booking->checkin_datetime instanceof Carbon && $booking->checkout_datetime instanceof Carbon) {
                $booking->night_count = max(
                    1,
                    $booking->checkin_datetime->copy()->diffInDays($booking->checkout_datetime->copy())
                );
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function review(): HasOne
    {
        return $this->propertyReview();
    }

    public function propertyReview(): HasOne
    {
        return $this->hasOne(PropertyReview::class);
    }

    public function legacyReview(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function platformReview(): HasOne
    {
        return $this->hasOne(PlatformReview::class);
    }

    public function scopeActiveForAvailability(Builder $query): Builder
    {
        return $query->whereIn('status', [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
            self::STATUS_ONGOING,
            self::STATUS_LEGACY_CONFIRMED,
        ]);
    }

    public function scopeOverlapping(Builder $query, string $checkIn, string $checkOut): Builder
    {
        return $query->where(function (Builder $overlap) use ($checkIn, $checkOut) {
            $overlap
                ->whereBetween('check_in', [$checkIn, $checkOut])
                ->orWhereBetween('check_out', [$checkIn, $checkOut])
                ->orWhere(function (Builder $range) use ($checkIn, $checkOut) {
                    $range
                        ->where('check_in', '<=', $checkIn)
                        ->where('check_out', '>=', $checkOut);
                })
                ->orWhere(function (Builder $exclusiveRange) use ($checkIn, $checkOut) {
                    $exclusiveRange
                        ->where('check_in', '<', $checkOut)
                        ->where('check_out', '>', $checkIn);
                });
        });
    }

    public function scopeOverlappingSchedule(Builder $query, Carbon $checkinDateTime, Carbon $checkoutDateTime): Builder
    {
        return $query
            ->whereNotNull('checkin_datetime')
            ->whereNotNull('checkout_datetime')
            ->where('checkin_datetime', '<', $checkoutDateTime)
            ->where('checkout_datetime', '>', $checkinDateTime);
    }

    public static function syncCompletedBookings(?int $userId = null, ?int $ownerId = null): int
    {
        return static::query()
            ->when($userId !== null, fn (Builder $query) => $query->where('user_id', $userId))
            ->when($ownerId !== null, function (Builder $query) use ($ownerId) {
                $query->whereHas('property', fn (Builder $propertyQuery) => $propertyQuery->where('owner_id', $ownerId));
            })
            ->whereIn('status', [
                self::STATUS_APPROVED,
                self::STATUS_ONGOING,
                self::STATUS_LEGACY_CONFIRMED,
            ])
            ->whereNotNull('checkout_datetime')
            ->where('checkout_datetime', '<=', now())
            ->update([
                'status' => self::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);
    }

    public function getSubtotalAmountAttribute(): float
    {
        return (float) ($this->attributes['subtotal'] ?? $this->attributes['owner_income'] ?? 0);
    }

    public function getServiceFeeAmountAttribute(): float
    {
        return (float) ($this->attributes['service_fee'] ?? 0);
    }

    public function getTotalPaymentAmountAttribute(): float
    {
        return (float) ($this->attributes['total_payment'] ?? $this->attributes['total_price'] ?? 0);
    }

    public function getOwnerIncomeAmountAttribute(): float
    {
        return (float) ($this->attributes['owner_income'] ?? $this->attributes['subtotal'] ?? 0);
    }

    public function isReviewWindowOpenFor(?User $user): bool
    {
        if (! $user || (int) $this->user_id !== (int) $user->id) {
            return false;
        }

        if ($this->status !== self::STATUS_COMPLETED) {
            return false;
        }

        if ($this->status === self::STATUS_CANCELLED) {
            return false;
        }

        if ($this->checkout_datetime instanceof Carbon) {
            return ! now()->lt($this->checkout_datetime);
        }

        if ($this->check_out instanceof Carbon) {
            return ! now()->lt($this->check_out->copy()->endOfDay());
        }

        return false;
    }

    public function canBeReviewedBy(?User $user): bool
    {
        if (! $this->isReviewWindowOpenFor($user)) {
            return false;
        }

        $hasPropertyReview = $this->relationLoaded('propertyReview')
            ? $this->propertyReview !== null
            : $this->propertyReview()->exists();

        $hasPlatformReview = $this->relationLoaded('platformReview')
            ? $this->platformReview !== null
            : $this->platformReview()->exists();

        $hasLegacyReview = $this->relationLoaded('legacyReview')
            ? $this->legacyReview !== null
            : $this->legacyReview()->exists();

        return ! $hasPropertyReview && ! $hasPlatformReview && ! $hasLegacyReview;
    }

    public function getCheckinDateLabelAttribute(): string
    {
        return $this->checkin_datetime?->timezone('Asia/Jakarta')->format('d M Y') ?? '-';
    }

    public function getCheckinTimeLabelAttribute(): string
    {
        return $this->checkin_datetime?->timezone('Asia/Jakarta')->format('H:i') ?? '-';
    }

    public function getCheckoutDateLabelAttribute(): string
    {
        return $this->checkout_datetime?->timezone('Asia/Jakarta')->format('d M Y') ?? '-';
    }

    public function getCheckoutTimeLabelAttribute(): string
    {
        return $this->checkout_datetime?->timezone('Asia/Jakarta')->format('H:i') ?? '-';
    }
}
