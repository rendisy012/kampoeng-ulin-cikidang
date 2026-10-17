<!-- 📑 SIDEBAR UTAMA ADMIN — Kampoeng Ulin Cikidang (ikon saja, melebar saat hover) -->
@php
    $icons = [
        'dash'   => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z',
        'scan'   => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z',
        'home'   => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'spark'  => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z',
        'box'    => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        'chat'   => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
        'cal'    => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'book'   => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
        'sliders'=> 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 16a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4',
        'info'   => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'ticket' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z',
        'build'  => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        'bolt'   => 'M13 10V3L4 14h7v7l9-11h-7z',
        'news'   => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
        'chart'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        'user'   => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        'ext'    => 'M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14',
        'out'    => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
        'x'      => 'M6 18L18 6M6 6l12 12',
    ];
    $svg = fn($k, $c = 'w-[18px] h-[18px]') => '<svg class="'.$c.'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="'.$icons[$k].'"/></svg>';

    // [judul grup, [[label, route, pola-aktif, ikon, badge], ...]]
    $menu = [
        [null, [['Dashboard Utama', 'admin.dashboard', 'admin.dashboard', 'dash', 0]]],
        ['Manajemen Villa', [
            ['Scanner Tiket', 'admin.villa.scanner', 'admin.villa.scanner*', 'scan', 0],
            ['Katalog Villa', 'admin.villa.catalog.index', 'admin.villa.catalog.*', 'home', 0],
            ['Fasilitas Villa', 'admin.villa.facilities.index', 'admin.villa.facilities.*', 'spark', 0],
            ['Add-on & Paket', 'admin.villa.addons.index', 'admin.villa.addons.*', 'box', 0],
            ['Pusat Layanan', 'admin.villa.service.index', 'admin.villa.service.*', 'chat', $unreadServiceCount ?? 0],
            ['Reservasi', 'admin.villa.reservations.index', 'admin.villa.reservations.*', 'cal', $newReservationsCount ?? 0],
        ]],
        ['Manajemen Resto', [
            ['Menu Restoran', 'admin.resto.menu.index', 'admin.resto.menu.*', 'book', 0],
            ['Pengaturan Resto', 'admin.resto.settings.index', 'admin.resto.settings.*', 'sliders', 0],
        ]],
        ['CMS Web', [
            ['Tentang Kami', 'admin.web.tentang.edit', 'admin.web.tentang.*', 'info', 0],
            ['Tiket & Jam', 'admin.web.tiket.edit', 'admin.web.tiket.*', 'ticket', 0],
            ['Fasilitas Umum', 'admin.web.fasilitas.index', 'admin.web.fasilitas.*', 'build', 0],
            ['Paket Aktivitas', 'admin.web.paket.index', 'admin.web.paket.*', 'bolt', 0],
            ['Berita & Cerita', 'admin.web.berita.index', 'admin.web.berita.*', 'news', 0],
        ]],
        ['Sistem', [
            ['Laporan Pendapatan', 'admin.villa.reports.index', 'admin.villa.reports.*', 'chart', 0],
            ['Pengaturan Akun', 'admin.villa.settings.account', 'admin.villa.settings.*', 'user', 0],
        ]],
    ];
    $n = 0;
@endphp

