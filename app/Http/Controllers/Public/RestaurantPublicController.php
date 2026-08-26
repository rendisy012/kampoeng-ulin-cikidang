<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PromoBanner;
use App\Models\RestoCategory;
use App\Models\RestoMenu; 
use App\Models\RestoSetting;
use Illuminate\Http\Request;

class RestaurantPublicController extends Controller
{
    public function index(Request $request)
    {
        // Ambil Pengaturan Resto
        $setting = RestoSetting::firstOrCreate(['id' => 1]);

        // 1. Ambil Banner Promo Aktif
        $banners = PromoBanner::where('is_active', true)->get();

        // 2. Ambil Kategori
        $categories = RestoCategory::all();

        // 3. Query Menu (HAPUS ->where('is_available', true) AGAR MENU BARU LANGSUNG MUNCUL)
        $menuQuery = RestoMenu::with('category');

        if ($request->has('category') && $request->category != 'all') {
            $menuQuery->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('filter')) {
            if ($request->filter == 'promo') {
                $menuQuery->where('is_promo', true);
            } elseif ($request->filter == 'new') {
                $menuQuery->where('is_new', true);
            }
        }

        $menus = $menuQuery->latest()->get();

        return view('public.resto', compact('setting', 'banners', 'categories', 'menus'));
    }

    public function show($identifier)
    {
        $menu = RestoMenu::with('category')
                    ->where('id', $identifier)
                    ->firstOrFail();

        return view('public.resto-detail', compact('menu'));
    }
}