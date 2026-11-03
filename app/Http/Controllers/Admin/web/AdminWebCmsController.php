<?php

namespace App\Http\Controllers\Admin\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TentangKami;
use App\Models\TiketJamOperasional;
use Illuminate\Support\Facades\Storage;
use App\Models\Fasilitas;
use App\Models\PaketAktivitas;
use App\Models\Berita;

class AdminWebCmsController extends Controller {
    
    // ==========================================
    // 1. KELOLA TENTANG KAMI
    // ==========================================
    
    // Tampilkan data di form admin Tentang Kami
    public function editTentang() {
        // Ambil data pertama, jika belum ada buat data default
        $tentang = TentangKami::firstOrCreate([
            'id' => 1
        ], [
            'judul' => 'Suasana di Mana Alam dan Kemewahan Menyatu',
            'deskripsi' => 'Kampoeng Ulin Cikidang lebih dari sekadar resor; ini adalah destinasi terpadu...',
            'poin1_judul' => 'Zona Terpadu',
            'poin1_desc' => 'Semua fasilitas dalam satu kawasan yang aman dan hijau.',
            'poin2_judul' => 'Akses Mudah',
            'poin2_desc' => 'Dapat diakses dengan mudah oleh semua jenis kendaraan.'
        ]);

        return view('admin.web.tentang-kami', compact('tentang'));
    }

    // Proses simpan / update data Tentang Kami
    public function updateTentang(Request $request) {
        $tentang = TentangKami::firstOrFail();

        $data = $request->only([
            'judul', 'deskripsi', 'poin1_judul', 'poin1_desc', 'poin2_judul', 'poin2_desc'
        ]);

        // Handle Upload Gambar Utama
        if ($request->hasFile('gambar_utama')) {
            if ($tentang->gambar_utama) Storage::disk('public')->delete($tentang->gambar_utama);
            $data['gambar_utama'] = $request->file('gambar_utama')->store('tentang', 'public');
        }

        // Handle Upload Gambar Suasana
        if ($request->hasFile('gambar_suasana')) {
            if ($tentang->gambar_suasana) Storage::disk('public')->delete($tentang->gambar_suasana);
            $data['gambar_suasana'] = $request->file('gambar_suasana')->store('tentang', 'public');
        }

        // Handle Upload Gambar Fasilitas
        if ($request->hasFile('gambar_fasilitas')) {
            if ($tentang->gambar_fasilitas) Storage::disk('public')->delete($tentang->gambar_fasilitas);
            $data['gambar_fasilitas'] = $request->file('gambar_fasilitas')->store('tentang', 'public');
        }

        $tentang->update($data);

        return back()->with('success', 'Konten Tentang Kami berhasil diperbarui!');
    }

    // ==========================================
    // 2. KELOLA TIKET & JAM OPERASIONAL
    // ==========================================

    // Tampilkan data di form admin Tiket & Jam Operasional
    public function editTiket() {
        $tiket = TiketJamOperasional::firstOrCreate([
            'id' => 1
        ], [
            'judul_tiket' => 'Tiket Masuk Umum',
            'sub_judul' => 'Akses Surga Pegunungan',
            'harga_tiket' => 15000,
            'label_gratis' => 'Gratis untuk Tamu Villa',
            'jam_buka' => '07.00',
            'jam_tutup' => '18.00',
            'keterangan_hari' => 'Setiap hari termasuk hari libur'
        ]);

        return view('admin.web.tiket-jam', compact('tiket'));
    }

    // Proses simpan / update data Tiket & Jam Operasional
    public function updateTiket(Request $request) {
        $tiket = TiketJamOperasional::firstOrFail();
        
        $tiket->update($request->only([
            'judul_tiket', 'sub_judul', 'harga_tiket', 'label_gratis', 'jam_buka', 'jam_tutup', 'keterangan_hari'
        ]));

        return back()->with('success', 'Informasi Tiket & Jam Operasional berhasil diperbarui!');
    }
    // ==========================================
    // 3. KELOLA FASILITAS LENGKAP
    // ==========================================

