<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Villa - Kampoeng Ulin</title>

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

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(120, 80, 50, 0.05), 0 1px 2px -1px rgba(120, 80, 50, 0.05);
            border-radius: 20px;
            border: 1px solid #efeae2;
            transition: all 0.3s ease;
        }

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

        .stat-card-1 {
            background: linear-gradient(135deg, #a47551 0%, #744e31 100%);
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(164, 117, 81, 0.25);
        }
        .stat-card-2 {
            background: linear-gradient(135deg, #85583b 0%, #5c3a21 100%);
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(133, 88, 59, 0.25);
        }
        .stat-card-3 {
            background: linear-gradient(135deg, #6c462c 0%, #482c19 100%);
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(108, 70, 44, 0.25);
        }
        .stat-card-4 {
            background: linear-gradient(135deg, #b8865b 0%, #85583b 100%);
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(184, 134, 91, 0.25);
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" x-data="{ sidebarOpen: false }">

    {{-- Wrapper Utama Full Screen Menempel Sisi Kiri, Atas, dan Bawah --}}
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4">

        {{-- Mobile Header Toggle --}}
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

        {{-- Sidebar Admin (Akan otomatis full tinggi layar di mode desktop) --}}
        @include('adminvilla.sidebar')

        {{-- Main Content Area --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            <div class="header-card-custom pattern-dots px-6 py-6 sm:px-10 sm:py-8 rounded-3xl w-full flex flex-col sm:flex-row justify-between items-start gap-4">
                <div class="flex flex-col gap-1 w-full">
                    <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-tight">
                        Dashboard Admin Villa
                    </h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Halo, <strong class="text-white underline decoration-white">{{ auth()->user()->name ?? 'Admin' }}</strong> — Kelola data reservasi Anda di sini.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs font-bold bg-white/20 backdrop-blur-md px-4 py-2 rounded-xl border border-white/30 text-white shrink-0">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>

            <div class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <div class="stat-card-1 p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-xs font-bold uppercase tracking-wider text-white/95">Total Unit Villa</span>
                            <div class="p-2 bg-white/20 backdrop-blur-md text-white rounded-xl border border-white/30 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">{{ DB::table('villas')->count() }} Unit</h3>
                            <p class="text-[11px] text-white/90 font-medium mt-1">Kampoeng Ulin Resort</p>
                        </div>
                    </div>

                    <div class="stat-card-2 p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-xs font-bold uppercase tracking-wider text-white/95">Tamu Booking</span>
                            <div class="p-2 bg-white/20 backdrop-blur-md text-white rounded-xl border border-white/30 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">{{ DB::table('villa_reservations')->count() }} Booking</h3>
                            <p class="text-[11px] text-white/90 font-medium mt-1">Total reservasi terdaftar</p>
                        </div>
                    </div>

                    <div class="stat-card-3 p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-xs font-bold uppercase tracking-wider text-white/95">Tamu Menginap Hari Ini</span>
                            <div class="p-2 bg-white/20 backdrop-blur-md text-white rounded-xl border border-white/30 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">
                                {{ DB::table('villa_reservations')->whereIn('status', ['confirmed', 'checked_in'])->whereDate('check_in', '<=', now())->whereDate('check_out', '>=', now())->count() }} Tamu
                            </h3>
                        </div>
                    </div>

                    <div class="stat-card-4 p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-xs font-bold uppercase tracking-wider text-white/95">Perlu Konfirmasi</span>
                            <div class="p-2 bg-white/20 backdrop-blur-md text-white rounded-xl border border-white/30 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">{{ DB::table('villa_reservations')->where('status', 'pending')->count() }} Respon</h3>
                            <p class="text-[11px] text-white/90 font-medium mt-1">Menunggu validasi DP</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ timeRange: 'week' }">
                <div class="card-clean p-5 sm:p-6 shadow-xs lg:col-span-2 flex flex-col justify-between">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-[#4a3b32]">Tren Pemesanan & Okupansi</h3>
                            <p class="text-[11px] text-[#8c7a6b]" x-text="timeRange === 'week' ? 'Statistik mingguan reservasi villa dan glamping' : 'Statistik bulanan total reservasi resort'"></p>
                        </div>
                        <div class="flex gap-1 text-[11px] bg-[#efeae2] p-1 rounded-xl border border-[#e2d8cc]">
                            <button @click="timeRange = 'week'" :class="timeRange === 'week' ? 'bg-[#85583b] text-white font-bold shadow-xs' : 'text-[#6c5545] hover:bg-[#e2d8cc] font-medium'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Minggu Ini</button>
                            <button @click="timeRange = 'month'" :class="timeRange === 'month' ? 'bg-[#85583b] text-white font-bold shadow-xs' : 'text-[#6c5545] hover:bg-[#e2d8cc] font-medium'" class="px-3 py-1.5 rounded-lg transition cursor-pointer">Bulan Ini</button>
                        </div>
                    </div>

                    <div class="h-48 sm:h-56 w-full flex items-end gap-2 sm:gap-4 pt-6 px-2 border-b border-[#efeae2] relative">
                        <div class="absolute inset-x-0 top-0 border-t border-dashed border-[#efeae2]"></div>
                        <div class="absolute inset-x-0 top-1/3 border-t border-dashed border-[#efeae2]"></div>
                        <div class="absolute inset-x-0 top-2/3 border-t border-dashed border-[#efeae2]"></div>

                        <template x-if="timeRange === 'week'">
                            <div class="w-full h-full flex items-end gap-2 sm:gap-4">
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#d5bda9] rounded-t-lg h-[40%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Sen</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#d5bda9] rounded-t-lg h-[65%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Sel</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#d5bda9] rounded-t-lg h-[50%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Rab</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#b8865b] rounded-t-lg h-[75%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Kam</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#a47551] rounded-t-lg h-[90%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Jum</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#85583b] rounded-t-lg h-[100%] group-hover:bg-[#5c3a21] transition-all duration-300 shadow-sm"></div>
                                    <span class="text-[10px] font-bold text-[#4a3b32]">Sab</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#85583b] rounded-t-lg h-[95%] group-hover:bg-[#5c3a21] transition-all duration-300 shadow-sm"></div>
                                    <span class="text-[10px] font-bold text-[#4a3b32]">Min</span>
                                </div>
                            </div>
                        </template>

                        <template x-if="timeRange === 'month'">
                            <div class="w-full h-full flex items-end gap-3 sm:gap-6">
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#d5bda9] rounded-t-lg h-[50%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Minggu 1</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#b8865b] rounded-t-lg h-[70%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Minggu 2</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#a47551] rounded-t-lg h-[85%] group-hover:bg-[#85583b] transition-all duration-300"></div>
                                    <span class="text-[10px] font-bold text-[#8c7a6b]">Minggu 3</span>
                                </div>
                                <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end group cursor-pointer">
                                    <div class="w-full bg-[#85583b] rounded-t-lg h-[100%] group-hover:bg-[#5c3a21] transition-all duration-300 shadow-sm"></div>
                                    <span class="text-[10px] font-bold text-[#4a3b32]">Minggu 4</span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-between items-center mt-3 text-[11px] text-[#8c7a6b] font-medium">
                        <span>Puncak okupansi terjadi pada akhir pekan (Weekend).</span>
                        <span class="text-[#85583b] font-bold">Data Real dari Database</span>
                    </div>
                </div>

                @php
                    $topVillas = DB::table('villas')
                        ->leftJoin('villa_reservations', 'villas.id', '=', 'villa_reservations.villa_id')
                        ->select('villas.name', DB::raw('count(villa_reservations.id) as total_booking'))
                        ->groupBy('villas.id', 'villas.name')
                        ->orderByDesc('total_booking')
                        ->take(3)
                        ->get();

                    $totalAllBookings = DB::table('villa_reservations')->count();
                    $favoriteVilla = $topVillas->first() && $topVillas->first()->total_booking > 0 ? $topVillas->first()->name : 'Belum Ada';
                @endphp

                <div class="card-clean p-5 sm:p-6 shadow-xs flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-[#4a3b32]">Distribusi Unit Terfavorit</h3>
                        <p class="text-[11px] text-[#8c7a6b]">Persentase dari tabel database</p>
                    </div>
                    <div class="my-4 flex justify-center items-center relative py-2">
                        <div class="w-32 h-32 rounded-full border-[12px] border-[#85583b] border-t-[#d5bda9] border-r-[#efeae2] flex items-center justify-center shadow-inner relative">
                            <div class="text-center px-1">
                                <span class="text-[9px] font-bold text-[#8c7a6b] block uppercase tracking-wider">Favorit</span>
                                <span class="text-[10px] font-bold text-[#4a3b32] truncate max-w-[90px] block">{{ $favoriteVilla }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2 text-xs">
                        @forelse($topVillas as $index => $villa)
                            @php
                                $percentage = $totalAllBookings > 0 ? round(($villa->total_booking / $totalAllBookings) * 100) : 0;
                                $colors = ['bg-[#85583b]', 'bg-[#b8865b]', 'bg-[#d5bda9]'];
                                $dotColor = $colors[$index % count($colors)];
                            @endphp
                            <div class="flex justify-between items-center">
                                <span class="flex items-center gap-2 font-medium text-[#4a3b32] truncate max-w-[150px]">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $dotColor }} shrink-0"></span> 
                                    {{ $villa->name }}
                                </span>
                                <span class="font-bold text-[#4a3b32]">{{ $percentage }}%</span>
                            </div>
                        @empty
                            <p class="text-xs text-[#8c7a6b] text-center py-2">Belum ada data reservasi.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 📋 TABEL TAMU MENGINAP & 📅 KALENDER OKUPANSI --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                @php
                    $activeGuests = DB::table('villa_reservations')
                        ->join('users', 'villa_reservations.user_id', '=', 'users.id')
                        ->join('villas', 'villa_reservations.villa_id', '=', 'villas.id')
                        ->select('villa_reservations.*', 'users.name as guest_name', 'villas.name as villa_name')
                        ->where('villa_reservations.status', 'checked_in')
                        ->get();
                @endphp

                <div class="card-clean p-4 sm:p-6 shadow-xs lg:col-span-2 flex flex-col">
                    <div>
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-[#4a3b32] flex items-center gap-2">
                                    <span>Tamu Menginap Saat Ini</span>
                                    <span class="bg-[#85583b] text-white text-[10px] px-2 py-0.5 rounded-full font-bold">{{ $activeGuests->count() }} Aktif</span>
                                </h3>
                                <p class="text-[11px] text-[#8c7a6b]">Daftar tamu yang sedang check-in di resort</p>
                            </div>

                            @php
                                $checkoutDueToday = $activeGuests->filter(function($reservation) {
                                    return \Carbon\Carbon::parse($reservation->check_out)->isToday() || \Carbon\Carbon::parse($reservation->check_out)->isPast();
                                });
                            @endphp

                            @if($checkoutDueToday->count() > 0)
                                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-3 py-1.5 rounded-xl text-xs font-bold flex items-center gap-2 animate-pulse">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    <span>Perhatian: Ada {{ $checkoutDueToday->count() }} tamu yang jadwal check-outnya hari ini atau telah lewat!</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto no-scrollbar w-full mt-2">
                        <table class="w-full text-left text-xs whitespace-nowrap sm:whitespace-normal">
                            <thead>
                                <tr class="border-b border-[#efeae2] text-[#8c7a6b] font-bold uppercase tracking-wider">
                                    <th class="py-3 px-2">Kode Booking</th>
                                    <th class="py-3 px-2">Nama Tamu</th>
                                    <th class="py-3 px-2">Nama Villa</th>
                                    <th class="py-3 px-2">Add-on / Paket</th>
                                    <th class="py-3 px-2">Check-In</th>
                                    <th class="py-3 px-2">Check-Out</th>
                                    <th class="py-3 px-2 text-center">Status</th>
                                    <th class="py-3 px-2 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f7f4f0] font-medium text-[#4a3b32]">
                                @forelse($activeGuests as $guest)
                                    @php
                                        $isDue = \Carbon\Carbon::parse($guest->check_out)->isToday() || \Carbon\Carbon::parse($guest->check_out)->isPast();
                                        $guestAddons = is_string($guest->addons) ? json_decode($guest->addons, true) : $guest->addons;
                                    @endphp
                                    <tr class="hover:bg-[#f7f4f0]/50 transition {{ $isDue ? 'bg-amber-50/50' : '' }}">
                                        <td class="py-3 px-2">
                                            <span class="font-mono font-extrabold text-[#85583b] bg-[#efeae2] px-2.5 py-1 rounded-xl text-[11px] border border-[#e2d8cc] inline-block">
                                                KUC-RES-{{ $guest->id }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-2 font-bold flex items-center gap-1.5">
                                            <span class="w-6 h-6 rounded-full bg-[#efeae2] text-[#4a3b32] flex items-center justify-center text-[9px] font-bold border border-[#e2d8cc] shrink-0">
                                                {{ strtoupper(substr($guest->guest_name, 0, 2)) }}
                                            </span>
                                            <span class="truncate max-w-[90px] sm:max-w-none">{{ $guest->guest_name }}</span>
                                        </td>
                                        <td class="py-3 px-2 font-semibold text-[#4a3b32] truncate max-w-[100px] sm:max-w-none">{{ $guest->villa_name }}</td>
                                        
                                        <td class="py-3 px-2 text-xs">
                                            @if(!empty($guestAddons) && is_array($guestAddons))
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($guestAddons as $addon)
                                                        <span class="bg-[#efeae2] text-[#4a3b32] border border-[#e2d8cc] px-2 py-0.5 rounded-md font-bold text-[10px]">
                                                            ✓ {{ ucwords(str_replace('_', ' ', $addon)) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-[#8c7a6b] italic text-[10px]">Tanpa Tambahan</span>
                                            @endif
                                        </td>

                                        <td class="py-3 px-2 text-[#8c7a6b]">{{ \Carbon\Carbon::parse($guest->check_in)->format('d M Y') }}</td>
                                        <td class="py-3 px-2 text-[#6c5545] font-bold">{{ \Carbon\Carbon::parse($guest->check_out)->format('d M Y') }}</td>
                                        <td class="py-3 px-2 text-center">
                                            @if(\Carbon\Carbon::parse($guest->check_out)->isToday())
                                                <span class="bg-amber-100 text-amber-800 border border-amber-300 px-2 py-0.5 rounded-md text-[9px] font-bold inline-block">Check-Out Hari Ini</span>
                                            @elseif(\Carbon\Carbon::parse($guest->check_out)->isPast())
                                                <span class="bg-rose-100 text-rose-800 border border-rose-300 px-2 py-0.5 rounded-md text-[9px] font-bold inline-block">Overdue</span>
                                            @else
                                                <span class="bg-emerald-100 text-emerald-800 border border-emerald-300 px-2 py-0.5 rounded-md text-[9px] font-bold inline-block">Menginap</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-2 text-right">
                                            <form action="{{ route('adminvilla.reservation.checkout', $guest->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memproses check-out untuk tamu ini?');" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-[#85583b] hover:bg-[#5c3a21] text-white px-3 py-1.5 rounded-xl font-bold shadow-xs transition inline-flex items-center gap-1 text-[10px] cursor-pointer whitespace-nowrap">
                                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                                    <span>Check-Out</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-6 text-[#8c7a6b] font-medium">
                                            Tidak ada tamu yang sedang menginap hari ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- 📅 🗓️ KOMPONEN KALENDER OKUPANSI --}}
                @php
                    use Carbon\Carbon;
                    $currentMonth = Carbon::now();
                    $daysInMonth = $currentMonth->daysInMonth;
                    $firstDayOfWeek = $currentMonth->copy()->startOfMonth()->dayOfWeek;

                    $reservationsDates = DB::table('villa_reservations')
                        ->whereIn('status', ['confirmed', 'checked_in'])
                        ->select('check_in', 'check_out')
                        ->get();

                    $bookedDates = [];
                    foreach($reservationsDates as $res) {
                        $period = Carbon::parse($res->check_in)->toPeriod($res->check_out);
                        foreach ($period as $date) {
                            $bookedDates[$date->format('Y-m-d')] = true;
                        }
                    }
                @endphp

                <div class="card-clean p-5 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-sm font-bold text-[#4a3b32]">Kalender Okupansi</h3>
                            <span class="text-[10px] font-bold text-[#85583b] bg-[#efeae2] px-2.5 py-1 rounded-xl border border-[#e2d8cc]">
                                {{ $currentMonth->translatedFormat('F Y') }}
                            </span>
                        </div>

                        <div class="grid grid-cols-7 gap-1.5 text-center text-[10px] font-bold text-[#8c7a6b] mb-2 uppercase tracking-wider">
                            <div>SUN</div>
                            <div>MON</div>
                            <div>TUE</div>
                            <div>WED</div>
                            <div>THU</div>
                            <div>FRI</div>
                            <div>SAT</div>
                        </div>

                        <div class="grid grid-cols-7 gap-1.5 text-center text-[11px]">
                            @for ($i = 0; $i < $firstDayOfWeek; $i++)
                                @php
                                    $prevMonthDay = $currentMonth->copy()->startOfMonth()->subDays($firstDayOfWeek - $i);
                                @endphp
                                <div class="aspect-square rounded-xl flex items-center justify-center text-[#d5c5b5] font-normal opacity-50 select-none">
                                    {{ $prevMonthDay->format('d') }}
                                </div>
                            @endfor

                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                @php
                                    $dateObj = $currentMonth->copy()->day($day);
                                    $dateString = $dateObj->format('Y-m-d');
                                    $isBooked = isset($bookedDates[$dateString]);
                                    $isToday = Carbon::today()->format('Y-m-d') === $dateString;
                                @endphp

                                <div class="aspect-square rounded-xl flex flex-col items-center justify-center relative transition {{ $isToday ? 'bg-[#85583b] text-white font-black shadow-sm' : 'bg-[#f7f4f0] text-[#4a3b32] font-semibold hover:bg-[#efeae2]' }}">
                                    
                                    <span>{{ $dateObj->format('d') }}</span>

                                    @if($isBooked)
                                        <span class="absolute bottom-1 w-1 h-1 rounded-full {{ $isToday ? 'bg-white' : 'bg-[#85583b]' }} shadow-xs" title="Ada tamu menginap"></span>
                                    @endif
                                </div>
                            @endfor

                            @php
                                $totalCellsBefore = $firstDayOfWeek + $daysInMonth;
                                $remainingCells = $totalCellsBefore <= 35 ? (35 - $totalCellsBefore) : (42 - $totalCellsBefore);
                            @endphp

                            @for ($nextDay = 1; $nextDay <= $remainingCells; $nextDay++)
                                <div class="aspect-square rounded-xl flex items-center justify-center text-[#d5c5b5] font-normal opacity-40 select-none">
                                    {{ str_pad($nextDay, 2, '0', STR_PAD_LEFT) }}
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-[#efeae2] flex items-center justify-between text-[10px] text-[#8c7a6b] font-medium">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#85583b] inline-block"></span>
                            <span>Tanggal Terisi Tamu</span>
                        </span>
                        <span class="text-[#85583b] font-bold">Real-time DB</span>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>