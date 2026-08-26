<?php

namespace App\Http\Controllers\AdminVilla;

use App\Http\Controllers\Controller;
use App\Models\Villa; 
use App\Models\VillaReservation; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KatalogVillaController extends Controller
{
    public function index()
    {
        $villas = Villa::latest()->get();
        
        // Hitung notifikasi reservasi baru (notif = 0)
        $newReservationsCount = VillaReservation::where('notif', 0)->count();

        return view('adminvilla.katalogvilla', compact('villas', 'newReservationsCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'weekday_price' => 'required|numeric',
            'weekend_price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Wajib format jpg/png
            'interior_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bathroom_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $imagePaths = [];

        // 1. Simpan Foto Utama
        $primaryImage = null;
        if ($request->hasFile('image')) {
            $primaryImage = $request->file('image')->store('villas', 'public');
            $imagePaths[] = $primaryImage;
        }

        // 2. Simpan Foto Interior
        if ($request->hasFile('interior_images')) {
            foreach ($request->file('interior_images') as $file) {
                $imagePaths[] = $file->store('villas', 'public');
            }
        }

        // 3. Simpan Foto Kamar Mandi
        if ($request->hasFile('bathroom_images')) {
            foreach ($request->file('bathroom_images') as $file) {
                $imagePaths[] = $file->store('villas', 'public');
            }
        }

        // 4. Simpan Foto Lainnya
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('villas', 'public');
            }
        }

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Villa::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        Villa::create([
            'name' => $request->name,
            'slug' => $slug,
            'capacity' => $request->capacity,
            'weekday_price' => $request->weekday_price,
            'weekend_price' => $request->weekend_price,
            'description' => $request->description,
            'facilities' => $request->facilities ?? [],            
            'show_notice' => $request->has('show_notice') ? 1 : 0, 
            'notice_text' => $request->notice_text,               
            'image' => $primaryImage,
            'gallery' => $imagePaths, 
        ]);

        return redirect()->route('adminvilla.catalog.index')->with('success', 'Unit villa baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $villa = Villa::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'weekday_price' => 'required|numeric',
            'weekend_price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'interior_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bathroom_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Villa::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $imagePaths = $villa->gallery ?? [];
        $primaryImage = $villa->image;

        // Update Foto Utama jika diunggah baru
        if ($request->hasFile('image')) {
            $primaryImage = $request->file('image')->store('villas', 'public');
            array_unshift($imagePaths, $primaryImage);
        }

        // Tambah Foto Interior baru
        if ($request->hasFile('interior_images')) {
            foreach ($request->file('interior_images') as $file) {
                $imagePaths[] = $file->store('villas', 'public');
            }
        }

        // Tambah Foto Kamar Mandi baru
        if ($request->hasFile('bathroom_images')) {
            foreach ($request->file('bathroom_images') as $file) {
                $imagePaths[] = $file->store('villas', 'public');
            }
        }

        // Tambah Foto Lainnya baru
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePaths[] = $file->store('villas', 'public');
            }
        }

        if (!$primaryImage && count($imagePaths) > 0) {
            $primaryImage = $imagePaths[0];
        }

        // PERBARUI DATA VILLA
        $villa->update([
            'name' => $request->name,
            'slug' => $slug,
            'capacity' => $request->capacity,
            'weekday_price' => $request->weekday_price,
            'weekend_price' => $request->weekend_price,
            'description' => $request->description,
            'facilities' => $request->facilities ?? [],            
            'show_notice' => $request->has('show_notice') ? 1 : 0, 
            'notice_text' => $request->notice_text,               
            'image' => $primaryImage,
            'gallery' => $imagePaths,
        ]);

        return redirect()->route('adminvilla.catalog.index')->with('success', 'Informasi villa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $villa = Villa::findOrFail($id);
        
        if ($villa->image && Storage::disk('public')->exists($villa->image)) {
            Storage::disk('public')->delete($villa->image);
        }

        $villa->delete();

        return redirect()->route('adminvilla.catalog.index')->with('success', 'Villa berhasil dihapus dari katalog!');
    }
}