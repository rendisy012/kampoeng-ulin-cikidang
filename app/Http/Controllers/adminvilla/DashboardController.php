<?php

namespace App\Http\Controllers\AdminVilla;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation; // 👈 Pastikan Model ini di-import di atas

class DashboardController extends Controller 
{
    public function index() 
    {
        // Hitung jumlah reservasi yang belum dibaca (notif = 0)
        $newReservationsCount = VillaReservation::where('notif', 0)->count();

        // Mengarahkan ke file index.blade.php dengan membawa data notifikasi
        return view('adminvilla.index', compact('newReservationsCount'));
    }
}