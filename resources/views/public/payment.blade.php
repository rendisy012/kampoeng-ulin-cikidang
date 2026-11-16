<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Kampoeng Ulin Cikidang</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts (sama dengan halaman villa) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">

    {{-- Midtrans Snap JS (Dinamis Sandbox / Production) --}}
    <script 
        src="{{ env('MIDTRANS_IS_PRODUCTION', false) ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" 
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
    </script>

    <style>
        :root {
            --coklat-tua: #4a1f10; --coklat: #6b2a14; --krem: #f7ecd9; --krem-muda: #fffaf0;
            --bata: #8b2611; --karamel: #c97b3d; --karamel-muda: #e8a35f; --karamel-tua: #b8692c;
            --muted: #8a5a44; --border: #e3cfae;
        }
        html { -webkit-text-size-adjust: 100%; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--krem); color: var(--coklat-tua); }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }
        [x-cloak] { display: none !important; }

        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.08' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.22'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .tumpal-karamel {
            height: 10px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='10'%3E%3Cpath d='M0 10h20L10 0z' fill='%23c97b3d' fill-opacity='.7'/%3E%3C/svg%3E") repeat-x 0 0 / 20px 10px;
        }
        .tumpal-bawah {
            height: 14px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='28' height='14'%3E%3Cpath d='M0 0h28L14 14z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 28px 14px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74,31,16,.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        /* Tombol */
        .btn-karamel { background: var(--karamel); color: #fff; transition: background .2s ease, transform .15s ease, box-shadow .2s ease; min-height: 52px; }
        .btn-karamel:hover:not(:disabled) { background: var(--karamel-tua); transform: translateY(-1px); }
        .btn-karamel:active:not(:disabled) { transform: scale(.98); }
        .btn-karamel:disabled { opacity: .75; cursor: wait; }
        .btn-karamel:focus-visible, a:focus-visible { outline: 3px solid var(--karamel-muda); outline-offset: 3px; }
        .btn-shine { position: relative; overflow: hidden; }
        .btn-shine::after {
            content: ''; position: absolute; top: 0; bottom: 0; width: 40%; left: -60%;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.35), transparent);
            animation: shine 3.6s ease-in-out infinite;
        }

        /* Animasi */
        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes bob { 0%,100% { transform: translateY(0) rotate(45deg); } 50% { transform: translateY(-10px) rotate(45deg); } }
        @keyframes sway { 0%,100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
        @keyframes floatY { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @keyframes rise { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: none; } }
        @keyframes twinkle { 0%,100% { opacity: .1; transform: translate(0,0) scale(.8); } 50% { opacity: .95; transform: translate(6px,-16px) scale(1.2); } }
        @keyframes shine { 0%,60% { left: -60%; } 100% { left: 130%; } }
        @keyframes pulseRing { 0% { box-shadow: 0 0 0 0 rgba(201,123,61,.55); } 100% { box-shadow: 0 0 0 16px rgba(201,123,61,0); } }
        @keyframes toastIn { from { opacity: 0; transform: translate(-50%, 20px) scale(.96); } to { opacity: 1; transform: translate(-50%, 0) scale(1); } }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-float { animation: floatY 6s ease-in-out infinite; }
        .animate-rise { animation: rise .9s cubic-bezier(.16,1,.3,1) both; }
        .animate-twinkle { animation: twinkle 5s ease-in-out infinite; }
        .pulse-ring { animation: pulseRing 2.2s ease-out infinite; }
        .toast { animation: toastIn .4s cubic-bezier(.16,1,.3,1) both; }

        .spinner { width: 18px; height: 18px; border: 2.5px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 50%; animation: spinSlow .8s linear infinite; }

        /* Garis sobekan tiket */
        .tiket-sobek { position: relative; border-top: 2px dashed var(--border); }
        .tiket-sobek::before, .tiket-sobek::after {
            content: ''; position: absolute; top: -11px; width: 20px; height: 20px; border-radius: 50%; background: var(--krem);
            border: 1px solid var(--border);
        }
        .tiket-sobek::before { left: -10px; clip-path: inset(0 0 0 50%); }
        .tiket-sobek::after { right: -10px; clip-path: inset(0 50% 0 0); }

        @media (prefers-reduced-motion: reduce) {
            .animate-rise, .animate-float, .animate-twinkle, .animate-spin-slow, .animate-bob, .animate-sway, .pulse-ring, .btn-shine::after, .toast { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen antialiased overflow-x-hidden">

{{-- SPRITE ORNAMEN: ranting daun --}}
<svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
    <defs>
        <symbol id="ranting" viewBox="0 0 64 120">
            <path d="M32 118C30 80 34 40 32 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M32 100Q10 96 4 78Q26 80 32 100Z" fill="currentColor"/>
            <path d="M32 84Q54 80 60 62Q38 64 32 84Z" fill="currentColor"/>
            <path d="M32 66Q10 62 4 44Q26 46 32 66Z" fill="currentColor"/>
            <path d="M32 50Q54 46 60 28Q38 30 32 50Z" fill="currentColor"/>
            <path d="M32 34Q16 30 12 16Q28 18 32 34Z" fill="currentColor"/>
            <path d="M32 22Q44 18 48 8Q36 10 32 22Z" fill="currentColor"/>
        </symbol>
    </defs>
</svg>

@php
    $villaImg = null;
    if (!empty($reservation->villa->image)) {
        $villaImg = Str::startsWith($reservation->villa->image, 'http') ? $reservation->villa->image : asset('storage/' . $reservation->villa->image);
    }
@endphp

<div class="relative min-h-screen flex flex-col overflow-hidden">

    {{-- ORNAMEN LATAR --}}
    <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
        <div class="absolute top-[8%] -left-24 w-56 h-56 sm:w-80 sm:h-80 rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute top-[11%] -left-12 w-36 h-36 sm:w-52 sm:h-52 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[45%] -right-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background: rgba(201,123,61,.09);"></div>
        <div class="absolute bottom-[6%] -left-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background: rgba(74,31,16,.05);"></div>
        <div class="orn-dots absolute top-[14%] right-2 sm:right-10 w-24 h-24 sm:w-44 sm:h-44 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute bottom-[12%] left-2 sm:left-10 w-24 h-24 sm:w-44 sm:h-44 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>
        <span class="animate-bob absolute top-[22%] right-[6%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[48%] left-[4%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[70%] right-[7%] w-3 h-3 bg-[#4a1f10]/20" style="animation-delay:2s;"></span>
        <span class="animate-bob absolute top-[86%] left-[9%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
        <span class="animate-twinkle absolute top-[30%] left-[12%] w-1.5 h-1.5 rounded-full bg-[#c97b3d]"></span>
        <span class="animate-twinkle absolute top-[55%] right-[14%] w-1.5 h-1.5 rounded-full bg-[#c97b3d]" style="animation-delay:1.6s;"></span>
        <span class="animate-twinkle absolute top-[18%] left-[60%] w-1 h-1 rounded-full bg-[#8b2611]" style="animation-delay:2.4s;"></span>
    </div>

    {{-- ==================== NAVBAR ==================== --}}
    <header class="relative bg-[#4a1f10] text-[#f7ecd9] z-20">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-4 sm:py-5 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3">
                <span class="relative w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <span class="font-condensed font-extrabold text-xl sm:text-[28px] leading-[0.9] tracking-tight">KAMPOENG<br>ULIN</span>
            </a>
            <span class="flex items-center gap-2 text-[10px] sm:text-xs font-bold px-3 py-1.5 rounded-full border border-[#f7ecd9]/40 bg-[#f7ecd9]/10">
                <svg class="w-3.5 h-3.5 text-[#e8a35f]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Pembayaran Aman
            </span>
        </div>
        <div class="tumpal-karamel absolute -bottom-px left-0 right-0" aria-hidden="true"></div>
    </header>

    {{-- ==================== KONTEN ==================== --}}
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-10 sm:py-14">
        <div class="relative w-full max-w-md">

            {{-- Lencana berputar --}}
            <div class="absolute -top-6 -right-3 sm:-top-8 sm:-right-10 w-20 h-20 sm:w-28 sm:h-28 z-30 drop-shadow-xl animate-float" style="animation-delay:.8s;">
                <svg viewBox="0 0 120 120" class="absolute inset-0 w-full h-full animate-spin-slow" style="animation-duration:24s;" aria-hidden="true">
                    <defs><path id="lingkar-teks" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs>
                    <circle cx="60" cy="60" r="58" fill="#c97b3d"/>
                    <circle cx="60" cy="60" r="54" fill="none" stroke="#f7ecd9" stroke-opacity=".55" stroke-dasharray="2 4"/>
                    <text font-size="10" font-weight="800" fill="#3a1509" textLength="270" lengthAdjust="spacing" font-family="Plus Jakarta Sans, sans-serif">
                        <textPath href="#lingkar-teks">BAYAR AMAN • TERPERCAYA • CIKIDANG • </textPath>
                    </text>
                </svg>
                <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-5 h-10 sm:w-7 sm:h-12 text-[#3a1509]" aria-hidden="true"><use href="#ranting"/></svg>
            </div>

            {{-- Bayangan bingkai --}}
            <div class="absolute inset-0 translate-x-2.5 translate-y-2.5 rounded-[2rem] border-2 border-[#c97b3d]/60" aria-hidden="true"></div>

            {{-- KARTU UTAMA --}}
            <div class="animate-rise relative rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/50 overflow-hidden shadow-[0_30px_60px_-20px_rgba(74,31,16,0.5)]">

                {{-- Kepala: gapura + matahari --}}
                <div class="relative bg-[#4a1f10] text-[#f7ecd9] text-center px-6 pt-9 pb-14 overflow-hidden"
                     style="background: radial-gradient(22rem 14rem at 50% 0%, rgba(201,123,61,.45), transparent 65%), linear-gradient(180deg, #4a1f10, #3a1509);">
                    <div class="pola-kawung absolute inset-0 opacity-80 pointer-events-none" aria-hidden="true"></div>
                    <div class="tumpal-karamel absolute top-0 left-0 right-0" aria-hidden="true"></div>
                    <span class="animate-twinkle absolute top-[28%] left-[10%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" aria-hidden="true"></span>
                    <span class="animate-twinkle absolute top-[50%] right-[12%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.4s;" aria-hidden="true"></span>
                    <svg class="animate-sway absolute bottom-0 left-2 w-9 h-[4.5rem] text-[#2a0e05]/60 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                    <svg class="animate-sway absolute bottom-0 right-2 w-9 h-[4.5rem] text-[#2a0e05]/60 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

                    <div class="relative flex items-center justify-center gap-2.5 mb-3">
                        <span class="h-px w-8 sm:w-12 bg-gradient-to-l from-[#c97b3d] to-transparent"></span>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Satu Langkah Lagi</span>
                        <span class="h-px w-8 sm:w-12 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                    </div>
                    <h1 class="relative">
                        <span class="block font-condensed font-black leading-[0.9] text-5xl sm:text-6xl">Selesaikan</span>
                        <span class="block font-script text-[#e8a35f] text-3xl sm:text-4xl leading-tight -mt-0.5">pembayaranmu</span>
                    </h1>
                </div>

                {{-- Gambar villa melengkung, menimpa kepala --}}
                <div class="relative -mt-9 flex justify-center z-10">
                    <div class="relative">
                        <span class="absolute -inset-2 rounded-full border-2 border-dashed border-[#c97b3d]/70 animate-spin-slow" aria-hidden="true"></span>
                        <div class="relative w-[4.5rem] h-[4.5rem] sm:w-20 sm:h-20 rounded-full overflow-hidden border-4 border-[#f7ecd9] bg-[#6b2a14] shadow-xl flex items-center justify-center">
                            @if($villaImg)
                                <img src="{{ $villaImg }}" alt="{{ $reservation->villa->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-8 h-8 text-[#e8a35f]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-8 pt-4 pb-6 sm:pb-8 space-y-5">

                    <p class="text-center text-xs sm:text-[13px] text-[#8a5a44] font-medium leading-relaxed max-w-xs mx-auto">
                        Pilih metode yang paling nyaman: QRIS, transfer Virtual Account bank, atau e-wallet.
                    </p>

                    {{-- RINGKASAN PESANAN (gaya tiket) --}}
                    <div class="relative overflow-hidden rounded-2xl bg-[#f7ecd9]/70 border border-[#e3cfae]">
                        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <span class="absolute top-0 left-0 w-1.5 h-full bg-[#c97b3d]" aria-hidden="true"></span>

                        <div class="relative pl-5 pr-4 pt-4 pb-4 space-y-3">
                            <p class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span> Ringkasan Pesanan
                            </p>

                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-8 h-8 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    </span>
                                    <span class="text-xs font-bold text-[#8a5a44]">Villa</span>
                                </div>
                                <span class="font-condensed text-lg font-extrabold text-[#4a1f10] text-right leading-tight">{{ $reservation->villa->name }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                                    </span>
                                    <span class="text-xs font-bold text-[#8a5a44]">Durasi menginap</span>
                                </div>
                                <span class="text-sm font-extrabold text-[#4a1f10]">{{ $reservation->nights }} Malam</span>
                            </div>
                        </div>

                        <div class="tiket-sobek"></div>

                        <div class="relative pl-5 pr-4 py-4 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Total tagihan</p>
                                <p class="font-condensed font-black text-3xl sm:text-4xl leading-none text-[#4a1f10] mt-1">
                                    <span class="text-base sm:text-lg text-[#8b2611] mr-0.5">Rp</span>{{ number_format($reservation->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                            <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#4a1f10] text-[#f7ecd9] text-[10px] font-bold">
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#e8a35f] animate-pulse"></span> Menunggu
                            </span>
                        </div>
                    </div>

                    {{-- TOMBOL BAYAR --}}
                    <button id="pay-button" type="button"
                            class="btn-karamel btn-shine pulse-ring w-full px-6 py-3.5 rounded-full text-xs sm:text-[13px] font-bold uppercase tracking-wider shadow-xl flex items-center justify-center gap-2.5">
                        <span id="pay-spinner" class="spinner hidden" aria-hidden="true"></span>
                        <svg id="pay-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <span id="pay-label">Pilih Metode &amp; Bayar</span>
                    </button>

                    {{-- Chip kepercayaan --}}
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        @foreach(['QRIS', 'Virtual Account', 'E-Wallet'] as $m)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#f7ecd9] text-[#4a1f10] border border-[#e3cfae] text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>{{ $m }}
                        </span>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        <span class="w-2 h-2 rotate-45 bg-[#4a1f10]"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
                    </div>

                    <a href="{{ route('villas.index') }}" class="flex items-center justify-center gap-1.5 text-xs font-bold text-[#8a5a44] hover:text-[#8b2611] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Batalkan &amp; kembali ke beranda
                    </a>
                </div>

                <div class="tumpal-bawah" aria-hidden="true"></div>
            </div>

            <p class="relative text-center text-[11px] text-[#8a5a44] font-medium mt-6">
                Pembayaran diproses oleh Midtrans dan terenkripsi.
            </p>
        </div>
    </main>

    {{-- Perbukitan dekoratif di dasar --}}
    <svg class="relative z-0 w-full h-16 sm:h-24 pointer-events-none -mb-px" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#c97b3d" fill-opacity="0.35" d="M0,70C200,30 360,40 540,70C720,100 860,30 1040,45C1220,60 1330,90 1440,60L1440,120L0,120Z"/>
        <path fill="#4a1f10" d="M0,95C240,65 420,90 640,98C860,106 1040,72 1240,85C1340,92 1400,92 1440,88L1440,120L0,120Z"/>
    </svg>

    <footer class="relative bg-[#4a1f10] text-[#f7ecd9]/60 text-center text-[11px] py-4 -mt-px">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <p class="relative">&copy; {{ date('Y') }} Kampoeng Ulin Cikidang. Hak Cipta Dilindungi.</p>
    </footer>

    {{-- TOAST status pembayaran --}}
    <div id="toast" class="hidden toast fixed bottom-6 left-1/2 z-50 w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d]/60 shadow-2xl px-4 py-3 flex items-center gap-3" role="status" aria-live="polite">
        <span id="toast-icon" class="w-9 h-9 rounded-full bg-[#c97b3d] text-white flex items-center justify-center shrink-0 text-base font-black"></span>
        <p id="toast-text" class="text-xs font-semibold leading-snug"></p>
    </div>
</div>

<script type="text/javascript">
    (function () {
        var btn = document.getElementById('pay-button');
        var label = document.getElementById('pay-label');
        var spinner = document.getElementById('pay-spinner');
        var icon = document.getElementById('pay-icon');
        var toast = document.getElementById('toast');
        var toastText = document.getElementById('toast-text');
        var toastIcon = document.getElementById('toast-icon');
        var toastTimer;
        var profileUrl = "{{ route('user.profile') }}";

        function setLoading(on) {
            btn.disabled = on;
            spinner.classList.toggle('hidden', !on);
            icon.classList.toggle('hidden', on);
            label.textContent = on ? 'Membuka pembayaran…' : 'Pilih Metode & Bayar';
        }

        function showToast(text, symbol, bg) {
            toastText.textContent = text;
            toastIcon.textContent = symbol;
            toastIcon.style.background = bg || '#c97b3d';
            toast.classList.remove('hidden');
            toast.style.animation = 'none'; void toast.offsetWidth; toast.style.animation = '';
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () { toast.classList.add('hidden'); }, 4500);
        }

        function goProfile() { setTimeout(function () { window.location.href = profileUrl; }, 1600); }

        btn.onclick = function () {
            setLoading(true);
            snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    showToast('Pembayaran berhasil! Mengalihkan ke profil…', '✓', '#2f7d4f');
                    goProfile();
                },
                onPending: function (result) {
                    showToast('Menunggu pembayaran Anda. Mengalihkan ke profil…', '…');
                    goProfile();
                },
                onError: function (result) {
                    console.log(result);
                    setLoading(false);
                    showToast('Pembayaran gagal. Silakan coba lagi.', '!', '#8b2611');
                },
                onClose: function () {
                    setLoading(false);
                    showToast('Anda menutup popup sebelum pembayaran selesai.', 'i');
                }
            });
        };
    })();
</script>

</body>
</html>