<style>
    /* Tinggi mengikuti layar: HP penuh (dvh = tinggi area terlihat), desktop penuh dikurangi jarak 1rem atas-bawah */
    .sb { position: fixed; z-index: 50; top: 0; left: 0; bottom: auto; height: 100vh; height: 100dvh; max-height: 100dvh; }
    @media (min-width: 1024px) { .sb { top: 1rem; bottom: 1rem; left: 1rem; height: auto; max-height: none; } }
    .sb-nav { min-height: 0; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; }
    .sb-foot { padding-bottom: max(1rem, env(safe-area-inset-bottom)); }
    /* Layar pendek (HP landscape / laptop kecil): rapatkan sedikit supaya lebih banyak menu terlihat */
    @media (max-height: 680px) { .sb-item { padding-top: 2px; padding-bottom: 2px; } .sb-brand { padding-top: 1rem !important; padding-bottom: .5rem !important; } }
    .sb-label { transition: opacity .3s ease; }
    @media (min-width: 1024px) { .sb:not(:hover):not(.sb-open) .sb-label { opacity: 0; } }
    .sb-kawung { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.1' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.18'/%3E%3C/svg%3E"); background-size:48px 48px; }
    .sb-tumpal { height:10px; background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='10'%3E%3Cpath d='M0 10h20L10 0z' fill='%23c97b3d' fill-opacity='.7'/%3E%3C/svg%3E") repeat-x 0 0/20px 10px; }
    .sb-scroll::-webkit-scrollbar { display:none; } .sb-scroll { -ms-overflow-style:none; scrollbar-width:none; }
    @keyframes sbIn { from { opacity:0; transform:translateX(-14px); } to { opacity:1; transform:none; } }
    @keyframes sbSpin { to { transform:rotate(360deg); } }
    @keyframes sbSway { 0%,100% { transform:rotate(-4deg); } 50% { transform:rotate(4deg); } }
    @keyframes sbTwinkle { 0%,100% { opacity:.1; transform:translate(0,0) scale(.8); } 50% { opacity:.95; transform:translate(4px,-14px) scale(1.2); } }
    @keyframes sbPing { 0% { box-shadow:0 0 0 0 rgba(232,163,95,.75); } 100% { box-shadow:0 0 0 9px rgba(232,163,95,0); } }
    .sb-in { animation: sbIn .6s cubic-bezier(.16,1,.3,1) both; }
    .sb-spin { animation: sbSpin 30s linear infinite; }
    .sb-sway { animation: sbSway 6s ease-in-out infinite; transform-origin:50% 100%; }
    .sb-twinkle { animation: sbTwinkle 5s ease-in-out infinite; }
    .sb-ping { animation: sbPing 1.8s ease-out infinite; }
    .sb-item:focus-visible, .sb-out:focus-visible { outline:2px solid #e8a35f; outline-offset:2px; }
    @media (prefers-reduced-motion: reduce) { .sb-in,.sb-spin,.sb-sway,.sb-twinkle,.sb-ping { animation:none!important; } .sb-label { transition:none; } }
</style>

{{-- Penjaga ruang di desktop: sidebar bersifat fixed, jadi konten diberi ruang selebar sidebar ikon (w-20) --}}
<div class="hidden lg:block w-20 shrink-0 self-stretch" aria-hidden="true"></div>

<aside :class="[sidebarOpen ? 'translate-x-0 w-64 sb-open' : '-translate-x-full lg:translate-x-0 lg:w-20 lg:hover:w-64']"
       class="sb group w-64 shrink-0
              flex flex-col overflow-hidden rounded-r-[1.8rem] lg:rounded-[1.8rem] bg-[#4a1f10] text-[#f7ecd9]
              border border-[#c97b3d]/40 shadow-[0_24px_50px_-18px_rgba(74,31,16,.7)] transition-all duration-300 ease-in-out"
       aria-label="Menu navigasi admin">

    {{-- Sprite & ornamen latar --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true">
        <defs>
            <symbol id="sb-ranting" viewBox="0 0 64 120">
                <path d="M32 118C30 80 34 40 32 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <path d="M32 100Q10 96 4 78Q26 80 32 100Z" fill="currentColor"/><path d="M32 84Q54 80 60 62Q38 64 32 84Z" fill="currentColor"/>
                <path d="M32 66Q10 62 4 44Q26 46 32 66Z" fill="currentColor"/><path d="M32 50Q54 46 60 28Q38 30 32 50Z" fill="currentColor"/>
                <path d="M32 34Q16 30 12 16Q28 18 32 34Z" fill="currentColor"/><path d="M32 22Q44 18 48 8Q36 10 32 22Z" fill="currentColor"/>
            </symbol>
        </defs>
    </svg>
    <div class="sb-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(14rem 12rem at 100% 0%,rgba(201,123,61,.3),transparent 65%),radial-gradient(12rem 14rem at 0% 100%,rgba(139,38,17,.45),transparent 65%);" aria-hidden="true"></div>
    <div class="sb-tumpal absolute top-0 left-0 right-0" aria-hidden="true"></div>
    <span class="sb-twinkle absolute top-[22%] right-3 w-1 h-1 rounded-full bg-[#e8a35f] pointer-events-none" aria-hidden="true"></span>
    <span class="sb-twinkle absolute top-[52%] left-2 w-1 h-1 rounded-full bg-[#f7ecd9] pointer-events-none" style="animation-delay:1.7s;" aria-hidden="true"></span>
    <span class="sb-twinkle absolute top-[78%] right-5 w-1.5 h-1.5 rounded-full bg-[#e8a35f] pointer-events-none" style="animation-delay:3s;" aria-hidden="true"></span>
    <svg class="sb-sway absolute bottom-14 -left-1 w-10 h-20 text-[#f7ecd9]/10 pointer-events-none" aria-hidden="true"><use href="#sb-ranting"/></svg>
    <svg class="sb-sway absolute bottom-14 -right-1 w-10 h-20 text-[#f7ecd9]/10 -scale-x-100 pointer-events-none" style="animation-delay:1.2s;" aria-hidden="true"><use href="#sb-ranting"/></svg>

    {{-- Tombol tutup (HP) --}}
    <button @click="sidebarOpen = false" class="lg:hidden absolute top-4 right-3 z-20 w-8 h-8 rounded-full border border-[#f7ecd9]/40 hover:bg-[#f7ecd9]/15 flex items-center justify-center cursor-pointer" aria-label="Tutup menu">{!! $svg('x', 'w-4 h-4') !!}</button>

    {{-- Brand --}}
    <a href="{{ route('home') }}" class="sb-brand relative z-10 block shrink-0 px-4 pt-6 pb-4" title="Ke Beranda">
        <div class="flex items-center gap-3">
            <span class="relative w-12 h-12 flex items-center justify-center shrink-0" aria-hidden="true">
                <span class="sb-spin absolute inset-0 rounded-full border border-dashed border-[#e8a35f]"></span>
                <span class="w-9 h-9 rounded-full bg-[#c97b3d] flex items-center justify-center shadow-lg">
                    <svg class="w-4 h-7 text-[#3a1509]"><use href="#sb-ranting"/></svg>
                </span>
            </span>
            <div class="sb-label whitespace-nowrap leading-none">
                <p class="font-condensed font-extrabold text-[22px] tracking-tight" style="font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;">Kampoeng Ulin</p>
                <p class="text-[#e8a35f] text-[15px] mt-0.5" style="font-family:'Playfair Display',serif;font-style:italic;">Admin Pusat</p>
            </div>
        </div>
    </a>

    {{-- Menu --}}
    <nav class="sb-nav relative z-10 flex-1 overflow-y-auto overflow-x-hidden sb-scroll px-3 pb-3" style="font-family:'Plus Jakarta Sans',sans-serif;">
        @foreach($menu as [$grup, $items])
            @if($grup)
            <div class="flex items-center gap-2 px-2 pt-4 pb-1.5" aria-hidden="true">
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <span class="sb-label whitespace-nowrap text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#e8a35f]">{{ $grup }}</span>
                <span class="sb-label h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
            </div>
            @endif

            <div class="space-y-1">
            @foreach($items as [$label, $rute, $pola, $ikon, $badge])
                @php $aktif = request()->routeIs($pola); @endphp
                <a href="{{ route($rute) }}" title="{{ $label }}" @if($aktif) aria-current="page" @endif
                    class="sb-item sb-in group/item relative flex items-center gap-3 pl-1.5 pr-3 py-1.5 rounded-full text-[13px] transition-all duration-200
                            {{ $aktif ? 'bg-[#c97b3d] text-white font-extrabold shadow-[0_8px_18px_-8px_rgba(0,0,0,.6)]' : 'text-[#f7ecd9]/85 font-semibold hover:bg-[#f7ecd9]/10 hover:text-white hover:translate-x-0.5' }}"
                    @style(['animation-delay: ' . (60 + $n++ * 35) . 'ms'])>
                    <span class="relative w-9 h-9 rounded-full flex items-center justify-center shrink-0 transition-all duration-300
                                 {{ $aktif ? 'bg-[#f7ecd9] text-[#4a1f10]' : 'bg-[#f7ecd9]/10 border border-[#f7ecd9]/20 text-[#e8a35f] group-hover/item:bg-[#c97b3d] group-hover/item:text-white group-hover/item:border-[#c97b3d] group-hover/item:-rotate-6 group-hover/item:scale-110' }}">
                        {!! $svg($ikon) !!}
                        @if($badge > 0)
                            <span class="sb-ping absolute -top-1 -right-1 min-w-[1rem] h-4 px-1 rounded-full bg-[#e8a35f] text-[#3a1509] text-[9px] font-black flex items-center justify-center ring-2 ring-[#4a1f10]">{{ $badge > 99 ? '99+' : $badge }}</span>
                        @endif
                    </span>
                    <span class="sb-label whitespace-nowrap flex-1">{{ $label }}</span>
                    @if($aktif)<span class="sb-label w-1.5 h-1.5 rotate-45 bg-[#f7ecd9] shrink-0" aria-hidden="true"></span>@endif
                </a>
            @endforeach
            </div>
        @endforeach

        {{-- Lihat web utama --}}
        <div class="flex items-center gap-2 px-2 pt-4 pb-1.5" aria-hidden="true">
            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
            <span class="sb-label h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
        </div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" title="Lihat Web Utama"
           class="sb-item group/item flex items-center gap-3 pl-1.5 pr-3 py-1.5 rounded-full text-[13px] font-semibold text-[#f7ecd9]/85 hover:bg-[#f7ecd9]/10 hover:text-white transition-all duration-200">
            <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 bg-[#f7ecd9]/10 border border-dashed border-[#e8a35f]/60 text-[#e8a35f] transition-all duration-300 group-hover/item:bg-[#c97b3d] group-hover/item:text-white group-hover/item:border-solid group-hover/item:border-[#c97b3d] group-hover/item:rotate-12">{!! $svg('ext') !!}</span>
            <span class="sb-label whitespace-nowrap flex-1">Lihat Web Utama</span>
        </a>
    </nav>

    {{-- Logout (tetap di bawah) --}}
    <div class="sb-foot relative z-10 shrink-0 px-3 pt-3 border-t border-[#f7ecd9]/15 bg-[#3a1509]/60">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" title="Logout" class="sb-out group/out w-full flex items-center gap-3 pl-1.5 pr-3 py-1.5 rounded-full text-[13px] font-bold text-[#f7ecd9] hover:bg-[#8b2611] transition-colors duration-200 cursor-pointer">
                <span class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 bg-[#8b2611] text-[#f7ecd9] border border-[#f7ecd9]/25 transition-transform duration-300 group-hover/out:translate-x-0.5 group-hover/out:scale-110">{!! $svg('out') !!}</span>
                <span class="sb-label whitespace-nowrap">Logout</span>
            </button>
        </form>
    </div>
</aside>

<!-- Overlay gelap saat sidebar terbuka di HP -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak
     x-effect="document.body.style.overflow = (sidebarOpen && window.innerWidth < 1024) ? 'hidden' : ''"
     @keydown.escape.window="sidebarOpen = false"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-[#2a0e05]/60 backdrop-blur-sm z-40 lg:hidden"></div>