<?php

namespace App\Http\Controllers\adminresto;

use App\Http\Controllers\Controller;
use App\Models\RestoMenu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung total menu aktif/tersedia
        $totalMenu = RestoMenu::count();

        // 2. Hitung total menu promo
        $totalPromo = RestoMenu::where('is_promo', true)->count();

        // 3. Hitung total varian baru
        $totalVarianBaru = RestoMenu::where('is_new', true)->count();

        // 4. Ambil 5 menu terbaru beserta relasi kategorinya
        $recentMenus = RestoMenu::with('category')->latest()->take(5)->get();

        // 5. Return ke view dashboard admin
        // Catatan: Jika lokasi file blade Anda di resources/views/adminresto/dashboard.blade.php,
        // gunakan 'adminresto.dashboard'. Jika di folder dashboard, gunakan 'adminresto.dashboard.index'.
        return view('adminresto.dashboard.index', compact(
            'totalMenu', 
            'totalPromo', 
            'totalVarianBaru', 
            'recentMenus'
        ));
    }
}