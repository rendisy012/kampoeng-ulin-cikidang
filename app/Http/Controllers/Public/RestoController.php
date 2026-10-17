<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\RestoMenu;
use App\Models\RestoSetting;
use Illuminate\Http\Request;

class RestoController extends Controller
{
    /**
     * Menampilkan halaman utama profil restoran (restokuc.blade.php)
     */
    public function index()
    {
        $menus = RestoMenu::with('category')->where('is_available', true)->get();
        $setting = RestoSetting::first();

        return view('public.restokuc', compact('menus', 'setting'));
    }

    /**
     * Menampilkan halaman daftar semua menu (resto.blade.php)
     */
    public function menu()
    {
        $menus = RestoMenu::with('category')->where('is_available', true)->get();
        $setting = RestoSetting::first();

        return view('public.resto', compact('menus', 'setting'));
    }
}