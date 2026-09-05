<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Villa;
use App\Models\VillaReservation;
use App\Models\Facility; 
use App\Models\Addon; // 🌟 Tambahan: Model Addon untuk mengambil data paket dari database
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class VillaPublicController extends Controller
{
    // Menampilkan daftar semua villa & fasilitas unggulan dengan pengecekan status penuh per tanggal
    public function index(Request $request)
    {
        $facilities = Facility::latest()->get(); 
        $addons = Addon::latest()->get(); // 🌟 Tambahan: Mengambil data paket/add-on secara dinamis

        // Ambil input tanggal dari form filter kalender
        $checkIn = $request->input('check_in');
        $checkOut = $request->input('check_out');

        // Ambil semua villa terbaru
        $villas = Villa::latest()->get();

        // Jika user melakukan filter tanggal, cek ketersediaan masing-masing villa
        if ($checkIn && $checkOut) {
            foreach ($villas as $villa) {
                // Cek apakah ada reservasi yang statusnya pending atau confirmed dan tanggalnya bentrok (overlap)
                $isBooked = VillaReservation::where('villa_id', $villa->id)
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->where(function ($query) use ($checkIn, $checkOut) {
                        $query->where('check_in', '<', $checkOut)
                              ->where('check_out', '>', $checkIn);
                    })
                    ->exists();

                // Tambahkan atribut dinamis untuk mendeteksi status penuh pada tanggal tersebut
                $villa->is_booked_on_date = $isBooked;
            }
        }

        return view('public.villatamu', compact('villas', 'facilities', 'addons', 'checkIn', 'checkOut')); 
    }

    // Menampilkan detail satu villa tertentu beserta tanggal yang sudah dibooking dan ulasan pengguna
    public function show($id)
    {
        // 🌟 Diperbarui: Memuat relasi reviews beserta data user-nya untuk ditampilkan di detail villa
        $villa = Villa::with('reviews.user')->findOrFail($id);
        $addons = Addon::latest()->get(); // 🌟 Tambahan: Mengambil data paket/add-on untuk halaman detail villa

        // Ambil semua reservasi yang aktif (pending / confirmed) untuk villa ini
        $reservations = VillaReservation::where('villa_id', $villa->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        $bookedDates = [];
        foreach ($reservations as $reservation) {
            // Buat rentang tanggal dari check_in sampai check_out penuh
            $period = CarbonPeriod::create($reservation->check_in, $reservation->check_out);
            foreach ($period as $date) {
                $bookedDates[] = $date->format('Y-m-d');
            }
        }

        // Jadikan unique agar daftar tanggal terpesan akurat tanpa duplikat
        $bookedDates = collect($bookedDates)->unique()->values();

        return view('public.villadetail', compact('villa', 'bookedDates', 'addons'));
    }

    // Menyimpan data reservasi ke database
    public function storeReservation(Request $request, $id)
    {
        $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'ktp_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $villa = Villa::findOrFail($id);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        // Validasi tambahan: Cegah bentrok tanggal jika tanggal sudah dibooking orang lain secara bersamaan
        $isConflict = VillaReservation::where('villa_id', $villa->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut)
                      ->where('check_out', '>', $checkIn);
            })
            ->exists();

        if ($isConflict) {
            return back()->withInput()->with('error', 'Maaf, rentang tanggal tersebut sudah terpesan oleh tamu lain. Silakan pilih tanggal lain.');
        }

        $nights = $checkIn->diffInDays($checkOut);
        $nights = $nights > 0 ? $nights : 1;

        $totalPrice = 0;
        $currentDate = $checkIn->copy();

        for ($i = 0; $i < $nights; $i++) {
            $dayName = $currentDate->format('D'); 
            if (in_array($dayName, ['Fri', 'Sat'])) {
                $totalPrice += $villa->weekend_price ?? $villa->weekday_price;
            } else {
                $totalPrice += $villa->weekday_price;
            }
            $currentDate->addDay();
        }

        // Menghitung tambahan biaya dari Add-on secara dinamis berdasarkan database
        $addonsInput = $request->input('addons', []);
        
        foreach ($addonsInput as $addonSlug) {
            $addonDb = Addon::where('slug', $addonSlug)->first();
            if ($addonDb) {
                $totalPrice += $addonDb->price;
            }
        }

        $ktpPath = null;
        if ($request->hasFile('ktp_image')) {
            $file = $request->file('ktp_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $ktpPath = $file->storeAs('reservations/ktp', $filename, 'public');
        }

        $reservation = VillaReservation::create([
            'user_id'     => auth()->id(),
            'villa_id'    => $villa->id,
            'check_in'    => $request->check_in,
            'check_out'   => $request->check_out,
            'nights'      => $nights,
            'total_price' => $totalPrice,
            'ktp_image'   => $ktpPath,
            'status'      => 'pending',
            'notif'       => 0,
            'addons'      => $addonsInput, // Menyimpan pilihan add-on ke database
        ]);

        return redirect()->route('reservasi.payment', $reservation->id)
                       ->with('success', 'Reservasi berhasil dibuat! Silakan lanjutkan ke pembayaran.');
    }

    public function paymentPage($id)
    {
        $reservation = VillaReservation::with(['villa', 'user'])->where('user_id', auth()->id())->findOrFail($id);
        
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => 'VILLA-RES-' . $reservation->id . '-' . time(),
                'gross_amount' => (int) $reservation->total_price,
            ],
            'customer_details' => [
                'first_name' => auth()->name ?? 'Tamu Villa',
                'email' => auth()->email ?? 'tamu@kampoengulin.com',
            ],
        ];

        $snapToken = '';
        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memuat sistem pembayaran: ' . $e->getMessage());
        }

        return view('public.payment', compact('reservation', 'snapToken'));
    }

    public function processPayment(Request $request, $id)
    {
        $reservation = VillaReservation::where('user_id', auth()->id())->findOrFail($id);
        return redirect()->route('user.profile')->with('success', 'Pembayaran berhasil dikirim dan sedang diverifikasi!');
    }

    public function profile()
    {
        $reservations = VillaReservation::with('villa')
                            ->where('user_id', auth()->id())
                            ->latest()
                            ->get();

        return view('user.profile', compact('reservations'));
    }

    public function handleWebhook(Request $request)
    {
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }

        $transaction = $notif->transaction_status;
        $orderId = $notif->order_id; 
        $fraud = $notif->fraud_status;

        $parts = explode('-', $orderId);
        $reservationId = $parts[2] ?? null;

        if (!$reservationId) {
            return response()->json(['message' => 'Invalid Order ID format'], 400);
        }

        $reservation = VillaReservation::find($reservationId);

        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        if ($transaction == 'capture') {
            if ($fraud == 'challenge') {
                $reservation->update(['status' => 'pending']);
            } else {
                $reservation->update(['status' => 'confirmed']); 
            }
        } else if ($transaction == 'settlement') {
            $reservation->update(['status' => 'confirmed']); 
        } else if ($transaction == 'pending') {
            $reservation->update(['status' => 'pending']);
        } else if ($transaction == 'deny' || $transaction == 'expire' || $transaction == 'cancel') {
            $reservation->update(['status' => 'cancelled']);
        }

        return response()->json(['message' => 'Webhook processed successfully']);
    }
}