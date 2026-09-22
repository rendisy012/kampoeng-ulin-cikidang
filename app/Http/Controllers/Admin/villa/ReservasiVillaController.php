<?php

namespace App\Http\Controllers\Admin\villa;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ReservasiVillaController extends Controller
{
    /**
     * FUNGSI 1: MENAMPILKAN DAFTAR SELURUH RESERVASI VILLA (HALAMAN UTAMA ADMIN)
     * Alur:
     * 1. Menghitung ada berapa reservasi baru yang belum dibuka admin (notif = 0).
     * 2. Mengubah notif menjadi 1 (tanda bahwa admin sudah melihat data baru).
     * 3. Mengambil data reservasi beserta relasi user & villa secara efisien (Eager Loading).
     * 4. Mengirim data ke view 'admin.villa.reservasi'.
     */
    public function index()
    {
        // 1. Hitung jumlah reservasi yang notif-nya masih 0 (belum dibaca)
        $newReservationsCount = VillaReservation::where('notif', 0)->count();

        // 2. Ubah status notif menjadi 1 (sudah dilihat) karena halaman sedang dibuka admin
        VillaReservation::where('notif', 0)->update(['notif' => 1]);

        // 3. Memuat relasi user dan villa secara eager loading
        $reservations = VillaReservation::with(['user', 'villa'])->latest()->get();

        return view('admin.villa.reservasi', compact('reservations', 'newReservationsCount'));
    }

    /**
     * FUNGSI 2: MEMPERBARUI STATUS RESERVASI SECARA MANUAL
     * Alur:
     * 1. Mencari data reservasi berdasarkan ID.
     * 2. Memvalidasi status yang dikirim (pending, confirmed, atau cancelled).
     * 3. Mengupdate status ke database.
     * 4. Mengembalikan halaman dengan pesan sukses.
     */
    public function updateStatus(Request $request, $id)
    {
        $reservation = VillaReservation::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.villa.reservations.index')->with('success', 'Status reservasi berhasil diperbarui!');
    }

    /**
     * FUNGSI 3: MENGHAPUS DATA RESERVASI
     * Alur:
     * 1. Mencari data reservasi berdasarkan ID.
     * 2. Mengecek apakah ada file foto identitas (KTP) fisik di storage. Jika ada, file dihapus.
     * 3. Menghapus record reservasi dari tabel database.
     */
    public function destroy($id)
    {
        $reservation = VillaReservation::findOrFail($id);
        
        // Hapus file KTP fisik jika ada agar tidak memenuhi storage
        if ($reservation->ktp_image && Storage::disk('public')->exists($reservation->ktp_image)) {
            Storage::disk('public')->delete($reservation->ktp_image);
        }
        
        $reservation->delete();

        return redirect()->back()->with('success', 'Data reservasi berhasil dihapus.');
    }

    // =========================================================================
    // LOGIKA SCANNER QR CODE & CHECK-IN / CHECK-OUT TAMU
    // =========================================================================

