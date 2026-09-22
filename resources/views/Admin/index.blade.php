<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Pusat - Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @font-face {
            font-family: 'Circular Std';
            src: url('https://fonts.cdnfonts.com/s/14841/CircularStd-Bold.woff') format('woff');
            font-weight: 700;
            font-style: normal;
        }
        @font-face {
            font-family: 'Circular Std';
            src: url('https://fonts.cdnfonts.com/s/14841/CircularStd-Medium.woff') format('woff');
            font-weight: 500;
            font-style: normal;
        }

        body { 
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f5;
            transition: background-color 0.5s ease;
        }
        .font-serif-title { font-family: 'Instrument Serif', serif; }
        .font-circular { font-family: 'Circular Std', 'Poppins', sans-serif; }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(15, 56, 67, 0.04), 0 1px 2px -1px rgba(15, 56, 67, 0.04);
            border-radius: 20px;
            border: 1px solid #dbe6ea;
            transition: all 0.3s ease;
        }

        .header-card-custom {
            background-color: #0F3843 !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(15, 56, 67, 0.25);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            min-height: 120px;
            overflow: hidden;
        }

        /* Motif Lingkaran Pojok */
        .pattern-corner-circles {
            background-color: #0F3843;
            background-image: 
                radial-gradient(circle at 100% 0%, transparent 40px, rgba(255, 255, 255, 0.06) 40px, rgba(255, 255, 255, 0.06) 55px, transparent 55px, transparent 80px, rgba(255, 255, 255, 0.04) 80px, rgba(255, 255, 255, 0.04) 95px, transparent 95px),
                radial-gradient(circle at 0% 100%, transparent 40px, rgba(255, 255, 255, 0.06) 40px, rgba(255, 255, 255, 0.06) 55px, transparent 55px, transparent 80px, rgba(255, 255, 255, 0.04) 80px, rgba(255, 255, 255, 0.04) 95px, transparent 95px);
        }

        .stat-card-uniform {
            background-color: #0F3843 !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(15, 56, 67, 0.25);
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f0f4f5] text-[#0F3843] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" 
      x-data="{ sidebarOpen: false, selectedRefund: null }">

    {{-- Wrapper Utama Full Screen --}}
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4">

        {{-- Sidebar Admin Terpusat --}}
        @include('admin.sidebar')

        {{-- Main Content Area --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            {{-- Navbar Atas --}}
            <nav class="px-2 py-1 flex justify-between items-center w-full">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#0F3843] text-white flex items-center justify-center font-bold text-sm tracking-wide shadow-xs shrink-0 border-2 border-[#FFA842]/30">
                        AD
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-xs sm:text-base font-bold text-[#FFA842] leading-tight">
                            Administrator
                        </h2>
                        <span class="text-[10px] sm:text-xs text-slate-500 font-medium tracking-wide">{{ auth()->user()->email ?? 'admin@kampoengulin.com' }}</span>
                    </div>
                </div>

                {{-- Bagian Kanan: Lonceng Notifikasi & Menu HP --}}
                <div class="flex items-center gap-2" 
                     x-data="{ 
                         notifDropdown: false, 
                         unreadServiceCount: {{ $unreadServiceCount ?? 0 }},
                         pollTimer: null,

                         init() {
                             // Polling otomatis setiap 3 detik untuk mengecek apakah ada pesan kendala baru dari tamu
                             this.pollTimer = setInterval(() => {
                                 this.checkUnreadServices();
                             }, 3000);
                         },

                         destroy() {
                             if (this.pollTimer) clearInterval(this.pollTimer);
                         },

                         checkUnreadServices() {
                             fetch('{{ route('admin.villa.service.fetch') }}', {
                                 headers: { 
                                     'Accept': 'application/json',
                                     'X-Requested-With': 'XMLHttpRequest'
                                 }
                             })
                             .then(res => res.json())
                             .then(data => {
                                 this.unreadServiceCount = data.unread;
                             })
                             .catch(err => console.error('Gagal mengecek notifikasi service:', err));
                         }
                     }"
                     x-init="init()">
                    
                    @php
                        // Data Pendukung Ringkas untuk Dashboard Utama
                        $unreadServiceCount = DB::table(Schema::hasTable('guest_services') ? 'guest_services' : 'complaints')->where('status', 'pending')->count();

                        $cancelledReservations = DB::table('villa_reservations')
                            ->join('users', 'villa_reservations.user_id', '=', 'users.id')
                            ->join('villas', 'villa_reservations.villa_id', '=', 'villas.id')
                            ->select('villa_reservations.*', 'users.name as guest_name', 'villas.name as villa_name')
                            ->whereIn('villa_reservations.status', ['cancelled', 'refunded'])
                            ->orderBy('villa_reservations.updated_at', 'desc')
                            ->get();

                        $totalRefundNominal = $cancelledReservations->sum('total_price');
                        $pendingRefundCount = $cancelledReservations->filter(function($item) {
                            $info = is_array($item->pembatalan) ? $item->pembatalan : json_decode($item->pembatalan, true);
                            return !isset($info['status_refund']) || $info['status_refund'] !== 'selesai';
                        })->count();
                    @endphp

                    <!-- Tombol / Ikon Lonceng Menuju Halaman Khusus Pelayanan -->
                    <a href="{{ route('admin.villa.service.index') }}" class="relative p-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-[#0F3843] transition shadow-xs flex items-center justify-center cursor-pointer" title="Buka Halaman Pusat Layanan & Kendala Tamu">
                        <svg class="w-5 h-5 text-[#0F3843]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span x-show="unreadServiceCount > 0" x-cloak class="absolute -top-1 -right-1 px-1.5 py-0.5 rounded-full bg-[#FFA842] text-stone-900 font-black text-[9px] ring-2 ring-white animate-pulse" x-text="unreadServiceCount"></span>
                    </a>

                    {{-- Tombol Menu Sidebar HP --}}
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2.5 rounded-xl bg-[#0F3843] text-white hover:bg-[#12414C] transition shadow-xs cursor-pointer flex items-center justify-center" title="Menu Sidebar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </nav>

            {{-- HEADER BANNER DASHBOARD --}}
            <div class="header-card-custom pattern-corner-circles px-6 py-6 sm:px-10 sm:py-8 rounded-3xl w-full flex flex-col sm:flex-row justify-between items-start gap-4">
                <div class="flex flex-col gap-1 w-full relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-tight">
                        Dashboard Administrator Pusat
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300">Pantau operasional villa, status reservasi tamu, dan rekapitulasi refund pembatalan.</p>
                </div>
                <div class="flex items-center gap-2 text-xs font-bold bg-white/10 backdrop-blur-md px-4 py-2 rounded-xl border border-white/20 text-white shrink-0 relative z-10">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>

            {{-- ALERT NOTIFIKASI JIKA ADA PEMBATALAN BARU YANG BELUM DITRANSFER --}}
            @if($pendingRefundCount > 0)
                <div class="card-clean bg-gradient-to-r from-rose-50 to-amber-50 border border-rose-200 p-4 sm:p-5 rounded-2xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-xs">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs sm:text-sm font-bold text-rose-900">Perhatian Pengembalian Dana (Refund 100%)</h4>
                            <p class="text-[11px] text-stone-600">Ada <strong>{{ $pendingRefundCount }} permohonan refund baru</strong> yang belum ditransfer dengan total beban <strong>Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</strong>.</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.villa.reports') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#0F3843] text-[#FFA842] hover:bg-[#18414D] transition shadow-xs shrink-0 flex items-center gap-1.5 cursor-pointer">
                        <span>Buka Laporan Keuangan</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            @endif

            {{-- 5 CARD STATISTIK UTAMA (TERMASUK STATUS PEMBATALAN) --}}
            <div class="w-full overflow-x-auto no-scrollbar pb-1">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 min-w-[780px] lg:min-w-0">
                    
                    {{-- Stat 1: Unit Villa --}}
                    <div class="stat-card-uniform pattern-corner-circles p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-cyan-100/85">Total Villa</span>
                            <div class="p-2 bg-[#F09A37]/20 backdrop-blur-md text-[#FFA842] rounded-xl border border-[#FFA842]/30 shadow-xs">
                                <svg class="w-4 h-4 text-[#FFA842]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">{{ DB::table('villas')->count() }} Unit</h3>
                            <p class="text-[10px] text-cyan-100/75 font-medium mt-1">Kampoeng Ulin Resort</p>
                        </div>
                    </div>

                    {{-- Stat 2: Tamu Booking --}}
                    <div class="stat-card-uniform pattern-corner-circles p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-cyan-100/85">Total Booking</span>
                            <div class="p-2 bg-[#F09A37]/20 backdrop-blur-md text-[#FFA842] rounded-xl border border-[#FFA842]/30 shadow-xs">
                                <svg class="w-4 h-4 text-[#FFA842]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">{{ DB::table('villa_reservations')->count() }} Data</h3>
                            <p class="text-[10px] text-cyan-100/75 font-medium mt-1">Seluruh riwayat tamu</p>
                        </div>
                    </div>

                    {{-- Stat 3: Tamu Menginap --}}
                    <div class="stat-card-uniform pattern-corner-circles p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-cyan-100/85">Menginap Hari Ini</span>
                            <div class="p-2 bg-[#F09A37]/20 backdrop-blur-md text-[#FFA842] rounded-xl border border-[#FFA842]/30 shadow-xs">
                                <svg class="w-4 h-4 text-[#FFA842]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">
                                {{ DB::table('villa_reservations')->where('status', 'checked_in')->count() }} Tamu
                            </h3>
                            <p class="text-[10px] text-cyan-100/75 font-medium mt-1">Sedang check-in di unit</p>
                        </div>
                    </div>

                    {{-- Stat 4: Perlu Konfirmasi --}}
                    <div class="stat-card-uniform pattern-corner-circles p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-cyan-100/85">Perlu Konfirmasi</span>
                            <div class="p-2 bg-[#F09A37]/20 backdrop-blur-md text-[#FFA842] rounded-xl border border-[#FFA842]/30 shadow-xs">
                                <svg class="w-4 h-4 text-[#FFA842]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-white">{{ DB::table('villa_reservations')->where('status', 'pending')->count() }} Respon</h3>
                            <p class="text-[10px] text-cyan-100/75 font-medium mt-1">Menunggu validasi bayar</p>
                        </div>
                    </div>

                    {{-- Stat 5: Pembatalan & Refund --}}
                    <div class="stat-card-uniform pattern-corner-circles p-5 rounded-2xl flex flex-col justify-between relative overflow-hidden group border border-rose-400/30">
                        <div class="flex justify-between items-start relative z-10">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-rose-200">Dibatalkan (Refund)</span>
                            <div class="p-2 bg-rose-500/30 backdrop-blur-md text-rose-200 rounded-xl border border-rose-300/40 shadow-xs">
                                <svg class="w-4 h-4 text-rose-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H4m0 0l3-3m-3 3l3 3m5 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1"/></svg>
                            </div>
                        </div>
                        <div class="mt-4 relative z-10">
                            <h3 class="text-2xl font-bold text-rose-300">{{ $cancelledReservations->count() }} Data</h3>
                            <p class="text-[10px] text-rose-200/80 font-medium mt-1">Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- TAMBAHAN INFORMASI RESTORAN --}}
            <div class="w-full overflow-x-auto no-scrollbar pb-1">
                <div class="flex lg:grid lg:grid-cols-3 gap-4 flex-nowrap w-full">
                    
                    <div class="card-clean p-5 flex items-center gap-4 bg-white w-[260px] lg:w-auto shrink-0 rounded-2xl">
                        <div class="p-3 bg-[#FFF2E5] text-[#F09A37] rounded-2xl shadow-xs border border-[#fde4d0]">
                            <svg class="w-6 h-6 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0F3843]/60">Total Menu Resto</span>
                            <h3 class="text-xl font-black text-[#0F3843] mt-0.5">{{ Schema::hasTable('resto_menus') ? DB::table('resto_menus')->count() : 0 }} Menu</h3>
                            <p class="text-[10px] text-[#0F3843]/40 font-medium">Hidangan & minuman aktif</p>
                        </div>
                    </div>

                    <div class="card-clean p-5 flex items-center gap-4 bg-[#FFF2E5] border-[#fde4d0] w-[260px] lg:w-auto shrink-0 rounded-2xl">
                        <div class="p-3 bg-[#FFA842]/20 text-[#F09A37] rounded-2xl shadow-xs border border-[#FFA842]/30">
                            <svg class="w-6 h-6 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-amber-900/70">Menu Paket</span>
                            <h3 class="text-xl font-black text-[#0F3843] mt-0.5">{{ Schema::hasTable('resto_packages') ? DB::table('resto_packages')->count() : (Schema::hasTable('resto_menus') ? DB::table('resto_menus')->where('is_promo', 1)->count() : 0) }} Paket</h3>
                            <p class="text-[10px] text-amber-900/60 font-medium">Paket spesial kuliner</p>
                        </div>
                    </div>

                    <div class="card-clean p-5 flex items-center gap-4 bg-white w-[260px] lg:w-auto shrink-0 rounded-2xl">
                        <div class="p-3 bg-[#FFF2E5] text-[#F09A37] rounded-2xl shadow-xs border border-[#fde4d0]">
                            <svg class="w-6 h-6 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        </div>
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#0F3843]/60">Menu Promo Aktif</span>
                            <h3 class="text-xl font-black text-[#0F3843] mt-0.5">{{ Schema::hasTable('resto_menus') ? DB::table('resto_menus')->where('is_promo', 1)->count() : 0 }} Menu</h3>
                            <p class="text-[10px] text-[#0F3843]/40 font-medium">Sedang diskon khusus</p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- 🌟 SEKSI KELOLA WEB BERANDA --}}
            <div class="w-full">
                <div class="mb-3 px-1">
                    <h3 class="text-sm sm:text-base font-circular font-bold text-[#0F3843]">Kelola Konten & Informasi Web</h3>
                    <p class="text-[11px] text-[#0F3843]/60">Ringkasan modul pengelolaan halaman utama website publik</p>
                </div>
                <div class="w-full overflow-x-auto no-scrollbar pb-1">
                    <div class="flex lg:grid lg:grid-cols-5 gap-4 flex-nowrap w-full">
                        
                        {{-- Modul Berita --}}
                        <div class="card-clean p-4 flex flex-col justify-between bg-white w-[200px] lg:w-auto shrink-0 rounded-2xl border border-[#dbe6ea]">
                            <div class="flex items-center justify-between mb-3">
                                <div class="p-2.5 bg-[#FFF2E5] text-[#F09A37] rounded-xl shadow-xs border border-[#fde4d0]">
                                    <svg class="w-5 h-5 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Aktif</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F3843]/60 block">Berita / Artikel</span>
                                <h4 class="text-base font-black text-[#0F3843] mt-0.5">{{ Schema::hasTable('beritas') ? DB::table('beritas')->count() : (Schema::hasTable('news') ? DB::table('news')->count() : 0) }} Postingan</h4>
                                <p class="text-[10px] text-[#0F3843]/50 mt-1 truncate">Informasi & pengumuman resort</p>
                            </div>
                        </div>

                        {{-- Modul Fasilitas --}}
                        <div class="card-clean p-4 flex flex-col justify-between bg-white w-[200px] lg:w-auto shrink-0 rounded-2xl border border-[#dbe6ea]">
                            <div class="flex items-center justify-between mb-3">
                                <div class="p-2.5 bg-[#FFF2E5] text-[#F09A37] rounded-xl shadow-xs border border-[#fde4d0]">
                                    <svg class="w-5 h-5 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Aktif</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F3843]/60 block">Fasilitas Resort</span>
                                <h4 class="text-base font-black text-[#0F3843] mt-0.5">{{ Schema::hasTable('fasilitas') ? DB::table('fasilitas')->count() : (Schema::hasTable('facilities') ? DB::table('facilities')->count() : 0) }} Item</h4>
                                <p class="text-[10px] text-[#0F3843]/50 mt-1 truncate">Fasilitas umum & pendukung</p>
                            </div>
                        </div>

                        {{-- Modul Paket Aktivitas --}}
                        <div class="card-clean p-4 flex flex-col justify-between bg-white w-[200px] lg:w-auto shrink-0 rounded-2xl border border-[#dbe6ea]">
                            <div class="flex items-center justify-between mb-3">
                                <div class="p-2.5 bg-[#FFF2E5] text-[#F09A37] rounded-xl shadow-xs border border-[#fde4d0]">
                                    <svg class="w-5 h-5 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Aktif</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F3843]/60 block">Paket Aktivitas</span>
                                <h4 class="text-base font-black text-[#0F3843] mt-0.5">{{ Schema::hasTable('paket_aktivitas') ? DB::table('paket_aktivitas')->count() : (Schema::hasTable('activities') ? DB::table('activities')->count() : 0) }} Paket</h4>
                                <p class="text-[10px] text-[#0F3843]/50 mt-1 truncate">Wahana & kegiatan wisata</p>
                            </div>
                        </div>

                        {{-- Modul Tentang Kami --}}
                        <div class="card-clean p-4 flex flex-col justify-between bg-white w-[200px] lg:w-auto shrink-0 rounded-2xl border border-[#dbe6ea]">
                            <div class="flex items-center justify-between mb-3">
                                <div class="p-2.5 bg-[#FFF2E5] text-[#F09A37] rounded-xl shadow-xs border border-[#fde4d0]">
                                    <svg class="w-5 h-5 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Publik</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F3843]/60 block">Tentang Kami</span>
                                <h4 class="text-base font-black text-[#0F3843] mt-0.5">Profil Web</h4>
                                <p class="text-[10px] text-[#0F3843]/50 mt-1 truncate">Informasi & sejarah resort</p>
                            </div>
                        </div>

                        {{-- Modul Tiket & Jam --}}
                        <div class="card-clean p-4 flex flex-col justify-between bg-white w-[200px] lg:w-auto shrink-0 rounded-2xl border border-[#dbe6ea]">
                            <div class="flex items-center justify-between mb-3">
                                <div class="p-2.5 bg-[#FFF2E5] text-[#F09A37] rounded-xl shadow-xs border border-[#fde4d0]">
                                    <svg class="w-5 h-5 text-[#F09A37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                </div>
                                <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-md">Jadwal</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#0F3843]/60 block">Tiket & Jam</span>
                                <h4 class="text-base font-black text-[#0F3843] mt-0.5">Operasional</h4>
                                <p class="text-[10px] text-[#0F3843]/50 mt-1 truncate">Tarif masuk & jam buka</p>
                            </div>
                        </div>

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
                                <h3 class="text-sm sm:text-base font-bold text-[#0F3843] flex items-center gap-2">
                                    <span>Tamu Menginap Saat Ini</span>
                                    <span class="bg-[#0F3843] text-white text-[10px] px-2 py-0.5 rounded-full font-bold">{{ $activeGuests->count() }} Aktif</span>
                                </h3>
                                <p class="text-[11px] text-[#0F3843]/60">Daftar tamu yang sedang check-in di resort</p>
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
                                <tr class="border-b border-cyan-100 text-[#0F3843]/60 font-bold uppercase tracking-wider">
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
                            <tbody class="divide-y divide-cyan-50 font-medium text-[#0F3843]">
                                @forelse($activeGuests as $guest)
                                    @php
                                        $rawCodeAdmin = $guest->booking_code ?? $guest->code ?? ('RES-' . str_pad($guest->id, 5, '0', STR_PAD_LEFT));
                                        $kodeBookingAdmin = str_starts_with(strtoupper($rawCodeAdmin), 'KUC-') ? $rawCodeAdmin : 'KUC-' . ltrim($rawCodeAdmin, 'KUC-');
                                    @endphp
                                    <td class="py-3 px-2">
                                        <span class="font-mono font-extrabold text-[#d97706] bg-cyan-50 px-2.5 py-1 rounded-xl text-[11px] border border-cyan-200 inline-block">
                                            {{ $kodeBookingAdmin }}
                                        </span>
                                    </td>
                                        <td class="py-3 px-2 font-bold flex items-center gap-1.5">
                                            <span class="w-6 h-6 rounded-full bg-cyan-50 text-[#0F3843] flex items-center justify-center text-[9px] font-bold border border-cyan-200 shrink-0">
                                                {{ strtoupper(substr($guest->guest_name, 0, 2)) }}
                                            </span>
                                            <span class="truncate max-w-[90px] sm:max-w-none">{{ $guest->guest_name }}</span>
                                        </td>
                                        <td class="py-3 px-2 font-semibold text-[#0F3843] truncate max-w-[100px] sm:max-w-none">{{ $guest->villa_name }}</td>
                                        
                                        <td class="py-3 px-2 text-xs">
                                            @if(!empty($guestAddons) && is_array($guestAddons))
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach($guestAddons as $addon)
                                                        <span class="bg-cyan-50 text-[#0F3843] border border-cyan-200 px-2 py-0.5 rounded-md font-bold text-[10px]">
                                                            ✓ {{ ucwords(str_replace('_', ' ', $addon)) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-[#0F3843]/40 italic text-[10px]">Tanpa Tambahan</span>
                                            @endif
                                        </td>

                                        <td class="py-3 px-2 text-[#0F3843]/60">{{ \Carbon\Carbon::parse($guest->check_in)->format('d M Y') }}</td>
                                        <td class="py-3 px-2 text-[#0F3843] font-bold">{{ \Carbon\Carbon::parse($guest->check_out)->format('d M Y') }}</td>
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
                                            <form action="{{ route('admin.villa.reservation.checkout', $guest->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memproses check-out untuk tamu ini?');" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-[#0F3843] hover:bg-[#12414C] text-white px-3 py-1.5 rounded-xl font-bold shadow-xs transition inline-flex items-center gap-1 text-[10px] cursor-pointer whitespace-nowrap">
                                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                                    <span>Check-Out</span>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-6 text-[#0F3843]/50 font-medium">
                                            Tidak ada tamu yang sedang menginap hari ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- 📅 KALENDER OKUPANSI --}}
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

                <div class="card-clean p-5 shadow-xs flex flex-col justify-between !bg-[#0F3843] pattern-corner-circles text-white border-white/15">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-sm font-bold text-white">Kalender Okupansi</h3>
                            <span class="text-[10px] font-bold text-[#f59e0b] bg-white/10 px-2.5 py-1 rounded-xl border border-white/25">
                                {{ $currentMonth->translatedFormat('F Y') }}
                            </span>
                        </div>

                        <div class="grid grid-cols-7 gap-1.5 text-center text-[10px] font-bold text-cyan-100/70 mb-2 uppercase tracking-wider">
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
                                <div class="aspect-square rounded-xl flex items-center justify-center text-white/30 font-normal opacity-40 select-none">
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

                                <div class="aspect-square rounded-xl flex flex-col items-center justify-center relative transition {{ $isToday ? 'bg-[#d97706] text-white font-black shadow-sm' : 'bg-white/5 text-white font-semibold hover:bg-white/10' }}">
                                    <span>{{ $dateObj->format('d') }}</span>
                                    @if($isBooked)
                                        <span class="absolute bottom-1 w-1 h-1 rounded-full {{ $isToday ? 'bg-white' : 'bg-[#d97706]' }} shadow-xs" title="Ada tamu menginap"></span>
                                    @endif
                                </div>
                            @endfor

                            @php
                                $totalCellsBefore = $firstDayOfWeek + $daysInMonth;
                                $remainingCells = $totalCellsBefore <= 35 ? (35 - $totalCellsBefore) : (42 - $totalCellsBefore);
                            @endphp

                            @for ($nextDay = 1; $nextDay <= $remainingCells; $nextDay++)
                                <div class="aspect-square rounded-xl flex items-center justify-center text-white/30 font-normal opacity-30 select-none">
                                    {{ str_pad($nextDay, 2, '0', STR_PAD_LEFT) }}
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-white/15 flex items-center justify-between text-[10px] text-cyan-100/70 font-medium">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#d97706] inline-block"></span>
                            <span>Tanggal Terisi Tamu</span>
                        </span>
                        <span class="text-[#f59e0b] font-bold">Real-time DB</span>
                    </div>
                </div>

            </div>

            {{-- 📑 TABEL KHUSUS: DAFTAR PEMBATALAN RESERVASI TERKINI --}}
            <div class="card-clean p-4 sm:p-6 shadow-xs flex flex-col bg-white border border-rose-100">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-rose-950 flex items-center gap-2">
                            <span>Daftar Pembatalan & Pengajuan Refund Tamu</span>
                            <span class="bg-rose-100 text-rose-800 text-[10px] px-2 py-0.5 rounded-full font-bold">{{ $cancelledReservations->count() }} Permohonan</span>
                        </h3>
                        <p class="text-[11px] text-stone-500">Daftar transaksi yang dibatalkan oleh tamu berserta rekening pengembalian dana 100%.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-stone-400 font-bold block">Total Beban Refund:</span>
                        <span class="text-sm font-black text-rose-600 font-ticket">Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="overflow-x-auto no-scrollbar w-full">
                    <table class="w-full text-left text-xs whitespace-nowrap sm:whitespace-normal">
                        <thead>
                            <tr class="border-b border-rose-100 bg-rose-50/50 text-rose-900 font-bold uppercase tracking-wider text-[10px]">
                                <th class="py-3 px-3">Kode Booking</th>
                                <th class="py-3 px-3">Nama Tamu</th>
                                <th class="py-3 px-3">Unit Villa</th>
                                <th class="py-3 px-3">Nominal Refund</th>
                                <th class="py-3 px-3">Rekening Tamu</th>
                                <th class="py-3 px-3 text-center">Status Refund</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-50 font-medium text-stone-700">
                            @forelse($cancelledReservations->take(5) as $cancelItem)
                                @php
                                    $rawCode = $cancelItem->booking_code ?? $cancelItem->code ?? ('RES-' . str_pad($cancelItem->id, 5, '0', STR_PAD_LEFT));
                                    $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                                    $infoBatal = !empty($cancelItem->pembatalan) ? (is_array($cancelItem->pembatalan) ? $cancelItem->pembatalan : json_decode($cancelItem->pembatalan, true)) : null;
                                    $isRefundDone = isset($infoBatal['status_refund']) && $infoBatal['status_refund'] === 'selesai';
                                @endphp
                                <tr class="hover:bg-rose-50/30 transition">
                                    <td class="py-3 px-3">
                                        <span class="font-mono font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded text-[10px] border border-rose-200 inline-block">
                                            {{ $kodeBooking }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-bold text-stone-900">
                                        {{ $cancelItem->guest_name }}
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-[#0F3843]">
                                        {{ $cancelItem->villa_name }}
                                    </td>
                                    <td class="py-3 px-3 font-bold text-rose-700 font-ticket">
                                        Rp {{ number_format($cancelItem->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-3">
                                        @if($infoBatal)
                                            <span class="font-mono font-bold text-blue-700 text-[11px]">{{ $infoBatal['bank'] ?? '-' }} - {{ $infoBatal['no_rekening'] ?? '-' }}</span>
                                            <span class="block text-[10px] text-stone-500">a.n {{ $infoBatal['atas_nama'] ?? '-' }}</span>
                                        @else
                                            <span class="text-stone-400 italic text-[11px]">Data tidak tersedia</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        @if($isRefundDone)
                                            <span class="bg-emerald-100 text-emerald-800 border border-emerald-300 text-[9px] font-black px-2 py-0.5 rounded-md uppercase inline-block">
                                                ✓ Selesai Ditransfer
                                            </span>
                                        @else
                                            <span class="bg-amber-100 text-amber-800 border border-amber-300 text-[9px] font-black px-2 py-0.5 rounded-md uppercase inline-block">
                                                Menunggu Transfer
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <button type="button" 
                                                @click="selectedRefund = {{ json_encode(['id' => $cancelItem->id, 'code' => $kodeBooking, 'name' => $cancelItem->guest_name, 'villa' => $cancelItem->villa_name, 'total' => number_format($cancelItem->total_price, 0, ',', '.'), 'info' => $infoBatal]) }}" 
                                                class="px-2.5 py-1 bg-amber-500 hover:bg-amber-600 text-white rounded-lg font-bold text-[10px] shadow-2xs transition cursor-pointer">
                                            Detail Refund
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-stone-400 italic text-xs">
                                        Tidak ada data pembatalan reservasi terkini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- MODAL POPUP DETAIL REFUND PEMBATALAN & FORM KONFIRMASI TRANSFER --}}
            <div x-show="selectedRefund !== null" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
                <div @click.outside="selectedRefund = null" class="bg-white w-full max-w-md rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                        <div>
                            <h3 class="font-extrabold text-sm text-stone-900">Data Rekening Pengembalian Dana</h3>
                            <p class="text-[10px] text-stone-400 font-mono" x-text="selectedRefund?.code"></p>
                        </div>
                        <button @click="selectedRefund = null" class="text-stone-400 hover:text-stone-700 font-bold cursor-pointer">✕</button>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-0.5">
                        <span class="text-[10px] uppercase font-bold text-emerald-700 tracking-wider">Total Refund 100% Wajib Ditransfer:</span>
                        <p class="text-xl font-black font-ticket text-emerald-800" x-text="'Rp ' + selectedRefund?.total"></p>
                    </div>

                    <div class="space-y-2.5 text-xs bg-[#FFF2E5]/50 p-4 rounded-2xl border border-amber-200/60">
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Tamu / Pemesan:</span>
                            <span class="font-bold text-stone-800" x-text="selectedRefund?.name"></span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Unit Villa:</span>
                            <span class="font-bold text-[#0F3843]" x-text="selectedRefund?.villa"></span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Bank / E-Wallet:</span>
                            <span class="font-bold text-stone-800" x-text="selectedRefund?.info?.bank ?? '-'"></span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Nomor Rekening:</span>
                            <span class="font-mono font-bold text-blue-700 text-sm select-all" x-text="selectedRefund?.info?.no_rekening ?? '-'"></span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Atas Nama:</span>
                            <span class="font-bold text-stone-800" x-text="selectedRefund?.info?.atas_nama ?? '-'"></span>
                        </div>
                        <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                            <span class="text-stone-500 font-medium">Waktu Batal:</span>
                            <span class="font-medium text-stone-700" x-text="selectedRefund?.info?.tanggal_batal ?? '-'"></span>
                        </div>
                        <div>
                            <span class="text-stone-500 font-medium block mb-1">Alasan Pembatalan:</span>
                            <p class="italic text-stone-700 bg-white p-2.5 rounded-xl border border-stone-200 leading-relaxed" x-text="selectedRefund?.info?.alasan ?? '-'"></p>
                        </div>
                    </div>

                    {{-- Form Konfirmasi Transfer Refund Admin --}}
                    <div class="pt-2 border-t border-stone-150">
                        <template x-if="selectedRefund?.info?.status_refund === 'selesai'">
                            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-2xl text-center space-y-1">
                                <span class="text-xs font-bold text-emerald-800 flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Dana 100% Telah Berhasil Ditransfer
                                </span>
                                <p class="text-[10px] text-emerald-600" x-text="'Waktu Transfer: ' + (selectedRefund?.info?.tanggal_transfer ?? '-')"></p>
                            </div>
                        </template>

                        <template x-if="selectedRefund?.info?.status_refund !== 'selesai'">
                            <form :action="'{{ url('admin/villa/reservations') }}/' + selectedRefund?.id + '/confirm-refund'" method="POST" onsubmit="return confirm('Apakah Anda yakin sudah mentransfer dana 100% ke rekening tamu? Notifikasi otomatis akan langsung dikirim ke akun tamu.');" class="space-y-2">
                                @csrf
                                <input type="text" name="catatan_admin" placeholder="Catatan transfer / No. Referensi m-Banking (Opsional)" class="w-full text-xs p-2.5 rounded-xl border border-stone-200 bg-stone-50 focus:bg-white focus:outline-none focus:border-[#0F3843] transition">
                                
                                <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Konfirmasi Dana Telah Ditransfer (Kirim Notif)</span>
                                </button>
                            </form>
                        </template>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="button" @click="selectedRefund = null" class="w-full py-2.5 rounded-xl text-xs font-bold text-white cursor-pointer shadow-sm hover:opacity-90 transition" style="background-color: #0F3843;">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>

        </main>
    </div>

</body>
</html>