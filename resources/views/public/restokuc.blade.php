<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuliner & Restoran - Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>

    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
        }
        html { -webkit-text-size-adjust: 100%; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--coklat-tua); color: #3a1a0e; }
        img { max-width: 100%; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }
        .btn-bata { background: var(--bata); color: #fff; transition: background .2s, transform .2s; min-height: 44px; }
        .btn-bata:hover { background: #6d1c0b; transform: translateY(-1px); }
        .pil-garis { border: 1px solid currentColor; border-radius: 9999px; padding: 3px 14px; font-size: 11px; letter-spacing: .04em; text-transform: uppercase; opacity: .85; }
        .material-symbols-outlined { font-variation-settings: 'wght' 300; }
        [x-cloak] { display: none !important; }

        /* Tipografi fluid agar mulus di semua ukuran layar */
        .hero-title  { font-size: clamp(2.5rem, 11vw, 4.75rem); }
        .hero-script { font-size: clamp(1.6rem, 6.5vw, 2.5rem); }

        /* ========== ORNAMEN ========== */
        /* Pola kawung (batik) untuk latar coklat */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        /* Pola kawung untuk latar krem */
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.09' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.25'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        /* Tumpal (deretan segitiga khas Nusantara) */
        .tumpal-bawah {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 0h32L16 16z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-atas {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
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

        /* Muncul halus saat di-scroll */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.in { opacity: 1; transform: none; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-bob, .animate-sway { animation: none !important; }
            .reveal { opacity: 1; transform: none; transition: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">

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

<div class="bg-[#f7ecd9] overflow-hidden relative">

    {{-- ORNAMEN LATAR (di belakang konten) --}}
    <div class="absolute inset-0 pointer-events-none z-0" aria-hidden="true">
        <div class="absolute top-[30%] -left-24 w-56 h-56 sm:w-80 sm:h-80 rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute top-[33%] -left-12 w-36 h-36 sm:w-52 sm:h-52 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[58%] -right-28 w-64 h-64 sm:w-96 sm:h-96 rounded-full" style="background: rgba(201,123,61,0.09);"></div>
        <div class="absolute top-[62%] -right-12 w-40 h-40 sm:w-64 sm:h-64 rounded-full border-2 border-[#4a1f10]/10"></div>
        <div class="orn-dots absolute top-[44%] right-2 sm:right-10 w-24 h-24 sm:w-44 sm:h-44 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <span class="animate-bob absolute top-[28%] right-[5%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[52%] left-[4%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[72%] left-[7%] w-3 h-3 bg-[#4a1f10]/20" style="animation-delay:2s;"></span>
    </div>

    {{-- ==================== 1. NAVBAR ==================== --}}
    <header class="relative bg-[#4a1f10] text-[#f7ecd9] z-20">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative max-w-[1100px] mx-auto px-4 sm:px-8 lg:px-10 py-4 sm:py-5 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3">
                <span class="relative w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <span class="font-condensed font-extrabold text-xl sm:text-[28px] leading-[0.9] tracking-tight">
                    KAMPOENG<br>ULIN
                </span>
            </a>

            {{-- Icon Rumah menuju Beranda Utama --}}
            <a href="{{ route('home') }}" title="Kembali ke Beranda Utama"
               class="w-10 h-10 shrink-0 rounded-full border border-[#f7ecd9]/60 flex items-center justify-center hover:bg-white/10 transition">
                <span class="material-symbols-outlined text-[20px]">home</span>
            </a>
        </div>
    </header>

    {{-- ==================== 2. HERO ==================== --}}
    <section class="relative bg-[#4a1f10] pb-6 z-10">
      <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
      <div class="relative max-w-6xl mx-auto px-3 sm:px-6">
        <div class="relative rounded-[1.5rem] sm:rounded-[1.75rem] overflow-hidden min-h-[360px] sm:min-h-[420px] lg:min-h-[450px] flex items-center">
            {{-- Gambar dari public/images/resto.jpg --}}
            <img src="{{ asset('images/resto.jpg') }}"
                 alt="Hidangan spesial Kampoeng Ulin"
                 class="absolute inset-0 w-full h-full object-cover">

            {{-- Gradient: pekat di kiri (teks), memudar ke kanan. Lebih pekat di HP agar teks tetap terbaca --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#f7ecd9] via-[#f7ecd9]/80 to-[#f7ecd9]/10 sm:via-[#f7ecd9]/60 sm:to-transparent"></div>

            {{-- Bingkai ornamen + belah ketupat di sudut --}}
            <div class="absolute inset-2 sm:inset-3.5 rounded-[1.2rem] sm:rounded-[1.4rem] border border-[#c97b3d]/70 pointer-events-none z-10" aria-hidden="true"></div>
            <span class="absolute top-[0.3rem] left-[0.3rem] sm:top-2 sm:left-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>
            <span class="absolute top-[0.3rem] right-[0.3rem] sm:top-2 sm:right-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>
            <span class="absolute bottom-[0.3rem] left-[0.3rem] sm:bottom-2 sm:left-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>
            <span class="absolute bottom-[0.3rem] right-[0.3rem] sm:bottom-2 sm:right-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>

            {{-- Ranting daun (dekorasi) --}}
            <svg class="animate-sway hidden sm:block absolute bottom-5 left-5 w-10 h-[4.5rem] lg:w-12 lg:h-24 text-[#4a1f10]/25 z-10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            <div class="relative z-20 px-6 sm:px-14 py-10 sm:py-12 max-w-[88%] sm:max-w-[520px]">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                    <span class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.25em] sm:tracking-[0.3em] text-[#8b2611]">Wisata Kuliner Cikidang</span>
                    <span class="h-px w-8 sm:w-14 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>

                <h1 class="hero-title font-condensed font-black leading-[0.92] text-[#4a1f10]">
                    Lezatnya<br>Suasana
                </h1>
                <p class="hero-script font-script text-[#8b2611] my-1">alam asri</p>
                <p class="hero-title font-condensed font-black leading-[0.92] text-[#4a1f10]">Dimulai<br>Di Sini</p>

                <a href="{{ route('restoran.menu') }}"
                   class="btn-bata inline-flex items-center gap-2 mt-5 sm:mt-6 px-5 sm:px-6 py-3 rounded-full text-[11px] font-semibold uppercase tracking-wider">
                    Lihat Katalog Menu
                    <span class="material-symbols-outlined text-base">arrow_right_alt</span>
                </a>
            </div>
        </div>
      </div>
    </section>

    {{-- Tepi tumpal: peralihan coklat ke krem --}}
    <div class="tumpal-bawah relative z-10" aria-hidden="true"></div>

    {{-- ==================== 3. INFORMASI PAKET KULINER & SLIDER IKLAN UTAMA ==================== --}}
    <section id="tentang" class="relative z-10 max-w-[1100px] mx-auto px-4 sm:px-8 py-10 sm:py-14">
        <svg class="animate-sway hidden lg:block absolute left-0 bottom-6 w-12 h-24 text-[#4a1f10]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">

            {{-- KIRI: Info produk murni deskriptif --}}
            <div class="lg:col-span-5 space-y-4 reveal">
                <div class="flex items-center gap-3 text-[10px] text-[#8a5a44] leading-tight">
                    <span class="relative w-11 h-11 flex items-center justify-center shrink-0">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#8a5a44] animate-spin-slow"></span>
                        <span class="material-symbols-outlined text-base">eco</span>
                    </span>
                    <span><b class="text-[#4a1f10]">100%</b><br>ALAMI</span>
                    <span class="h-px w-12 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>

                <h2 class="font-bold text-lg sm:text-2xl text-[#4a1f10] uppercase leading-snug">
                    Sajikan Kuliner Khas<br>Kampoeng Ulin
                </h2>

                <p class="text-xs sm:text-[13px] text-[#6b4a3a] leading-relaxed max-w-md">
                    Perpaduan pas antara hidangan utama, sajian pendamping yang renyah, dan sambal racikan khas. Tanpa pengawet buatan, dibuat menggunakan bahan-bahan segar pilihan langsung dari alam.
                </p>

                <div class="pt-2">
                    <a href="{{ route('restoran.menu') }}" class="btn-bata inline-flex items-center gap-2 px-6 py-3 rounded-full text-[11px] font-semibold uppercase tracking-wider">
                        Eksplorasi Semua Menu
                        <span class="material-symbols-outlined text-base">restaurant_menu</span>
                    </a>
                </div>
            </div>

            {{-- KANAN: SLIDER IKLAN UTAMA / HERO BANNER --}}
            <div class="lg:col-span-7 reveal" style="transition-delay:120ms;">
                <div class="relative z-20" x-data="{ 
                        slides: {{ json_encode(($setting && $setting->banners) ? $setting->banners : [
                            [
                                'tag' => '🔥 BEST SELLER',
                                'title' => 'Hidangan Favorit yang Selalu Dinanti',
                                'desc' => 'Dari hidangan tradisional hingga menu modern, setiap sajian dibuat dengan resep terbaik.',
                                'badge' => 'Terfavorit',
                                'badgeColor' => 'bg-amber-400 text-stone-950 font-black',
                                'bgImage' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1000&auto=format&fit=crop&q=80',
                                'overlay' => 'bg-gradient-to-r from-stone-900/85 via-stone-900/40 to-transparent'
                            ],
                            [
                                'tag' => '✨ PROMO SPESIAL',
                                'title' => 'Paket Kuliner Nikmat Keluarga',
                                'desc' => 'Porsi puas hemat bersama keluarga dengan bahan segar lokal khas Cikidang.',
                                'badge' => 'Diskon 20%',
                                'badgeColor' => 'bg-emerald-400 text-stone-950 font-black',
                                'bgImage' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1000&auto=format&fit=crop&q=80',
                                'overlay' => 'bg-gradient-to-r from-amber-950/85 via-amber-900/30 to-transparent'
                            ],
                            [
                                'tag' => '🍹 SEGAR ALAMI',
                                'title' => 'Minuman Rempah & Juice Segar',
                                'desc' => 'Kesegaran alami penutup santap siang Anda hanya di Kampoeng Ulin.',
                                'badge' => 'Segar',
                                'badgeColor' => 'bg-rose-500 text-white font-black',
                                'bgImage' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=1000&auto=format&fit=crop&q=80',
                                'overlay' => 'bg-gradient-to-r from-slate-900/85 via-slate-900/30 to-transparent'
                            ]
                        ]) }},
                        active: 0
                       }" 
                     x-init="if(slides.length > 0) setInterval(() => { active = (active + 1) % slides.length }, 5000)">

                    <div class="relative z-20 h-[250px] sm:h-[320px] lg:h-[350px]">

                        <!-- Bingkai ornamen putus-putus di belakang slider -->
                        <div class="absolute -inset-2 sm:-inset-3 rounded-[2.2rem] sm:rounded-[2.5rem] border-2 border-dashed border-[#c97b3d]/55 -rotate-1 pointer-events-none" aria-hidden="true"></div>
                        <span class="absolute -top-3 -right-3 sm:-top-4 sm:-right-4 w-3 h-3 sm:w-3.5 sm:h-3.5 rotate-45 bg-[#c97b3d] z-30" aria-hidden="true"></span>
                        <span class="absolute -bottom-3 -left-3 sm:-bottom-4 sm:-left-4 w-3 h-3 sm:w-3.5 sm:h-3.5 rotate-45 border-2 border-[#4a1f10]/60 z-30" aria-hidden="true"></span>

                        <!-- Main Hero Card -->
                        <div class="w-full h-full rounded-[1.6rem] sm:rounded-[2rem] shadow-xl overflow-hidden relative border-4 border-white/90 bg-stone-900 text-stone-900">

                            <template x-for="(slide, index) in slides" :key="index">
                                <div x-show="active === index" 
                                     x-transition:enter="transition-opacity ease-in-out duration-700 absolute inset-0"
                                     x-transition:enter-start="opacity-0"
                                     x-transition:enter-end="opacity-100"
                                     x-transition:leave="transition-opacity ease-in-out duration-700 absolute inset-0"
                                     x-transition:leave-start="opacity-100"
                                     x-transition:leave-end="opacity-0"
                                     class="w-full h-full relative flex items-center">

                                    <!-- Gambar Latar Belakang Slide -->
                                    <img :src="slide.image_path ? ('/storage/' + slide.image_path) : (slide.bgImage ? slide.bgImage : 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1000&auto=format&fit=crop&q=80')" 
                                         class="absolute inset-0 w-full h-full object-cover object-center filter brightness-95"
                                         alt="Banner Image" />

                                    <div class="absolute inset-0" :class="slide.overlay || 'bg-gradient-to-r from-black/80 via-black/40 to-transparent'"></div>

                                    <div class="relative z-10 w-full h-full px-5 sm:px-10 pb-10 sm:pb-12 pt-5 sm:pt-6 flex items-center justify-between gap-4">

                                        <!-- KONTEN TEKS BANNER -->
                                        <div class="flex-1 space-y-2.5 sm:space-y-4 max-w-[85%] sm:max-w-md text-left z-20">

                                            <!-- Badge Tag -->
                                            <div>
                                                <span class="text-[9px] sm:text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-md inline-block" 
                                                      :class="slide.badgeColor || 'bg-amber-400 text-stone-900'" x-text="slide.tag"></span>
                                            </div>

                                            <!-- Judul Banner -->
                                            <h2 class="text-lg sm:text-2xl lg:text-3xl font-black text-white leading-[1.15] tracking-tight drop-shadow-md" 
                                                x-text="slide.title"></h2>

                                            <!-- Deskripsi -->
                                            <p class="text-[11px] sm:text-xs text-stone-200 font-medium leading-relaxed drop-shadow line-clamp-2 max-w-sm" x-text="slide.desc"></p>
                                        </div>

                                    </div>

                                </div>
                            </template>

                            <!-- INDIKATOR: TITIK BULAT KECIL DI BAWAH TENGAH -->
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-30 flex items-center gap-1.5">
                                <template x-for="(slide, dotIndex) in slides" :key="dotIndex">
                                    <button @click="active = dotIndex" aria-label="Slide"
                                            class="transition-all duration-300 cursor-pointer rounded-full shadow-md"
                                            :class="active === dotIndex ? 'w-4 h-1.5 bg-white' : 'w-1.5 h-1.5 bg-white/50 hover:bg-white'"></button>
                                </template>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ==================== 4. BANNER TAGLINE ==================== --}}
    <section class="relative z-10 max-w-[1100px] mx-auto px-4 sm:px-8 reveal">
        <div class="relative bg-[#4a1f10] text-[#f7ecd9] rounded-[1.5rem] sm:rounded-[1.75rem] px-5 sm:px-6 py-9 sm:py-12 text-center overflow-hidden">
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

            {{-- Siku ornamen di empat sudut --}}
            <span class="absolute top-3 left-3 w-6 h-6 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
            <span class="absolute top-3 right-3 w-6 h-6 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>
            <span class="absolute bottom-3 left-3 w-6 h-6 border-b-2 border-l-2 border-[#c97b3d] rounded-bl-lg" aria-hidden="true"></span>
            <span class="absolute bottom-3 right-3 w-6 h-6 border-b-2 border-r-2 border-[#c97b3d] rounded-br-lg" aria-hidden="true"></span>

            {{-- Ranting daun kiri & kanan (layar lebar) --}}
            <svg class="animate-sway hidden lg:block absolute left-24 top-1/2 -translate-y-1/2 w-9 h-[4.5rem] text-[#f7ecd9]/20" aria-hidden="true"><use href="#ranting"/></svg>
            <svg class="animate-sway hidden lg:block absolute right-24 top-1/2 -translate-y-1/2 w-9 h-[4.5rem] text-[#f7ecd9]/20 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

            {{-- Pil kata: sudut (md ke atas) --}}
            <span class="pil-garis hidden md:inline-block absolute top-5 left-12 -rotate-3">Autentik</span>
            <span class="pil-garis hidden md:inline-block absolute bottom-5 left-16 rotate-3">Segar</span>
            <span class="pil-garis hidden md:inline-block absolute top-7 right-12 rotate-2">Lezat</span>
            <span class="pil-garis hidden md:inline-block absolute bottom-5 right-16 -rotate-2">Alami</span>

            <span class="relative material-symbols-outlined text-base block mb-2">favorite</span>
            <h3 class="relative font-bold text-sm sm:text-xl uppercase leading-snug max-w-md mx-auto px-2 sm:px-6">
                Ada hal-hal yang selalu kita ingat,<br class="hidden sm:block">
                dan santapan lezat adalah salah satunya.
            </h3>

            {{-- Pil kata: baris (di bawah md) --}}
            <div class="relative flex md:hidden flex-wrap justify-center gap-2 mt-5">
                <span class="pil-garis">Autentik</span>
                <span class="pil-garis">Segar</span>
                <span class="pil-garis">Lezat</span>
                <span class="pil-garis">Alami</span>
            </div>
        </div>
    </section>

    {{-- ==================== 5. MENU PILIHAN ==================== --}}
    @php
        $daftarMenu = isset($menus) ? collect($menus)->take(4) : collect();
    @endphp
    <section id="menu-pilihan" class="relative z-10 max-w-[1100px] mx-auto px-4 sm:px-8 py-10 sm:py-14">
        <div class="flex items-center gap-3 mb-6 sm:mb-8 reveal">
            <span class="relative w-11 h-11 sm:w-12 sm:h-12 shrink-0 flex items-center justify-center">
                <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                    <span class="material-symbols-outlined text-lg sm:text-xl">restaurant</span>
                </span>
            </span>
            <h2 class="font-bold text-base sm:text-xl uppercase text-[#4a1f10] leading-tight min-w-0">Menikmati Kuliner Kami</h2>
            <span class="flex-1 h-px bg-[#4a1f10]/40 hidden xs:block min-w-[1.5rem]"></span>
            <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
        </div>

        @if ($daftarMenu->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-3 gap-y-6 sm:gap-x-5 sm:gap-y-8">
                @foreach ($daftarMenu as $menu)
                    @php
                        $isPaket = (isset($menu->category) && stripos($menu->category->name, 'paket') !== false)
                                   || (isset($menu->name) && stripos($menu->name, 'paket') !== false);
                    @endphp
                    <a href="{{ route('restoran.show', $menu->id) }}" class="group block min-w-0 reveal" style="--tw-delay: {{ $loop->index * 90 }}ms; transition-delay: var(--tw-delay);">
                        {{-- Bingkai gapura (lengkung) --}}
                        <div class="p-1.5 rounded-t-[5rem] rounded-b-[1.3rem] border border-[#c97b3d]/50 group-hover:border-[#c97b3d] group-hover:-translate-y-1 transition duration-300">
                            <div class="relative aspect-[4/5] rounded-t-[4.5rem] rounded-b-2xl overflow-hidden bg-[#efdcc0]">
                                <img src="{{ $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? ''))) }}"
                                     alt="{{ $menu->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'">

                                <div class="absolute bottom-2 left-2 flex flex-wrap gap-1">
                                    @if ($isPaket)
                                        <span class="bg-[#f7ecd9] text-[#4a1f10] text-[9px] font-bold px-2 py-0.5 rounded-full">PAKET</span>
                                    @endif
                                    @if ($menu->is_promo)
                                        <span class="bg-[#8b2611] text-[#f7ecd9] text-[9px] font-bold px-2 py-0.5 rounded-full">PROMO</span>
                                    @endif
                                    @if ($menu->is_new)
                                        <span class="bg-[#4a1f10] text-[#f7ecd9] text-[9px] font-bold px-2 py-0.5 rounded-full">BARU</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-center gap-1.5 mt-3">
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                            <h4 class="text-[11px] sm:text-[12px] font-bold uppercase text-[#4a1f10] leading-tight line-clamp-1">{{ $menu->name }}</h4>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        </div>

                        <div class="mt-1 flex items-baseline justify-center gap-2 flex-wrap">
                            @if ($menu->is_promo && $menu->promo_price)
                                <span class="text-sm font-bold text-[#8b2611]">Rp {{ number_format($menu->promo_price, 0, ',', '.') }}</span>
                                <span class="text-[10px] text-[#8a5a44] line-through">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-sm font-bold text-[#8b2611]">
                                    {{ $menu->formatted_price ?? ('Rp ' . number_format($menu->price, 0, ',', '.')) }}
                                </span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-center text-xs text-[#8a5a44] py-8 border border-dashed border-[#4a1f10]/30 rounded-2xl">
                Menu belum tersedia saat ini.
            </p>
        @endif

        <div class="mt-9 sm:mt-10 text-center reveal">
            <a href="{{ route('restoran.menu') }}"
               class="btn-bata inline-flex items-center gap-2 px-7 py-3 rounded-full text-[11px] font-semibold uppercase tracking-wider">
                Lihat Semua Menu
                <span class="material-symbols-outlined text-base">arrow_right_alt</span>
            </a>
        </div>
    </section>

    {{-- ==================== 6. KEUNGGULAN ==================== --}}
    <section class="relative z-10 max-w-[1100px] mx-auto px-4 sm:px-8 pb-12 sm:pb-16 reveal">
        <div class="relative border border-[#4a1f10]/25 rounded-3xl p-5 sm:p-7 grid grid-cols-1 md:grid-cols-[1.2fr_3fr] gap-6 items-center overflow-hidden bg-[#fbf4e6]/60">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <span class="absolute -top-2 -left-2 w-5 h-5 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
            <span class="absolute -bottom-2 -right-2 w-5 h-5 rotate-45 bg-[#4a1f10]/60" aria-hidden="true"></span>

            <div class="relative text-center md:text-left">
                <div class="font-condensed font-black text-4xl sm:text-5xl leading-[0.9] text-[#4a1f10]">
                    Kampoeng<br>Ulin
                </div>
                <div class="flex items-center justify-center md:justify-start gap-2 mt-3" aria-hidden="true">
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#4a1f10]"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                </div>
            </div>

            <div class="relative grid grid-cols-2 md:grid-cols-4 gap-y-5 md:gap-y-0 md:divide-x divide-[#4a1f10]/25 text-center">
                @php
                    $unggulan = [
                        ['eco', 'Bahan Alami', 'Tanpa pengawet buatan'],
                        ['soup_kitchen', 'Koki Berpengalaman', 'Otentik dan teruji rasa'],
                        ['favorite', 'Ramah Keluarga', 'Nyaman dengan area luas'],
                        ['moped', 'Pelayanan Ramah', 'Penyajian hangat dan efisien'],
                    ];
                @endphp
                @foreach ($unggulan as [$ikon, $judul, $ket])
                    <div class="px-2 sm:px-3 py-2 flex flex-col items-center gap-1.5">
                        <span class="relative w-12 h-12 flex items-center justify-center text-[#4a1f10]">
                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="w-9 h-9 rounded-full border border-[#4a1f10]/40 bg-[#f7ecd9] flex items-center justify-center">
                                <span class="material-symbols-outlined text-xl">{{ $ikon }}</span>
                            </span>
                        </span>
                        <h5 class="text-[10px] font-bold uppercase text-[#4a1f10] leading-tight">{{ $judul }}</h5>
                        <p class="text-[10px] text-[#6b4a3a] leading-tight">{{ $ket }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Tepi tumpal: peralihan krem ke coklat --}}
    <div class="tumpal-atas relative z-10" aria-hidden="true"></div>

    {{-- ==================== 7. FOOTER ==================== --}}
    <footer id="kontak" class="relative bg-[#4a1f10] text-[#f7ecd9]/80 overflow-hidden">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

        {{-- Siluet perbukitan (dekorasi) --}}
        <svg class="absolute bottom-0 left-0 w-full h-20 sm:h-28 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
            <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
        </svg>

        <svg class="animate-sway hidden md:block absolute left-6 lg:left-16 bottom-4 w-10 h-20 text-[#f7ecd9]/15" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden md:block absolute right-6 lg:right-16 bottom-4 w-10 h-20 text-[#f7ecd9]/15 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative max-w-[1100px] mx-auto px-5 sm:px-10 py-9 space-y-5">
            <div class="flex items-center justify-center gap-2" aria-hidden="true">
                <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#d68a4c]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-between gap-5 border-b border-[#f7ecd9]/15 pb-5">
                <div class="text-center md:text-left">
                    <h3 class="font-condensed text-xl sm:text-2xl font-bold text-[#f7ecd9]">Kampoeng Ulin Cikidang</h3>
                    <p class="text-xs">Wisata Kuliner & Rekreasi Alam Sukabumi</p>
                </div>

                {{-- Icon Social Media Kampoeng Ulin Cikidang --}}
                <div class="flex items-center gap-3">
                    {{-- WhatsApp --}}
                    <a href="https://wa.me/6285694052034?text=Halo%20Kampoeng%20Ulin%2C%20saya%20ingin%20bertanya%20mengenai%20menu%20restoran." 
                       target="_blank" rel="noopener" title="WhatsApp"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                    </a>

                    {{-- Instagram --}}
                    <a href="https://www.instagram.com/kampoengulincikidang/" 
                       target="_blank" rel="noopener" title="Instagram"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>

                    {{-- TikTok --}}
                    <a href="https://www.tiktok.com/@kampoengulincikidang" 
                       target="_blank" rel="noopener" title="TikTok"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition group">
                        <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.98-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.67 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.3 2.56.01 1.01.55 1.97 1.4 2.48.98.58 2.22.61 3.2.06.87-.48 1.42-1.41 1.45-2.41.03-3.39.01-6.78.02-10.17z"/>
                        </svg>
                    </a>

                    {{-- Facebook --}}
                    <a href="https://www.facebook.com/kampoengulincikidang" 
                       target="_blank" rel="noopener" title="Facebook"
                       class="w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition group">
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
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (e) { io.observe(e); });
    })();
</script>

</body>
</html>