<?php

namespace App\Http\Controllers\Admin\resto;

use App\Http\Controllers\Controller;
use App\Models\RestoCategory;
use App\Models\RestoMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // 1. Tampilkan Halaman Kelola Menu
    public function index()
    {
        $menus = RestoMenu::with('category')->latest()->get();
        $categories = RestoCategory::all();

        // Mengarah ke resources/views/adminresto/menu.blade.php
        return view('admin.resto.menu', compact('menus', 'categories'));
    }

    // 2. Simpan Menu Baru (Upload Foto dari Galeri & Bahan Utama)
    public function store(Request $request)
    {
        $request->validate([
            'resto_category_id' => 'required|exists:resto_categories,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'ingredients_input' => 'nullable|string', // Validasi input bahan utama (dipisah koma)
            'price'             => 'required|numeric|min:0',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'promo_price'       => 'nullable|numeric|min:0',
        ]);

        // Logic Upload Gambar
        $imagePath = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500';
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        // Logic Olah Bahan Utama (Convert dari String "A, B, C" ke Array)
        $ingredients = null;
        if ($request->filled('ingredients_input')) {
            $ingredients = array_map('trim', explode(',', $request->ingredients_input));
        }

        RestoMenu::create([
            'resto_category_id' => $request->resto_category_id,
            'name'              => $request->name,
            'description'       => $request->description,
            'ingredients'       => $ingredients, // Menyimpan array bahan baku
            'price'             => $request->price,
            'image'             => $imagePath,
            'is_available'      => $request->has('is_available'),
            'is_new'            => $request->has('is_new'),
            'is_promo'          => $request->has('is_promo'),
            'promo_price'       => $request->promo_price,
        ]);

        return redirect()->route('admin.resto.menu.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    // 3. Update Data Menu
    public function update(Request $request, $id)
    {
        $menu = RestoMenu::findOrFail($id);

        $request->validate([
            'resto_category_id' => 'required|exists:resto_categories,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'ingredients_input' => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'promo_price'       => 'nullable|numeric|min:0',
        ]);

        $imagePath = $menu->image;

        // Jika user memilih foto baru dari galeri
        if ($request->hasFile('image')) {
            if ($menu->image && !filter_var($menu->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        // Logic Olah Bahan Utama
        $ingredients = $menu->ingredients;
        if ($request->has('ingredients_input')) {
            $ingredients = $request->filled('ingredients_input') 
                ? array_map('trim', explode(',', $request->ingredients_input)) 
                : null;
        }

        $menu->update([
            'resto_category_id' => $request->resto_category_id,
            'name'              => $request->name,
            'description'       => $request->description,
            'ingredients'       => $ingredients,
            'price'             => $request->price,
            'image'             => $imagePath,
            'is_available'      => $request->has('is_available'),
            'is_new'            => $request->has('is_new'),
            'is_promo'          => $request->has('is_promo'),
            'promo_price'       => $request->promo_price,
        ]);

        return redirect()->route('admin.resto.menu.index')->with('success', 'Menu berhasil diperbarui!');
    }

    // 4. Hapus Menu
    public function destroy($id)
    {
        $menu = RestoMenu::findOrFail($id);

        if ($menu->image && !filter_var($menu->image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('admin.resto.menu.index')->with('success', 'Menu berhasil dihapus!');
    }
}