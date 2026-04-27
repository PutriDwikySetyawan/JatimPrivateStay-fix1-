<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyReview;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PropertyDetailController extends Controller
{
    public function show(Property $property): View
    {
        $property->loadMissing('owner');

        if (! $property->isBookable()) {
            abort(404);
        }

        $property->load(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }]);

        return view('guest.property_detail', [
            'property' => $property,
            'mapPoint' => $this->resolveMapPoint($property),
            'reviews' => PropertyReview::query()
                ->with('user:id,name')
                ->where('property_id', $property->id)
                ->latest()
                ->get(),
        ]);
    }

    private function resolveMapPoint(Property $property): ?array
    {
        if ($property->latitude !== null && $property->longitude !== null) {
            return [
                'lat' => (float) $property->latitude,
                'lng' => (float) $property->longitude,
            ];
        }

        $mapsLink = (string) $property->maps_link;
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
        if ($url === '') {
            return null;
        }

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
}
