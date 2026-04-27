<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingReviewRequest;
use App\Models\Booking;
use App\Models\PlatformReview;
use App\Models\Property;
use App\Models\PropertyReview;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function create(Request $request, Booking $booking): View
    {
        if (! $request->user()->isActive()) {
            abort(403, 'Akun Anda sedang dinonaktifkan sementara, silakan hubungi admin.');
        }

        $booking->load(['property.images', 'propertyReview', 'platformReview', 'legacyReview']);

        if (! $booking->canBeReviewedBy($request->user())) {
            abort(403, 'Booking ini belum memenuhi syarat untuk direview.');
        }

        return view('customer.review.review_form', [
            'booking' => $booking,
        ]);
    }

    public function store(StoreBookingReviewRequest $request): RedirectResponse
    {
        if (! $request->user()->isActive()) {
            return back()->withErrors([
                'review' => 'Akun Anda sedang dinonaktifkan sementara, silakan hubungi admin.',
            ]);
        }

        $validated = $request->validated();

        $booking = Booking::query()
            ->with(['propertyReview', 'platformReview', 'legacyReview', 'property'])
            ->findOrFail($validated['booking_id']);

        if (! $booking->isReviewWindowOpenFor($request->user())) {
            abort(403, 'Booking ini belum memenuhi syarat untuk direview.');
        }

        if ($booking->propertyReview !== null || $booking->platformReview !== null || $booking->legacyReview !== null) {
            return back()->withErrors(['review' => 'Booking ini sudah memiliki review.'])->withInput();
        }

        try {
            DB::transaction(function () use ($request, $booking, $validated) {
                $lockedBooking = Booking::query()
                    ->with(['propertyReview', 'platformReview', 'legacyReview', 'property'])
                    ->lockForUpdate()
                    ->findOrFail($booking->id);

                if (! $lockedBooking->isReviewWindowOpenFor($request->user())) {
                    abort(403, 'Booking ini belum memenuhi syarat untuk direview.');
                }

                if ($lockedBooking->propertyReview !== null || $lockedBooking->platformReview !== null || $lockedBooking->legacyReview !== null) {
                    throw new \RuntimeException('Booking ini sudah memiliki review.');
                }

                PropertyReview::create([
                    'user_id' => $request->user()->id,
                    'property_id' => $lockedBooking->property_id,
                    'booking_id' => $lockedBooking->id,
                    'rating' => $validated['property_rating'],
                    'comment' => filled($validated['property_comment'] ?? null) ? trim((string) $validated['property_comment']) : null,
                ]);

                PlatformReview::create([
                    'user_id' => $request->user()->id,
                    'booking_id' => $lockedBooking->id,
                    'rating' => $validated['platform_rating'],
                    'comment' => filled($validated['platform_comment'] ?? null) ? trim((string) $validated['platform_comment']) : null,
                ]);

                Review::create([
                    'user_id' => $request->user()->id,
                    'property_id' => $lockedBooking->property_id,
                    'booking_id' => $lockedBooking->id,
                    'rating' => $validated['property_rating'],
                    'comment' => filled($validated['property_comment'] ?? null) ? trim((string) $validated['property_comment']) : null,
                ]);

                $this->syncPropertyRating($lockedBooking->property);
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['review' => $exception->getMessage()])->withInput();
        }

        return redirect()
            ->route('customer.booking.history')
            ->with('success', 'Terima kasih, review properti dan platform berhasil dikirim.');
    }

    public function indexByProperty(Request $request, Property $property): JsonResponse
    {
        $reviews = PropertyReview::query()
            ->with(['user:id,name'])
            ->where('property_id', $property->id)
            ->latest()
            ->get()
            ->map(fn (PropertyReview $review) => [
                'id' => $review->id,
                'user_name' => $review->user?->name ?? 'Pengguna',
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => optional($review->created_at)->toDateTimeString(),
                'created_at_label' => optional($review->created_at)->translatedFormat('d M Y'),
            ]);

        return response()->json([
            'property_id' => $property->id,
            'rating_avg' => round((float) ($property->rating_avg ?? 0), 1),
            'rating_count' => (int) ($property->rating_count ?? 0),
            'reviews' => $reviews,
        ]);
    }

    private function syncPropertyRating(Property $property): void
    {
        $aggregate = PropertyReview::query()
            ->where('property_id', $property->id)
            ->selectRaw('COALESCE(AVG(rating), 0) as rating_avg, COUNT(*) as rating_count')
            ->first();

        $property->forceFill([
            'rating_avg' => round((float) ($aggregate?->rating_avg ?? 0), 2),
            'rating_count' => (int) ($aggregate?->rating_count ?? 0),
        ])->save();
    }
}
