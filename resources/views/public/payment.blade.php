<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Midtrans - Kampoeng Ulin Cikidang</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    {{-- Midtrans Snap JS (Sandbox / Production) --}}
    <!-- Ganti data-client-key dengan Client Key Anda atau gunakan env -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-topography {
            background-color: #d1cfc7;
            background-image: radial-gradient(#b8b5aa 1.5px, transparent 1.5px);
            background-size: 24px 24px;
        }
        .glass-frame {
            background: linear-gradient(145deg, rgba(235, 233, 225, 0.95) 0%, rgba(205, 202, 192, 0.9) 100%);
            backdrop-filter: blur(25px);
            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .glass-card-compact {
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }
    </style>
</head>
<body class="bg-topography min-h-screen text-stone-900 flex items-center justify-center p-4">

    <div class="glass-frame w-full max-w-md rounded-3xl p-6 sm:p-8 space-y-6 text-center shadow-2xl">
        
        <div class="space-y-1">
            <span class="bg-emerald-100 text-emerald-900 text-[11px] font-black px-3 py-1 rounded-full inline-block">Midtrans Secure Payment</span>
            <h1 class="text-2xl font-black text-stone-900">Selesaikan Pembayaran</h1>
            <p class="text-xs text-stone-600">Klik tombol di bawah untuk memilih metode pembayaran (QRIS, VA Bank, E-Wallet, dll).</p>
        </div>

        <!-- Ringkasan Pesanan -->
        <div class="glass-card-compact rounded-2xl p-4 space-y-2 text-xs text-left">
            <div class="flex justify-between border-b border-stone-300 pb-2">
                <span class="font-bold text-stone-600">Villa</span>
                <span class="font-black text-stone-900">{{ $reservation->villa->name }}</span>
            </div>
            <div class="flex justify-between border-b border-stone-300 pb-2">
                <span class="font-bold text-stone-600">Durasi Menginap</span>
                <span class="font-bold text-stone-900">{{ $reservation->nights }} Malam</span>
            </div>
            <div class="flex justify-between pt-1">
                <span class="font-extrabold text-stone-800 text-sm">Total Tagihan</span>
                <span class="font-black text-emerald-900 text-sm">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Tombol Pemicu Popup Midtrans Snap -->
        <button id="pay-button" class="w-full py-4 bg-emerald-800 hover:bg-emerald-900 text-white rounded-2xl font-bold text-xs shadow-lg transition cursor-pointer">
            Pilih Metode & Bayar Sekarang ⚡
        </button>

        <a href="{{ route('villas.index') }}" class="block text-xs font-bold text-stone-500 hover:text-stone-800 transition">
            ← Batalkan / Kembali ke Beranda
        </a>
    </div>

    <script type="text/javascript">
        // Event listener saat tombol bayar diklik
        document.getElementById('pay-button').onclick = function () {
            // Memanggil Snap popup dengan token yang dikirim dari controller
            snap.pay('{{ $snapToken }}', {
    onSuccess: function(result) {
        alert("Pembayaran berhasil!");
        // Otomatis arahkan ke halaman profil pengguna
        window.location.href = "{{ route('user.profile') }}";
    },
    onPending: function(result) {
        alert("Menunggu pembayaran Anda!");
        window.location.href = "{{ route('user.profile') }}";
    },
    onError: function(result) {
        alert("Pembayaran gagal!");
        console.log(result);
    },
    onClose: function() {
        alert('Anda menutup popup pembayaran sebelum menyelesaikannya.');
    }
});
        };
    </script>

</body>
</html>