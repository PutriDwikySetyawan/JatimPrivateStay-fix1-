<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::with(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }])
            ->where('owner_id', Auth::id())
            ->latest()
            ->get();

        return view('owner.property.list', [
            'properties' => $properties,
            'stats' => [
                'total' => $properties->count(),
                'active' => $properties->where('status', 'active')->count(),
                'pending' => $properties->where('status', 'pending')->count(),
                'inactive' => $properties->where('status', 'inactive')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('owner.property.create', [
            'facilityOptions' => $this->facilityOptions(),
        ]);
    }

    public function show(Property $property): View
    {
        if ($property->owner_id !== Auth::id()) {
            abort(404);
        }

        $property->load(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }]);

        return view('owner.property.show', [
            'property' => $property,
        ]);
    }

    public function edit(Property $property): View
    {
        if ($property->owner_id !== Auth::id()) {
            abort(404);
        }

        $property->load(['images' => function ($query) {
            $query->orderByDesc('is_cover')->orderBy('sort_order');
        }]);

        return view('owner.property.edit', [
            'property' => $property,
            'facilityOptions' => $this->facilityOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'property_type' => ['required', 'in:Villa,Homestay'],
            'address' => ['required', 'string', 'max:190'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:12'],
            'maps_link' => ['nullable', 'string', 'max:255'],
            'price_per_night' => ['required', 'string', 'max:30'],
            'guest_capacity' => ['required', 'string', 'max:30'],
            'room_count' => ['required', 'string', 'max:10'],
            'bed_count' => ['required', 'string', 'max:10'],
            'bath_count' => ['required', 'string', 'max:10'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:50'],
            'custom_facilities' => ['nullable', 'string', 'max:500'],
            'rules' => ['nullable', 'string'],
            'property_photos' => ['required', 'array'],
            'property_photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_index' => ['nullable', 'integer', 'min:0'],
        ]);

        $sanitizeNumber = static function (?string $value): ?int {
            if ($value === null) {
                return null;
            }
            $digits = preg_replace('/\D+/', '', $value);
            return $digits === '' ? null : (int) $digits;
        };

        $ownerId = Auth::id();
        $coverIndex = $request->integer('cover_index');

        $files = $request->file('property_photos', []);
        $fileCount = count(array_filter($files));
        if ($fileCount < 3 || $fileCount > 10) {
            return redirect()
                ->back()
                ->withErrors(['property_photos' => 'Upload minimal 3 foto dan maksimal 10 foto.'])
                ->withInput();
        }

        $allFacilities = $this->mergeFacilities(
            $validated['facilities'] ?? [],
            (string) ($validated['custom_facilities'] ?? '')
        );

        return DB::transaction(function () use ($validated, $sanitizeNumber, $ownerId, $coverIndex, $files, $allFacilities) {
            $property = Property::create([
                'owner_id' => $ownerId,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'property_type' => $validated['property_type'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'province' => $validated['province'],
                'postal_code' => $validated['postal_code'] ?? null,
                'maps_link' => $validated['maps_link'] ?? null,
                'price_per_night' => $sanitizeNumber($validated['price_per_night']),
                'guest_capacity' => $sanitizeNumber($validated['guest_capacity']),
                'room_count' => $sanitizeNumber($validated['room_count']),
                'bed_count' => $sanitizeNumber($validated['bed_count']),
                'bath_count' => $sanitizeNumber($validated['bath_count']),
                'facilities' => $allFacilities,
                'rules' => $validated['rules'] ?? null,
                'status' => Property::STATUS_PENDING,
            ]);

            $coverStored = false;
            $sortOrder = 0;

            foreach ($files as $index => $file) {
                if (!$file) {
                    continue;
                }

                $path = $file->store($this->propertyImageDirectory(), 'public');
                $isCover = (!$coverStored && $index === $coverIndex);

                PropertyImage::create([
                    'property_id' => $property->id,
                    'path' => $path,
                    'is_cover' => $isCover,
                    'sort_order' => $sortOrder,
                ]);

                if ($isCover) {
                    $coverStored = true;
                }

                $sortOrder++;
            }

            if (!$coverStored) {
                $firstImage = $property->images()->orderBy('sort_order')->first();
                if ($firstImage) {
                    $firstImage->update(['is_cover' => true]);
                }
            }

            return redirect()
                ->route('owner.properties', ['pending' => 1])
                ->with('success', 'Properti berhasil disimpan dan menunggu review admin.');
        });
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        if ($property->owner_id !== Auth::id()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'property_type' => ['required', 'in:Villa,Homestay'],
            'address' => ['required', 'string', 'max:190'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:12'],
            'maps_link' => ['nullable', 'string', 'max:255'],
            'price_per_night' => ['required', 'string', 'max:30'],
            'guest_capacity' => ['required', 'string', 'max:30'],
            'room_count' => ['required', 'string', 'max:10'],
            'bed_count' => ['required', 'string', 'max:10'],
            'bath_count' => ['required', 'string', 'max:10'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:50'],
            'custom_facilities' => ['nullable', 'string', 'max:500'],
            'rules' => ['nullable', 'string'],
            'cover_image_id' => ['nullable', 'integer'],
            'property_photos' => ['nullable', 'array'],
            'property_photos.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $sanitizeNumber = static function (?string $value): ?int {
            if ($value === null) {
                return null;
            }
            $digits = preg_replace('/\D+/', '', $value);
            return $digits === '' ? null : (int) $digits;
        };

        $allFacilities = $this->mergeFacilities(
            $validated['facilities'] ?? [],
            (string) ($validated['custom_facilities'] ?? '')
        );

        return DB::transaction(function () use ($property, $validated, $sanitizeNumber, $request, $allFacilities) {
            $property->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'property_type' => $validated['property_type'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'province' => $validated['province'],
                'postal_code' => $validated['postal_code'] ?? null,
                'maps_link' => $validated['maps_link'] ?? null,
                'price_per_night' => $sanitizeNumber($validated['price_per_night']),
                'guest_capacity' => $sanitizeNumber($validated['guest_capacity']),
                'room_count' => $sanitizeNumber($validated['room_count']),
                'bed_count' => $sanitizeNumber($validated['bed_count']),
                'bath_count' => $sanitizeNumber($validated['bath_count']),
                'facilities' => $allFacilities,
                'rules' => $validated['rules'] ?? null,
            ]);

            $newFiles = $request->file('property_photos', []);
            $newFileCount = count(array_filter($newFiles));
            $existingCount = $property->images()->count();

            if ($newFileCount > 0) {
                $totalCount = $existingCount + $newFileCount;
                if ($totalCount < 3 || $totalCount > 10) {
                    return redirect()
                        ->back()
                        ->withErrors(['property_photos' => 'Total foto minimal 3 dan maksimal 10.'])
                        ->withInput();
                }

                $maxSort = (int) $property->images()->max('sort_order');
                $sortOrder = $existingCount > 0 ? $maxSort + 1 : 0;

                foreach ($newFiles as $file) {
                    if (!$file) {
                        continue;
                    }
                    $path = $file->store($this->propertyImageDirectory(), 'public');
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'path' => $path,
                        'is_cover' => false,
                        'sort_order' => $sortOrder,
                    ]);
                    $sortOrder++;
                }
            }

            if (!empty($validated['cover_image_id'])) {
                $property->images()
                    ->where('is_cover', true)
                    ->update(['is_cover' => false]);
                $property->images()
                    ->where('id', $validated['cover_image_id'])
                    ->update(['is_cover' => true]);
            } else {
                $hasCover = $property->images()->where('is_cover', true)->exists();
                if (!$hasCover) {
                    $firstImage = $property->images()->orderBy('sort_order')->first();
                    if ($firstImage) {
                        $firstImage->update(['is_cover' => true]);
                    }
                }
            }

            return redirect()
                ->route('owner.properties.show', $property)
                ->with('success', 'Properti berhasil diperbarui.');
        });
    }

    private function facilityOptions(): array
    {
        return [
            'WiFi',
            'AC',
            'Kolam Renang',
            'Dapur',
            'Parkir',
            'TV',
            'Air Panas',
            'BBQ Area',
            'Mesin Cuci',
            'Kulkas',
            'Dispenser',
            'Microwave',
            'Rice Cooker',
            'Kompor',
            'Peralatan Masak',
            'Peralatan Makan',
            'Ruang Keluarga',
            'Ruang Makan',
            'Area Kerja',
            'Meja Kerja',
            'Balkon',
            'Teras',
            'Taman',
            'Playground',
            'Bathtub',
            'Shower',
            'Hair Dryer',
            'Handuk',
            'Perlengkapan Mandi',
            'Setrika',
            'Lemari Pakaian',
            'Smart TV',
            'Netflix',
            'Karaoke',
            'Sound System',
            'Billiard',
            'Gym',
            'Sauna',
            'Jacuzzi',
            'CCTV',
            'Security 24 Jam',
            'Akses Kartu',
            'Api Ringan',
            'P3K',
            'Area Merokok',
            'Boleh Membawa Hewan',
            'Pemandangan Gunung',
            'Pemandangan Kota',
            'Dekat Wisata',
            'Sarapan',
        ];
    }

    private function propertyImageDirectory(): string
    {
        return 'properties/image-properti';
    }

    private function mergeFacilities(array $selectedFacilities, string $customFacilitiesRaw): array
    {
        $customFacilities = preg_split('/[\r\n,]+/', $customFacilitiesRaw) ?: [];

        $normalized = collect(array_merge($selectedFacilities, $customFacilities))
            ->map(fn ($item) => trim((string) $item))
            ->filter(fn (string $item) => $item !== '')
            ->map(fn (string $item) => substr($item, 0, 50))
            ->unique()
            ->values()
            ->all();

        return $normalized;
    }
}
