<?php

namespace App\Http\Controllers\Admin\villa;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ReportSettingController extends Controller
{

    // Menampilkan Halaman Laporan Pendapatan
    public function indexReports()
{
    $totalPendapatan = VillaReservation::where('status', 'confirmed')->sum('total_price');
    $totalReservasi = VillaReservation::whereIn('status', ['confirmed', 'cancelled'])->count();
    
    $reservations = VillaReservation::with(['villa', 'user'])
                        ->whereIn('status', ['confirmed', 'cancelled']) // <-- Menampilkan Confirmed & Cancelled
                        ->latest()
                        ->get();

    return view('admin.villa.reports', compact('totalPendapatan', 'totalReservasi', 'reservations'));
}

    // Menampilkan Halaman Pengaturan Akun
    public function indexSettings()
    {
        return view('admin.villa.settings');
    }

    // Memproses Perubahan Email / Kata Sandi
    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        // Update Email jika diisi
        if ($request->filled('email')) {
            $request->validate([
                'email' => 'email|unique:users,email,' . $user->id
            ]);
            $user->update(['email' => $request->email]);
        }

        // Update Kata Sandi jika diisi
        if ($request->filled('new_password')) {
            $request->validate([
                'old_password' => 'required|current_password',
                'new_password' => 'required|min:8',
            ]);
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
        }

        return back()->with('success', 'Pengaturan akun berhasil diperbarui!');
    }
}