<?php

namespace App\Http\Controllers;

use App\Models\KostProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KostProfileController extends Controller
{
    /**
     * Menampilkan form edit profil kost.
     */
    public function edit(): View
    {
        // Mencari data id 1, kalau belum ada otomatis buat baru (default)
        $profile = KostProfile::firstOrCreate(['id' => 1], [
            'name' => 'Kost Mustofa',
            'address' => 'Alamat belum diatur',
            'phone' => '08123456789',
            'rules' => 'Aturan kost belum diatur'
        ]);

        return view('kost_profile.edit', compact('profile'));
    }

    /**
     * Mengupdate data profil kost.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string',
            'rules' => 'nullable|string',
        ]);

        $profile = KostProfile::find(1);
        $profile->update($request->all());

        return redirect()->back()->with('success', 'Profil Kost berhasil diperbarui!');
    }
}