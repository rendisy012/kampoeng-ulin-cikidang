<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\VillaReservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ProfileController extends Controller {

    public function index() {
        // Mengambil data reservasi milik user yang sedang login beserta data villanya
        $reservations = VillaReservation::with('villa')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->get();

        return view('user.profile', compact('reservations'));
    }

    public function update(Request $request) {
        $user = auth()->user();

        // Validasi input profil
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'poto_profile' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // 1. Logika Hapus Foto Profil
        if ($request->input('remove_photo') === '1') {
            if ($user->poto_profile && Storage::disk('public')->exists($user->poto_profile)) {
                Storage::disk('public')->delete($user->poto_profile);
            }
            $user->poto_profile = null;
        }

        // 2. Logika Unggah / Ganti Foto Profil
        if ($request->hasFile('poto_profile')) {
            // Hapus foto lama di storage jika ada
            if ($user->poto_profile && Storage::disk('public')->exists($user->poto_profile)) {
                Storage::disk('public')->delete($user->poto_profile);
            }

            // Simpan foto baru ke folder storage/app/public/profiles
            $path = $request->file('poto_profile')->store('profiles', 'public');
            $user->poto_profile = $path;
        }

        // 3. Simpan Perubahan Data Diri
        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->phone_number = $request->phone_number;
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Memperbarui kata sandi akun pengguna
     */
    public function updatePassword(Request $request) {
        $request->validate([
            'current_password'      => 'required|string',
            'password'              => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required'         => 'Password baru wajib diisi.',
            'password.min'              => 'Password baru minimal berjumlah 8 karakter.',
            'password.confirmed'        => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = auth()->user();

        // Cek kecocokan password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Password lama yang Anda masukkan salah!');
        }

        // Simpan password baru
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Kata sandi berhasil diperbarui!');
    }

    /**
     * Logika Pembatalan Reservasi Villa (Maksimal H-4 / sebelum 3 hari check-in)
     */
    public function cancelReservation(Request $request, $id) {
        // Cari reservasi milik user yang login
        $reservation = VillaReservation::where('id', $id)
                            ->where('user_id', auth()->id())
                            ->firstOrFail();

        // 1. Cek selisih hari menuju Check-In
        $now = Carbon::now()->startOfDay();
        $checkInDate = Carbon::parse($reservation->check_in)->startOfDay();
        $daysDiff = $now->diffInDays($checkInDate, false);

        // Jika selisih hari kurang dari 3 hari (H-3, H-2, H-1, atau sudah lewat)
        if ($daysDiff < 3) {
            return redirect()->back()->with('error', 'Pembatalan gagal! Pembatalan hanya dapat dilakukan minimal 3 hari sebelum jadwal check-in.');
        }

        // 2. Validasi data rekening pengembalian dana
        $request->validate([
            'refund_bank'           => 'required|string|max:50',
            'refund_account_number' => 'required|string|max:50',
            'refund_account_name'   => 'required|string|max:100',
            'cancellation_reason'   => 'nullable|string|max:500',
        ]);

        // 3. Kemas detail ke format JSON untuk disimpan di kolom 'pembatalan'
        $detailPembatalan = [
            'tanggal_batal' => now()->translatedFormat('d M Y H:i:s'),
            'bank'          => $request->refund_bank,
            'no_rekening'   => $request->refund_account_number,
            'atas_nama'     => $request->refund_account_name,
            'alasan'        => $request->cancellation_reason ?? '-',
        ];

        // 4. Update status dan kolom pembatalan
        $reservation->status     = 'cancelled';
        $reservation->pembatalan = json_encode($detailPembatalan);
        $reservation->save();

        return redirect()->back()->with('success', 'Reservasi berhasil dibatalkan. Pengembalian dana 100% akan diproses maksimal dalam 14 hari kerja.');
    }

    /**
     * Mengirim pesan chat layanan (AJAX / Real-time tanpa reload)
     */
    public function storeServiceMessage(Request $request) {
        $request->validate([
            'message' => 'nullable|string',
            'photo'   => 'nullable|image|max:5120',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('guest_services', 'public');
        }

        $serviceId = DB::table('guest_services')->insertGetId([
            'user_id'    => auth()->id(),
            'message'    => $request->message ?? ($photoPath ? '[Mengirim Lampiran Foto]' : ''),
            'photo'      => $photoPath,
            'status'     => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $newMessage = DB::table('guest_services')->where('id', $serviceId)->first();

        // Kembalikan JSON murni agar browser tidak memicu error alert
        return response()->json([
            'status'  => 'success',
            'message' => 'Pesan terkirim',
            'data'    => $newMessage,
        ]);
    }

    /**
     * Mengambil seluruh daftar pesan untuk polling otomatis
     */
    public function getServiceMessages() {
        $messages = DB::table('guest_services')
            ->where('user_id', auth()->id())
            ->oldest()
            ->get();

        return response()->json($messages);
    }

    /**
     * Menghapus pesan chat tertentu
     */
    public function deleteServiceMessage($id) {
        $message = DB::table('guest_services')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($message) {
            if ($message->photo && Storage::disk('public')->exists($message->photo)) {
                Storage::disk('public')->delete($message->photo);
            }

            DB::table('guest_services')->where('id', $id)->delete();

            return response()->json(['status' => 'success', 'message' => 'Pesan berhasil dihapus.']);
        }

        return response()->json(['status' => 'error', 'message' => 'Pesan tidak ditemukan.'], 404);
    }
}