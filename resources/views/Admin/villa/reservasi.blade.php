<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1f2937;
        }
        .font-ticket { font-family: 'Space Grotesk', sans-serif; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(15, 56, 67, 0.05);
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .header-card-custom {
            background: linear-gradient(135deg, #0F3843 0%, #18414D 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 25px -5px rgba(15, 56, 67, 0.2);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(15, 56, 67, 0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(15, 56, 67, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(15, 56, 67, 0.35); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-stone-800 relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" 
    x-data="{ sidebarOpen: false, activeModal: null }">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-6 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-[#0F3843] font-ticket">Admin <span class="text-[#F09A37]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl text-white transition shadow-xs cursor-pointer flex items-center gap-1.5 text-xs font-bold" style="background-color: #0F3843;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
            </button>
        </header>

        {{-- 📑 SIDEBAR UTAMA ADMIN --}}
        @include('admin.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-1">
            
            {{-- 🌟 HEADER SECTION KELOLA RESERVASI --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>

                <div class="flex flex-col gap-1.5 relative z-10">
                    <div class="flex items-center gap-2">
                        <span class="bg-[#FFA842] text-stone-900 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Layanan Tamu</span>
                    </div>
                    <h1 class="text-xl sm:text-3xl font-extrabold text-white tracking-tight font-ticket">Kelola Riwayat Reservasi Villa</h1>
                    <p class="text-xs sm:text-sm font-medium text-slate-200">
                        Daftar seluruh transaksi pemesanan villa tamu yang telah terverifikasi, aktif, kadaluarsa, maupun pengajuan pembatalan
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-bold bg-white/10 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/20 text-white shadow-xs shrink-0 relative z-10">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#FFA842] animate-pulse"></span>
                    <span>Sistem Reservasi</span>
                </div>
            </div>

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- TABEL RESERVASI -->
            <div class="card-clean rounded-3xl shadow-xs p-4 sm:p-6 flex-1 flex flex-col overflow-hidden bg-white border border-stone-200">
                <div class="overflow-x-auto custom-scrollbar flex-1 pr-1">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[1000px]">
                        <thead class="sticky top-0 bg-[#FFF2E5]/90 backdrop-blur-md z-10 border-b border-stone-200">
                            <tr class="text-[#0F3843] text-xs font-black uppercase tracking-wider font-ticket">
                                <th class="py-3.5 px-4">Kode Booking</th>
                                <th class="py-3.5 px-4">Tamu Pelanggan</th>
                                <th class="py-3.5 px-3 text-center">KTP</th>
                                <th class="py-3.5 px-4">Unit Villa</th>
                                <th class="py-3.5 px-4">Jadwal Menginap</th>
                                <th class="py-3.5 px-4 text-center">Status Pembayaran</th>
                                <th class="py-3.5 px-4 text-center">Status Tamu</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                            @php
                                // Memasukkan status confirmed, checked_in, completed, cancelled, serta mendeteksi expired
                                $successfulReservations = collect($reservations ?? [])->filter(function($res) {
                                    return in_array($res->status, ['confirmed', 'checked_in', 'completed', 'cancelled', 'expired']);
                                });
                            @endphp

                            @forelse($successfulReservations as $res)
                                @php
                                    $rawCode = $res->booking_code ?? $res->code ?? ('RES-' . str_pad($res->id, 5, '0', STR_PAD_LEFT));
                                    $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');

                                    // [PERBAIKAN DI SINI]: Perhatikan tanda kurung yang pas
                                    $isExpired = false;
                                    if (in_array($res->status, ['confirmed', 'pending']) && \Carbon\Carbon::parse($res->check_in)->isPast()) {
                                        $isExpired = true;
                                    }
                                    if ($res->status == 'expired') {
                                        $isExpired = true;
                                    }
                                @endphp
                                                        <tr class="hover:bg-stone-50/80 transition">
                                <!-- Kode Booking Sinkron dengan Profil & Nota -->
                                <td class="py-4 px-4 align-middle">
                                    <span class="font-mono font-bold text-[#0F3843] px-2.5 py-1 rounded-xl text-xs whitespace-nowrap inline-block" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.3);">
                                        {{ $kodeBooking }}
                                    </span>
                                </td>

                                <!-- Informasi Tamu -->
                                <td class="py-4 px-4 align-middle">
                                    <div class="font-extrabold text-stone-900 text-xs sm:text-sm">{{ $res->user->name ?? 'Tamu Tidak Dikenal' }}</div>
                                    <div class="text-[11px] text-stone-400 font-medium">✉️ {{ $res->user->email ?? '-' }}</div>
                                    <div class="text-[11px] text-stone-400 font-medium">📞 {{ $res->user->phone_number ?? '-' }}</div>
                                </td>

                                <!-- Foto KTP -->
                                <td class="py-4 px-3 align-middle text-center">
                                    @if($res->ktp_image)
                                        <a href="{{ asset('storage/' . $res->ktp_image) }}" target="_blank" title="Klik untuk memperbesar KTP">
                                            <img src="{{ asset('storage/' . $res->ktp_image) }}" alt="KTP Tamu" class="w-14 h-10 sm:w-16 sm:h-11 object-cover rounded-xl border border-stone-200 shadow-2xs hover:scale-105 transition mx-auto">
                                        </a>
                                    @else
                                        <span class="text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-1 rounded-md border border-rose-200">Tidak Ada</span>
                                    @endif
                                </td>

                                <!-- Villa Dipesan -->
                                <td class="py-4 px-4 align-middle font-bold text-[#0F3843] text-xs sm:text-sm">
                                    {{ $res->villa->name ?? 'Unit Villa' }}
                                </td>

                                <!-- Check-In / Out -->
                                <td class="py-4 px-4 align-middle text-xs font-medium text-stone-800 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-emerald-800 font-bold">
                                        <span class="text-[10px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded">In</span> 
                                        {{ \Carbon\Carbon::parse($res->check_in)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-1.5 text-rose-700 font-bold mt-1">
                                        <span class="text-[10px] bg-rose-100 text-rose-800 px-1.5 py-0.5 rounded">Out</span> 
                                        {{ \Carbon\Carbon::parse($res->check_out)->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                <!-- Status Pembayaran -->
                                <td class="py-4 px-4 align-middle text-center">
                                    @if($res->status == 'cancelled')
                                        <span class="bg-rose-50 text-rose-700 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-rose-200">REFUND DANA</span>
                                    @elseif($isExpired)
                                        <span class="bg-stone-200 text-stone-600 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-stone-300">KADALUARSA</span>
                                    @else
                                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-emerald-300">LUNAS (PAID)</span>
                                    @endif
                                </td>

                                <!-- Status Tamu & Tombol Cek Refund -->
                                <td class="py-4 px-4 align-middle text-center">
                                    @if($isExpired)
                                        <span class="bg-stone-200 text-stone-700 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-stone-300">EXPIRED / KADALUARSA</span>
                                    @elseif($res->status == 'confirmed')
                                        <span class="bg-blue-100 text-blue-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-blue-200">TERKONFIRMASI</span>
                                    @elseif($res->status == 'checked_in')
                                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-emerald-300">SEDANG MENGINAP</span>
                                    @elseif($res->status == 'completed')
                                        <span class="bg-stone-100 text-stone-700 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-stone-200">SELESAI</span>
                                    @elseif($res->status == 'cancelled')
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="bg-rose-100 text-rose-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-rose-300">DIBATALKAN</span>
                                            
                                            @if(!empty($res->pembatalan))
                                                <button type="button" 
                                                        @click="activeModal = 'refundModal-{{ $res->id }}'" 
                                                        class="text-[10px] text-amber-700 hover:text-amber-900 font-bold underline cursor-pointer">
                                                    Cek Data Refund
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span class="bg-amber-100 text-amber-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-amber-200">MENUNGGU</span>
                                    @endif
                                </td>

                                <!-- Aksi Hapus -->
                                <td class="py-4 px-4 align-middle text-center">
                                    <form action="{{ route('admin.villa.reservations.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data riwayat reservasi ini?');" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-2xs transition flex items-center gap-1 mx-auto cursor-pointer" title="Hapus Reservasi">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-12 text-stone-400 font-medium text-xs sm:text-sm italic">
                                    Belum ada data riwayat reservasi yang tercatat.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL DETAIL REFUND UNTUK SETIAP RESERVASI YANG DIBATALKAN -->
    @foreach($successfulReservations as $res)
        @if($res->status == 'cancelled' && !empty($res->pembatalan))
            @php
                $infoBatal = is_array($res->pembatalan) ? $res->pembatalan : json_decode($res->pembatalan, true);
                $totalHargaRefund = $res->total_harga ?? $res->total_price ?? 0;
            @endphp
            <div x-show="activeModal === 'refundModal-{{ $res->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
                <div @click.outside="activeModal = null" class="bg-white w-full max-w-md rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                        <div>
                            <h3 class="font-extrabold text-sm text-stone-900">Rincian Pengembalian Dana (Refund)</h3>
                            <span class="text-[10px] font-mono text-stone-400">ID: #{{ $res->id }}</span>
                        </div>
                        <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
                    </div>

                    <!-- Nominal Refund Penuh 100% -->
                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-0.5">
                        <span class="text-[10px] uppercase font-bold text-emerald-700 tracking-wider">Total Refund 100% Wajib Ditransfer:</span>
                        <p class="text-xl font-black font-ticket text-emerald-800">Rp {{ number_format($totalHargaRefund, 0, ',', '.') }}</p>
                    </div>

                    <!-- Box Detail Rekening Tamu -->
                    <div class="space-y-2.5 text-xs bg-[#FFF2E5]/50 p-4 rounded-2xl border border-amber-200/60">
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Bank / E-Wallet:</span>
                            <span class="font-bold text-stone-800">{{ $infoBatal['bank'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Nomor Rekening:</span>
                            <span class="font-mono font-bold text-blue-700 text-sm select-all">{{ $infoBatal['no_rekening'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Atas Nama:</span>
                            <span class="font-bold text-stone-800">{{ $infoBatal['atas_nama'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Waktu Pengajuan:</span>
                            <span class="font-medium text-stone-700">{{ $infoBatal['tanggal_batal'] ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-stone-500 font-medium block mb-1">Alasan Pembatalan:</span>
                            <p class="italic text-stone-700 bg-white p-2.5 rounded-xl border border-stone-200 leading-relaxed">{{ $infoBatal['alasan'] ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="p-2 bg-stone-50 rounded-xl text-[10px] text-stone-500 leading-relaxed text-center">
                        ⏳ Batas waktu pemrosesan transfer pengembalian dana adalah <strong>14 hari kerja</strong> sejak diajukan.
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="button" @click="activeModal = null" class="w-full py-2.5 rounded-xl text-xs font-bold text-white cursor-pointer shadow-sm hover:opacity-90 transition" style="background-color: #0F3843;">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

</body>
</html>