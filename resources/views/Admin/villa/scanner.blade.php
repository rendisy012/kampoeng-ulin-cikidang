<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Tiket Tamu - Admin Kampoeng Ulin Cikidang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Tailwind CSS, Alpine.js, SweetAlert2, & Html5-Qrcode CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">

    <style>
        :root { --coklat-tua:#4a1f10; --coklat:#6b2a14; --krem:#f7ecd9; --krem-muda:#fffaf0; --bata:#8b2611; --karamel:#c97b3d; --karamel-muda:#e8a35f; --karamel-tua:#b8692c; --muted:#8a5a44; --border:#e3cfae; }
        html { -webkit-text-size-adjust:100%; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--krem); color:var(--coklat-tua); }
        .font-condensed { font-family:'Barlow Condensed',sans-serif; text-transform:uppercase; }
        .font-script { font-family:'Playfair Display',serif; font-style:italic; }
        [x-cloak] { display:none!important; }

        .pola-kawung { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E"); background-size:48px 48px; }
        .pola-kawung-gelap { background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.08' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.22'/%3E%3C/svg%3E"); background-size:48px 48px; }
        .tumpal-karamel { height:10px; background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='10'%3E%3Cpath d='M0 10h20L10 0z' fill='%23c97b3d' fill-opacity='.6'/%3E%3C/svg%3E") repeat-x 0 0/20px 10px; }
        .orn-dots { background-image:radial-gradient(rgba(74,31,16,.55) 1.5px,transparent 1.5px); background-size:16px 16px; }
        .teks-garis { -webkit-text-stroke:1px rgba(247,236,217,.09); color:transparent; }

        .btn-karamel { background:var(--karamel); color:#fff; transition:background .2s,transform .15s; min-height:48px; }
        .btn-karamel:hover:not(:disabled) { background:var(--karamel-tua); transform:translateY(-1px); } .btn-karamel:active:not(:disabled) { transform:scale(.98); } .btn-karamel:disabled { opacity:.75; cursor:wait; }
        .btn-coklat { background:var(--coklat-tua); color:var(--krem); transition:background .2s,transform .15s; min-height:48px; }
        .btn-coklat:hover { background:var(--bata); transform:translateY(-1px); }
        button:focus-visible, a:focus-visible, label:focus-within { outline:3px solid var(--karamel-muda); outline-offset:2px; }

        /* Tampilan bawaan html5-qrcode disesuaikan dengan tema */
        #reader { border:0!important; color:var(--coklat-tua); font-family:'Plus Jakarta Sans',sans-serif; }
        #reader button { background:var(--karamel); color:#fff; border:0; border-radius:9999px; padding:.6rem 1.2rem; margin:.25rem; font-weight:700; font-size:12px; cursor:pointer; min-height:40px; }
        #reader button:hover { background:var(--karamel-tua); }
        #reader select { max-width:100%; padding:.45rem .8rem; border-radius:9999px; border:1px solid var(--border); background:var(--krem-muda); font-size:12px; font-weight:600; }
        #reader a { color:var(--bata)!important; font-weight:700; font-size:12px; }
        #reader video { border-radius:1rem; max-width:100%; }
        #reader__scan_region { background:transparent; } #reader__dashboard_section_csr span, #reader__dashboard_section_swaplink { font-size:12px; }
        #reader img[alt="Info icon"] { display:none; }

        @keyframes spinSlow { to { transform:rotate(360deg); } }
        @keyframes bob { 0%,100% { transform:translateY(0) rotate(45deg); } 50% { transform:translateY(-10px) rotate(45deg); } }
        @keyframes sway { 0%,100% { transform:rotate(-3deg); } 50% { transform:rotate(3deg); } }
        @keyframes rise { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:none; } }
        @keyframes twinkle { 0%,100% { opacity:.1; transform:translate(0,0) scale(.8); } 50% { opacity:.95; transform:translate(6px,-16px) scale(1.2); } }
        @keyframes pulseRing { 0% { box-shadow:0 0 0 0 rgba(201,123,61,.6); } 100% { box-shadow:0 0 0 14px rgba(201,123,61,0); } }
        @keyframes stamp { 0% { opacity:0; transform:rotate(-12deg) scale(2); } 60% { opacity:1; transform:rotate(-12deg) scale(.92); } 100% { opacity:.9; transform:rotate(-12deg) scale(1); } }
        @keyframes scanline { 0%,100% { top:8%; } 50% { top:88%; } }
        .animate-spin-slow { animation:spinSlow 40s linear infinite; } .animate-bob { animation:bob 5s ease-in-out infinite; }
        .animate-sway { animation:sway 6s ease-in-out infinite; transform-origin:50% 100%; }
        .animate-rise { animation:rise .8s cubic-bezier(.16,1,.3,1) both; } .animate-twinkle { animation:twinkle 5s ease-in-out infinite; }
        .pulse-ring { animation:pulseRing 2s ease-out infinite; } .stempel { animation:stamp .6s cubic-bezier(.2,.9,.3,1) .25s both; }
        .garis-scan { position:absolute; left:6%; right:6%; height:2px; background:linear-gradient(90deg,transparent,#e8a35f,transparent); box-shadow:0 0 12px 2px rgba(232,163,95,.7); animation:scanline 3.2s ease-in-out infinite; }
        @media (prefers-reduced-motion:reduce) { .animate-spin-slow,.animate-bob,.animate-sway,.animate-rise,.animate-twinkle,.pulse-ring,.stempel,.garis-scan { animation:none!important; } .stempel { opacity:.9; transform:rotate(-12deg); } }
    </style>
</head>
<body class="min-h-screen antialiased overflow-x-hidden" x-data="scanner()"
      x-effect="document.body.style.overflow = (sidebarOpen && window.innerWidth < 1024) ? 'hidden' : ''">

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
    $icons = [
        'scan'=>'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z',
        'image'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
        'cam'=>'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zM15 13a3 3 0 11-6 0 3 3 0 016 0z',
        'check'=>'M5 13l4 4L19 7', 'menu'=>'M4 6h16M4 12h16M4 18h16', 'x'=>'M6 18L18 6M6 6l12 12',
        'warn'=>'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
    ];
    $svg = fn($k, $c = 'w-4 h-4') => '<svg class="'.$c.'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="'.$icons[$k].'"/></svg>';
@endphp

<div class="relative overflow-x-clip">

    {{-- ORNAMEN LATAR --}}
    <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
        <div class="absolute top-[30%] -left-24 w-56 h-56 sm:w-80 sm:h-80 rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute top-[55%] -right-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background:rgba(201,123,61,.09);"></div>
        <div class="orn-dots absolute top-[38%] right-2 w-24 h-24 sm:w-44 sm:h-44 opacity-20" style="-webkit-mask-image:radial-gradient(circle at top right,#000,transparent 70%);mask-image:radial-gradient(circle at top right,#000,transparent 70%);"></div>
        <span class="animate-bob absolute top-[36%] right-[4%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[70%] left-[3%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
    </div>

    <div class="relative z-10 w-full min-h-screen flex flex-col lg:flex-row gap-5 lg:gap-6 p-3 sm:p-4">

        {{-- TOPBAR HP --}}
        <header class="lg:hidden sticky top-3 z-30 relative overflow-hidden rounded-full bg-[#4a1f10] text-[#f7ecd9] pl-4 pr-2 py-2 flex items-center justify-between shadow-lg border border-[#c97b3d]/40">
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <span class="relative flex items-center gap-2.5">
                <span class="relative w-8 h-8 flex items-center justify-center" aria-hidden="true"><span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span><span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span></span>
                <span class="font-condensed font-extrabold text-lg leading-none">Scanner Tiket</span>
            </span>
            <button @click="sidebarOpen = !sidebarOpen" class="relative btn-karamel rounded-full px-4 text-xs font-bold flex items-center gap-1.5 cursor-pointer" style="min-height:40px;">
                <span x-show="!sidebarOpen">{!! $svg('menu') !!}</span><span x-show="sidebarOpen" x-cloak>{!! $svg('x') !!}</span>
                <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
            </button>
        </header>

        {{-- SIDEBAR TERPUSAT --}}
        @include('admin.sidebar')

        <main class="flex-1 min-w-0 flex flex-col gap-5 sm:gap-6 pb-6">

            {{-- HERO: POS GERBANG --}}
            <section class="animate-rise relative overflow-hidden rounded-[1.8rem] sm:rounded-[2rem] text-[#f7ecd9] px-5 py-6 sm:px-10 sm:py-8"
                     style="background:radial-gradient(34rem 20rem at 88% 40%,rgba(201,123,61,.45),transparent 62%),radial-gradient(24rem 16rem at 0% 100%,rgba(139,38,17,.5),transparent 62%),linear-gradient(180deg,#4a1f10,#3a1509);">
                <div class="pola-kawung absolute inset-0 opacity-70 pointer-events-none" aria-hidden="true"></div>
                <div class="tumpal-karamel absolute bottom-0 left-0 right-0" aria-hidden="true"></div>
                <p class="teks-garis font-condensed font-black absolute left-3 -bottom-2 leading-none select-none pointer-events-none whitespace-nowrap hidden sm:block" style="font-size:clamp(4rem,11vw,7.5rem);" aria-hidden="true">Gerbang</p>
                <span class="animate-twinkle absolute top-[20%] left-[46%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" aria-hidden="true"></span>
                <span class="animate-twinkle absolute top-[60%] left-[60%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.6s;" aria-hidden="true"></span>

                <div class="relative flex items-center justify-between gap-5">
                    <div class="max-w-xl">
                        <div class="flex items-center gap-2.5 mb-2.5"><span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Pos Gerbang Check-In</span></div>
                        <h1>
                            <span class="block font-condensed font-black leading-[0.9]" style="font-size:clamp(2.2rem,7vw,3.8rem);">Scanner Tiket</span>
                            <span class="block font-script text-[#e8a35f] leading-tight" style="font-size:clamp(1.3rem,4vw,2.1rem);">sambut tamu dengan senyum</span>
                        </h1>
                        <p class="text-[#f7ecd9]/80 text-xs sm:text-sm mt-3 font-medium leading-relaxed">Arahkan kamera atau unggah foto QR code dari galeri untuk memverifikasi check-in tamu.</p>
                        <span class="inline-flex items-center gap-2 text-[11px] font-bold px-3.5 py-1.5 rounded-full border border-[#f7ecd9]/40 bg-[#f7ecd9]/10 mt-4"><span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Aktif</span>
                    </div>

                    {{-- Gapura ornamen --}}
                    <div class="relative hidden sm:block shrink-0 w-32 md:w-40 aspect-[4/5]" aria-hidden="true">
                        <div class="absolute -inset-5 rounded-full border-2 border-dashed border-[#e8a35f]/50 animate-spin-slow"></div>
                        <div class="absolute inset-0 translate-x-2 translate-y-2 rounded-t-[999px] rounded-b-2xl border-2 border-[#c97b3d]/70"></div>
                        <div class="relative h-full rounded-t-[999px] rounded-b-2xl border-[5px] border-[#f7ecd9] bg-[#6b2a14] overflow-hidden flex items-center justify-center">
                            <div class="absolute inset-2 rounded-t-[999px] rounded-b-xl border border-[#f7ecd9]/40"></div>
                            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#3a1509] to-transparent"></div>
                            <span class="relative text-[#e8a35f]">{!! $svg('scan', 'w-12 h-12 md:w-14 md:h-14') !!}</span>
                        </div>
                    </div>
                </div>

                <svg class="animate-sway absolute -bottom-1 right-[38%] w-8 h-16 text-[#2a0e05]/40 pointer-events-none hidden md:block" aria-hidden="true"><use href="#ranting"/></svg>
            </section>

            {{-- LANGKAH --}}
            <ol class="grid grid-cols-3 gap-2 sm:gap-3 animate-rise" style="animation-delay:.1s;">
                @foreach(['Pindai QR', 'Verifikasi Data', 'Konfirmasi Masuk'] as $i => $s)
                <li class="relative flex items-center gap-2 sm:gap-3 rounded-full border px-2.5 sm:px-4 py-2 transition-colors duration-300"
                    :class="step > {{ $i + 1 }} ? 'bg-[#4a1f10] border-[#4a1f10] text-[#f7ecd9]' : (step === {{ $i + 1 }} ? 'bg-[#c97b3d] border-[#c97b3d] text-white shadow-lg' : 'bg-[#fffaf0] border-[#e3cfae] text-[#8a5a44]')" :aria-current="step === {{ $i + 1 }} ? 'step' : null">
                    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full flex items-center justify-center text-[11px] font-black shrink-0 font-condensed" :class="step === {{ $i + 1 }} ? 'bg-[#f7ecd9] text-[#4a1f10]' : 'bg-[#f7ecd9]/20'">
                        <span x-show="step <= {{ $i + 1 }}">{{ $i + 1 }}</span><span x-show="step > {{ $i + 1 }}" x-cloak>{!! $svg('check', 'w-3.5 h-3.5') !!}</span>
                    </span>
                    <span class="text-[10px] sm:text-xs font-extrabold leading-tight">{{ $s }}</span>
                </li>
                @endforeach
            </ol>

            <div class="grid grid-cols-1 xl:grid-cols-2 gap-5 sm:gap-6 items-start">

                {{-- ===== KOLOM KIRI: SCANNER (BINGKAI GAPURA) ===== --}}
                <section class="relative animate-rise" style="animation-delay:.15s;">
                    <div class="absolute inset-0 translate-x-2 translate-y-2 rounded-t-[7rem] rounded-b-[2rem] border-2 border-[#c97b3d]/50 pointer-events-none" aria-hidden="true"></div>
                    <div class="relative rounded-t-[7rem] rounded-b-[2rem] bg-[#4a1f10] text-[#f7ecd9] overflow-hidden border border-[#c97b3d]/50 shadow-xl">
                        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <div class="absolute left-1/2 -top-24 -translate-x-1/2 w-72 h-72 rounded-full pointer-events-none" style="background:radial-gradient(circle,rgba(232,163,95,.4),transparent 70%);" aria-hidden="true"></div>

                        <div class="relative px-4 sm:px-8 pt-12 sm:pt-14 pb-5 sm:pb-7 flex flex-col items-center gap-4">
                            <div class="text-center">
                                <p class="flex items-center justify-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Kamera<span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span></p>
                                <h2 class="font-condensed font-black text-2xl sm:text-3xl leading-none mt-1">Arahkan QR ke sini</h2>
                            </div>

                            {{-- Area kamera --}}
                            <div class="relative w-full max-w-md" x-show="!cameraOff">
                                <div class="relative rounded-[1.4rem] bg-[#fffaf0] p-2 sm:p-3 border-2 border-[#e8a35f]/70">
                                    <div id="reader" class="w-full min-h-[14rem] rounded-2xl overflow-hidden"></div>
                                    {{-- Sudut bidik --}}
                                    <span class="absolute top-1 left-1 w-6 h-6 border-t-[3px] border-l-[3px] border-[#c97b3d] rounded-tl-xl pointer-events-none" aria-hidden="true"></span>
                                    <span class="absolute top-1 right-1 w-6 h-6 border-t-[3px] border-r-[3px] border-[#c97b3d] rounded-tr-xl pointer-events-none" aria-hidden="true"></span>
                                    <span class="absolute bottom-1 left-1 w-6 h-6 border-b-[3px] border-l-[3px] border-[#c97b3d] rounded-bl-xl pointer-events-none" aria-hidden="true"></span>
                                    <span class="absolute bottom-1 right-1 w-6 h-6 border-b-[3px] border-r-[3px] border-[#c97b3d] rounded-br-xl pointer-events-none" aria-hidden="true"></span>
                                </div>
                                <p class="text-[11px] text-[#f7ecd9]/75 font-semibold text-center mt-3">Posisikan kode QR di dalam kotak kamera di atas.</p>
                            </div>

                            {{-- Kamera nonaktif setelah scan berhasil --}}
                            <div x-show="cameraOff" x-cloak class="w-full max-w-md text-center py-8 px-4 rounded-[1.4rem] border border-dashed border-[#e8a35f]/60 bg-[#f7ecd9]/5">
                                <span class="pulse-ring mx-auto w-14 h-14 rounded-full bg-[#c97b3d] text-white flex items-center justify-center">{!! $svg('cam', 'w-6 h-6') !!}</span>
                                <p class="font-script text-xl text-[#e8a35f] mt-3">Kamera dijeda</p>
                                <p class="text-xs text-[#f7ecd9]/75 font-medium mt-1 mb-4">Scan berhasil. Nyalakan lagi untuk tamu berikutnya.</p>
                                <button type="button" @click="startScanningAgain()" class="btn-karamel px-6 rounded-full text-xs font-bold inline-flex items-center gap-2 cursor-pointer">{!! $svg('cam') !!} Nyalakan Kamera Lagi</button>
                            </div>

                            {{-- Unggah dari galeri --}}
                            <div class="w-full max-w-md pt-4 border-t border-[#f7ecd9]/20 flex flex-col items-center gap-2">
                                <div class="flex items-center gap-2 w-full" aria-hidden="true"><span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span><span class="w-1.5 h-1.5 rotate-45 bg-[#e8a35f]"></span><span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span></div>
                                <label class="w-full btn-coklat !bg-[#f7ecd9] !text-[#4a1f10] hover:!bg-white rounded-full px-5 text-xs font-bold flex items-center justify-center gap-2 cursor-pointer shadow-md">
                                    {!! $svg('image', 'w-4 h-4 text-[#c97b3d]') !!} <span>Unggah &amp; Scan QR dari Galeri</span>
                                    <input type="file" accept="image/*" @change="scanFromFile($event)" class="sr-only">
                                </label>
                            </div>
                        </div>
                    </div>
                    {{-- Elemen tersembunyi untuk membaca file gambar --}}
                    <div id="file-reader" class="hidden" aria-hidden="true"></div>
                </section>

                {{-- ===== KOLOM KANAN ===== --}}
                <section class="min-w-0">
                    {{-- Menunggu scan --}}
                    <div x-show="!showResultBox" class="relative overflow-hidden rounded-[1.8rem] bg-[#fffaf0] border border-[#c97b3d]/50 p-5 sm:p-7 animate-rise" style="animation-delay:.2s;">
                        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <svg class="animate-sway absolute -bottom-2 -right-1 w-12 h-24 text-[#4a1f10]/10 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                        <div class="relative">
                            <div class="flex items-center gap-2 mb-1.5"><span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Panduan Petugas</span><span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#c97b3d] to-transparent"></span></div>
                            <h3 class="font-condensed font-black text-3xl sm:text-4xl leading-none">Menunggu pemindaian</h3>
                            <p class="font-script text-[#8a5a44] text-lg mt-1">tiket tamu akan tampil di sini</p>

                            <ul class="mt-5 space-y-3">
                                @foreach([['Pindai QR di nota tamu', 'Minta tamu menunjukkan QR Code dari nota reservasi (layar HP atau cetak).'], ['Cek data & jadwal', 'Pastikan nama, unit villa, dan tanggal menginap sesuai.'], ['Konfirmasi masuk', 'Tekan tombol konfirmasi agar status tamu menjadi check-in.']] as $i => [$jd, $ket])
                                <li class="flex gap-3">
                                    <span class="w-8 h-8 rounded-full bg-[#4a1f10] text-[#e8a35f] font-condensed font-black flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                                    <div><p class="text-sm font-extrabold">{{ $jd }}</p><p class="text-xs text-[#8a5a44] font-medium leading-relaxed">{{ $ket }}</p></div>
                                </li>
                                @endforeach
                            </ul>
                            <div class="mt-5 flex items-start gap-2.5 rounded-2xl bg-[#f7ecd9] border border-[#e3cfae] px-3.5 py-3 text-[11px] font-semibold text-[#6b4a3a]">
                                <span class="text-[#c97b3d] shrink-0 mt-0.5">{!! $svg('warn', 'w-4 h-4') !!}</span>
                                <span>Tiket hanya berlaku pada rentang tanggal menginap. Di luar tanggal itu, sistem akan menolak check-in.</span>
                            </div>
                        </div>
                    </div>

                    {{-- Tiket hasil scan --}}
                    <div x-show="showResultBox" x-cloak x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                         class="relative rounded-[1.8rem] bg-[#fffaf0] border border-[#c97b3d]/60 shadow-[0_24px_50px_-20px_rgba(74,31,16,.5)] overflow-hidden">

                        <div class="relative bg-[#4a1f10] text-[#f7ecd9] text-center px-5 pt-7 pb-6">
                            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <div class="tumpal-karamel absolute top-0 left-0 right-0" aria-hidden="true"></div>
                            <p class="relative text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Tiket Verifikasi Check-In</p>
                            <h3 class="relative font-condensed font-black text-2xl sm:text-3xl leading-none mt-1">Kampoeng Ulin Cikidang</h3>
                            <p class="relative font-script text-[#e8a35f] text-base mt-0.5">Bukti resmi pemesanan &amp; layanan tamu</p>
                        </div>

                        <div class="relative px-5 sm:px-7 pt-5 pb-4">
                            <div class="stempel absolute top-4 right-3 sm:right-6 border-[3px] border-double border-[#2f7d4f] text-[#2f7d4f] rounded-lg px-2.5 py-0.5 font-condensed font-black text-base sm:text-lg tracking-widest bg-[#fffaf0]/80" aria-hidden="true">Terverifikasi</div>

                            <p class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-[#8a5a44]">Kode Booking</p>
                            <p class="font-mono font-black text-xl sm:text-2xl text-[#8b2611] break-all pr-24 sm:pr-28" x-text="scanData?.kode_booking"></p>

                            {{-- Jadwal --}}
                            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2 mt-4">
                                <div class="rounded-2xl bg-[#f7ecd9] border border-[#e3cfae] px-3 py-2.5 text-center min-w-0">
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Check-In</p>
                                    <p class="font-condensed font-black text-lg sm:text-xl leading-tight break-words" x-text="scanData?.checkin"></p>
                                </div>
                                <span class="w-9 h-9 rounded-full bg-[#c97b3d] text-white flex items-center justify-center text-[10px] font-black leading-none text-center shrink-0" x-text="scanData?.durasi"></span>
                                <div class="rounded-2xl bg-[#f7ecd9] border border-[#e3cfae] px-3 py-2.5 text-center min-w-0">
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Check-Out</p>
                                    <p class="font-condensed font-black text-lg sm:text-xl leading-tight break-words" x-text="scanData?.checkout"></p>
                                </div>
                            </div>

                            {{-- Rincian --}}
                            <dl class="mt-4 text-xs divide-y divide-[#e3cfae]">
                                <template x-for="r in rows" :key="r[0]">
                                    <div class="flex flex-col min-[420px]:flex-row min-[420px]:justify-between gap-0.5 min-[420px]:gap-4 py-2.5">
                                        <dt class="text-[#8a5a44] font-semibold shrink-0" x-text="r[0]"></dt>
                                        <dd class="font-bold min-[420px]:text-right break-words min-w-0" x-text="r[1]"></dd>
                                    </div>
                                </template>
                            </dl>
                        </div>

                        {{-- Garis sobekan tiket --}}
                        <div class="relative border-t-2 border-dashed border-[#d9bf94] mx-0" aria-hidden="true">
                            <span class="absolute -top-3 -left-3 w-6 h-6 rounded-full bg-[#f7ecd9] border border-[#c97b3d]/60"></span>
                            <span class="absolute -top-3 -right-3 w-6 h-6 rounded-full bg-[#f7ecd9] border border-[#c97b3d]/60"></span>
                        </div>

                        <div class="px-5 sm:px-7 pt-4 pb-6 space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Status Pembayaran</span>
                                <template x-if="scanData && scanData.status_pelunasan == 'belum_lunas'"><span class="px-3 py-1 rounded-full bg-[#c97b3d] text-white text-[11px] font-extrabold">BELUM LUNAS</span></template>
                                <template x-if="scanData && scanData.status_pelunasan != 'belum_lunas'"><span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-300 text-[11px] font-extrabold">LUNAS / BERHASIL</span></template>
                            </div>
                            <template x-if="scanData && scanData.status_pelunasan == 'belum_lunas'">
                                <div class="flex items-start gap-2.5 rounded-2xl bg-[#f7ecd9] border border-[#c97b3d]/60 px-3.5 py-2.5 text-[11px] font-bold text-[#8b2611]">{!! $svg('warn', 'w-4 h-4 shrink-0 mt-0.5') !!}<span>Tamu ini belum melunasi pembayaran. Periksa kembali sebelum mengonfirmasi masuk.</span></div>
                            </template>

                            <button type="button" @click="eksekusiCheckIn()" :disabled="confirming" class="btn-karamel w-full rounded-full text-xs sm:text-sm font-bold shadow-lg flex items-center justify-center gap-2 cursor-pointer">
                                <span x-show="!confirming" class="flex items-center gap-2">{!! $svg('check', 'w-5 h-5') !!} Konfirmasi Tamu Masuk Villa</span>
                                <span x-show="confirming" x-cloak>Sedang memproses…</span>
                            </button>
                            <button type="button" @click="startScanningAgain()" class="w-full text-xs font-bold text-[#8a5a44] hover:text-[#8b2611] py-2 cursor-pointer">Batalkan &amp; scan tiket lain</button>
                        </div>
                    </div>
                </section>
            </div>

            <p class="text-center text-[11px] text-[#8a5a44]/80 font-medium">&copy; {{ date('Y') }} Kampoeng Ulin Cikidang &bull; Panel Administrator</p>
        </main>
    </div>
</div>

<script>
    function scanner() {
        let qr = null; // di luar state Alpine agar objek pustaka tidak dibungkus proxy
        const SW = Swal.mixin({ confirmButtonColor: '#c97b3d', color: '#4a1f10', background: '#fffaf0' });
        const csrf = () => document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const PROCESS_URL = "{{ route('admin.villa.scanner.process') }}";
        const CONFIRM_URL = "{{ route('admin.villa.scanner.confirm', ':id') }}";

        return {
            sidebarOpen: false, isProcessing: false, scanData: null, showResultBox: false, cameraOff: false, confirming: false,

            get step() { return this.showResultBox ? (this.confirming ? 3 : 2) : 1; },
            get rows() {
                const d = this.scanData; if (!d) return [];
                return [['Nama Tamu', d.nama_pelanggan], ['Kontak (Email / No WA)', d.email + ' / ' + d.no_hp], ['Unit Villa Dipesan', d.nama_villa], ['Durasi Menginap', d.durasi]];
            },

            init() { this.initScanner(); },

            initScanner() {
                if (qr) return;
                try {
                    qr = new Html5QrcodeScanner('reader', {
                        fps: 10,
                        qrbox: (w, h) => { const s = Math.max(150, Math.floor(Math.min(w, h) * 0.7)); return { width: s, height: s }; },
                        rememberLastUsedCamera: true
                    });
                    qr.render((text) => this.onScanSuccess(text), () => {});
                    this.cameraOff = false;
                } catch (e) { console.log('Scanner sudah aktif atau gagal dimuat'); }
            },

            formatKodeBooking(id, rawCode) {
                if (!rawCode) return 'KUC-RES-' + String(id).padStart(5, '0');
                return 'KUC-' + rawCode.replace(/^KUC-/i, '').trim();
            },

            onScanSuccess(decodedText) {
                if (this.isProcessing) return;
                this.isProcessing = true;
                this.showResultBox = false;
                const jeda = () => setTimeout(() => { this.isProcessing = false; }, 2500); // cegah scan beruntun pada QR yang sama

                fetch(PROCESS_URL, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() }, body: JSON.stringify({ kode_booking: decodedText }) })
                .then(async (response) => {
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Terjadi kesalahan pada server (Status: ' + response.status + ')');
                    return data;
                })
                .then((result) => {
                    if (!result.success) { jeda(); SW.fire({ icon: 'error', title: 'Scan Gagal', text: result.message }); return; }
                    const data = result.data;

                    // --- VALIDASI TANGGAL CHECK-IN DI SISI CLIENT ---
                    const today = new Date(); today.setHours(0, 0, 0, 0);
                    const checkInDate = new Date(data.checkin); checkInDate.setHours(0, 0, 0, 0);
                    const checkOutDate = new Date(data.checkout); checkOutDate.setHours(0, 0, 0, 0);

                    if (today < checkInDate) {
                        jeda();
                        SW.fire({ icon: 'warning', title: 'Belum Waktunya Check-In!', html: `Jadwal check-in tamu ini adalah tanggal <b>${data.checkin}</b>.<br>Tamu belum dapat masuk villa hari ini.` });
                        return;
                    }
                    if (today > checkOutDate) {
                        jeda();
                        SW.fire({ icon: 'error', title: 'Masa Menginap Telah Lewat!', html: `Jadwal check-out tiket ini adalah tanggal <b>${data.checkout}</b>.<br>Tiket sudah kedaluwarsa.` });
                        return;
                    }
                    // ----------------------------------------------

                    this.isProcessing = false;
                    if (qr) {
                        qr.clear().then(() => { qr = null; this.cameraOff = true; }).catch((err) => console.error('Gagal menghentikan kamera:', err));
                    } else { this.cameraOff = true; }

                    data.kode_booking = this.formatKodeBooking(data.booking_id, data.kode_booking); // format KUC-RES-XXXXX
                    this.scanData = data;
                    this.showResultBox = true;
                    SW.fire({ icon: 'success', title: 'Scan Berhasil!', text: 'Data reservasi ditemukan.', timer: 2000, showConfirmButton: false });
                })
                .catch((error) => {
                    jeda();
                    console.error('Fetch Error:', error);
                    SW.fire({ icon: 'error', title: 'Scan Gagal', text: error.message || 'Gagal terhubung ke server.' });
                });
            },

            scanFromFile(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new Html5Qrcode('file-reader');
                reader.scanFile(file, true)
                    .then((decodedText) => { reader.clear(); this.onScanSuccess(decodedText); })
                    .catch(() => SW.fire({ icon: 'error', title: 'Gagal Membaca File', text: 'QR Code tidak ditemukan pada gambar yang dipilih. Pastikan gambar jelas.' }));
                event.target.value = '';
            },

            startScanningAgain() {
                this.showResultBox = false; this.scanData = null; this.cameraOff = false; this.isProcessing = false;
                if (qr) { qr.clear().catch(() => {}); qr = null; }
                this.$nextTick(() => this.initScanner());
            },

            eksekusiCheckIn() {
                if (!this.scanData || this.confirming) return;
                this.confirming = true;
                fetch(CONFIRM_URL.replace(':id', this.scanData.booking_id), { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() } })
                .then((response) => response.json())
                .then((result) => {
                    this.confirming = false;
                    if (result.success) { SW.fire({ icon: 'success', title: 'Check-In Sukses!', text: result.message }).then(() => this.startScanningAgain()); }
                    else { SW.fire({ icon: 'error', title: 'Gagal', text: result.message }); }
                })
                .catch(() => { this.confirming = false; SW.fire({ icon: 'error', title: 'Eror', text: 'Gagal mengeksekusi konfirmasi ke server.' }); });
            }
        };
    }
</script>
</body>
</html>