<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Pusat - Kampoeng Ulin Cikidang</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>

    <style>
        :root { --coklat-tua:#4a1f10; --coklat:#6b2a14; --krem:#f7ecd9; --krem-muda:#fffaf0; --bata:#8b2611; --karamel:#c97b3d; --karamel-muda:#e8a35f; --karamel-tua:#b8692c; --muted:#8a5a44; --border:#e3cfae; }
        html { -webkit-text-size-adjust:100%; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--krem); color:var(--coklat-tua); }
        .font-condensed { font-family:'Barlow Condensed',sans-serif; text-transform:uppercase; }
        .font-script { font-family:'Playfair Display',serif; font-style:italic; }
        .no-scrollbar::-webkit-scrollbar { display:none; } .no-scrollbar { -ms-overflow-style:none; scrollbar-width:none; }
        [x-cloak] { display:none!important; }

        .pola-kawung { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E"); background-size:48px 48px; }
        .pola-kawung-gelap { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.08' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.22'/%3E%3C/svg%3E"); background-size:48px 48px; }
        .tumpal-karamel { height:10px; background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='10'%3E%3Cpath d='M0 10h20L10 0z' fill='%23c97b3d' fill-opacity='.6'/%3E%3C/svg%3E") repeat-x 0 0/20px 10px; }
        .orn-dots { background-image:radial-gradient(rgba(74,31,16,.55) 1.5px,transparent 1.5px); background-size:16px 16px; }

        .card-krem { background:#fffaf0; border:1px solid var(--border); border-radius:1.4rem; }
        .btn-karamel { background:var(--karamel); color:#fff; transition:background .2s,transform .15s; min-height:40px; }
        .btn-karamel:hover { background:var(--karamel-tua); transform:translateY(-1px); } .btn-karamel:active { transform:scale(.97); }
        .btn-coklat { background:var(--coklat-tua); color:var(--krem); transition:background .2s,transform .15s; min-height:40px; }
        .btn-coklat:hover { background:var(--bata); transform:translateY(-1px); }
        button:focus-visible, a:focus-visible, input:focus-visible { outline:3px solid var(--karamel-muda); outline-offset:2px; }

        .stat { position:relative; overflow:hidden; transition:transform .3s,box-shadow .3s; }
        .stat:hover { transform:translateY(-4px); box-shadow:0 18px 30px -14px rgba(74,31,16,.5); }
        .stat .ring { transition:transform .6s; } .stat:hover .ring { transform:rotate(90deg) scale(1.08); }

        @keyframes spinSlow { to { transform:rotate(360deg); } }
        @keyframes bob { 0%,100% { transform:translateY(0) rotate(45deg); } 50% { transform:translateY(-10px) rotate(45deg); } }
        @keyframes sway { 0%,100% { transform:rotate(-3deg); } 50% { transform:rotate(3deg); } }
        @keyframes floatY { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-10px); } }
        @keyframes rise { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:none; } }
        @keyframes twinkle { 0%,100% { opacity:.1; transform:translate(0,0) scale(.8); } 50% { opacity:.95; transform:translate(6px,-16px) scale(1.2); } }
        @keyframes pingRing { 0% { box-shadow:0 0 0 0 rgba(232,163,95,.7); } 100% { box-shadow:0 0 0 12px rgba(232,163,95,0); } }
        .animate-spin-slow { animation:spinSlow 40s linear infinite; } .animate-bob { animation:bob 5s ease-in-out infinite; }
        .animate-sway { animation:sway 6s ease-in-out infinite; transform-origin:50% 100%; } .animate-float { animation:floatY 6s ease-in-out infinite; }
        .animate-rise { animation:rise .8s cubic-bezier(.16,1,.3,1) both; } .animate-twinkle { animation:twinkle 5s ease-in-out infinite; }
        .ping-ring { animation:pingRing 1.8s ease-out infinite; }
        .reveal { opacity:0; transform:translateY(24px); transition:opacity .7s ease,transform .7s ease; } .reveal.in { opacity:1; transform:none; }
        .teks-garis { -webkit-text-stroke:1px rgba(247,236,217,.09); color:transparent; }

        @media (prefers-reduced-motion:reduce) {
            .animate-spin-slow,.animate-bob,.animate-sway,.animate-float,.animate-rise,.animate-twinkle,.ping-ring { animation:none!important; }
            .reveal { opacity:1; transform:none; transition:none; } .stat,.stat .ring { transition:none; }
        }
    </style>
</head>
<body class="min-h-screen antialiased overflow-x-hidden" x-data="{ sidebarOpen: false, selectedRefund: null }">

{{-- SPRITE ORNAMEN --}}
<svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
    <defs>
        <symbol id="ranting" viewBox="0 0 64 120">
            <path d="M32 118C30 80 34 40 32 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M32 100Q10 96 4 78Q26 80 32 100Z" fill="currentColor"/><path d="M32 84Q54 80 60 62Q38 64 32 84Z" fill="currentColor"/>
            <path d="M32 66Q10 62 4 44Q26 46 32 66Z" fill="currentColor"/><path d="M32 50Q54 46 60 28Q38 30 32 50Z" fill="currentColor"/>
            <path d="M32 34Q16 30 12 16Q28 18 32 34Z" fill="currentColor"/><path d="M32 22Q44 18 48 8Q36 10 32 22Z" fill="currentColor"/>
        </symbol>
    </defs>
</svg>

@php
    // ===== DATA (satu kali query, dipakai ulang) =====
    $icons = [
        'home'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'clip'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        'users'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        'clock'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'refund'=>'M16 15v-1a4 4 0 00-4-4H4m0 0l3-3m-3 3l3 3m5 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1',
        'chat'=>'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
        'menu'=>'M4 6h16M4 12h16M4 18h16', 'x'=>'M6 18L18 6M6 6l12 12', 'check'=>'M5 13l4 4L19 7', 'arrow'=>'M17 8l4 4m0 0l-4 4m4-4H3',
        'warn'=>'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        'out'=>'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
        'book'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        'news'=>'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
        'build'=>'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        'bolt'=>'M13 10V3L4 14h7v7l9-11h-7z', 'tag'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
        'box'=>'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
        'left'=>'M15 19l-7-7 7-7', 'right'=>'M9 5l7 7-7 7', 'search'=>'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
    ];
    $svg = fn($k, $c = 'w-4 h-4') => '<svg class="'.$c.'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="'.$icons[$k].'"/></svg>';
    $tbl = fn($a, $b = null) => Schema::hasTable($a) ? DB::table($a)->count() : (($b && Schema::hasTable($b)) ? DB::table($b)->count() : 0);
    $kodeFn = function ($r) {
        $raw = $r->booking_code ?? $r->code ?? ('RES-' . str_pad($r->id, 5, '0', STR_PAD_LEFT));
        return str_starts_with(strtoupper($raw), 'KUC-') ? $raw : 'KUC-' . ltrim($raw, 'KUC-');
    };

    $unreadServiceCount = DB::table(Schema::hasTable('guest_services') ? 'guest_services' : 'complaints')->where('status', 'pending')->count();

    $cancelledReservations = DB::table('villa_reservations')
        ->join('users', 'villa_reservations.user_id', '=', 'users.id')
        ->join('villas', 'villa_reservations.villa_id', '=', 'villas.id')
        ->select('villa_reservations.*', 'users.name as guest_name', 'villas.name as villa_name')
        ->whereIn('villa_reservations.status', ['cancelled', 'refunded'])
        ->orderBy('villa_reservations.updated_at', 'desc')->get();
    $totalRefundNominal = $cancelledReservations->sum('total_price');
    $pendingRefundCount = $cancelledReservations->filter(function ($i) {
        $info = is_array($i->pembatalan) ? $i->pembatalan : json_decode($i->pembatalan, true);
        return !isset($info['status_refund']) || $info['status_refund'] !== 'selesai';
    })->count();

    $activeGuests = DB::table('villa_reservations')
        ->join('users', 'villa_reservations.user_id', '=', 'users.id')
        ->join('villas', 'villa_reservations.villa_id', '=', 'villas.id')
        ->select('villa_reservations.*', 'users.name as guest_name', 'villas.name as villa_name')
        ->where('villa_reservations.status', 'checked_in')->get();
    $checkoutDueToday = $activeGuests->filter(fn($g) => \Carbon\Carbon::parse($g->check_out)->isToday() || \Carbon\Carbon::parse($g->check_out)->isPast());

    $bookedList = [];
    foreach (DB::table('villa_reservations')->whereIn('status', ['confirmed', 'checked_in'])->select('check_in', 'check_out')->get() as $res) {
        foreach (\Carbon\Carbon::parse($res->check_in)->toPeriod($res->check_out) as $d) { $bookedList[$d->format('Y-m-d')] = true; }
    }
    $bookedList = array_keys($bookedList);

    $stats = [
        ['Total Villa', DB::table('villas')->count(), 'Unit', 'Kampoeng Ulin Resort', 'home'],
        ['Total Booking', DB::table('villa_reservations')->count(), 'Data', 'Seluruh riwayat tamu', 'clip'],
        ['Menginap Hari Ini', $activeGuests->count(), 'Tamu', 'Sedang check-in di unit', 'users'],
        ['Perlu Konfirmasi', DB::table('villa_reservations')->where('status', 'pending')->count(), 'Respon', 'Menunggu validasi bayar', 'clock'],
    ];
    $konten = [
        ['Berita', $tbl('beritas', 'news'), 'Postingan', 'news'],
        ['Fasilitas', $tbl('fasilitas', 'facilities'), 'Item', 'build'],
        ['Aktivitas', $tbl('paket_aktivitas', 'activities'), 'Paket', 'bolt'],
        ['Menu Resto', $tbl('resto_menus'), 'Menu', 'book'],
        ['Paket Resto', Schema::hasTable('resto_packages') ? DB::table('resto_packages')->count() : (Schema::hasTable('resto_menus') ? DB::table('resto_menus')->where('is_promo', 1)->count() : 0), 'Paket', 'box'],
        ['Promo Aktif', Schema::hasTable('resto_menus') ? DB::table('resto_menus')->where('is_promo', 1)->count() : 0, 'Menu', 'tag'],
    ];
    $jam = now()->hour;
    $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<div class="relative overflow-hidden">

    {{-- ORNAMEN LATAR --}}
    <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
        <div class="absolute top-[18%] -left-24 w-56 h-56 sm:w-80 sm:h-80 rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute top-[45%] -right-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background:rgba(201,123,61,.09);"></div>
        <div class="absolute bottom-[8%] -left-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background:rgba(74,31,16,.05);"></div>
        <div class="orn-dots absolute top-[30%] right-2 w-24 h-24 sm:w-44 sm:h-44 opacity-20" style="-webkit-mask-image:radial-gradient(circle at top right,#000,transparent 70%);mask-image:radial-gradient(circle at top right,#000,transparent 70%);"></div>
        <span class="animate-bob absolute top-[26%] right-[4%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[58%] left-[3%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[80%] right-[5%] w-3 h-3 bg-[#4a1f10]/20" style="animation-delay:2s;"></span>
    </div>

    <div class="relative z-10 w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4">

        {{-- Sidebar Admin Terpusat --}}
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col gap-6 pb-6">

            {{-- ===== TOPBAR ===== --}}
            <nav class="flex items-center justify-between gap-3 px-1">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="relative w-11 h-11 flex items-center justify-center shrink-0">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-extrabold text-sm">AD</span>
                    </span>
                    <div class="min-w-0">
                        <h2 class="font-condensed font-extrabold text-lg sm:text-xl leading-none">Administrator</h2>
                        <p class="text-[10px] sm:text-xs text-[#8a5a44] font-medium truncate">{{ auth()->user()->email ?? 'admin@kampoengulin.com' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2"
                     x-data="{ unread: {{ $unreadServiceCount }}, timer: null,
                         init() { this.timer = setInterval(() => this.cek(), 3000); },
                         destroy() { clearInterval(this.timer); },
                         cek() { fetch('{{ route('admin.villa.service.fetch') }}', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                                 .then(r => r.json()).then(d => { this.unread = d.unread; }).catch(e => console.error('Gagal mengecek notifikasi service:', e)); } }">
                    <a href="{{ route('admin.villa.service.index') }}" class="relative h-11 pl-3 pr-3.5 rounded-full bg-[#fffaf0] border border-[#c97b3d]/50 hover:border-[#c97b3d] flex items-center gap-2 text-xs font-bold transition" title="Buka Pusat Layanan & Kendala Tamu">
                        {!! $svg('chat', 'w-5 h-5 text-[#8b2611]') !!}
                        <span class="hidden sm:inline">Layanan Tamu</span>
                        <span x-show="unread > 0" x-cloak class="ping-ring min-w-[1.25rem] h-5 px-1 rounded-full bg-[#c97b3d] text-white text-[10px] font-black flex items-center justify-center" x-text="unread"></span>
                    </a>
                    <button @click="sidebarOpen = !sidebarOpen" class="btn-coklat w-11 h-11 rounded-full flex items-center justify-center cursor-pointer" aria-label="Menu Sidebar">
                        <span x-show="!sidebarOpen">{!! $svg('menu', 'w-5 h-5') !!}</span>
                        <span x-show="sidebarOpen" x-cloak>{!! $svg('x', 'w-5 h-5') !!}</span>
                    </button>
                </div>
            </nav>

            {{-- ===== HERO ===== --}}
            <section class="animate-rise relative overflow-hidden rounded-[2rem] text-[#f7ecd9] px-6 pt-7 pb-24 sm:px-10 sm:pt-9 sm:pb-28"
                     style="background:radial-gradient(40rem 24rem at 85% 10%,rgba(201,123,61,.42),transparent 62%),radial-gradient(28rem 20rem at 0% 100%,rgba(139,38,17,.5),transparent 62%),linear-gradient(180deg,#4a1f10,#3a1509);">
                <div class="pola-kawung absolute inset-0 opacity-70 pointer-events-none" aria-hidden="true"></div>
                <p class="teks-garis font-condensed font-black absolute right-4 top-2 leading-none select-none pointer-events-none whitespace-nowrap hidden sm:block" style="font-size:clamp(5rem,14vw,9rem);" aria-hidden="true">Cikidang</p>
                <span class="animate-twinkle absolute top-[22%] left-[48%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" aria-hidden="true"></span>
                <span class="animate-twinkle absolute top-[55%] left-[70%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.6s;" aria-hidden="true"></span>
                <div class="absolute -right-10 -top-10 w-44 h-44 sm:w-60 sm:h-60 rounded-full border-[3px] border-[#c97b3d]/35 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute right-2 top-2 sm:right-8 sm:top-8 w-24 h-24 sm:w-36 sm:h-36 rounded-full border-2 border-dashed border-[#e8a35f]/50 animate-spin-slow pointer-events-none" aria-hidden="true"></div>

                <div class="relative max-w-2xl">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]" x-data x-text="new Date().toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'})">{{ now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <h1>
                        <span class="block font-script text-[#e8a35f] leading-tight" style="font-size:clamp(1.6rem,5vw,2.4rem);">{{ $salam }}, Admin</span>
                        <span class="block font-condensed font-black leading-[0.9]" style="font-size:clamp(2.4rem,8vw,4.4rem);">Dashboard Pusat</span>
                    </h1>
                    <p class="text-[#f7ecd9]/80 text-xs sm:text-sm mt-3 max-w-lg font-medium leading-relaxed">Pantau villa, reservasi tamu, dan refund pembatalan Kampoeng Ulin Cikidang dalam satu tempat.</p>

                    <div class="flex flex-wrap items-center gap-2.5 mt-5">
                        <span class="inline-flex items-center gap-2 text-[11px] font-bold px-3.5 py-1.5 rounded-full border border-[#f7ecd9]/40 bg-[#f7ecd9]/10">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Aktif
                        </span>
                        <span class="inline-flex items-center gap-2 text-[11px] font-bold px-3.5 py-1.5 rounded-full bg-[#c97b3d] text-white">
                            {!! $svg('out', 'w-3.5 h-3.5') !!} {{ $checkoutDueToday->count() }} check-out hari ini
                        </span>
                        <span class="inline-flex items-center gap-2 text-[11px] font-bold px-3.5 py-1.5 rounded-full border border-[#e8a35f]/60 text-[#e8a35f]">
                            Pukul <b x-data="{ t: '' }" x-init="const u=()=>t=new Date().toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}); u(); setInterval(u,10000)" x-text="t"></b> WIB
                        </span>
                    </div>
                </div>

                <svg class="animate-sway absolute bottom-10 left-2 w-12 h-24 text-[#2a0e05]/50 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <svg class="animate-sway absolute bottom-10 right-3 w-14 h-28 text-[#2a0e05]/50 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <svg class="absolute bottom-0 left-0 w-full h-16 sm:h-24 pointer-events-none" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
                    <path fill="#6b2a14" d="M0,160C180,100 320,90 480,130C640,170 760,80 940,95C1120,110 1260,150 1440,110L1440,220L0,220Z"/>
                    <path fill="#c97b3d" fill-opacity="0.6" d="M0,185C200,140 360,150 520,175C700,205 820,130 1000,140C1180,150 1300,190 1440,165L1440,220L0,220Z"/>
                    <path fill="#f7ecd9" d="M0,205C240,170 420,195 640,205C860,215 1040,180 1240,195C1340,203 1400,200 1440,196L1440,220L0,220Z"/>
                </svg>
            </section>

            {{-- ===== ALERT REFUND ===== --}}
            @if($pendingRefundCount > 0)
            <div class="reveal relative overflow-hidden rounded-2xl bg-[#fffaf0] border border-[#8b2611]/40 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <span class="absolute top-0 left-0 w-1.5 h-full bg-[#8b2611]" aria-hidden="true"></span>
                <div class="relative flex items-center gap-3.5 pl-2">
                    <span class="ping-ring w-11 h-11 rounded-full bg-[#8b2611] text-[#f7ecd9] flex items-center justify-center shrink-0">{!! $svg('warn', 'w-5 h-5') !!}</span>
                    <div>
                        <h4 class="text-sm font-extrabold text-[#8b2611]">Ada refund yang perlu ditransfer</h4>
                        <p class="text-[11px] sm:text-xs text-[#6b4a3a] mt-0.5"><b>{{ $pendingRefundCount }} permohonan</b> menunggu, total <b>Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</b> (refund 100%).</p>
                    </div>
                </div>
                <a href="{{ route('admin.villa.reports') }}" class="relative btn-coklat px-5 rounded-full text-xs font-bold flex items-center justify-center gap-2 shrink-0">Buka Laporan Keuangan {!! $svg('arrow', 'w-3.5 h-3.5') !!}</a>
            </div>
            @endif

            {{-- ===== STATISTIK UTAMA ===== --}}
            <section class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
                @foreach($stats as $i => [$label, $angka, $satuan, $ket, $ikon])
                <div class="stat animate-rise rounded-[1.4rem] p-4 sm:p-5 bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d]/30"  @style(['animation-delay: ' . (0.1 + $i * 0.08) . 's'])>
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <div class="tumpal-karamel absolute top-0 left-0 right-0" aria-hidden="true"></div>
                    <div class="relative flex items-start justify-between gap-2 mt-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#e8a35f] leading-snug">{{ $label }}</span>
                        <span class="relative w-9 h-9 flex items-center justify-center shrink-0">
                            <span class="ring absolute inset-0 rounded-full border border-dashed border-[#e8a35f]/70"></span>
                            <span class="w-7 h-7 rounded-full bg-[#c97b3d] text-white flex items-center justify-center">{!! $svg($ikon, 'w-3.5 h-3.5') !!}</span>
                        </span>
                    </div>
                    <p class="relative font-condensed font-black text-4xl sm:text-5xl leading-none mt-4"><span data-count="{{ $angka }}">{{ $angka }}</span> <span class="text-sm text-[#e8a35f] font-extrabold">{{ $satuan }}</span></p>
                    <p class="relative text-[10px] text-[#f7ecd9]/70 font-medium mt-1.5">{{ $ket }}</p>
                </div>
                @endforeach

                <div class="stat animate-rise col-span-2 lg:col-span-1 rounded-[1.4rem] p-4 sm:p-5 bg-[#8b2611] text-[#f7ecd9] border border-[#e8a35f]/40" style="animation-delay:.42s;">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <div class="tumpal-karamel absolute top-0 left-0 right-0" aria-hidden="true"></div>
                    <div class="relative flex items-start justify-between gap-2 mt-1">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#f7d9b5] leading-snug">Dibatalkan (Refund)</span>
                        <span class="relative w-9 h-9 flex items-center justify-center shrink-0">
                            <span class="ring absolute inset-0 rounded-full border border-dashed border-[#f7ecd9]/60"></span>
                            <span class="w-7 h-7 rounded-full bg-[#f7ecd9] text-[#8b2611] flex items-center justify-center">{!! $svg('refund', 'w-3.5 h-3.5') !!}</span>
                        </span>
                    </div>
                    <p class="relative font-condensed font-black text-4xl sm:text-5xl leading-none mt-4"><span data-count="{{ $cancelledReservations->count() }}">{{ $cancelledReservations->count() }}</span> <span class="text-sm text-[#f7d9b5] font-extrabold">Data</span></p>
                    <p class="relative text-[10px] text-[#f7ecd9]/80 font-medium mt-1.5">Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</p>
                </div>
            </section>

            {{-- ===== RINGKASAN KONTEN & RESTO ===== --}}
            <section class="reveal">
                <div class="mb-3 sm:mb-4">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Konten Web</span>
                        <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                    </div>
                    <h3 class="font-condensed font-black text-2xl sm:text-4xl leading-none">Konten &amp; Resto</h3>
                </div>
                <div class="flex lg:grid lg:grid-cols-6 gap-3 overflow-x-auto no-scrollbar -mx-3 px-3 sm:mx-0 sm:px-0 py-1 snap-x">
                    @foreach($konten as [$nama, $jml, $sat, $ikon])
                    <div class="card-krem group shrink-0 w-[44%] min-[480px]:w-[30%] lg:w-auto snap-start p-4 hover:border-[#c97b3d] hover:-translate-y-1 transition duration-300">
                        <span class="w-10 h-10 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center group-hover:rotate-12 transition">{!! $svg($ikon, 'w-4 h-4') !!}</span>
                        <p class="font-condensed font-black text-3xl leading-none mt-3"><span data-count="{{ $jml }}">{{ $jml }}</span> <span class="text-[11px] text-[#8a5a44] font-bold">{{ $sat }}</span></p>
                        <p class="text-[11px] font-bold text-[#8a5a44] mt-1 truncate">{{ $nama }}</p>
                    </div>
                    @endforeach
                </div>
            </section>

            {{-- ===== TAMU MENGINAP & KALENDER ===== --}}
            <section class="grid grid-cols-1 xl:grid-cols-3 gap-5 sm:gap-6">

                {{-- DAFTAR TAMU --}}
                <div class="reveal xl:col-span-2 card-krem p-4 sm:p-6 flex flex-col" x-data="{ q: '' }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="font-condensed font-black text-2xl sm:text-3xl leading-none flex items-center gap-2.5">Tamu Menginap
                                <span class="bg-[#4a1f10] text-[#e8a35f] text-[10px] px-2.5 py-0.5 rounded-full font-extrabold font-sans normal-case">{{ $activeGuests->count() }} aktif</span>
                            </h3>
                            <p class="text-[11px] text-[#8a5a44] mt-1 font-medium">Tamu yang sedang check-in di resort</p>
                        </div>
                        <label class="relative sm:w-56">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#8a5a44]">{!! $svg('search', 'w-4 h-4') !!}</span>
                            <input type="search" x-model="q" placeholder="Cari tamu, villa, kode…" class="w-full h-10 pl-9 pr-3 rounded-full text-base sm:text-xs font-semibold bg-[#f7ecd9] border border-[#e3cfae] focus:border-[#c97b3d] focus:outline-none placeholder:text-[#8a5a44]/70">
                        </label>
                    </div>

                    @if($checkoutDueToday->count() > 0)
                    <div class="mb-3 flex items-center gap-2.5 rounded-2xl bg-[#f7ecd9] border border-[#c97b3d]/50 px-3.5 py-2.5 text-[11px] sm:text-xs font-bold text-[#8b2611]">
                        <span class="animate-pulse shrink-0">{!! $svg('warn', 'w-4 h-4 text-[#c97b3d]') !!}</span>
                        <span>{{ $checkoutDueToday->count() }} tamu dijadwalkan check-out hari ini atau sudah lewat.</span>
                    </div>
                    @endif

                    <div class="space-y-2.5 max-h-[34rem] overflow-y-auto no-scrollbar -mr-1 pr-1">
                        @forelse($activeGuests as $guest)
                        @php
                            $kode = $kodeFn($guest);
                            $co = \Carbon\Carbon::parse($guest->check_out);
                            [$badge, $cls] = $co->isToday() ? ['Check-Out Hari Ini', 'bg-[#c97b3d] text-white'] : ($co->isPast() ? ['Overdue', 'bg-[#8b2611] text-[#f7ecd9]'] : ['Menginap', 'bg-[#4a1f10] text-[#e8a35f]']);
                        @endphp
                        <div x-show="!q || $el.dataset.s.includes(q.toLowerCase())" data-s="{{ strtolower($guest->guest_name . ' ' . $guest->villa_name . ' ' . $kode) }}"
                             class="group relative overflow-hidden rounded-2xl bg-[#f7ecd9]/60 border border-[#e3cfae] hover:border-[#c97b3d] p-3 sm:p-3.5 flex flex-col sm:flex-row sm:items-center gap-3 transition">
                            <span class="absolute left-0 top-0 h-full w-1 bg-[#c97b3d] opacity-60 group-hover:opacity-100 transition" aria-hidden="true"></span>
                            <div class="flex items-center gap-3 min-w-0 flex-1 pl-1.5">
                                <span class="w-10 h-10 rounded-full bg-[#4a1f10] text-[#e8a35f] font-condensed font-extrabold flex items-center justify-center shrink-0">{{ strtoupper(substr($guest->guest_name, 0, 2)) }}</span>
                                <div class="min-w-0">
                                    <p class="font-extrabold text-sm truncate">{{ $guest->guest_name }}</p>
                                    <p class="text-[11px] text-[#8a5a44] font-semibold truncate">{{ $guest->villa_name }} &bull; <span class="font-mono">{{ $kode }}</span></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 text-[11px] font-bold pl-1.5 sm:pl-0 sm:shrink-0">
                                <span class="px-2.5 py-1 rounded-full bg-[#fffaf0] border border-[#e3cfae]">{{ \Carbon\Carbon::parse($guest->check_in)->format('d M') }}</span>
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                <span class="px-2.5 py-1 rounded-full bg-[#fffaf0] border border-[#e3cfae]">{{ $co->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-2 pl-1.5 sm:pl-0 sm:shrink-0">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $cls }}">{{ $badge }}</span>
                                <form action="{{ route('admin.villa.reservation.checkout', $guest->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin memproses check-out untuk tamu ini?');">
                                    @csrf
                                    <button type="submit" class="btn-karamel px-4 rounded-full text-[11px] font-bold inline-flex items-center gap-1.5 cursor-pointer whitespace-nowrap">{!! $svg('out', 'w-3.5 h-3.5') !!} Check-Out</button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="py-10 text-center rounded-2xl border border-dashed border-[#c97b3d]/50">
                            <p class="font-script text-xl text-[#8a5a44]">Villa sedang sepi</p>
                            <p class="text-xs text-[#8a5a44] font-medium">Tidak ada tamu yang menginap hari ini.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- KALENDER OKUPANSI (interaktif) --}}
                <div class="reveal relative overflow-hidden rounded-[1.4rem] bg-[#4a1f10] text-[#f7ecd9] p-4 sm:p-5 border border-[#c97b3d]/40 flex flex-col"
                     x-data="kalender(@js($bookedList))">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <div class="tumpal-karamel absolute top-0 left-0 right-0" aria-hidden="true"></div>
                    <svg class="animate-sway absolute -bottom-2 -right-1 w-12 h-24 text-[#f7ecd9]/10 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

                    <div class="relative flex items-center justify-between mt-2 mb-4">
                        <div>
                            <h3 class="font-condensed font-black text-2xl leading-none">Kalender Okupansi</h3>
                            <p class="text-[11px] text-[#e8a35f] font-bold mt-1" x-text="label + ' • ' + terisi + ' hari terisi'"></p>
                        </div>
                        <div class="flex gap-1.5">
                            <button @click="geser(-1)" class="w-8 h-8 rounded-full border border-[#f7ecd9]/40 hover:bg-[#f7ecd9]/15 flex items-center justify-center cursor-pointer" aria-label="Bulan sebelumnya">{!! $svg('left', 'w-3.5 h-3.5') !!}</button>
                            <button @click="geser(1)" class="w-8 h-8 rounded-full border border-[#f7ecd9]/40 hover:bg-[#f7ecd9]/15 flex items-center justify-center cursor-pointer" aria-label="Bulan berikutnya">{!! $svg('right', 'w-3.5 h-3.5') !!}</button>
                        </div>
                    </div>

                    <div class="relative grid grid-cols-7 gap-1.5 text-center text-[10px] font-extrabold text-[#e8a35f] mb-2 uppercase tracking-wider">
                        <template x-for="h in ['Min','Sen','Sel','Rab','Kam','Jum','Sab']"><div x-text="h"></div></template>
                    </div>
                    <div class="relative grid grid-cols-7 gap-1.5 text-center text-[11px]">
                        <template x-for="c in sel" :key="c.key">
                            <div class="aspect-square rounded-xl flex items-center justify-center relative transition"
                                 :class="c.today ? 'bg-[#c97b3d] text-white font-black' : (c.luar ? 'text-[#f7ecd9]/25' : (c.isi ? 'bg-[#f7ecd9]/15 text-[#f7ecd9] font-bold' : 'bg-[#f7ecd9]/5 text-[#f7ecd9] font-semibold hover:bg-[#f7ecd9]/12'))"
                                 :title="c.isi ? 'Ada tamu menginap' : ''">
                                <span x-text="c.d"></span>
                                <span x-show="c.isi && !c.luar" class="absolute bottom-1 w-1 h-1 rotate-45" :class="c.today ? 'bg-white' : 'bg-[#e8a35f]'"></span>
                            </div>
                        </template>
                    </div>

                    <div class="relative mt-auto pt-4 flex items-center justify-between text-[10px] text-[#f7ecd9]/70 font-medium">
                        <span class="flex items-center gap-1.5 mt-3"><span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>Terisi tamu</span>
                        <button @click="balik()" class="mt-3 font-bold text-[#e8a35f] hover:underline cursor-pointer">Hari ini</button>
                    </div>
                </div>
            </section>

            {{-- ===== PEMBATALAN & REFUND ===== --}}
            <section class="reveal card-krem p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-2 h-2 rotate-45 bg-[#8b2611]"></span>
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Pengembalian Dana</span>
                            <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#8b2611] to-transparent"></span>
                        </div>
                        <h3 class="font-condensed font-black text-2xl sm:text-4xl leading-none">Pembatalan Terkini</h3>
                        <p class="text-[11px] text-[#8a5a44] mt-1 font-medium">{{ $cancelledReservations->count() }} permohonan, refund 100% ke rekening tamu</p>
                    </div>
                    <div class="sm:text-right rounded-2xl bg-[#f7ecd9] border border-[#e3cfae] px-4 py-2">
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Total beban refund</p>
                        <p class="font-condensed font-black text-2xl text-[#8b2611] leading-tight">Rp {{ number_format($totalRefundNominal, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    @forelse($cancelledReservations->take(5) as $c)
                    @php
                        $kodeC = $kodeFn($c);
                        $infoBatal = !empty($c->pembatalan) ? (is_array($c->pembatalan) ? $c->pembatalan : json_decode($c->pembatalan, true)) : null;
                        $selesai = isset($infoBatal['status_refund']) && $infoBatal['status_refund'] === 'selesai';
                    @endphp
                    <div class="relative overflow-hidden rounded-2xl bg-[#f7ecd9]/60 border border-[#e3cfae] hover:border-[#8b2611]/50 p-3 sm:p-3.5 grid grid-cols-1 sm:grid-cols-[1.2fr_1fr_1fr_auto] items-center gap-2.5 sm:gap-4 transition">
                        <span class="absolute left-0 top-0 h-full w-1 {{ $selesai ? 'bg-emerald-600' : 'bg-[#8b2611]' }}" aria-hidden="true"></span>
                        <div class="pl-2 min-w-0">
                            <p class="font-extrabold text-sm truncate">{{ $c->guest_name }}</p>
                            <p class="text-[11px] text-[#8a5a44] font-semibold truncate">{{ $c->villa_name }} &bull; <span class="font-mono">{{ $kodeC }}</span></p>
                        </div>
                        <div class="pl-2 sm:pl-0 min-w-0">
                            @if($infoBatal)
                                <p class="font-mono font-bold text-xs truncate">{{ $infoBatal['bank'] ?? '-' }} &bull; {{ $infoBatal['no_rekening'] ?? '-' }}</p>
                                <p class="text-[10px] text-[#8a5a44] truncate">a.n {{ $infoBatal['atas_nama'] ?? '-' }}</p>
                            @else
                                <p class="text-[11px] italic text-[#8a5a44]">Data rekening tidak tersedia</p>
                            @endif
                        </div>
                        <div class="pl-2 sm:pl-0 flex sm:block items-center justify-between gap-2">
                            <p class="font-condensed font-black text-xl text-[#8b2611] leading-none">Rp {{ number_format($c->total_price, 0, ',', '.') }}</p>
                            <span class="inline-block mt-0 sm:mt-1 px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase {{ $selesai ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-[#c97b3d] text-white' }}">{{ $selesai ? '✓ Sudah ditransfer' : 'Menunggu transfer' }}</span>
                        </div>
                        <div class="pl-2 sm:pl-0 sm:text-right">
                            <button type="button"
                                    @click="selectedRefund = {{ json_encode(['id' => $c->id, 'code' => $kodeC, 'name' => $c->guest_name, 'villa' => $c->villa_name, 'total' => number_format($c->total_price, 0, ',', '.'), 'info' => $infoBatal]) }}"
                                    class="btn-coklat w-full sm:w-auto px-4 rounded-full text-[11px] font-bold cursor-pointer">Detail Refund</button>
                        </div>
                    </div>
                    @empty
                    <div class="py-10 text-center rounded-2xl border border-dashed border-[#c97b3d]/50">
                        <p class="font-script text-xl text-[#8a5a44]">Belum ada pembatalan</p>
                        <p class="text-xs text-[#8a5a44] font-medium">Tidak ada data pembatalan reservasi terkini.</p>
                    </div>
                    @endforelse
                </div>
            </section>

            <p class="text-center text-[11px] text-[#8a5a44]/80 font-medium">&copy; {{ date('Y') }} Kampoeng Ulin Cikidang &bull; Panel Administrator</p>
        </main>
    </div>
</div>

{{-- ===== MODAL DETAIL REFUND ===== --}}
<div x-show="selectedRefund !== null" x-cloak @keydown.escape.window="selectedRefund = null"
     x-transition.opacity class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#2a0e05]/70 p-4 overflow-y-auto">
    <div @click.outside="selectedRefund = null" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-6 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         class="relative w-full max-w-md my-auto rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/60 shadow-2xl overflow-hidden">
        <div class="relative bg-[#4a1f10] text-[#f7ecd9] px-6 pt-6 pb-5">
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <div class="tumpal-karamel absolute top-0 left-0 right-0" aria-hidden="true"></div>
            <button @click="selectedRefund = null" class="absolute top-4 right-4 w-8 h-8 rounded-full border border-[#f7ecd9]/40 hover:bg-[#f7ecd9]/15 flex items-center justify-center cursor-pointer" aria-label="Tutup">{!! $svg('x', 'w-4 h-4') !!}</button>
            <p class="relative text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#e8a35f]">Data rekening pengembalian dana</p>
            <h3 class="relative font-condensed font-black text-3xl leading-none mt-1" x-text="selectedRefund?.code"></h3>
        </div>

        <div class="p-5 sm:p-6 space-y-4">
            <div class="rounded-2xl bg-[#4a1f10] text-[#f7ecd9] text-center py-3 border border-[#c97b3d]">
                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#e8a35f]">Refund 100% wajib ditransfer</p>
                <p class="font-condensed font-black text-3xl leading-tight" x-text="'Rp ' + selectedRefund?.total"></p>
            </div>

            <dl class="text-xs rounded-2xl bg-[#f7ecd9]/70 border border-[#e3cfae] p-4 space-y-2">
                <template x-for="r in [['Tamu / Pemesan', selectedRefund?.name], ['Unit Villa', selectedRefund?.villa], ['Bank / E-Wallet', selectedRefund?.info?.bank ?? '-'], ['Atas Nama', selectedRefund?.info?.atas_nama ?? '-'], ['Waktu Batal', selectedRefund?.info?.tanggal_batal ?? '-']]" :key="r[0]">
                    <div class="flex justify-between gap-3 border-b border-[#e3cfae] pb-2 last:border-0 last:pb-0"><dt class="text-[#8a5a44] font-semibold" x-text="r[0]"></dt><dd class="font-bold text-right" x-text="r[1]"></dd></div>
                </template>
                <div class="flex justify-between gap-3 items-center"><dt class="text-[#8a5a44] font-semibold">Nomor Rekening</dt><dd class="font-mono font-extrabold text-sm text-[#8b2611] select-all" x-text="selectedRefund?.info?.no_rekening ?? '-'"></dd></div>
                <div class="pt-1"><dt class="text-[#8a5a44] font-semibold mb-1">Alasan Pembatalan</dt><dd class="italic bg-[#fffaf0] border border-[#e3cfae] rounded-xl p-2.5 leading-relaxed" x-text="selectedRefund?.info?.alasan ?? '-'"></dd></div>
            </dl>

            <template x-if="selectedRefund?.info?.status_refund === 'selesai'">
                <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-300 text-center">
                    <p class="text-xs font-extrabold text-emerald-800 flex items-center justify-center gap-1.5">{!! $svg('check', 'w-4 h-4') !!} Dana 100% telah ditransfer</p>
                    <p class="text-[10px] text-emerald-700 mt-0.5" x-text="'Waktu transfer: ' + (selectedRefund?.info?.tanggal_transfer ?? '-')"></p>
                </div>
            </template>

            <template x-if="selectedRefund?.info?.status_refund !== 'selesai'">
                <form :action="'{{ url('admin/villa/reservations') }}/' + selectedRefund?.id + '/confirm-refund'" method="POST"
                      onsubmit="return confirm('Apakah Anda yakin sudah mentransfer dana 100% ke rekening tamu? Notifikasi otomatis akan langsung dikirim ke akun tamu.');" class="space-y-2.5">
                    @csrf
                    <input type="text" name="catatan_admin" placeholder="Catatan / No. referensi m-Banking (opsional)" class="w-full h-11 px-4 rounded-full text-base sm:text-xs font-semibold bg-[#f7ecd9] border border-[#e3cfae] focus:border-[#c97b3d] focus:outline-none">
                    <button type="submit" class="btn-karamel w-full rounded-full text-xs font-bold flex items-center justify-center gap-2 cursor-pointer">{!! $svg('check', 'w-4 h-4') !!} Konfirmasi dana telah ditransfer</button>
                </form>
            </template>

            <button type="button" @click="selectedRefund = null" class="btn-coklat w-full rounded-full text-xs font-bold cursor-pointer">Tutup</button>
        </div>
    </div>
</div>

<script>
    // Kalender okupansi interaktif
    function kalender(booked) {
        const set = new Set(booked), nowD = new Date();
        return {
            m: new Date(nowD.getFullYear(), nowD.getMonth(), 1),
            get label() { return this.m.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }); },
            get terisi() { const p = this.m.getFullYear() + '-' + String(this.m.getMonth() + 1).padStart(2, '0') + '-'; return booked.filter(k => k.startsWith(p)).length; },
            get sel() {
                const y = this.m.getFullYear(), mo = this.m.getMonth(), start = new Date(y, mo, 1 - new Date(y, mo, 1).getDay()), out = [];
                const iso = d => d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
                for (let i = 0; i < 42; i++) {
                    const d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i), k = iso(d);
                    if (i >= 35 && d.getMonth() !== mo) break;
                    out.push({ key: k, d: d.getDate(), luar: d.getMonth() !== mo, isi: set.has(k), today: k === iso(nowD) });
                }
                return out;
            },
            geser(n) { this.m = new Date(this.m.getFullYear(), this.m.getMonth() + n, 1); },
            balik() { this.m = new Date(nowD.getFullYear(), nowD.getMonth(), 1); }
        };
    }

    // Hitung naik pada angka statistik
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var to = parseInt(el.dataset.count, 10) || 0;
            if (reduce || to === 0) return;
            var t0 = performance.now();
            (function step(t) {
                var p = Math.min((t - t0) / 900, 1);
                el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step);
            })(t0);
        });
        // Muncul halus saat di-scroll
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
        els.forEach(function (e) { io.observe(e); });
    })();
</script>

</body>
</html>