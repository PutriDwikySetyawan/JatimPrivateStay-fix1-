<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PropertyApprovedMail;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PropertyVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Property::with(['images' => function ($q) {
            $q->orderByDesc('is_cover')->orderBy('sort_order');
        }, 'owner'])
            ->when($request->filled('status'), fn ($builder) => $builder->where('status', $request->string('status')->toString()))
            ->when($request->filled('search'), function ($builder) use ($request) {
                $search = $request->string('search')->toString();

                $builder->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhereHas('owner', function ($ownerQuery) use ($search) {
                            $ownerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest();

        $properties = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => Property::count(),
            'villa' => Property::where('property_type', 'Villa')->count(),
            'homestay' => Property::where('property_type', 'Homestay')->count(),
            'active' => Property::where('status', Property::STATUS_ACTIVE)->count(),
            'pending' => Property::where('status', Property::STATUS_PENDING)->count(),
            'inactive' => Property::where('status', Property::STATUS_INACTIVE)->count(),
        ];

        return view('admin.property.verification', [
            'properties' => $properties,
            'stats' => $stats,
        ]);
    }

    public function updateStatus(Request $request, Property $property): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive,pending'],
        ]);

        return DB::transaction(function () use ($property, $validated) {
            $property->update(['status' => $validated['status']]);

            if ($validated['status'] === Property::STATUS_ACTIVE && $property->owner?->email) {
                try {
                    Mail::to($property->owner->email)->send(new PropertyApprovedMail($property));
                } catch (\Throwable $e) {
                    Log::warning('Failed to send property approval email', [
                        'property_id' => $property->id,
                        'owner_email' => $property->owner->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return redirect()
                ->back()
                ->with('success', $this->statusMessage($validated['status']));
        });
    }

    public function show(Property $property): View
    {
        $property->load([
            'images' => function ($q) {
                $q->orderByDesc('is_cover')->orderBy('sort_order');
            },
            'owner',
        ]);

        return view('admin.property.show', [
            'property' => $property,
        ]);
    }

    private function statusMessage(string $status): string
    {
        return match ($status) {
            Property::STATUS_ACTIVE => 'Properti berhasil diaktifkan.',
            Property::STATUS_INACTIVE => 'Properti berhasil dinonaktifkan.',
            default => 'Properti dikembalikan ke status pending.',
        };
    }
}
