<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Villa;
use App\Models\VillaReservation;
use App\Models\Facility; 
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http; // 🌟 WAJIB ADA: Agar Http::post dikenal oleh Laravel
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;

class VillaPublicController extends Controller
{
    // Status reservasi yang dianggap SUDAH LUNAS / TERKONFIRMASI (tanggalnya terkunci)
    private const STATUS_TERKUNCI = ['confirmed', 'lunas', 'paid', 'settlement', 'approved', 'checked_in'];

    // Menampilkan daftar villa. Jika tanggal dicari, villa yang sudah lunas/confirmed
    // pada rentang tanggal tersebut TIDAK ditampilkan.
    public function index(Request $request)
    {
        $facilities = Facility::latest()->get(); 

        $checkIn  = $request->input('check_in');
        $checkOut = $request->input('check_out');

        $query = Villa::latest();

        if ($checkIn && $checkOut) {
            try {
                $in  = Carbon::parse($checkIn)->startOfDay();
                $out = Carbon::parse($checkOut)->startOfDay();
            } catch (\Exception $e) {
                $in = $out = null;
            }

            if ($in && $out && $out->gt($in)) {
                $query->whereNotExists(function ($sub) use ($in, $out) {
                    $sub->select(DB::raw(1))
                        ->from('villa_reservations')
                        ->whereColumn('villa_reservations.villa_id', 'villas.id')
                        ->whereIn(DB::raw('LOWER(villa_reservations.status)'), self::STATUS_TERKUNCI)
                        // rentang bertabrakan (check-out = check-in tamu baru TIDAK dianggap bentrok)
                        ->where('villa_reservations.check_in', '<', $out->toDateString())
                        ->where('villa_reservations.check_out', '>', $in->toDateString());
                });
            }
        }

        $villas = $query->get();

        return view('public.villatamu', compact('villas', 'facilities', 'checkIn', 'checkOut')); 
    }

    // Menampilkan detail satu villa tertentu beserta tanggal yang sudah dibooking dan ulasan pengguna
    public function show($id)
    {
        $villa = Villa::with('reviews.user')->findOrFail($id);

        $reservations = VillaReservation::where('villa_id', $villa->id)
            ->whereIn(DB::raw('LOWER(status)'), self::STATUS_TERKUNCI)
            ->get();

        $bookedDates = [];
        foreach ($reservations as $reservation) {
            // Malam terakhir = sehari sebelum check-out (hari check-out boleh dipakai tamu baru)
            $start = Carbon::parse($reservation->check_in)->startOfDay();
            $end   = Carbon::parse($reservation->check_out)->startOfDay()->subDay();
            if ($end->lt($start)) {
                continue;
            }
            foreach (CarbonPeriod::create($start, $end) as $date) {
                $bookedDates[] = $date->format('Y-m-d');
            }
        }

        $bookedDates = collect($bookedDates)->unique()->values();

        return view('public.villadetail', compact('villa', 'bookedDates'));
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

        // Saat menyimpan, 'pending' tetap diperhitungkan agar tidak terjadi double booking
        // selagi tamu lain sedang menyelesaikan pembayaran.
        $isConflict = VillaReservation::where('villa_id', $villa->id)
            ->where(function ($q) {
                $q->whereIn(DB::raw('LOWER(status)'), self::STATUS_TERKUNCI)
                  ->orWhere('status', 'pending');
            })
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

        $ktpPath = null;
        if ($request->hasFile('ktp_image')) {
            $file = $request->file('ktp_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $ktpPath = $file->storeAs('reservations/ktp', $filename, 'public');
        }

        // GENERATE KODE BOOKING UNIK OTOMATIS (Contoh: KUC-RES-A7B2C)
        $uniqueBookingCode = 'KUC-RES-' . strtoupper(Str::random(5));

        $reservation = VillaReservation::create([
            'user_id'      => auth()->id(),
            'villa_id'     => $villa->id,
            'check_in'     => $request->check_in,
            'check_out'    => $request->check_out,
            'nights'       => $nights,
            'total_price'  => $totalPrice,
            'ktp_image'    => $ktpPath,
            'status'       => 'pending',
            'notif'        => 0,
            'booking_code' => $uniqueBookingCode, // Disimpan ke database untuk validasi QR & Staf
        ]);

        return redirect()->route('reservasi.payment', $reservation->id)
                         ->with('success', 'Reservasi berhasil dibuat! Silakan lanjutkan ke pembayaran.');
    }

    public function paymentPage($id)
    {
        $reservation = VillaReservation::with(['villa', 'user'])->where('user_id', auth()->id())->findOrFail($id);
        
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        
        // Tentukan URL Endpoint Midtrans berdasarkan environment (Sandbox / Production)
        $baseUrl = $isProduction 
            ? 'https://app.midtrans.com/snap/v1/transactions' 
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $params = [
            'transaction_details' => [
                'order_id' => 'VILLA-RES-' . $reservation->id . '-' . time(),
                'gross_amount' => (int) $reservation->total_price,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name ?? 'Tamu Villa',
                'email' => auth()->user()->email ?? 'tamu@kampoengulin.com',
            ],
        ];

        $snapToken = '';
        try {
            // Menggunakan HTTP Client Laravel (Guzzle) tanpa curl_init() sama sekali
            $response = Http::withBasicAuth($serverKey, '')
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($baseUrl, $params);

            if ($response->successful()) {
                $snapToken = $response->json('token');
            } else {
                throw new \Exception($response->json('error_messages.0') ?? 'Gagal terhubung ke server Midtrans.');
            }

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
        // 1. Tangkap semua data JSON dari Midtrans
        $transaction = $request->input('transaction_status');
        $orderId = $request->input('order_id');
        $fraud = $request->input('fraud_status');

        // Catat log untuk debugging di storage/logs/laravel.log
        Log::info('Midtrans Webhook Received:', $request->all());

        if (!$orderId) {
            return response()->json(['message' => 'Invalid notification payload'], 400);
        }

        // 2. CARI BERDASARKAN ID PRIMARY KEY DARI FORMAT ORDER_ID (VILLA-RES-{id}-{timestamp})
        // Sesuai dengan format pemanggilan di paymentPage: 'VILLA-RES-' . $reservation->id . '-' . time()
        $reservation = null;
        $parts = explode('-', $orderId);
        
        // Mengambil elemen ke-2 dari string pecahan (yang merupakan ID reservasi)
        $reservationId = $parts[2] ?? null;

        if ($reservationId) {
            $reservation = VillaReservation::find($reservationId);
        }

        // Fallback cadangan jika format order_id berbeda
        if (!$reservation) {
            $reservation = VillaReservation::where('booking_code', $orderId)->first();
        }

        if (!$reservation) {
            Log::warning('Midtrans Webhook Error: Reservation not found for Order ID: ' . $orderId);
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        // 3. Update status berdasarkan respons Midtrans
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

        return response()->json(['status' => 'success', 'message' => 'Webhook processed successfully']);
    }
}