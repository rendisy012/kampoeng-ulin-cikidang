<?php
namespace App\Http\Controllers\admin\villa;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AddonController extends Controller
{
    public function index()
    {
        $addons = Addon::latest()->get();
        // Diubah mengarah ke view 'adminvilla.addons' (file addons.blade.php di folder adminvilla)
        return view('admin.villa.addons', compact('addons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'badge' => 'nullable|string|max:100',
            'gradient_color' => 'nullable|string',
        ]);

        Addon::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name, '_'),
            'price' => $request->price,
            'unit' => $request->unit,
            'description' => $request->description,
            'badge' => $request->badge,
            'gradient_color' => $request->gradient_color ?? 'linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%)',
        ]);

        return redirect()->route('admin.villa.addons.index')->with('success', 'Paket tambahan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'badge' => 'nullable|string|max:100',
            'gradient_color' => 'nullable|string',
        ]);

        $addon = Addon::findOrFail($id);
        $addon->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name, '_'),
            'price' => $request->price,
            'unit' => $request->unit,
            'description' => $request->description,
            'badge' => $request->badge,
            'gradient_color' => $request->gradient_color,
        ]);

        return redirect()->route('admin.villa.addons.index')->with('success', 'Paket tambahan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $addon = Addon::findOrFail($id);
        $addon->delete();

        return redirect()->route('admin.villa.addons.index')->with('success', 'Paket tambahan berhasil dihapus.');
    }
}