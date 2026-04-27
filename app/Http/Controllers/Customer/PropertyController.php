<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use App\Models\PropertyReview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $serviceAreas = [
            'Batu',
            'Malang',
            'Bromo (Probolinggo/Pasuruan)',
            'Trawas',
            'Tretes (Prigen)',
            'Banyuwangi',
            'Lumajang',
            'Pacitan',
            'Situbondo',
            'Bondowoso (Ijen area)',
            'Kediri',
        ];

        $baseQuery = Property::with(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }])
            ->visible();

        $validated = $request->validate([
            'city' => ['nullable', 'string', Rule::in($serviceAreas)],
            'checkin' => ['nullable', 'date'],
            'checkout' => ['nullable', 'date', 'after:checkin'],
            'guests' => ['nullable', 'string', 'max:50'],
        ]);

        $selectedCity = trim((string) ($validated['city'] ?? ''));
        $checkIn = filled($validated['checkin'] ?? null) ? Carbon::parse($validated['checkin'])->toDateString() : null;
        $checkOut = filled($validated['checkout'] ?? null) ? Carbon::parse($validated['checkout'])->toDateString() : null;
        $guestCount = $this->resolveGuestCount((string) ($validated['guests'] ?? ''));

        $properties = (clone $baseQuery)
            ->when($selectedCity !== '', fn ($query) => $query->where('city', $selectedCity))
            ->when($guestCount > 0, fn ($query) => $query->where('guest_capacity', '>=', $guestCount))
            ->when($checkIn && $checkOut, function ($query) use ($checkIn, $checkOut) {
                $query->whereDoesntHave('bookings', function ($bookingQuery) use ($checkIn, $checkOut) {
                    $bookingQuery
                        ->activeForAvailability()
                        ->overlapping($checkIn, $checkOut);
                });
            })
            ->latest()
            ->get();

        return view('customer.property.list', [
            'properties' => $properties,
            'cities' => collect($serviceAreas),
            'selectedCity' => $selectedCity,
            'selectedCheckIn' => $checkIn,
            'selectedCheckOut' => $checkOut,
            'selectedGuests' => (string) ($validated['guests'] ?? ''),
        ]);
    }

    public function show(Property $property): View
    {
        $property->loadMissing('owner');

        if (! $property->isBookable()) {
            abort(404);
        }

        $property->load(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }]);

        $user = request()->user();
        $isWishlisted = $user ? $user->wishlists()->where('property_id', $property->id)->exists() : false;
        $mapPoint = $this->resolveMapPoint((string) $property->maps_link);
        $reviews = PropertyReview::query()
            ->with('user:id,name')
            ->where('property_id', $property->id)
            ->latest()
            ->get();

        return view('customer.property.show', [
            'property' => $property,
            'isWishlisted' => $isWishlisted,
            'mapPoint' => $mapPoint,
            'reviews' => $reviews,
        ]);
    }

    private function resolveMapPoint(string $mapsLink): ?array
    {
        if ($mapsLink === '') {
            return null;
        }

        $fromDirectLink = $this->extractCoordsFromMapsUrl($mapsLink);
        if ($fromDirectLink) {
            return $fromDirectLink;
        }

        if (! Str::contains($mapsLink, 'maps.app.goo.gl')) {
            return null;
        }

        $resolvedUrl = $this->resolveShortMapsUrl($mapsLink);
        if (! $resolvedUrl) {
            return null;
        }

        return $this->extractCoordsFromMapsUrl($resolvedUrl);
    }

    private function extractCoordsFromMapsUrl(string $url): ?array
    {
        $patterns = [
            '/!3d(-?\d+\.?\d*)!4d(-?\d+\.?\d*)/i',
            '/!4d(-?\d+\.?\d*)!3d(-?\d+\.?\d*)/i',
            '/[?&]q=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i',
            '/[?&]query=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i',
            '/[?&]ll=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i',
            '/[?&]center=\s*(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i',
            '/@(-?\d+\.?\d*),\s*(-?\d+\.?\d*)/i',
        ];

        foreach ($patterns as $pattern) {
            if (! preg_match($pattern, $url, $matches)) {
                continue;
            }

            return [
                'lat' => (float) $matches[1],
                'lng' => (float) $matches[2],
            ];
        }

        return null;
    }

    private function resolveShortMapsUrl(string $url): ?string
    {
        if (! filter_var($url, FILTER_VALIDATE_URL) || ! function_exists('curl_init')) {
            return null;
        }

        $ch = curl_init($url);
        if ($ch === false) {
            return null;
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 8,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_TIMEOUT => 8,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; JatimPrivateStayBot/1.0)',
        ]);

        curl_exec($ch);
        if (curl_errno($ch)) {
            curl_close($ch);
            return null;
        }

        $effectiveUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        curl_close($ch);

        return is_string($effectiveUrl) && $effectiveUrl !== '' ? $effectiveUrl : null;
    }

    private function resolveGuestCount(string $guests): int
    {
        if ($guests === '') {
            return 0;
        }

        $parts = array_map('trim', explode(',', $guests));
        $counts = array_map(fn ($value) => max(0, (int) $value), $parts);

        return array_sum($counts);
    }
}
