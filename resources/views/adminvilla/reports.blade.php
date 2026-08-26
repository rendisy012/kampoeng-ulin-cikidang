<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan - Admin Villa</title>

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

        @media print {
            body { background: white !important; }
            aside, header, button, .no-print { display: none !important; }
            main { padding: 0 !important; width: 100% !important; }
            .card-clean { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" x-data="{ sidebarOpen: false }">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white no-print">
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
            
            {{-- 🌟 HEADER SECTION --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Laporan Pendapatan Resort</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Rekapitulasi keuangan dari transaksi reservasi sukses (terkonfirmasi, menginap, & selesai).
                    </p>
                </div>

                <button onclick="window.print()" class="no-print w-full sm:w-auto bg-white hover:bg-stone-100 text-[#85583b] px-5 py-3 rounded-2xl font-black text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak Laporan (PDF / Print)</span>
                </button>
            </div>

            @php
                use Illuminate\Support\Facades\DB;
                use Carbon\Carbon;

                // Query mengambil data dari tabel 'villa_reservations' yang sukses (confirmed, checked_in, completed)
                $reservationsQuery = DB::table('villa_reservations')
                    ->join('users', 'villa_reservations.user_id', '=', 'users.id')
                    ->join('villas', 'villa_reservations.villa_id', '=', 'villas.id')
                    ->select('villa_reservations.*', 'users.name as guest_name', 'villas.name as villa_name')
                    ->whereIn('villa_reservations.status', ['confirmed', 'checked_in', 'completed'])
                    ->orderBy('villa_reservations.created_at', 'desc')
                    ->get();

                // Hitung Pendapatan Berdasarkan Kolom 'total_price' (atau sesuaikan jika kolom harga Anda berbeda, misal 'total_amount')
                $totalRevenue = $reservationsQuery->sum('total_price');
                $totalReservationsCount = $reservationsQuery->count();

                // Pendapatan Minggu Ini
                $startOfWeek = Carbon::now()->startOfWeek();
                $endOfWeek = Carbon::now()->endOfWeek();
                $weeklyRevenue = $reservationsQuery->filter(function($item) use ($startOfWeek, $endOfWeek) {
                    $created = Carbon::parse($item->created_at);
                    return $created->between($startOfWeek, $endOfWeek);
                })->sum('total_price');

                // Pendapatan Bulan Ini
                $startOfMonth = Carbon::now()->startOfMonth();
                $endOfMonth = Carbon::now()->endOfMonth();
                $monthlyRevenue = $reservationsQuery->filter(function($item) use ($startOfMonth, $endOfMonth) {
                    $created = Carbon::parse($item->created_at);
                    return $created->between($startOfMonth, $endOfMonth);
                })->sum('total_price');
            @endphp

            {{-- Kartu Ringkasan Statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="card-clean p-5 bg-[#85583b] text-white rounded-2xl flex flex-col justify-between shadow-xs border-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#f3e9e1]">Total Pendapatan</p>
                    <p class="text-xl sm:text-2xl font-black mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="card-clean p-5 bg-white rounded-2xl flex flex-col justify-between shadow-xs">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c7a6b]">Pendapatan Bulan Ini</p>
                    <p class="text-xl sm:text-2xl font-black text-[#4a3b32] mt-2">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="card-clean p-5 bg-white rounded-2xl flex flex-col justify-between shadow-xs">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c7a6b]">Pendapatan Minggu Ini</p>
                    <p class="text-xl sm:text-2xl font-black text-[#4a3b32] mt-2">Rp {{ number_format($weeklyRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="card-clean p-5 bg-white rounded-2xl flex flex-col justify-between shadow-xs">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8c7a6b]">Total Reservasi Sukses</p>
                    <p class="text-xl sm:text-2xl font-black text-[#4a3b32] mt-2">{{ $totalReservationsCount }} Transaksi</p>
                </div>
            </div>

            {{-- Tabel Riwayat Laporan Transaksi --}}
            <div class="card-clean rounded-3xl shadow-xs p-4 sm:p-6 flex-1 flex flex-col overflow-hidden bg-white border border-[#efeae2]">
                <div class="mb-4 flex justify-between items-center">
                    <h3 class="text-sm sm:text-base font-bold text-[#4a3b32]">Riwayat Transaksi Masuk</h3>
                    <span class="text-[11px] text-[#8c7a6b] font-medium">Berdasarkan data dari database</span>
                </div>

                <div class="overflow-x-auto custom-scrollbar flex-1 pr-1">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[900px]">
                        <thead class="sticky top-0 bg-[#f7f4f0]/90 backdrop-blur-md z-10 shadow-xs">
                            <tr class="border-b border-[#efeae2] text-[#8c7a6b] text-xs font-black uppercase tracking-wider">
                                <th class="py-3.5 px-4">Tanggal Transaksi</th>
                                <th class="py-3.5 px-4">Kode Booking</th>
                                <th class="py-3.5 px-4">Nama Tamu</th>
                                <th class="py-3.5 px-4">Unit Villa</th>
                                <th class="py-3.5 px-4 text-right">Jumlah (Total Harga)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f7f4f0] font-medium text-[#4a3b32]">
                            @forelse($reservationsQuery as $item)
                            <tr class="hover:bg-[#f7f4f0]/50 transition">
                                <td class="py-4 px-4 align-middle text-[#8c7a6b]">
                                    {{ Carbon::parse($item->created_at)->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-4 align-middle">
                                    <span class="font-mono font-extrabold text-[#85583b] bg-[#efeae2] px-2.5 py-1 rounded-xl text-xs border border-[#e2d8cc]">
                                        KUC-RES-{{ $item->id }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-middle font-bold text-[#4a3b32]">
                                    {{ $item->guest_name }}
                                </td>
                                <td class="py-4 px-4 align-middle font-semibold text-[#85583b]">
                                    {{ $item->villa_name }}
                                </td>
                                <td class="py-4 px-4 align-middle text-right font-black text-emerald-800">
                                    Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-12 text-[#8c7a6b] font-medium text-xs sm:text-sm italic">
                                    Belum ada catatan transaksi pendapatan yang terekam.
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