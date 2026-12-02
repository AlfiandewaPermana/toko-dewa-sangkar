<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    // Menampilkan halaman profil toko
    public function edit()
    {
        $profile = Profile::first();

        return view('admin.profile.edit', compact('profile'));
    }

    // Menyimpan atau memperbarui profil toko
    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
        ]);

        $profile = Profile::firstOrNew();


        // Menangani upload logo
        if ($request->hasFile('logo')) {
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('profiles', 'public');
        } else {
            unset($validated['logo']);
        }

        // Menangani upload gambar utama
        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image) {
                Storage::disk('public')->delete($profile->hero_image);
            }

            $validated['hero_image'] = $request->file('hero_image')
                ->store('profiles', 'public');
        } else {
            unset($validated['hero_image']);
        }

        $profile->fill($validated);
        $profile->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil Toko berhasil disimpan.');
    }

    // Menghapus profil toko
    public function destroy()
    {
        $profile = Profile::first();

        if (!$profile) {
            return redirect()
                ->route('admin.profile.edit')
                ->withErrors([
                    'profile' => 'Profil Toko belum tersedia.'
                ]);
        }

        // Menyimpan daftar gambar sebelum data dihapus
        $images = array_unique(array_filter([
            $profile->logo,
            $profile->hero_image,
        ]));

        // Menghapus data profil dari database
        if (!$profile->delete()) {
            return redirect()
                ->route('admin.profile.edit')
                ->withErrors([
                    'profile' => 'Profil Toko gagal dihapus.'
                ]);
        }

        // Menghapus logo dan gambar utama dari storage
        try {
            foreach ($images as $image) {
                if (!Storage::disk('public')->delete($image)) {
                    throw new \RuntimeException(
                        'Gagal menghapus gambar profil.'
                    );
                }
            }
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.profile.edit')
                ->withErrors([
                    'profile' => 'Profil berhasil dihapus, tetapi terdapat gambar yang belum terhapus.'
                ]);
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil Toko berhasil dihapus.');
    }
}
