<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background-color: #f7f4f0;
            transition: background-color 0.5s ease;
        }
        .font-serif-title { font-family: 'Instrument Serif', serif; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Card / Elemen Komponen Bersih */
        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(120, 80, 50, 0.05), 0 1px 2px -1px rgba(120, 80, 50, 0.05);
            border-radius: 20px;
            border: 1px solid #efeae2;
            transition: all 0.3s ease;
        }

        /* 🌟 Desain Header Card Tema Coklat Hangat & Motif Dots */
        .header-card-custom {
            background: linear-gradient(135deg, #85583b 100%, #5c3a21 0%) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(133, 88, 59, 0.25);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            min-height: 120px;
        }
        
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
            background-size: 20px 20px;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(133, 88, 59, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(133, 88, 59, 0.4); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" x-data="{ sidebarOpen: false }">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#4a3b32]">Admin <span class="text-[#85583b]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-[#85583b] text-white hover:bg-[#6c462c] transition shadow-xs cursor-pointer flex items-center gap-1.5 text-xs font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup Menu' : 'Menu'"></span>
            </button>
        </header>

        {{-- 📑 SIDEBAR UTAMA ADMIN (ICON-ONLY DENGAN HOVER EXPAND) --}}
        @include('adminvilla.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            {{-- 🌟 HEADER SECTION KELOLA RESERVASI --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Kelola Riwayat Reservasi Pelanggan</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Daftar seluruh data pemesanan unit villa yang telah sukses dibayar
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-bold bg-white/20 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/30 text-white shadow-sm shrink-0 relative z-10">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0">
                    ✨ {{ session('success') }}
                </div>
            @endif

            <!-- TABEL RESERVASI -->
            <div class="card-clean rounded-3xl shadow-xs p-4 sm:p-6 flex-1 flex flex-col overflow-hidden bg-white border border-[#efeae2]">
                <div class="overflow-x-auto custom-scrollbar flex-1 pr-1">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[1150px]">
                        <thead class="sticky top-0 bg-[#f7f4f0]/90 backdrop-blur-md z-10 shadow-xs">
                            <tr class="border-b border-[#efeae2] text-[#8c7a6b] text-xs font-black uppercase tracking-wider">
                                <th class="py-3.5 px-4">Kode Booking</th>
                                <th class="py-3.5 px-4">Tamu Pelanggan</th>
                                <th class="py-3.5 px-3 text-center">KTP</th>
                                <th class="py-3.5 px-4">Unit Villa</th>
                                <th class="py-3.5 px-4">Paket Tambahan (Add-on)</th>
                                <th class="py-3.5 px-4">Jadwal Menginap</th>
                                <th class="py-3.5 px-4 text-center">Status Pembayaran</th>
                                <th class="py-3.5 px-4 text-center">Status Tamu</th>
                                <th class="py-3.5 px-4 text-center">Aksi Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f7f4f0] font-medium text-[#4a3b32]">
                            @php
                                $successfulReservations = collect($reservations ?? [])->filter(function($res) {
                                    return in_array($res->status, ['confirmed', 'checked_in', 'completed']);
                                });
                            @endphp

                            @forelse($successfulReservations as $res)
                            <tr class="hover:bg-[#f7f4f0]/50 transition">
                                <!-- Kode Booking -->
                                <td class="py-4 px-4 align-middle">
                                    <span class="font-mono font-extrabold text-[#85583b] bg-[#efeae2] px-2.5 py-1 rounded-xl text-xs border border-[#e2d8cc] whitespace-nowrap">
                                        KUC-RES-{{ $res->id }}
                                    </span>
                                </td>

                                <!-- Informasi Tamu -->
                                <td class="py-4 px-4 align-middle">
                                    <div class="font-extrabold text-[#4a3b32] text-xs sm:text-sm">{{ $res->user->name ?? 'Tamu Tidak Dikenal' }}</div>
                                    <div class="text-[11px] text-[#8c7a6b] font-medium">✉️ {{ $res->user->email ?? 'Tidak ada email' }}</div>
                                </td>

                                <!-- Foto KTP -->
                                <td class="py-4 px-3 align-middle text-center">
                                    @if($res->ktp_image)
                                        <a href="{{ asset('storage/' . $res->ktp_image) }}" target="_blank" title="Klik untuk memperbesar KTP">
                                            <img src="{{ asset('storage/' . $res->ktp_image) }}" alt="KTP Tamu" class="w-14 h-10 sm:w-16 sm:h-11 object-cover rounded-xl border border-white shadow-xs hover:scale-105 transition mx-auto">
                                        </a>
                                    @else
                                        <span class="text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-1 rounded-md border border-rose-200">Tidak Ada</span>
                                    @endif
                                </td>

                                <!-- Villa Dipesan -->
                                <td class="py-4 px-4 align-middle font-extrabold text-[#85583b] text-xs sm:text-sm">
                                    {{ $res->villa->name ?? 'Unit Villa' }}
                                </td>

                                <!-- Paket Tambahan Add-on -->
                                <td class="py-4 px-4 align-middle text-xs">
                                    @if(!empty($res->addons) && is_array($res->addons))
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($res->addons as $addon)
                                                <span class="bg-[#efeae2] text-[#4a3b32] border border-[#e2d8cc] px-2 py-0.5 rounded-md font-bold text-[10px]">
                                                    ✓ {{ ucwords(str_replace('_', ' ', $addon)) }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-[#8c7a6b] italic text-[11px]">Tanpa Tambahan</span>
                                    @endif
                                </td>

                                <!-- Check-In / Out -->
                                <td class="py-4 px-4 align-middle text-xs font-medium text-[#4a3b32] whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-emerald-800 font-bold">
                                        <span class="text-[10px] bg-emerald-100 px-1.5 py-0.5 rounded">In</span> 
                                        {{ \Carbon\Carbon::parse($res->check_in)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-1.5 text-rose-700 font-bold mt-1">
                                        <span class="text-[10px] bg-rose-100 px-1.5 py-0.5 rounded">Out</span> 
                                        {{ \Carbon\Carbon::parse($res->check_out)->translatedFormat('d M Y') }}
                                    </div>
                                </td>

                                <!-- Status Pembayaran (Lunas) -->
                                <td class="py-4 px-4 align-middle text-center">
                                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-emerald-300/50">LUNAS</span>
                                </td>

                                <!-- 🌟 Kolom Status Tamu -->
                                <td class="py-4 px-4 align-middle text-center">
                                    @if($res->status == 'confirmed')
                                        <span class="bg-blue-100 text-blue-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-blue-300/50">TERKONFIRMASI</span>
                                    @elseif($res->status == 'checked_in')
                                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-emerald-300/50">SEDANG MENGINAP</span>
                                    @elseif($res->status == 'completed')
                                        <span class="bg-[#efeae2] text-[#4a3b32] text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-[#e2d8cc]">SELESAI (CHECK-OUT)</span>
                                    @else
                                        <span class="bg-amber-100 text-amber-800 text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border border-amber-300/50">MENUNGGU</span>
                                    @endif
                                </td>

                                <!-- Aksi Hapus -->
                                <td class="py-4 px-4 align-middle text-center">
                                    <form action="{{ route('adminvilla.reservations.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data riwayat reservasi ini?');" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1 mx-auto cursor-pointer" title="Hapus Reservasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-10 text-[#8c7a6b] font-medium text-xs sm:text-sm italic">
                                    Belum ada data reservasi dengan pembayaran yang sukses.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>