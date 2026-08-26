<?php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Villa; 
use App\Models\TentangKami; 
use App\Models\TiketJamOperasional;
use App\Models\Fasilitas;
use App\Models\PaketAktivitas;
use App\Models\Berita;

class HomeController extends Controller {
    public function index() {
        // Ambil data villa unggulan dari database
        $villas = Villa::latest()->take(3)->get(); 

        // Ambil data tentang kami
        $tentang = TentangKami::first();

        // Ambil data tiket & jam operasional
        $tiketJam = TiketJamOperasional::first();

        // Di dalam fungsi index():
        $fasilitas = Fasilitas::all();

        // Di dalam fungsi index():
        $paketAktivitas = PaketAktivitas::all();
    
        // Di dalam fungsi index():
        $beritas = Berita::latest()->get();
        
        return view('public.home', compact('villas', 'tentang', 'tiketJam', 'fasilitas', 'paketAktivitas', 'beritas'));

    }


}