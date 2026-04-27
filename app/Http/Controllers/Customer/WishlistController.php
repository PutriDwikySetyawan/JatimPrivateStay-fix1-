<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class WishlistController extends Controller
{
    public function toggle(Request $request, Property $property): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $existing = $user->wishlists()
            ->where('property_id', $property->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            $user->wishlists()->create([
                'property_id' => $property->id,
            ]);
            $added = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'added' => $added,
            ]);
        }

        return back()->with('success', $added ? 'Ditambahkan ke wishlist.' : 'Dihapus dari wishlist.');
    }
}
