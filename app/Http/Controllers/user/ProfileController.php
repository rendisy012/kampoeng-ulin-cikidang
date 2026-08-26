<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller {

    public function index() {
        // Mengambil data reservasi milik user yang sedang login beserta data villanya
        $reservations = VillaReservation::with('villa')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->get();

        return view('user.profile', compact('reservations'));
    }

    public function update(Request $request) {
        $user = auth()->user();

        // Validasi input
        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone_number'  => 'nullable|string|max:20',
            'poto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // 1. Logika Hapus Foto Profil
        if ($request->input('remove_photo') === '1') {
            if ($user->poto_profile && Storage::disk('public')->exists($user->poto_profile)) {
                Storage::disk('public')->delete($user->poto_profile);
            }
            $user->poto_profile = null;
        }

        // 2. Logika Unggah / Ganti Foto Profil
        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama di storage jika ada
            if ($user->poto_profile && Storage::disk('public')->exists($user->poto_profile)) {
                Storage::disk('public')->delete($user->poto_profile);
            }

            // Simpan foto baru ke folder storage/app/public/profiles
            $path = $request->file('profile_photo')->store('profiles', 'public');
            $user->poto_profile = $path;
        }

        // 3. Simpan Perubahan Data Diri
        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->phone_number = $request->phone_number;
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }
}