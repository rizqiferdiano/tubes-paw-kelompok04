<?php

namespace App\Http\Controllers;

use App\Models\ShopProfile;
use Illuminate\Http\Request;

class ShopProfileController extends Controller
{
    public function edit()
    {
        $profile = ShopProfile::firstOrCreate(
            ['id' => 1],
            ['name' => 'Nama UMKM Kamu']
        );

        return view('shop_profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'opening_hours' => 'nullable|string|max:100',
        ]);

        $profile = ShopProfile::first();
        $profile->update($validated);

        return redirect()->route('shop-profile.edit')
            ->with('success', 'Profil UMKM berhasil diperbarui!');
    }
}
