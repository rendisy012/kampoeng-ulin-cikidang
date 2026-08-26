<?php

namespace App\Http\Controllers\AdminVilla;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ReservasiVillaController extends Controller
{
    public function index()
    {
        // 1. Hitung jumlah reservasi yang notif-nya masih 0 (belum dibaca)
        $newReservationsCount = VillaReservation::where('notif', 0)->count();

        // 2. Ubah status notif menjadi 1 (sudah dilihat) karena halaman sedang dibuka admin
        VillaReservation::where('notif', 0)->update(['notif' => 1]);

        // 3. Memuat relasi user dan villa secara eager loading
        $reservations = VillaReservation::with(['user', 'villa'])->latest()->get();

        return view('adminvilla.reservasi', compact('reservations', 'newReservationsCount'));
    }

    public function updateStatus(Request $request, $id)
    {
        $reservation = VillaReservation::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update([
            'status' => $request->status,
        ]);

        return redirect()->route('adminvilla.reservations.index')->with('success', 'Status reservasi berhasil diperbarui!');
    }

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

    public function scanCheckin(Request $request) 
    {
        $kodeBooking = $request->kode_booking;

        if (!$kodeBooking) {
            return response()->json(['success' => false, 'message' => 'Kode booking tidak valid.'], 400);
        }

        $parts = explode('-', $kodeBooking);
        $reservationId = $parts[2] ?? null;

        if (!$reservationId) {
            return response()->json(['success' => false, 'message' => 'Format QR Code tiket tidak dikenali.'], 400);
        }

        $reservation = VillaReservation::with(['user', 'villa'])->find($reservationId);

        if (!$reservation) {
            return response()->json(['success' => false, 'message' => 'Data reservasi tidak ditemukan di database.'], 404);
        }

        // ==========================================
        // TAMBAHKAN VALIDASI: CEK APAKAH SUDAH SELESAI/COMPLETED
        // ==========================================
        if ($reservation->status === 'completed') {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal Check-In! Tiket ini sudah digunakan sebelumnya (Tamu sudah Check-Out). Reservasi tidak dapat dipakai kembali.'
            ]);
        }

        // Cek jika sudah Check-In (menghindari double scan pada tamu yang sudah ada di villa)
        if ($reservation->status === 'checked_in') {
            return response()->json([
                'success' => false, 
                'message' => 'Tamu ini sudah berada di dalam Villa (status Check-In aktif).'
            ]);
        }
        // ==========================================

        $today = Carbon::today();
        $checkInDate = Carbon::parse($reservation->check_in)->startOfDay();
        $checkOutDate = Carbon::parse($reservation->check_out)->startOfDay();

        if ($today->lt($checkInDate)) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal Check-In! Anda datang terlalu cepat. Jadwal Check-In Anda baru dimulai pada tanggal ' . $checkInDate->translatedFormat('d F Y')
            ]);
        }

        if ($today->gt($checkOutDate)) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal Check-In! Masa berlaku reservasi Anda sudah kedaluwarsa.'
            ]);
        }

        $nights = $checkInDate->diffInDays($checkOutDate);
        $nights = $nights > 0 ? $nights : 1;

        $isLunas = in_array(strtolower($reservation->status), ['confirmed', 'success', 'approved', 'paid', 'settlement', 'checked_in']);

        return response()->json([
            'success' => true,
            'data' => [
                'booking_id'       => $reservation->id,
                'kode_booking'     => 'VILLA-RES-' . $reservation->id,
                'nama_pelanggan'   => $reservation->user->name ?? 'Tamu',
                'email'            => $reservation->user->email ?? '-',
                'no_hp'            => $reservation->user->phone_number ?? 'Tidak ada',
                'nama_villa'       => $reservation->villa->name ?? 'Villa Kampoeng Ulin',
                'checkin'          => $reservation->check_in,
                'checkout'         => $reservation->check_out,
                'durasi'           => $nights . ' Malam',
                'status_pelunasan' => $isLunas ? 'lunas' : 'belum_lunas',
                'sisa_pembayaran'  => $isLunas ? 0 : $reservation->total_price,
            ]
        ]);
    }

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

    public function processCheckout($id)
    {
        $reservation = VillaReservation::findOrFail($id);

        // Ubah status menjadi completed agar keluar dari daftar tamu aktif
        $reservation->update([
            'status' => 'completed'
        ]);

        return redirect()->back()->with('success', 'Tamu berhasil diproses Check-Out.');
    }
}