    // Tampilkan daftar fasilitas di panel admin
    public function indexFasilitas() {
    $fasilitas = Fasilitas::latest()->get();
    return view('admin.web.fasilitas', compact('fasilitas'));
}
    // Simpan fasilitas baru
    public function storeFasilitas(Request $request) {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $gambarPath = $request->file('gambar')->store('fasilitas', 'public');

        Fasilitas::create([
            'nama_fasilitas' => $request->nama_fasilitas,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,
            'kategori' => $request->kategori ?? 'standar'
        ]);

        return back()->with('success', 'Fasilitas baru berhasil ditambahkan!');
    }

    // Hapus fasilitas
    public function destroyFasilitas($id) {
        $fasilitas = Fasilitas::findOrFail($id);
        if ($fasilitas->gambar) {
            Storage::disk('public')->delete($fasilitas->gambar);
        }
        $fasilitas->delete();

        return back()->with('success', 'Fasilitas berhasil dihapus!');
    }
    
    // ==========================================
    // 4. KELOLA PAKET AKTIVITAS
    // ==========================================

    public function indexPaket() {
        $paket = PaketAktivitas::latest()->get();
        return view('admin.web.paket-aktivitas', compact('paket'));
    }

    public function storePaket(Request $request) {
        $request->validate([
            'nama_aktivitas' => 'required|string|max:255',
            'gambar'         => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi'      => 'nullable|string',
            'badge'          => 'nullable|string',
            'media.*'        => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,webm,mov|max:20480'
        ]);

        // Simpan gambar utama / foto sampul
        $gambarPath = $request->file('gambar')->store('paket', 'public');

        // Simpan media tambahan (banyak foto & video)
        $daftarMedia = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $pathMedia = $file->store('paket/media', 'public');
                $daftarMedia[] = $pathMedia;
            }
        }

        PaketAktivitas::create([
            'nama_aktivitas' => $request->nama_aktivitas,
            'deskripsi'      => $request->deskripsi,
            'gambar'         => $gambarPath,
            'badge'          => $request->badge,
            'media'          => $daftarMedia
        ]);

        return back()->with('success', 'Paket aktivitas berhasil ditambahkan!');
    }

    public function destroyPaket($id) {
        $paket = PaketAktivitas::findOrFail($id);
        
        // Hapus foto utama dari storage
        if ($paket->gambar) {
            Storage::disk('public')->delete($paket->gambar);
        }

        // Hapus seluruh file media tambahan (foto & video) dari storage
        if (!empty($paket->media) && is_array($paket->media)) {
            foreach ($paket->media as $fileMedia) {
                Storage::disk('public')->delete($fileMedia);
            }
        }

        $paket->delete();

        return back()->with('success', 'Paket aktivitas berhasil dihapus!');
    }

    // ==========================================
    // 5. KELOLA BERITA & CERITA
    // ==========================================

    public function indexBerita() {
        $berita = Berita::latest()->get();
        return view('admin.web.berita', compact('berita'));
    }

    public function storeBerita(Request $request) {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi' => 'required|string',
            'kategori' => 'nullable|string',
            'media.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,webm,mov|max:20480' // Validasi file media tambahan (foto & video max 20MB)
        ]);

        // 1. Simpan foto sampul utama
        $gambarPath = $request->file('gambar')->store('berita', 'public');

        // 2. Proses banyak file media tambahan (foto/video)
        $daftarMedia = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                // Simpan ke folder public/berita/media
                $pathMedia = $file->store('berita/media', 'public');
                $daftarMedia[] = $pathMedia;
            }
        }

        // 3. Simpan ke database
        Berita::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,
            'media' => $daftarMedia, // Otomatis tersimpan sebagai JSON karena sudah dicasting di model
            'kategori' => $request->kategori ?? 'Cerita Pilihan'
        ]);

        return back()->with('success', 'Berita atau cerita berhasil ditambahkan!');
    }

    public function destroyBerita($id) {
        $berita = Berita::findOrFail($id);
        
        // Hapus foto sampul utama dari storage
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }

        // Hapus file-file media tambahan dari storage jika ada
        if (!empty($berita->media) && is_array($berita->media)) {
            foreach ($berita->media as $fileMedia) {
                Storage::disk('public')->delete($fileMedia);
            }
        }

        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus!');
    }
}