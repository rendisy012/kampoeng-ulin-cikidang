<?php

namespace App\Http\Controllers\admin\villa;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::latest()->get();
        return view('admin.villa.fasilitas', compact('facilities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $request->file('image')->store('facilities', 'public');

        Facility::create([
            'name' => $request->name,
            'badge' => $request->badge,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.villa.facilities.index')->with('success', 'Fasilitas unggulan berhasil ditambahkan!');
    }

    public function update(Request $request, Facility $facility)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'badge' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $facility->image;
        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('facilities', 'public');
        }

        $facility->update([
            'name' => $request->name,
            'badge' => $request->badge,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.villa.facilities.index')->with('success', 'Fasilitas unggulan berhasil diperbarui!');
    }

    public function destroy(Facility $facility)
    {
        if ($facility->image && Storage::disk('public')->exists($facility->image)) {
            Storage::disk('public')->delete($facility->image);
        }
        
        $facility->delete();

        return redirect()->route('admin.villa.facilities.index')->with('success', 'Fasilitas unggulan berhasil dihapus!');
    }
}