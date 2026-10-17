<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas & Pilihan Villa - Kampoeng Ulin Cikidang</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts (sama dengan halaman restoran) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">

    <noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>

    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
            --karamel-muda: #e8a35f;
            --karamel-tua: #b8692c;
            --ink: #4a1f10;
            --muted: #8a5a44;
            --border: #e3cfae;
        }
        html { -webkit-text-size-adjust: 100%; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--krem); color: var(--ink); }
        img { max-width: 100%; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }

        /* ===== Tombol ===== */
        .btn-karamel {
            background: var(--karamel);
            color: #fff;
            transition: background .2s ease, transform .15s ease;
            min-height: 44px;
        }
        .btn-karamel:hover { background: var(--karamel-tua); transform: translateY(-1px); }
        .btn-karamel:active { transform: scale(0.97); }
        .btn-outline-light {
            background: rgba(247, 236, 217, 0.08);
            border: 1px solid rgba(247, 236, 217, 0.5);
            color: var(--krem);
            transition: background .2s ease;
            min-height: 44px;
        }
        .btn-outline-light:hover { background: rgba(247, 236, 217, 0.18); }
        .pil-garis { border: 1px solid currentColor; border-radius: 9999px; padding: 3px 14px; font-size: 11px; letter-spacing: .04em; text-transform: uppercase; opacity: .85; }

        /* ===== Kartu krem ===== */
        .card-krem {
            background: #fffaf0;
            border: 1px solid var(--border);
            border-radius: 1.4rem;
        }

        /* ===== ORNAMEN ===== */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.09' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.25'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .tumpal-atas {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-bawah {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 0h32L16 16z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-karamel {
            height: 10px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='10'%3E%3Cpath d='M0 10h20L10 0z' fill='%23c97b3d' fill-opacity='.55'/%3E%3C/svg%3E") repeat-x 0 0 / 20px 10px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes bob {
            0%, 100% { transform: translateY(0) rotate(45deg); }
            50% { transform: translateY(-10px) rotate(45deg); }
        }
        @keyframes sway {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }

        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.in { opacity: 1; transform: none; }

        /* ===== Media / Villa ===== */
        .media-frame img, .villa-card img { transition: transform .7s cubic-bezier(.16,1,.3,1); }
        .group:hover .media-frame img, .group:hover .villa-card img { transform: scale(1.06); }
        .media-overlay {
            background: linear-gradient(180deg, rgba(74,31,16,0) 0%, rgba(74,31,16,.2) 45%, rgba(74,31,16,.94) 100%);
        }
        .villa-overlay {
            background: linear-gradient(180deg, rgba(74,31,16,0) 0%, rgba(74,31,16,.08) 35%, rgba(74,31,16,.6) 62%, rgba(74,31,16,.96) 100%);
        }

        @keyframes rise { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: none; } }
        @keyframes floatY { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes twinkle {
            0%, 100% { opacity: .1; transform: translate(0, 0) scale(.8); }
            50% { opacity: .95; transform: translate(6px, -16px) scale(1.2); }
        }
        .animate-rise { animation: rise .9s cubic-bezier(.16,1,.3,1) both; }
        .animate-float { animation: floatY 6s ease-in-out infinite; }
        .animate-twinkle { animation: twinkle 5s ease-in-out infinite; }
        .teks-garis { -webkit-text-stroke: 1px rgba(247, 236, 217, .09); color: transparent; }

        @media (prefers-reduced-motion: reduce) {
            .animate-rise, .animate-float, .animate-twinkle { animation: none !important; }
            .animate-spin-slow, .animate-bob, .animate-sway { animation: none !important; }
            .reveal { opacity: 1; transform: none; transition: none; }
            html { scroll-behavior: auto; }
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
    $heroFacility = collect($facilities ?? [])->first();
    $heroVilla = collect($villas ?? [])->first();
    $heroImageUrl = null;
    if ($heroFacility) {
        $heroImageUrl = asset('storage/' . $heroFacility->image);
    } elseif ($heroVilla) {
        $heroImageUrl = Str::startsWith($heroVilla->image, 'http') ? $heroVilla->image : asset('storage/' . $heroVilla->image);
    }

    // Data tambahan untuk hero
    $villaList = collect($villas ?? [])->values();
    $jumlahVilla = $villaList->count();
    $jumlahFasilitas = collect($facilities ?? [])->count();
    $minHarga = $villaList->pluck('weekday_price')->filter()->min();
    $urlGambar = function ($v) {
        if (!$v || empty($v->image)) { return null; }
        return Str::startsWith($v->image, 'http') ? $v->image : asset('storage/' . $v->image);
    };
    $heroUtama = $urlGambar($villaList->first()) ?? $heroImageUrl;
    $heroThumb1 = $urlGambar($villaList->get(1));
    $heroThumb2 = $urlGambar($villaList->get(2));
@endphp

<div class="relative overflow-hidden">

    {{-- ORNAMEN LATAR (di belakang konten) --}}
    <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
        <div class="absolute top-[26%] -left-24 w-56 h-56 sm:w-80 sm:h-80 rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute top-[28%] -left-12 w-36 h-36 sm:w-52 sm:h-52 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[50%] -right-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background: rgba(201,123,61,0.09);"></div>
        <div class="absolute top-[53%] -right-12 w-40 h-40 sm:w-64 sm:h-64 rounded-full border-2 border-[#4a1f10]/10"></div>
        <div class="absolute bottom-[8%] -left-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background: rgba(74,31,16,0.05);"></div>
        <div class="orn-dots absolute top-[34%] right-2 sm:right-10 w-24 h-24 sm:w-44 sm:h-44 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute top-[70%] left-2 sm:left-10 w-24 h-24 sm:w-44 sm:h-44 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>
        <span class="animate-bob absolute top-[24%] right-[5%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[46%] left-[4%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[66%] right-[6%] w-3 h-3 bg-[#4a1f10]/20" style="animation-delay:2s;"></span>
        <span class="animate-bob absolute top-[84%] left-[8%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
    </div>

    {{-- ==================== 1. NAVBAR ==================== --}}
    <header class="relative bg-[#4a1f10] text-[#f7ecd9] z-20">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-8 lg:px-10 py-4 sm:py-5 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 sm:gap-3">
                <span class="relative w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <span class="font-condensed font-extrabold text-xl sm:text-[28px] leading-[0.9] tracking-tight">
                    KAMPOENG<br>ULIN
                </span>
            </a>

            <a href="{{ url('/') }}" class="btn-outline-light px-4 py-2 rounded-full text-[11px] sm:text-xs font-bold flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali</span>
            </a>
        </div>
    </header>

    {{-- ==================== 2. HERO ==================== --}}
    <section id="beranda" class="relative z-10 overflow-hidden text-[#f7ecd9]"
             style="background:
                radial-gradient(48rem 30rem at 82% 22%, rgba(201,123,61,.38), transparent 62%),
                radial-gradient(36rem 26rem at 0% 90%, rgba(139,38,17,.5), transparent 62%),
                linear-gradient(180deg, #4a1f10 0%, #3a1509 100%);">
        <div class="pola-kawung absolute inset-0 opacity-70 pointer-events-none" aria-hidden="true"></div>

        {{-- Tulisan besar samar di latar --}}
        <p class="teks-garis font-condensed font-black absolute left-3 bottom-20 sm:bottom-28 leading-none select-none pointer-events-none whitespace-nowrap" style="font-size: clamp(5rem, 22vw, 13rem);" aria-hidden="true">Cikidang</p>

        {{-- Kunang-kunang --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <span class="animate-twinkle absolute top-[18%] left-[8%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]"></span>
            <span class="animate-twinkle absolute top-[34%] left-[44%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.3s;"></span>
            <span class="animate-twinkle absolute top-[12%] left-[56%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" style="animation-delay:2.1s;"></span>
            <span class="animate-twinkle absolute top-[58%] left-[4%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:.7s;"></span>
            <span class="animate-twinkle absolute top-[46%] right-[6%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" style="animation-delay:3s;"></span>
            <span class="animate-twinkle absolute top-[22%] right-[26%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.8s;"></span>
        </div>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 pt-8 sm:pt-12 lg:pt-16 pb-44 sm:pb-52 lg:pb-56 grid lg:grid-cols-[1.05fr_0.95fr] gap-12 lg:gap-8 items-center">

            {{-- ===== KIRI: TEKS ===== --}}
            <div class="relative z-20 max-w-2xl">
                <div class="animate-rise flex items-center gap-2.5 mb-4 sm:mb-5">
                    <span class="relative w-8 h-8 flex items-center justify-center shrink-0" aria-hidden="true">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#e8a35f] animate-spin-slow"></span>
                        <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                    </span>
                    <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Wisata Alam Cikidang</span>
                    <span class="h-px w-8 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>

                <h1 class="animate-rise" style="animation-delay:.1s;">
                    <span class="block font-condensed font-black leading-[0.86] text-[#f7ecd9]" style="font-size: clamp(3.4rem, 13vw, 7.4rem);">Menginap</span>
                    <span class="block font-script text-[#e8a35f] leading-tight -mt-1 sm:-mt-2" style="font-size: clamp(2rem, 8vw, 4rem);">di pelukan alam</span>
                </h1>

                <div class="animate-rise flex items-center gap-2 mt-4 sm:mt-5" style="animation-delay:.18s;" aria-hidden="true">
                    <span class="h-[3px] w-14 rounded-full bg-[#c97b3d]"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                    <span class="w-1.5 h-1.5 rotate-45 border border-[#e8a35f]"></span>
                </div>

                <p class="animate-rise text-[#f7ecd9]/80 text-sm sm:text-base md:text-lg mt-4 sm:mt-5 max-w-xl font-medium leading-relaxed" style="animation-delay:.25s;">
                    Villa asri di tengah rindangnya Cikidang. Fasilitas lengkap, suasana tenang, dan udara sejuk yang membuat liburan terasa lebih berkesan.
                </p>

                <div class="animate-rise flex flex-wrap items-center gap-3 mt-6 sm:mt-8" style="animation-delay:.32s;">
                    <a href="#villa" class="btn-karamel px-7 sm:px-9 py-3 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider shadow-xl flex items-center gap-2">
                        Lihat Villa
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#fasilitas" class="btn-outline-light px-7 sm:px-9 py-3 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider flex items-center">
                        Fasilitas
                    </a>
                </div>

                {{-- Statistik --}}
                <div class="animate-rise flex items-center gap-4 sm:gap-7 mt-8 sm:mt-10" style="animation-delay:.4s;">
                    <div>
                        <p class="font-condensed font-black text-3xl sm:text-4xl leading-none text-[#e8a35f]">{{ $jumlahVilla }}<span class="text-[#f7ecd9]/60">+</span></p>
                        <p class="text-[9px] sm:text-[10px] uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Pilihan Villa</p>
                    </div>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <div>
                        <p class="font-condensed font-black text-3xl sm:text-4xl leading-none text-[#e8a35f]">{{ $jumlahFasilitas }}<span class="text-[#f7ecd9]/60">+</span></p>
                        <p class="text-[9px] sm:text-[10px] uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Fasilitas</p>
                    </div>
                    @if($minHarga)
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] hidden min-[420px]:block" aria-hidden="true"></span>
                    <div class="hidden min-[420px]:block">
                        <p class="font-condensed font-black text-3xl sm:text-4xl leading-none text-[#e8a35f]">{{ number_format($minHarga / 1000, 0, ',', '.') }}K</p>
                        <p class="text-[9px] sm:text-[10px] uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Mulai / Malam</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ===== KANAN: GERBANG LENGKUNG (GAPURA) ===== --}}
            <div class="relative z-20 mx-auto w-full max-w-[19rem] sm:max-w-sm lg:max-w-none lg:ml-auto lg:mr-4 lg:w-[25rem] xl:w-[28rem] animate-rise" style="animation-delay:.2s;">

                {{-- Matahari: lingkaran berlapis --}}
                <div class="absolute left-1/2 top-[14%] -translate-x-1/2 w-[135%] aspect-square rounded-full pointer-events-none"
                     style="background: radial-gradient(circle, rgba(232,163,95,.42) 0%, rgba(201,123,61,.16) 45%, transparent 70%);" aria-hidden="true"></div>
                <div class="absolute left-1/2 top-[16%] -translate-x-1/2 w-[122%] aspect-square rounded-full border-[3px] border-[#c97b3d]/30 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute left-1/2 top-[22%] -translate-x-1/2 w-[106%] aspect-square rounded-full border-2 border-dashed border-[#e8a35f]/45 animate-spin-slow pointer-events-none" aria-hidden="true"></div>

                {{-- Bingkai lengkung --}}
                <div class="relative aspect-[4/5]">
                    <div class="absolute inset-0 translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 rounded-t-[999px] rounded-b-[2rem] border-2 border-[#c97b3d]/70" aria-hidden="true"></div>

                    <div class="relative h-full rounded-t-[999px] rounded-b-[2rem] overflow-hidden border-[6px] border-[#f7ecd9] shadow-[0_30px_60px_-15px_rgba(0,0,0,0.6)] bg-[#6b2a14]">
                        @if($heroUtama)
                        <img src="{{ $heroUtama }}" alt="Kampoeng Ulin Cikidang" class="absolute inset-0 w-full h-full object-cover">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/85 via-transparent to-[#e8a35f]/10"></div>
                        <div class="absolute inset-2 rounded-t-[999px] rounded-b-[1.3rem] border border-[#f7ecd9]/40 pointer-events-none"></div>

                        {{-- Tulisan di dasar lengkung --}}
                        <div class="absolute inset-x-0 bottom-0 pb-4 sm:pb-5 text-center">
                            <div class="flex items-center justify-center gap-1.5 mb-1" aria-hidden="true">
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#e8a35f]"></span>
                                <span class="w-2 h-2 rotate-45 bg-[#f7ecd9]"></span>
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#e8a35f]"></span>
                            </div>
                            <p class="font-condensed font-extrabold text-lg sm:text-xl tracking-wide text-[#f7ecd9]">Kampoeng Ulin</p>
                        </div>
                    </div>

                    {{-- Lencana teks berputar --}}
                    <div class="absolute -top-3 -left-4 sm:-top-5 sm:-left-10 w-24 h-24 sm:w-32 sm:h-32 z-30 drop-shadow-xl">
                        <svg viewBox="0 0 120 120" class="absolute inset-0 w-full h-full animate-spin-slow" style="animation-duration: 24s;" aria-hidden="true">
                            <defs><path id="lingkar-teks" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs>
                            <circle cx="60" cy="60" r="58" fill="#c97b3d"/>
                            <circle cx="60" cy="60" r="54" fill="none" stroke="#f7ecd9" stroke-opacity=".55" stroke-dasharray="2 4"/>
                            <text font-size="10" font-weight="800" fill="#3a1509" textLength="270" lengthAdjust="spacing" font-family="Plus Jakarta Sans, sans-serif">
                                <textPath href="#lingkar-teks">VILLA ASRI • CIKIDANG • SUKABUMI • </textPath>
                            </text>
                        </svg>
                        <svg class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-6 h-12 sm:w-8 sm:h-14 text-[#3a1509]" aria-hidden="true"><use href="#ranting"/></svg>
                    </div>

                    {{-- Kartu harga melayang --}}
                    @if($minHarga)
                    <div class="animate-float absolute bottom-10 -left-5 sm:bottom-12 sm:-left-12 z-30 bg-[#f7ecd9] text-[#4a1f10] rounded-2xl pl-3 pr-4 py-2.5 shadow-[0_18px_30px_-10px_rgba(0,0,0,0.55)] flex items-center gap-2.5 border border-[#c97b3d]/50">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </span>
                        <span class="leading-tight">
                            <span class="block text-[9px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44]">Mulai dari</span>
                            <span class="block font-condensed font-black text-lg sm:text-xl">Rp {{ number_format($minHarga, 0, ',', '.') }}</span>
                        </span>
                    </div>
                    @endif

                    {{-- Foto bulat melayang --}}
                    @if($heroThumb1)
                    <div class="animate-float absolute -bottom-6 -right-3 sm:-bottom-8 sm:-right-10 w-24 h-24 sm:w-32 sm:h-32 z-30" style="animation-delay:1.4s;">
                        <div class="absolute -inset-1.5 rounded-full border-2 border-dashed border-[#e8a35f]/70 animate-spin-slow" aria-hidden="true"></div>
                        <img src="{{ $heroThumb1 }}" alt="Villa" loading="lazy" class="w-full h-full rounded-full object-cover border-4 border-[#f7ecd9] shadow-xl">
                    </div>
                    @endif
                    @if($heroThumb2)
                    <div class="animate-float absolute top-[46%] -right-4 sm:-right-12 w-14 h-14 sm:w-20 sm:h-20 z-30" style="animation-delay:.6s;">
                        <img src="{{ $heroThumb2 }}" alt="Villa" loading="lazy" class="w-full h-full rounded-full object-cover border-[3px] border-[#f7ecd9] shadow-xl">
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Ranting daun siluet di kiri & kanan bawah --}}
        <svg class="animate-sway absolute bottom-16 sm:bottom-24 left-1 sm:left-6 w-12 h-24 sm:w-20 sm:h-40 text-[#2a0e05]/60 z-10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden sm:block absolute bottom-24 left-24 w-12 h-24 text-[#2a0e05]/40 z-10 pointer-events-none -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway absolute bottom-16 sm:bottom-24 right-1 sm:right-6 w-12 h-24 sm:w-20 sm:h-40 text-[#2a0e05]/60 z-10 pointer-events-none -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        {{-- Perbukitan Cikidang berlapis: coklat, karamel, lalu krem menyatu dengan halaman --}}
        <svg class="absolute bottom-0 left-0 w-full h-28 sm:h-40 lg:h-48 pointer-events-none z-10" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#6b2a14" d="M0,160C180,100 320,90 480,130C640,170 760,80 940,95C1120,110 1260,150 1440,110L1440,220L0,220Z"/>
            <path fill="#c97b3d" fill-opacity="0.6" d="M0,185C200,140 360,150 520,175C700,205 820,130 1000,140C1180,150 1300,190 1440,165L1440,220L0,220Z"/>
            <path fill="#f7ecd9" d="M0,205C240,170 420,195 640,205C860,215 1040,180 1240,195C1340,203 1400,200 1440,196L1440,220L0,220Z"/>
        </svg>
    </section>

    {{-- ==================== 3. FORM PENCARIAN TANGGAL ==================== --}}
    <div id="cari-tanggal" class="relative z-30 max-w-5xl mx-auto px-4 sm:px-6 -mt-[3.2rem] sm:-mt-[3.6rem]">
        <div class="relative rounded-[1.6rem] sm:rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 p-2 sm:p-3 shadow-[0_22px_44px_-14px_rgba(74,31,16,0.45)]">
            <span class="absolute -top-1.5 left-8 w-3 h-3 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
            <span class="absolute -bottom-1.5 right-8 w-3 h-3 rotate-45 bg-[#4a1f10]" aria-hidden="true"></span>

            <form action="{{ route('villas.index') }}" method="GET"
                  class="grid grid-cols-2 sm:grid-cols-[1.1fr_1fr_1fr_auto] items-stretch gap-2 sm:gap-0 sm:divide-x divide-[#e3cfae]">

                {{-- Lokasi --}}
                <div class="col-span-2 sm:col-span-1 flex items-center gap-3 px-3 sm:px-5 py-2.5 min-w-0">
                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold text-[#8a5a44] uppercase tracking-wider">Lokasi</p>
                        <p class="text-sm font-bold text-[#4a1f10] truncate">Cikidang, Sukabumi</p>
                    </div>
                </div>

                {{-- Check-in --}}
                <div class="flex items-center gap-2.5 sm:gap-3 px-3 sm:px-5 py-2.5 min-w-0 rounded-2xl bg-[#f7ecd9]/70 sm:bg-transparent">
                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#4a1f10] text-[#f7ecd9] items-center justify-center shrink-0 hidden min-[380px]:flex">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label for="check_in" class="text-[10px] font-bold text-[#8a5a44] uppercase tracking-wider block">Check-in</label>
                        <input type="date" id="check_in" name="check_in" value="{{ $checkIn ?? request('check_in') }}" min="{{ date('Y-m-d') }}"
                               onchange="updateCheckOutMin()"
                               class="w-full text-base sm:text-sm font-bold text-[#4a1f10] focus:outline-none bg-transparent cursor-pointer p-0 border-0">
                    </div>
                </div>

                {{-- Check-out --}}
                <div class="flex items-center gap-2.5 sm:gap-3 px-3 sm:px-5 py-2.5 min-w-0 rounded-2xl bg-[#f7ecd9]/70 sm:bg-transparent">
                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#4a1f10] text-[#f7ecd9] items-center justify-center shrink-0 hidden min-[380px]:flex">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <label for="check_out" class="text-[10px] font-bold text-[#8a5a44] uppercase tracking-wider block">Check-out</label>
                        <input type="date" id="check_out" name="check_out" value="{{ $checkOut ?? request('check_out') }}"
                               class="w-full text-base sm:text-sm font-bold text-[#4a1f10] focus:outline-none bg-transparent cursor-pointer p-0 border-0">
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="col-span-2 sm:col-span-1 sm:pl-3 flex items-center">
                    <button type="submit" class="btn-karamel w-full sm:w-auto px-8 py-3 rounded-full text-xs font-bold uppercase tracking-wider shadow-md flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        Cari Villa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function updateCheckOutMin() {
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out');
            if (checkIn) { checkOut.min = checkIn; }
        }
        window.addEventListener('load', updateCheckOutMin);
    </script>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 md:px-8 lg:px-10">

        @if(request('check_in') && request('check_out'))
        <div class="card-krem mt-6 sm:mt-8 px-4 sm:px-6 py-3 text-[11px] sm:text-xs font-semibold flex flex-wrap justify-between items-center gap-2 border-[#c97b3d]/40">
            <span class="flex items-center gap-2 text-[#4a1f10]">
                <span class="inline-block w-2 h-2 rotate-45 bg-[#c97b3d] animate-pulse"></span>
                Villa tersedia: <b>{{ request('check_in') }}</b> s/d <b>{{ request('check_out') }}</b>
            </span>
            <a href="{{ route('villas.index') }}" class="text-[#8b2611] hover:underline text-[11px] shrink-0 font-bold">Reset</a>
        </div>
        @endif

        <!-- ============ KEUNGGULAN ============ -->
        <div class="mt-10 sm:mt-14">
            <div class="flex sm:grid sm:grid-cols-3 gap-3 sm:gap-5 overflow-x-auto no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 py-2 snap-x">
                @php
                    $keunggulan = [
                        ['Villa Pilihan', 'Unit terbaik untuk kamu.', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['Harga Terbaik', 'Tanpa biaya tersembunyi.', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m0-8c-1.11 0-2.08.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['Booking Aman', 'Pesan dengan terpercaya.', 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ];
                @endphp
                @foreach($keunggulan as [$jdl, $ket, $ikon])
                <div class="card-krem relative overflow-hidden p-4 sm:p-5 flex items-center gap-3.5 shrink-0 w-[78%] min-[480px]:w-[56%] sm:w-auto snap-start">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="relative w-12 h-12 flex items-center justify-center shrink-0 text-[#4a1f10]">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/></svg>
                        </span>
                    </span>
                    <div class="relative">
                        <p class="text-sm font-extrabold text-[#4a1f10]">{{ $jdl }}</p>
                        <p class="text-[11px] text-[#6b4a3a] mt-0.5 leading-relaxed">{{ $ket }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- ============ FASILITAS UNGGULAN ============ -->
        <div id="fasilitas" class="mt-14 sm:mt-20 scroll-mt-6">
            <div class="mb-6 sm:mb-8 reveal">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Pilihan Kami</span>
                    <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>
                <h3 class="font-condensed font-black text-3xl sm:text-5xl text-[#4a1f10] leading-none">Fasilitas Unggulan</h3>
                <p class="text-xs sm:text-sm text-[#8a5a44] mt-2 font-medium">Yang paling disukai tamu Kampoeng Ulin</p>
            </div>

            <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 overflow-x-auto sm:overflow-visible no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 py-3 snap-x sm:snap-none">
                @forelse($facilities ?? [] as $facility)
                <div class="group shrink-0 w-[76%] min-[480px]:w-[52%] sm:w-full snap-start">
                    {{-- Bingkai gapura --}}
                    <div class="relative p-1.5 rounded-t-[5rem] rounded-b-[1.8rem] border border-[#c97b3d]/50 group-hover:border-[#c97b3d] group-hover:-translate-y-1 transition duration-300 bg-[#fffaf0]/70">
                        <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <div class="media-frame relative h-72 sm:h-80 rounded-t-[4.5rem] rounded-b-[1.4rem] overflow-hidden bg-[#6b2a14]">
                            <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                            <div class="media-overlay absolute inset-0"></div>

                            <div class="absolute top-4 left-1/2 -translate-x-1/2 z-10 max-w-[80%] truncate bg-[#4a1f10]/85 text-[#f7ecd9] px-3 py-1 rounded-full text-[10px] font-bold backdrop-blur">
                                ✨ {{ $facility->badge }}
                            </div>

                            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 z-10">
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="font-condensed text-xl sm:text-2xl font-extrabold text-[#f7ecd9] leading-tight">{{ $facility->name }}</h4>
                                    <span class="bg-[#f7ecd9] text-[#4a1f10] px-2.5 py-0.5 rounded-full text-[10px] font-extrabold shrink-0">Tersedia</span>
                                </div>
                                <p class="text-[#f7ecd9]/75 text-[11px] sm:text-xs mt-1.5 leading-relaxed line-clamp-2 font-medium">{{ $facility->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-8 text-center card-krem w-full border-dashed">
                    <p class="text-[#8a5a44] font-semibold text-xs sm:text-sm">Belum ada fasilitas unggulan.</p>
                </div>
                @endforelse
            </div>

            <!-- CATATAN PERLENGKAPAN TAMU -->
            <div class="relative overflow-hidden mt-5 p-4 sm:p-5 rounded-2xl bg-[#fffaf0] border border-[#c97b3d]/40 reveal">
                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <span class="absolute top-0 left-0 w-1.5 h-full bg-[#c97b3d]" aria-hidden="true"></span>
                <p class="relative text-xs font-extrabold text-[#4a1f10] mb-3 flex items-center gap-2 pl-2">
                    <svg class="w-4 h-4 text-[#c97b3d]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Catatan Perlengkapan Tamu
                </p>

                <div class="relative flex flex-wrap gap-2 pl-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#f7ecd9] text-[#4a1f10] border border-[#e3cfae] text-[11px] font-semibold">
                        <svg class="w-3.5 h-3.5 text-[#8b2611]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tanpa Toiletries (Bawa Sendiri)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#f7ecd9] text-[#4a1f10] border border-[#e3cfae] text-[11px] font-semibold">
                        <svg class="w-3.5 h-3.5 text-[#8b2611]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tanpa Slipper / Sandal
                    </span>
                </div>
            </div>
        </div>

        <!-- ============ AKTIVITAS & PAKET BUNDLING ============ -->
        <div class="mt-14 sm:mt-20">
            <div class="mb-6 sm:mb-8 reveal">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Seru Bersama</span>
                    <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>
                <h3 class="font-condensed font-black text-3xl sm:text-5xl text-[#4a1f10] leading-none">Aktivitas & Paket Bundling</h3>
                <p class="text-xs sm:text-sm text-[#8a5a44] mt-2 font-medium">Pilih paket bundling menginap dan aktivitas seru di Cikidang</p>
            </div>

            @php $paketWarna = ['#4a1f10', '#8b2611', '#6b2a14', '#9a4a1c']; @endphp

            <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5 overflow-x-auto sm:overflow-visible no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 py-3 snap-x snap-mandatory sm:snap-none">
                @forelse($addons ?? [] as $addon)
                    @if(!in_array($addon->slug, ['orgen_tunggal', 'memancing', 'api_unggun', 'off_road', 'paintball', 'fun_game', 'joging_track']))
                        <div class="group shrink-0 w-[84%] min-[480px]:w-[60%] sm:w-full snap-start rounded-[1.6rem] text-[#f7ecd9] relative overflow-hidden shadow-xl flex flex-col justify-between hover:-translate-y-1 transition duration-300"
                            @style([
                                'background: ' . $paketWarna[$loop->index % count($paketWarna)] . ';'
                            ])>
                            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <div class="absolute -right-14 -top-14 w-40 h-40 rounded-full border-[3px] border-[#c97b3d]/35 pointer-events-none" aria-hidden="true"></div>
                            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full border-2 border-[#f7ecd9]/20 pointer-events-none" aria-hidden="true"></div>
                            <div class="tumpal-karamel absolute top-0 left-0 right-0 pointer-events-none" aria-hidden="true"></div>
                            <svg class="animate-sway absolute -bottom-2 -left-1 w-10 h-20 text-[#f7ecd9]/10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

                            <div class="relative z-10 p-5 sm:p-6 pt-7">
                                @if(!empty($addon->badge))
                                <span class="inline-block px-3 py-1 rounded-full bg-[#c97b3d] text-[#fff] text-[9px] font-extrabold uppercase tracking-wider mb-3">
                                    {{ $addon->badge }}
                                </span>
                                @endif
                                <h4 class="font-condensed text-2xl sm:text-3xl font-black text-[#f7ecd9] leading-[0.95]">{{ $addon->name }}</h4>

                                @if(!empty($addon->description))
                                <div class="mt-4 space-y-1.5 text-xs text-[#f7ecd9]/90 bg-black/20 p-3.5 rounded-2xl border border-[#f7ecd9]/15 font-medium">
                                    @foreach(explode("\n", $addon->description) as $line)
                                        @if(trim($line) !== '')
                                        <div class="flex items-start gap-2"><span class="text-[#e8a35f] shrink-0">◆</span><span>{{ trim($line) }}</span></div>
                                        @endif
                                    @endforeach
                                </div>
                                @endif
                            </div>

                            <div class="relative z-10 mx-5 sm:mx-6 mb-5 sm:mb-6 pt-3 border-t border-[#f7ecd9]/20 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-bold text-[#f7ecd9]/80">Tarif {{ $addon->unit ?? '/Paket' }}</span>
                                <span class="text-sm font-black text-[#4a1f10] bg-[#f7ecd9] px-3.5 py-1.5 rounded-full">Rp {{ number_format($addon->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-span-full w-full py-8 text-center text-[#8a5a44] text-xs italic card-krem border-dashed">
                        Belum ada paket bundling tersedia.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- ============ PROMO BANNER ============ -->
        <div class="mt-14 sm:mt-20 rounded-[1.6rem] sm:rounded-[2rem] overflow-hidden relative shadow-xl bg-[#4a1f10] reveal">
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <span class="absolute top-3 left-3 w-6 h-6 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg z-20" aria-hidden="true"></span>
            <span class="absolute bottom-3 left-3 w-6 h-6 border-b-2 border-l-2 border-[#c97b3d] rounded-bl-lg z-20" aria-hidden="true"></span>

            <div class="relative flex items-stretch min-h-[210px] sm:min-h-[270px]">
                <div class="px-6 py-6 sm:p-10 md:p-14 w-[58%] sm:w-1/2 flex flex-col justify-center relative z-10">
                    <span class="inline-flex items-center gap-2 text-[9px] sm:text-[11px] font-extrabold tracking-[0.25em] uppercase text-[#e8a35f] mb-2">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span> Promo Terbatas
                    </span>
                    <h3 class="font-condensed text-3xl sm:text-5xl md:text-6xl font-black text-[#f7ecd9] leading-[0.92]">
                        Nginap Lama,<br><span class="font-script normal-case text-[#e8a35f] font-semibold">lebih hemat</span>
                    </h3>
                    <p class="text-[#f7ecd9]/75 text-[11px] sm:text-sm mt-2 sm:mt-4 line-clamp-3 leading-relaxed font-medium max-w-md">
                        Booking akhir pekan dan nikmati suasana Cikidang bersama keluarga.
                    </p>
                    <div class="mt-4 sm:mt-6">
                        <a href="#villa" class="btn-karamel inline-flex items-center gap-2 px-6 py-3 rounded-full text-[11px] font-bold uppercase tracking-wider shadow-md">
                            Lihat Villa
                        </a>
                    </div>
                </div>

                <div class="w-[42%] sm:w-1/2 relative">
                    <div class="absolute inset-y-0 right-0 left-0 sm:left-6 rounded-l-[3.5rem] sm:rounded-l-[6rem] overflow-hidden bg-[#6b2a14]">
                        @if($heroImageUrl)
                        <img src="{{ $heroImageUrl }}" alt="Promo Kampoeng Ulin" loading="lazy" class="absolute inset-0 w-full h-full object-cover object-center">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-[#4a1f10]/70 via-transparent to-transparent"></div>
                    </div>
                    <div class="absolute inset-y-3 right-0 left-0 sm:left-9 rounded-l-[3rem] sm:rounded-l-[5.4rem] border border-r-0 border-[#c97b3d]/70 pointer-events-none" aria-hidden="true"></div>
                </div>
            </div>
        </div>

        <!-- ============ SEMUA PILIHAN VILLA ============ -->
        <div id="villa" class="mt-14 sm:mt-20 pb-14 sm:pb-20 scroll-mt-6">
            <div class="mb-6 sm:mb-8 reveal">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Menginap</span>
                    <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>
                <h3 class="font-condensed font-black text-3xl sm:text-5xl text-[#4a1f10] leading-none">Semua Pilihan Villa</h3>
                <p class="text-xs sm:text-sm text-[#8a5a44] mt-2 font-medium">Temukan unit yang pas untuk rombonganmu</p>
            </div>

            <div class="grid grid-cols-1 min-[560px]:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
                @forelse($villas ?? [] as $villa)
                @php
                    $todayName = now()->format('D');
                    $isTodayWeekend = in_array($todayName, ['Fri', 'Sat']);
                    $activePrice = $isTodayWeekend ? ($villa->weekend_price ?? $villa->weekday_price) : $villa->weekday_price;
                @endphp

                <a href="{{ route('villas.show', $villa->id) }}"  class="block group reveal min-w-0"  @style(['transition-delay: ' . (($loop->index % 4) * 80) . 'ms'])>
                    <div class="relative p-1.5 rounded-[2rem] border border-[#c97b3d]/50 group-hover:border-[#c97b3d] group-hover:-translate-y-1 transition duration-300 bg-[#fffaf0]/70">
                        <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-20" aria-hidden="true"></span>
                        <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-20" aria-hidden="true"></span>

                        <div class="villa-card relative h-[380px] sm:h-[420px] lg:h-[440px] rounded-[1.6rem] overflow-hidden bg-[#6b2a14] shadow-lg">
                            <img src="{{ Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image) }}" alt="{{ $villa->name }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover">
                            <div class="villa-overlay absolute inset-0"></div>

                            <div class="absolute top-3 left-3 sm:top-4 sm:left-4 px-3 py-1 rounded-full text-[10px] sm:text-xs font-extrabold flex items-center gap-1.5 z-10 bg-[#f7ecd9] text-[#4a1f10]">
                                <svg class="w-3 h-3 text-[#c97b3d]" fill="currentColor" viewBox="0 0 20 20"><path d="M10 1.5l2.472 5.01 5.528.803-4 3.9.944 5.507L10 14.14l-4.944 2.6.944-5.507-4-3.9 5.528-.803L10 1.5z"/></svg>
                                Pilihan
                            </div>

                            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 z-10">
                                <p class="text-[#e8a35f] text-[10px] sm:text-[11px] font-extrabold uppercase tracking-[0.18em]">
                                    {{ $isTodayWeekend ? 'Weekend' : 'Weekday' }} / malam
                                </p>
                                <p class="font-condensed text-[#f7ecd9] text-3xl sm:text-4xl font-black leading-none mt-1">
                                    Rp {{ number_format($activePrice, 0, ',', '.') }}
                                </p>

                                <div class="flex items-center gap-1.5 mt-2">
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
                                    <p class="text-[#f7ecd9]/90 text-xs sm:text-sm font-bold truncate">{{ $villa->name }}</p>
                                </div>

                                <div class="flex items-center gap-3 mt-2 text-[#f7ecd9]/80 text-[11px] sm:text-xs font-semibold">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $villa->capacity }} Orang
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 mt-3">
                                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/70 to-transparent"></span>
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                    <span class="h-px w-4 bg-[#c97b3d]/70"></span>
                                </div>

                                <div class="flex items-center justify-between mt-3">
                                    <span class="text-[#f7ecd9]/70 text-[10px] sm:text-[11px] font-semibold">Detail villa</span>
                                    <span class="btn-karamel flex items-center gap-1.5 px-5 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider shrink-0" style="min-height:0;">
                                        Booking
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-full py-8 text-center card-krem border-dashed">
                    <p class="text-[#8a5a44] font-semibold text-xs sm:text-sm">Belum ada unit villa yang tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Tepi tumpal: peralihan krem ke coklat --}}
    <div class="tumpal-atas relative z-10" aria-hidden="true"></div>

    {{-- ==================== FOOTER ==================== --}}
    <footer id="kontak" class="relative bg-[#4a1f10] text-[#f7ecd9]/80 overflow-hidden">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

        <svg class="absolute bottom-0 left-0 w-full h-20 sm:h-28 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
            <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
        </svg>
        <svg class="animate-sway hidden md:block absolute left-6 lg:left-16 bottom-4 w-10 h-20 text-[#f7ecd9]/15" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden md:block absolute right-6 lg:right-16 bottom-4 w-10 h-20 text-[#f7ecd9]/15 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative max-w-7xl mx-auto px-5 sm:px-10 py-9 space-y-5">
            <div class="flex items-center justify-center gap-2" aria-hidden="true">
                <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-5 border-b border-[#f7ecd9]/15 pb-5">
                <div class="text-center md:text-left">
                    <h3 class="font-condensed text-xl sm:text-2xl font-bold text-[#f7ecd9]">Kampoeng Ulin Cikidang</h3>
                    <p class="text-xs">Wisata Kuliner & Rekreasi Alam Sukabumi</p>
                </div>

                <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[11px] font-bold uppercase tracking-wider">
                    <a href="{{ url('/') }}" class="hover:text-[#e8a35f] transition">Beranda</a>
                    <a href="#fasilitas" class="hover:text-[#e8a35f] transition">Fasilitas</a>
                    <a href="#villa" class="hover:text-[#e8a35f] transition">Villa</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="https://wa.me/6285694052034?text=Halo%20Kampoeng%20Ulin%2C%20saya%20ingin%20bertanya%20mengenai%20villa."
                       target="_blank" rel="noopener" title="WhatsApp"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/kampoengulincikidang/" target="_blank" rel="noopener" title="Instagram"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@kampoengulincikidang" target="_blank" rel="noopener" title="TikTok"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.98-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.67 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.3 2.56.01 1.01.55 1.97 1.4 2.48.98.58 2.22.61 3.2.06.87-.48 1.42-1.41 1.45-2.41.03-3.39.01-6.78.02-10.17z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/kampoengulincikidang" target="_blank" rel="noopener" title="Facebook"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <p class="text-center text-[11px] text-[#f7ecd9]/50 pb-4 sm:pb-6">
                &copy; {{ date('Y') }} Kampoeng Ulin Cikidang. Hak Cipta Dilindungi.
            </p>
        </div>
    </footer>
</div>

{{-- Animasi muncul halus saat di-scroll --}}
<script>
    (function () {
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (e) { e.classList.add('in'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (x) {
                if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (e) { io.observe(e); });
    })();
</script>

</body>
</html>