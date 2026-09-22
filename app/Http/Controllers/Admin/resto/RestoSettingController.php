<?php

namespace App\Http\Controllers\Admin\resto;

use App\Http\Controllers\Controller;
use App\Models\RestoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RestoSettingController extends Controller
{
    public function edit()
    {
        // Ambil setting baris pertama atau buat baru jika kosong
        $setting = RestoSetting::firstOrCreate([]);
        return view('admin.resto.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = RestoSetting::firstOrCreate([]);

        // 1. Handle Upload Gambar Hero
        if ($request->hasFile('hero_image')) {
            if ($setting->hero_image) {
                Storage::disk('public')->delete($setting->hero_image);
            }
            $setting->hero_image = $request->file('hero_image')->store('resto/settings', 'public');
        }

        // 2. Handle Upload Gambar Spotlight
        if ($request->hasFile('spotlight_image')) {
            if ($setting->spotlight_image) {
                Storage::disk('public')->delete($setting->spotlight_image);
            }
            $setting->spotlight_image = $request->file('spotlight_image')->store('resto/settings', 'public');
        }

        // 3. Update Text Field Biasa
        $setting->hero_title = $request->hero_title;
        $setting->hero_description = $request->hero_description;
        $setting->spotlight_tag = $request->spotlight_tag;
        $setting->spotlight_title = $request->spotlight_title;
        $setting->spotlight_description = $request->spotlight_description;

        // 4. Handle DYNAMIC UNLIMITED BANNERS
        $existingBanners = $setting->banners ?? [];
        $newBanners = [];

        if ($request->has('banners')) {
            foreach ($request->banners as $index => $bannerData) {
                $bgImagePath = $bannerData['existing_image'] ?? null;

                // Jika ada upload gambar baru pada slide ini
                if ($request->hasFile("banners.{$index}.bg_image")) {
                    // Hapus gambar lama jika ada
                    if ($bgImagePath) {
                        Storage::disk('public')->delete($bgImagePath);
                    }
                    $bgImagePath = $request->file("banners.{$index}.bg_image")->store('resto/banners', 'public');
                }

                $newBanners[] = [
                    'tag' => $bannerData['tag'] ?? '',
                    'badge' => $bannerData['badge'] ?? '',
                    'title' => $bannerData['title'] ?? '',
                    'desc' => $bannerData['desc'] ?? '',
                    'bgImage' => $bgImagePath ? asset('storage/' . $bgImagePath) : 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1200&auto=format&fit=crop&q=80',
                    'image_path' => $bgImagePath, // Disimpan untuk acuan hapus file
                    'badgeColor' => $bannerData['badgeColor'] ?? 'bg-amber-500 text-stone-950',
                    'accentGradient' => 'from-amber-950/90 via-amber-900/70 to-transparent'
                ];
            }
        }

        $setting->banners = $newBanners;
        $setting->save();

        return redirect()->back()->with('success', 'Tampilan resto berhasil diperbarui!');
    }
}