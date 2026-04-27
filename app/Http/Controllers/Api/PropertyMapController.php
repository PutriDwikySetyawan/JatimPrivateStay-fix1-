<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PropertyMapController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'daerah' => ['nullable', 'string', 'max:100'],
            'tipe' => ['nullable', 'string', 'max:30'],
            'tamu' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:latest,price_asc,price_desc'],
        ]);

        $daerah = Str::lower(trim((string) ($validated['daerah'] ?? '')));
        $tipe = Str::lower(trim((string) ($validated['tipe'] ?? 'semua')));
        $tamu = (int) ($validated['tamu'] ?? 1);
        $sort = $validated['sort'] ?? 'latest';

        $query = Property::query()
            ->with(['images' => function ($q) {
                $q->orderByDesc('is_cover')->orderBy('sort_order');
            }])
            ->visible()
            ->when($daerah !== '', function (Builder $q) use ($daerah) {
                $aliases = $this->cityAliases($daerah);
                $q->where(function (Builder $inner) use ($aliases) {
                    foreach ($aliases as $alias) {
                        $inner->orWhereRaw('LOWER(city) like ?', ['%' . Str::lower($alias) . '%']);
                    }
                });
            })
            ->when($tipe !== '' && $tipe !== 'semua', function ($q) use ($tipe) {
                $q->whereRaw('LOWER(property_type) = ?', [$tipe]);
            })
            ->where('guest_capacity', '>=', $tamu);

        $this->applySorting($query, $sort);

        $properties = $query->get();

        $mapped = $properties->map(function (Property $property) {
            $coverImage = $property->images->firstWhere('is_cover', true) ?? $property->images->first();
            $point = $this->resolveMapPoint($property);

            return [
                'id' => $property->id,
                'name' => $property->name,
                'city' => $property->city,
                'province' => $property->province,
                'property_type' => $property->property_type,
                'guest_capacity' => $property->guest_capacity,
                'price_per_night' => (int) ($property->price_per_night ?? 0),
                'price_formatted' => 'Rp ' . number_format((int) ($property->price_per_night ?? 0), 0, ',', '.'),
                'detail_url' => route('guest.property.show', $property),
                'cover_image_url' => $coverImage ? storage_asset($coverImage->path) : null,
                'latitude' => $point['lat'] ?? null,
                'longitude' => $point['lng'] ?? null,
            ];
        })->values();

        return response()->json([
            'properties' => $mapped,
            'recommendations' => $mapped->take(3)->values(),
        ]);
    }

    private function applySorting($query, string $sort): void
    {
        if ($sort === 'price_asc') {
            $query->orderBy('price_per_night')->orderByDesc('created_at');
            return;
        }

        if ($sort === 'price_desc') {
            $query->orderByDesc('price_per_night')->orderByDesc('created_at');
            return;
        }

        $query->latest();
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
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        if (! function_exists('curl_init')) {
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

        if (! is_string($effectiveUrl) || $effectiveUrl === '') {
            return null;
        }

        return $effectiveUrl;
    }

    private function cityAliases(string $daerah): array
    {
        return match ($daerah) {
            'batu' => ['batu', 'kota batu'],
            'malang' => ['malang', 'kota malang', 'kabupaten malang'],
            'bromo' => ['bromo', 'probolinggo', 'pasuruan'],
            'trawas' => ['trawas', 'mojokerto'],
            'tretes' => ['tretes', 'prigen', 'pasuruan'],
            'banyuwangi' => ['banyuwangi'],
            'lumajang' => ['lumajang'],
            'pacitan' => ['pacitan'],
            'situbondo' => ['situbondo'],
            'bondowoso' => ['bondowoso', 'ijen'],
            'kediri' => ['kediri', 'kota kediri', 'kabupaten kediri'],
            default => [$daerah],
        };
    }
}