    /**
     * FUNGSI 4: SCAN QR CODE CHECK-IN TAMU DI RESORT
     * Alur:
     * 1. Mengambil input teks mentah hasil scan kamera.
     * 2. Membersihkan karakter pipa (|) dan mengekstrak format kode 'KUC-RES-XXXXX' via Regex.
     * 3. Mencari reservasi di database (berdasarkan booking_code atau ID angka).
     * 4. Memeriksa validasi tiket: menolak jika tamu sudah check-out atau sedang aktif menginap.
     * 5. Menghitung durasi malam dan merapikan data add-on.
     * 6. Mengembalikan format JSON yang akan ditampilkan pada popup scan check-in kasir/resepsionis.
     */
    public function scanCheckin(Request $request) 
    {
        $rawKode = trim($request->kode_booking);

        if (!$rawKode) {
            return response()->json(['success' => false, 'message' => 'Kode booking tidak valid.'], 400);
        }

        // 1. Bersihkan karakter pipa (|) jika ada
        $cleanKode = trim(str_replace('|', '', $rawKode));

        // 2. Ambil bagian tengah kode booking yang berformat KUC-RES-XXXXX menggunakan Regex
        preg_match('/(KUC-RES-[A-Z0-9]+)/i', $cleanKode, $matches);
        $extractedCode = $matches[1] ?? $cleanKode;

        // 3. Cari berdasarkan booking_code yang bersih tersebut
        $reservation = VillaReservation::with(['user', 'villa'])
            ->where('booking_code', $extractedCode)
            ->orWhere('booking_code', 'LIKE', "%{$extractedCode}%")
            ->first();

        // Cadangan: Jika masih tidak ketemu, cek apakah ada angka ID di ujung teks scan
        if (!$reservation) {
            preg_match('/(\d+)$/', $cleanKode, $idMatches);
            $extractedId = $idMatches[1] ?? null;
            if ($extractedId && is_numeric($extractedId)) {
                $reservation = VillaReservation::with(['user', 'villa'])->find($extractedId);
            }
        }

        if (!$reservation) {
            return response()->json(['success' => false, 'message' => 'Data reservasi tidak ditemukan di database untuk kode: ' . $rawKode], 404);
        }

        if ($reservation->status === 'completed') {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal Check-In! Tiket ini sudah digunakan sebelumnya (Tamu sudah Check-Out).'
            ]);
        }

        if ($reservation->status === 'checked_in') {
            return response()->json([
                'success' => false, 
                'message' => 'Tamu ini sudah berada di dalam Villa (status Check-In aktif).'
            ]);
        }

        // Hitung durasi menginap dengan aman
        $checkInDate = $reservation->check_in ? Carbon::parse($reservation->check_in) : Carbon::today();
        $checkOutDate = $reservation->check_out ? Carbon::parse($reservation->check_out) : Carbon::today();
        $nights = $checkInDate->diffInDays($checkOutDate);
        $nights = $nights > 0 ? $nights : 1;

        $isLunas = in_array(strtolower($reservation->status ?? ''), ['confirmed', 'success', 'approved', 'paid', 'settlement', 'checked_in']);

        // Aman dari error jika user/villa bernilai null
        $userName = optional($reservation->user)->name ?? 'Tamu';
        $userEmail = optional($reservation->user)->email ?? '-';
        $userPhone = optional($reservation->user)->phone_number ?? 'Tidak ada';
        $villaName = optional($reservation->villa)->name ?? 'Villa Kampoeng Ulin';

        $rawAddons = $reservation->addons ?? [];
        $addonsArray = is_string($rawAddons) ? json_decode($rawAddons, true) : $rawAddons;

        return response()->json([
            'success' => true,
            'data' => [
                'booking_id'       => $reservation->id,
                'kode_booking'     => $reservation->booking_code ?? $reservation->id,
                'nama_pelanggan'   => $userName,
                'email'            => $userEmail,
                'no_hp'            => $userPhone,
                'nama_villa'       => $villaName,
                'checkin'          => $reservation->check_in,
                'checkout'         => $reservation->check_out,
                'durasi'           => $nights . ' Malam',
                'addons'           => is_array($addonsArray) ? $addonsArray : [],
                'status_pelunasan' => $isLunas ? 'lunas' : 'belum_lunas',
            ]
        ]);
    }

    /**
     * FUNGSI 5: KONFIRMASI CHECK-IN TAMU SETELAH SCAN
     * Alur:
     * 1. Mengubah status reservasi menjadi 'checked_in'.
     * 2. Tamu otomatis muncul di tabel "Tamu Menginap Saat Ini" di Dashboard & Kalender Okupansi.
     */
    public function konfirmasiCheckin($id) 
    {
        try {
            $reservation = VillaReservation::find($id);

            if (!$reservation) {
                return response()->json(['success' => false, 'message' => 'Data reservasi tidak ditemukan.'], 404);
            }

            // Ubah status khusus menjadi 'checked_in' agar masuk ke tabel tamu menginap saat ini
            $reservation->update([
                'status' => 'checked_in'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tamu berhasil dikonfirmasi Check-In dan masuk ke daftar tamu aktif!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
        }
    }

    /**
     * FUNGSI 6: PROSES CHECK-OUT TAMU
     * Alur:
     * 1. Mengubah status reservasi menjadi 'completed'.
     * 2. Tamu otomatis keluar dari daftar tamu menginap aktif dan unit villa kembali kosong.
     */
    public function processCheckout($id)
    {
        $reservation = VillaReservation::findOrFail($id);

        // Ubah status menjadi completed agar keluar dari daftar tamu aktif
        $reservation->update([
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Tamu berhasil diproses Check-Out.');
    }

    // =========================================================================
    // LOGIKA PENGEMBALIAN DANA (REFUND PEMBATALAN 100%) & NOTIFIKASI OTOMATIS
    // =========================================================================

    /**
     * FUNGSI 7: KONFIRMASI DANA REFUND SUDAH DITRANSFER OLEH ADMIN/KEUANGAN
     * Alur:
     * 1. Admin/Keuangan mentransfer uang via m-Banking, lalu mengklik tombol "Konfirmasi Transfer".
     * 2. Sistem membaca data rekening dan alasan dari kolom JSON 'pembatalan'.
     * 3. Menyematkan status 'status_refund' => 'selesai' dan mencatat waktu transfer resmi.
     * 4. Mengubah status reservasi menjadi 'refunded'.
     * 5. Mengirimkan notifikasi pesan otomatis ke tabel 'guest_services' (lonceng notifikasi profil tamu).
     * 6. Tamu langsung menerima pesan bahwa dana 100% sudah masuk ke nomor rekeningnya.
     */
    public function confirmRefund(Request $request, $id)
    {
        $reservation = VillaReservation::findOrFail($id);

        // 1. Ambil data JSON pembatalan yang diisi tamu sebelumnya
        $detailBatal = is_array($reservation->pembatalan) 
            ? $reservation->pembatalan 
            : json_decode($reservation->pembatalan, true) ?? [];

        // 2. Tambahkan metadata verifikasi transfer admin
        $detailBatal['status_refund'] = 'selesai';
        $detailBatal['tanggal_transfer'] = Carbon::now()->translatedFormat('d M Y, H:i');
        $detailBatal['catatan_admin'] = $request->input('catatan_admin', 'Pengembalian dana 100% telah berhasil ditransfer oleh tim Keuangan Kampoeng Ulin.');

        // 3. Simpan pembaruan status dan data JSON pembatalan
        $reservation->update([
            'status'     => 'refunded',
            'pembatalan' => json_encode($detailBatal),
        ]);

        // 4. Buat notifikasi otomatis ke ruang pesan/lonceng tamu (Tabel guest_services)
        if (Schema::hasTable('guest_services')) {
            $rawCode = $reservation->booking_code ?? ('RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT));
            $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
            $nominal = number_format($reservation->total_price, 0, ',', '.');
            $bankTujuan = ($detailBatal['bank'] ?? 'Bank') . ' ' . ($detailBatal['no_rekening'] ?? '');
            $atasNama = $detailBatal['atas_nama'] ?? 'Tamu';

            DB::table('guest_services')->insert([
                'user_id'     => $reservation->user_id,
                'message'     => "Pengajuan Refund Pembatalan Reservasi Unit ({$kodeBooking})",
                'admin_reply' => "Halo Kak {$atasNama}, dana pengembalian reservasi Anda sebesar Rp {$nominal} telah berhasil kami transfer 100% ke rekening {$bankTujuan} a.n {$atasNama}. Terima kasih atas kerja samanya.",
                'status'      => 'answered',
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);
        }

        return redirect()->back()->with('success', 'Refund berhasil diverifikasi! Notifikasi otomatis telah dikirim ke akun tamu.');
    }
}