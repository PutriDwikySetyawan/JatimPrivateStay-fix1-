<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OwnerRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class OwnerRegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register_owner');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:owner_registrations,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'property_type' => ['required', 'string', 'max:50'],
            'area' => ['required', 'string', 'max:100'],
            'proof_photo_1' => ['required', 'image', 'max:2048'],
            'proof_photo_2' => ['required', 'image', 'max:2048'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $proofPhoto1 = $request->file('proof_photo_1')->store('owner-proofs', 'public');
        $proofPhoto2 = $request->file('proof_photo_2')->store('owner-proofs', 'public');

        OwnerRegistration::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'id_number' => $validated['id_number'] ?? null,
            'property_type' => $validated['property_type'],
            'area' => $validated['area'],
            'password' => Hash::make($validated['password']),
            'status' => 'pending',
            'proof_photo_1' => $proofPhoto1,
            'proof_photo_2' => $proofPhoto2,
        ]);

        return redirect()->route('register.owner')->with('owner_pending', true);
    }
}

