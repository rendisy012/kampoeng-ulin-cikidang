<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kampoeng Ulin Cikidang — Cinta Pada Pandangan Pertama, Saatnya Kabur Sejenak!</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;0,800;1,500;1,600;1,700&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <noscript><style>.reveal { opacity: 1 !important; transform: none !important; }</style></noscript>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                // Breakpoint "xs" didefinisikan lengkap agar urutan media query benar
                screens: {
                    xs: '400px',
                    sm: '640px',
                    md: '768px',
                    lg: '1024px',
                    xl: '1280px',
                    '2xl': '1536px'
                },
                extend: {
                    colors: {
                        "primary": "#4a1f10",
                        "chocolate-deep": "#4a1f10",
                        "chocolate-warm": "#6b2a14",
                        "beige-warm": "#f7ecd9",
                        "cream": "#fbf4e6",
                        "on-surface": "#3a1a0e",
                        "surface-variant": "#f7ecd9",
                        "outline": "#8a5a44",
                        "secondary": "#c97b3d"
                    },
                    maxWidth: { "container-max": "1240px" },
                    spacing: { "gutter": "2rem", "xl": "5rem" },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "1rem",
                        "2xl": "2rem",
                        "3xl": "3.5rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        "inter": ["Inter", "sans-serif"],
                        "display": ["Playfair Display", "serif"],
                        "sans": ["Plus Jakarta Sans", "sans-serif"],
                        "body": ["Plus Jakarta Sans", "sans-serif"],
                        "resto": ["Plus Jakarta Sans", "sans-serif"],
                        "condensed": ["Barlow Condensed", "sans-serif"]
                    }
                },
            },
        }
    </script>
    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
            --ink: #3a1a0e;
        }

        html { -webkit-text-size-adjust: 100%; }
        body { background-color: #fbf4e6; color: #3a1a0e; font-family: 'Plus Jakarta Sans', sans-serif; }
        img { max-width: 100%; }

        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; text-transform: none; }

        /* ========== TOMBOL ========== */
        .btn-bata { background: var(--bata); color: #fff; transition: background .2s, transform .2s, box-shadow .2s; min-height: 44px; box-shadow: 0 10px 20px -8px rgba(139,38,17,.6); }
        .btn-bata:hover { background: #6d1c0b; transform: translateY(-2px); }
        .btn-bata:active { transform: translateY(0); }
        .btn-coklat { background: var(--coklat-tua); color: var(--krem); transition: background .2s, transform .2s; min-height: 44px; }
        .btn-coklat:hover { background: #6b2a14; transform: translateY(-2px); }
        .pil-garis { border: 1px solid currentColor; border-radius: 9999px; padding: 3px 14px; font-size: 11px; letter-spacing: .04em; text-transform: uppercase; opacity: .85; }

        /* ========== ORNAMEN ========== */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.09' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.25'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .tumpal-bawah {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 0h32L16 16z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-atas {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-krem {
            height: 14px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%23f7ecd9'/%3E%3C/svg%3E") repeat-x 0 0 / 28px 14px;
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
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(6deg); }
        }
        @keyframes floatReverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(10px) rotate(-8deg); }
        }
        @keyframes heroIn {
            0% { opacity: 0; transform: translateY(28px); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes marquee { to { transform: translateX(-50%); } }

        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-leaf-1 { animation: floatSlow 5s ease-in-out infinite; }
        .animate-leaf-2 { animation: floatReverse 6s ease-in-out infinite 1s; }
        .animate-leaf-3 { animation: floatSlow 7s ease-in-out infinite .5s; }
        .animate-leaf-4 { animation: floatReverse 5.5s ease-in-out infinite 1.5s; }
        .animate-leaf-5 { animation: floatSlow 6.5s ease-in-out infinite 2s; }
        .hero-in { opacity: 0; animation: heroIn .9s cubic-bezier(.22,1,.36,1) forwards; }

        /* Muncul halus saat di-scroll */
        .reveal { opacity: 0; transform: translateY(26px); transition: opacity .8s ease, transform .8s cubic-bezier(.22,1,.36,1); }
        .reveal-left { transform: translateX(-30px); }
        .reveal-zoom { transform: scale(.94); }
        .reveal.in { opacity: 1; transform: none; }

        /* Bentuk hero */
        .sunergy-hero-shape { border-radius: 2rem; box-shadow: 0 30px 60px -15px rgba(74, 31, 16, 0.4); }
        @media (min-width: 640px) { .sunergy-hero-shape { border-radius: 3rem; } }
        @media (min-width: 1024px) {
            .sunergy-hero-shape {
                border-radius: 3.5rem;
                clip-path: polygon(
                    0 0, 100% 0,
                    100% calc(100% - 110px), 99.9% calc(100% - 96px), 99.6% calc(100% - 87px), 99.0% calc(100% - 80px),
                    98.1% calc(100% - 75px), 97.0% calc(100% - 72px), 95.5% calc(100% - 70.5px), 94.0% calc(100% - 70px),
                    50% calc(100% - 70px),
                    47.5% calc(100% - 69.8px), 45.5% calc(100% - 68.5px), 44.0% calc(100% - 65.0px), 42.5% calc(100% - 58.0px),
                    41.0% calc(100% - 47.0px), 39.5% calc(100% - 33.0px), 38.0% calc(100% - 19.0px), 36.8% calc(100% - 8.5px),
                    35.8% calc(100% - 2.5px), 35.0% calc(100% - 0.5px), 34.2% 100%,
                    0 100%
                );
            }
        }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }

        /* Tombol kembali ke atas */
        .to-top { opacity: 0; transform: translateY(16px) scale(.9); pointer-events: none; transition: opacity .3s, transform .3s; }
        .to-top.show { opacity: 1; transform: none; pointer-events: auto; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-bob, .animate-sway, .animate-leaf-1, .animate-leaf-2, .animate-leaf-3, .animate-leaf-4, .animate-leaf-5 { animation: none !important; }
            .reveal, .hero-in { opacity: 1; transform: none; transition: none; animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="relative font-sans selection:bg-[#4a1f10] selection:text-[#f7ecd9]">

    @php
        if (!function_exists('safe_route')) {
            function safe_route($name, $params = [], $fallback = '#') {
                return \Illuminate\Support\Facades\Route::has($name)
                    ? route($name, $params)
                    : $fallback;
            }
        }
    @endphp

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

    {{-- Bar progres scroll --}}
    <div id="progress" class="fixed top-0 left-0 h-[3px] w-0 z-[70] bg-gradient-to-r from-[#c97b3d] to-[#8b2611]" aria-hidden="true"></div>

    {{-- ORNAMEN LATAR HALAMAN (tetap di belakang seluruh konten) --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10" aria-hidden="true">
        <div class="absolute -top-28 -left-28 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute -top-12 -left-12 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[40%] -right-32 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full" style="background: rgba(201,123,61,0.09);"></div>
        <div class="absolute top-[44%] -right-16 w-48 h-48 sm:w-72 sm:h-72 rounded-full border-2 border-[#4a1f10]/10"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full" style="background: rgba(74,31,16,0.05);"></div>
        <div class="orn-dots absolute top-24 right-2 sm:right-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute bottom-24 left-2 sm:left-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>
        <span class="animate-bob absolute top-[20%] left-[4%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[55%] left-[3%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[32%] right-[4%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
        <span class="animate-bob absolute top-[78%] right-[5%] w-3 h-3 bg-[#4a1f10]/25" style="animation-delay:2s;"></span>
    </div>

    <main class="relative overflow-x-hidden">

        <!-- ================= HERO SECTION UTAMA ================= -->
        <section class="relative w-full flex flex-col pb-2 sm:pb-4" x-data="{ mobileMenuOpen: false }">

            <div class="px-2 sm:px-4 md:px-6 pt-2 sm:pt-4 max-w-[1760px] mx-auto w-full">
                <div class="sunergy-hero-shape relative w-full min-h-[520px] sm:min-h-[640px] lg:min-h-[780px] overflow-hidden flex flex-col justify-between p-4 xs:p-5 sm:p-10 md:p-14 ring-4 sm:ring-8 ring-[#4a1f10]/10">

                    <!-- Gambar latar + lapisan coklat + kawung -->
                    <div class="absolute inset-0 z-0">
                        <img id="heroImg" src="{{ asset('images/KUC.jpeg') }}" alt="Kampoeng Ulin Cikidang" class="w-full h-[112%] -top-[6%] absolute object-cover will-change-transform">
                        <div class="absolute inset-0 bg-black/30"></div>
                    </div>

                    <!-- Bingkai ornamen + belah ketupat -->
                    <div class="absolute inset-2 sm:inset-4 rounded-[1.4rem] sm:rounded-[2.4rem] lg:rounded-b-none border border-[#c97b3d]/60 lg:border-b-0 pointer-events-none z-10" aria-hidden="true"></div>
                    <span class="absolute top-[0.3rem] sm:top-[0.8rem] left-1/2 -translate-x-1/2 w-3 h-3 rotate-45 bg-[#c97b3d] z-10 pointer-events-none" aria-hidden="true"></span>
                    <span class="absolute top-1/2 left-[0.3rem] sm:left-[0.8rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d]/80 z-10 pointer-events-none hidden sm:block" aria-hidden="true"></span>
                    <span class="absolute top-1/2 right-[0.3rem] sm:right-[0.8rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d]/80 z-10 pointer-events-none hidden sm:block" aria-hidden="true"></span>

                    <!-- Dekorasi melayang -->
                    <div class="absolute -top-20 -right-20 sm:-top-28 sm:-right-28 w-56 h-56 sm:w-80 sm:h-80 rounded-full border border-dashed border-[#f7ecd9]/30 animate-spin-slow pointer-events-none z-10" aria-hidden="true"></div>
                    <div class="absolute -top-10 -right-10 sm:-top-16 sm:-right-16 w-36 h-36 sm:w-52 sm:h-52 rounded-full border border-[#c97b3d]/40 pointer-events-none z-10" aria-hidden="true"></div>
                    <svg class="animate-sway hidden md:block absolute bottom-24 right-8 lg:right-12 w-14 h-28 text-[#f7ecd9]/20 z-10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                    <span class="animate-bob absolute top-[30%] right-[8%] w-3 h-3 bg-[#c97b3d]/70 z-10 pointer-events-none hidden sm:block" aria-hidden="true"></span>
                    <span class="animate-bob absolute top-[62%] left-[48%] w-2.5 h-2.5 border-2 border-[#f7ecd9]/40 z-10 pointer-events-none hidden md:block" style="animation-delay:1.4s;" aria-hidden="true"></span>

                    <!-- NAVBAR -->
                    <nav class="relative z-50 flex items-center justify-between w-full px-1 sm:px-2 pt-1 sm:pt-2">
                        <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group">
                            <span class="relative w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center shrink-0" aria-hidden="true">
                                <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rotate-45 bg-[#c97b3d]"></span>
                            </span>
                            <span class="font-condensed font-extrabold text-lg sm:text-2xl leading-[0.9] tracking-tight text-[#f7ecd9] group-hover:opacity-80 transition-opacity">
                                KAMPOENG<br>ULIN
                            </span>
                        </a>

                        <div class="hidden lg:flex items-center gap-8 bg-[#4a1f10]/55 backdrop-blur-md px-7 py-2.5 rounded-full border border-[#c97b3d]/40 shadow-sm">
                            <a href="{{ route('home') }}" class="text-sm font-semibold text-white">Beranda</a>
                            <a href="{{ route('villas.index') }}" class="text-sm font-medium text-[#f7ecd9]/80 hover:text-white transition-colors">Villa</a>
                            <a href="{{ route('restoran.profile') }}" class="text-sm font-medium text-[#f7ecd9]/80 hover:text-white transition-colors">Restoran</a>
                            <a href="{{ safe_route('paket.index') }}" class="text-sm font-medium text-[#f7ecd9]/80 hover:text-white transition-colors">Aktivitas</a>
                            <a href="#berita" class="text-sm font-medium text-[#f7ecd9]/80 hover:text-white transition-colors">Tentang</a>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-3">
                            @auth
                            @php
                                $user = auth()->user();
                                $isAdmin = optional($user->role)->name === 'admin';
                                $dashboardRoute = $isAdmin ? route('admin.dashboard') : route('user.profile');
                            @endphp
                            <a href="{{ $dashboardRoute }}" class="flex items-center justify-center w-10 h-10 rounded-full border border-[#f7ecd9]/60 text-[#f7ecd9] hover:bg-white/15 transition-colors" aria-label="Dashboard">
                                <span class="material-symbols-outlined text-[20px]">person</span>
                            </a>
                            @else
                            <a href="{{ route('login') }}" class="btn-bata flex items-center justify-center px-5 py-2 rounded-full text-xs sm:text-sm font-bold">
                                Masuk
                            </a>
                            @endauth

                            <button @click="mobileMenuOpen = !mobileMenuOpen" class="flex lg:hidden items-center justify-center w-10 h-10 rounded-full border border-[#f7ecd9]/60 text-[#f7ecd9] relative focus:outline-none focus-visible:ring-2 focus-visible:ring-[#c97b3d]" aria-label="Buka menu" :aria-expanded="mobileMenuOpen">
                                <span x-show="!mobileMenuOpen" class="material-symbols-outlined text-[22px] absolute">menu</span>
                                <span x-show="mobileMenuOpen" x-cloak class="material-symbols-outlined text-[22px] absolute">close</span>
                            </button>
                        </div>

                        <!-- Menu mobile -->
                        <div x-show="mobileMenuOpen" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             @click.outside="mobileMenuOpen = false"
                             class="absolute top-[52px] sm:top-[64px] left-0 right-0 z-40 bg-[#fbf4e6] border border-[#c97b3d]/50 rounded-3xl p-3 sm:p-4 shadow-2xl lg:hidden text-[#4a1f10] overflow-hidden">
                            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <div class="relative flex flex-col space-y-1">
                                @foreach ([
                                    ['Beranda', route('home'), 'home'],
                                    ['Destinasi', route('villas.index'), 'villa'],
                                    ['Restoran', route('restoran.profile'), 'restaurant'],
                                    ['Aktivitas', safe_route('paket.index'), 'hiking'],
                                    ['Tentang', '#berita', 'info'],
                                ] as [$label, $url, $icon])
                                    <a href="{{ $url }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 py-2.5 px-3 text-sm font-semibold hover:bg-[#4a1f10] hover:text-[#f7ecd9] rounded-2xl transition-colors">
                                        <span class="material-symbols-outlined text-[20px] text-[#c97b3d]">{{ $icon }}</span>
                                        {{ $label }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </nav>

                    <!-- ISI HERO -->
                    <div class="relative z-20 w-full flex flex-col sm:flex-row justify-between sm:items-center my-auto py-8 sm:py-12 gap-6 sm:gap-8 px-1 sm:px-2">

                        <div class="max-w-full sm:max-w-[60%] lg:max-w-2xl space-y-3 sm:space-y-5">
                            <div class="hero-in flex items-center gap-2.5" style="animation-delay:.1s">
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                                <span class="text-[9px] sm:text-[11px] font-extrabold uppercase tracking-[0.25em] sm:tracking-[0.3em] text-[#f7ecd9]">Ekowisata • Alam • Kenyamanan</span>
                                <span class="h-px w-8 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                            </div>

                            <h1 class="hero-in font-condensed font-black text-white leading-[0.9]" style="animation-delay:.25s; font-size: clamp(3rem, 12vw, 6.5rem);">
                                Kampoeng
                                <span class="block font-script font-medium text-[#e9a867] leading-[1] -mt-1 sm:-mt-2" style="font-size:.78em;">Ulin Cikidang.</span>
                            </h1>

                            <p class="hero-in text-sm sm:text-base text-[#f7ecd9]/90 max-w-lg leading-relaxed" style="animation-delay:.4s">
                                Resor ekowisata terpadu di Cikidang, Sukabumi. Tempat pelarian sempurna untuk menyatu dengan alam dan ketenangan.
                            </p>

                            <div class="hero-in pt-1 sm:pt-3 flex flex-wrap items-center gap-3" style="animation-delay:.55s">
                                <a href="{{ safe_route('villas.index') }}" class="btn-bata rounded-full font-bold px-6 sm:px-8 py-3 text-xs sm:text-sm inline-flex items-center gap-2.5 uppercase tracking-wider group">
                                    <span>Jelajahi Sekarang</span>
                                    <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-1">arrow_forward</span>
                                </a>
                                <a href="{{ route('restoran.profile') }}" class="inline-flex items-center gap-2 px-5 py-3 min-h-[44px] rounded-full border border-[#f7ecd9]/60 text-[#f7ecd9] text-xs sm:text-sm font-semibold uppercase tracking-wider hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition">
                                    <span class="material-symbols-outlined text-[18px]">restaurant_menu</span>
                                    Menu Restoran
                                </a>
                            </div>
                        </div>

                        <!-- Info tiket & jam -->
                        <div class="hero-in flex flex-row sm:flex-col items-stretch sm:items-end gap-2.5 sm:gap-3.5 sm:self-end" style="animation-delay:.7s">
                            <div class="relative flex-1 sm:flex-none bg-[#4a1f10]/60 backdrop-blur-md px-4 py-3 sm:px-8 sm:py-5 rounded-2xl sm:rounded-[2rem] shadow-xl border border-[#c97b3d]/50 text-center sm:min-w-[230px] hover:scale-105 hover:-rotate-1 transition-all duration-300">
                                <span class="absolute -top-1.5 -right-1.5 w-3 h-3 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                                <span class="text-lg sm:text-3xl font-black text-white font-condensed block leading-none">
                                    Rp {{ number_format($tiketJam->harga_tiket ?? 15000, 0, ',', '.') }}
                                </span>
                                <span class="text-[9px] sm:text-[11px] font-bold text-[#e9a867] uppercase tracking-widest block mt-1">
                                    {{ $tiketJam->judul_tiket ?? 'Tiket Masuk' }}
                                </span>
                            </div>

                            <div class="flex-1 sm:flex-none bg-[#4a1f10]/60 backdrop-blur-md px-3 py-3 sm:px-6 sm:py-3 rounded-2xl shadow-xl border border-[#c97b3d]/50 flex items-center justify-center gap-2 sm:gap-3 hover:scale-105 hover:rotate-1 transition-all duration-300">
                                <span class="material-symbols-outlined text-[#e9a867] text-[18px]">schedule</span>
                                <span class="text-[10px] sm:text-xs font-bold text-white tracking-wide whitespace-nowrap">
                                    {{ $tiketJam->jam_buka ?? '07.00' }} - {{ $tiketJam->jam_tutup ?? '18.00' }} WIB
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Petunjuk scroll -->
                    <a href="#promo" class="relative z-20 hidden sm:flex self-center items-center gap-2 text-[#f7ecd9]/70 hover:text-white text-[10px] font-bold uppercase tracking-[0.3em] transition lg:mb-16" aria-label="Gulir ke bawah">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        Gulir
                        <span class="material-symbols-outlined text-[18px] animate-bounce">expand_more</span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= PROMO BANNER & VILLA UNGGULAN ================= -->
        <div id="promo" class="w-full max-w-[1536px] mx-auto px-3 sm:px-6 lg:px-8 pt-5 sm:pt-6 pb-10 sm:pb-14 relative z-30">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 lg:gap-8 items-stretch">

                <div class="lg:col-span-5 flex flex-col justify-between gap-4 w-full reveal">

                    <!-- Banner promo -->
                    <div class="rounded-[1.6rem] sm:rounded-[2.2rem] overflow-hidden relative shadow-lg min-h-[190px] sm:min-h-[240px] flex items-stretch bg-[#4a1f10] border-4 border-white/90">
                        <div class="absolute inset-0 w-full h-full z-0">
                            <img src="{{ asset('images/RES.jpeg') }}" alt="Promo Kampoeng Ulin" class="w-full h-full object-cover object-right">
                            <div class="absolute inset-0 bg-gradient-to-r from-[#4a1f10] via-[#4a1f10]/85 to-[#4a1f10]/10"></div>
                        </div>
                        <span class="absolute top-2 left-2 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg z-10" aria-hidden="true"></span>
                        <span class="absolute bottom-2 right-2 w-5 h-5 border-b-2 border-r-2 border-[#c97b3d] rounded-br-lg z-10" aria-hidden="true"></span>

                        <div class="pl-5 pr-3 py-5 sm:pl-8 sm:py-8 w-[78%] sm:w-[65%] flex flex-col justify-center relative z-10">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                <span class="text-[10px] sm:text-[11px] font-extrabold tracking-[0.25em] uppercase text-[#e9a867]">Promo Terbatas</span>
                            </div>
                            <h3 class="font-condensed font-black text-2xl sm:text-4xl text-white leading-[0.95]">Nginap Lama,<br>Lebih Hemat</h3>
                            <p class="text-[#f7ecd9]/90 text-xs sm:text-sm mt-2 line-clamp-2 leading-snug">
                                Booking akhir pekan dan nikmati suasana Cikidang.
                            </p>
                            <div class="mt-3 sm:mt-5">
                                <a href="{{ safe_route('villas.index') }}" class="btn-bata inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-[11px] sm:text-xs font-bold uppercase tracking-wider">
                                    Lihat Villa
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik (angka menghitung naik saat terlihat) -->
                    <div class="relative bg-[#fbf4e6]/80 rounded-[1.6rem] sm:rounded-[2.2rem] p-3 sm:p-6 shadow-sm border border-[#4a1f10]/20 grid grid-cols-3 gap-1 sm:gap-2 text-center overflow-hidden">
                        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <span class="absolute -top-1.5 -left-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
                        <div class="relative flex flex-col items-center justify-center py-1">
                            <span class="material-symbols-outlined text-[#8b2611] text-[22px] sm:text-[26px]">villa</span>
                            <h4 class="font-condensed font-black text-2xl sm:text-4xl text-[#4a1f10] leading-none mt-1"><span data-count="7" data-suffix="+">7+</span></h4>
                            <span class="text-[9px] sm:text-[10px] text-[#8a5a44] uppercase tracking-widest font-bold mt-1">Destinasi</span>
                        </div>
                        <div class="relative border-x border-[#4a1f10]/20 flex flex-col items-center justify-center px-0.5 py-1">
                            <span class="material-symbols-outlined text-[#8b2611] text-[22px] sm:text-[26px]">restaurant_menu</span>
                            <h4 class="font-condensed font-black text-2xl sm:text-4xl text-[#4a1f10] leading-none mt-1"><span data-count="2000" data-suffix="+">2000+</span></h4>
                            <span class="text-[9px] sm:text-[10px] text-[#8a5a44] uppercase tracking-widest font-bold mt-1">Pengalaman</span>
                        </div>
                        <div class="relative flex flex-col items-center justify-center py-1">
                            <span class="material-symbols-outlined text-[#8b2611] text-[22px] sm:text-[26px]">sentiment_very_satisfied</span>
                            <h4 class="font-condensed font-black text-2xl sm:text-4xl text-[#4a1f10] leading-none mt-1"><span data-count="18" data-suffix="K+">18K+</span></h4>
                            <span class="text-[9px] sm:text-[10px] text-[#8a5a44] uppercase tracking-widest font-bold mt-1">Tamu Puas</span>
                        </div>
                    </div>
                </div>

                <!-- Villa unggulan -->
                <div class="lg:col-span-7 lg:-mt-20 relative z-30 w-full overflow-hidden flex flex-col justify-start reveal" style="transition-delay:120ms;">

                    <div class="flex justify-between items-center mb-1 px-1 lg:pl-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                            <h2 class="font-condensed font-black text-xl sm:text-3xl text-[#4a1f10] leading-none">Villa Unggulan</h2>
                            <span class="h-px w-8 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                        </div>
                        <a href="{{ safe_route('villas.index') }}" class="text-[11px] sm:text-xs font-bold text-[#8b2611] hover:underline flex items-center gap-1 min-h-[44px]">
                            Lihat Semua <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="flex lg:grid lg:grid-cols-3 gap-3 sm:gap-5 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-3 pt-1 -mx-1 px-1">
                        @forelse($villas ?? [] as $villa)
                        @php
                            $todayName = now()->format('D');
                            $isTodayWeekend = in_array($todayName, ['Fri', 'Sat']);
                            $activePrice = $isTodayWeekend ? ($villa->weekend_price ?? $villa->weekday_price) : $villa->weekday_price;
                        @endphp

                        <!-- Kartu berbingkai gapura -->
                        <a href="{{ route('villas.show', $villa->id) }}" class="snap-start flex-shrink-0 w-[46vw] max-w-[200px] sm:max-w-none sm:w-[210px] lg:w-auto group block">
                            <div class="p-1.5 rounded-t-[4rem] sm:rounded-t-[5rem] rounded-b-[1.2rem] sm:rounded-b-[1.6rem] border border-[#c97b3d]/50 group-hover:border-[#c97b3d] group-hover:-translate-y-1.5 transition duration-300">
                                <div class="relative h-[230px] sm:h-[330px] rounded-t-[3.5rem] sm:rounded-t-[4.5rem] rounded-b-2xl sm:rounded-b-[1.3rem] overflow-hidden bg-[#4a1f10] flex flex-col justify-between p-3 sm:p-5 shadow-lg">
                                    <img loading="lazy" src="{{ Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image) }}" alt="{{ $villa->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#2a0f07]/95 via-[#4a1f10]/30 to-transparent"></div>

                                    <div class="relative z-10 flex justify-center pt-3 sm:pt-5">
                                        <span class="bg-[#f7ecd9] px-2.5 py-1 rounded-full text-[9px] sm:text-[10px] font-extrabold text-[#4a1f10] shadow-sm flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span> Prime
                                        </span>
                                    </div>

                                    <div class="relative z-10 text-white flex flex-col justify-end">
                                        <h4 class="text-[10px] sm:text-xs font-semibold text-[#f7ecd9]/80">Mulai: Rp {{ number_format($activePrice, 0, ',', '.') }}</h4>
                                        <h3 class="text-sm sm:text-lg font-black text-white line-clamp-1 mt-0.5">{{ $villa->name }}</h3>
                                        <div class="flex items-center justify-between pt-2 mt-2 border-t border-[#f7ecd9]/25 text-[10px] sm:text-[11px] text-[#f7ecd9]/85">
                                            <div class="flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[14px] sm:text-[15px]">hotel</span>
                                                <span>{{ $villa->capacity }} Org</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[14px] sm:text-[15px]">home</span>
                                                <span>Resort</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="col-span-full w-full py-8 sm:py-10 text-center bg-[#fbf4e6]/80 rounded-3xl border border-dashed border-[#4a1f10]/30">
                            <p class="text-[#8a5a44] font-bold text-xs">Belum ada unit villa yang tersedia saat ini.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        <!-- ================= TENTANG KAMI ================= -->
        <section id="tentang" class="pt-8 pb-20 sm:pb-24 md:pb-28 overflow-hidden relative" x-data="{ expanded: false }">
            <svg class="animate-sway hidden lg:block absolute left-2 bottom-10 w-14 h-28 text-[#4a1f10]/12 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            <div class="max-w-container-max mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

                    <!-- Judul (mobile) -->
                    <div class="block lg:hidden text-center sm:text-left reveal">
                        <div class="flex items-center justify-center sm:justify-start gap-2.5 mb-2">
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Tentang Kami</span>
                            <span class="h-px w-10 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                        </div>
                        <h2 class="font-condensed font-black text-4xl sm:text-5xl text-[#4a1f10] leading-[0.95]">
                            {{ $tentang->judul ?? 'Suasana di Mana Alam dan Kemewahan Menyatu' }}
                        </h2>
                    </div>

                    <!-- Kolase foto -->
                    <div class="lg:col-span-6 relative w-full flex justify-center py-4 reveal reveal-zoom">
                        <div class="relative w-full max-w-lg h-[340px] xs:h-[390px] sm:h-[460px] md:h-[500px] flex items-center">

                            <!-- Ornamen di belakang foto -->
                            <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-[70%] aspect-square rounded-full border-2 border-dashed border-[#c97b3d]/50 animate-spin-slow pointer-events-none" aria-hidden="true"></div>
                            <div class="absolute -right-6 top-6 w-24 h-24 sm:w-32 sm:h-32 orn-dots opacity-25 pointer-events-none" aria-hidden="true"></div>
                            <span class="animate-bob absolute top-2 left-[48%] w-3 h-3 bg-[#c97b3d] z-30" aria-hidden="true"></span>
                            <span class="animate-bob absolute bottom-2 left-[38%] w-2.5 h-2.5 border-2 border-[#4a1f10]/50 z-30" style="animation-delay:1s;" aria-hidden="true"></span>

                            <!-- Foto utama: bingkai gapura -->
                            <div class="absolute left-0 w-[55%] h-[92%] z-10 group">
                                <div class="w-full h-full p-1.5 rounded-t-[7rem] rounded-b-[1.6rem] border border-[#c97b3d]/60 bg-[#fbf4e6]">
                                    <div class="w-full h-full rounded-t-[6.4rem] rounded-b-[1.3rem] overflow-hidden shadow-2xl">
                                        <img alt="Tentang Kampoeng Ulin" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000" src="{{ isset($tentang->gambar_utama) ? asset('storage/' . $tentang->gambar_utama) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYRgdbYPUZTY_SlC90mBmuZNf2hTW5nDGKf3rz9KI5-ZjpgpK-0V1vS5K5FP_p9xXwUiCMYjDexOm5lBi079Kcye45e3xlULaSJcB1lBmwZZJwCtczHx0u2_10AXMmpYl0Ej4spOjuVYGVbnymOq-y7fU5YrSYbv1Vad7sZNHIpnAsKjyLpoqIZRDJvrpDXuhyAZEnMUr34_mwQGlB2--DFQFEU7AqUKzfm5jLm6gsoDAxV7Kx3JIo-g' }}"/>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute right-0 w-[42%] h-[92%] flex flex-col justify-between z-20">
                                <div class="w-full h-[47%] rounded-[1.6rem] sm:rounded-[2rem] overflow-hidden shadow-xl border-4 border-[#fbf4e6] ring-1 ring-[#c97b3d]/50 group hover:-rotate-2 transition-transform duration-500">
                                    <img alt="Suasana Alam" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000" src="{{ isset($tentang->gambar_suasana) ? asset('storage/' . $tentang->gambar_suasana) : 'https://images.unsplash.com/photo-1433086966358-54859d0ed716?w=600&auto=format&fit=crop&q=80' }}"/>
                                </div>
                                <div class="w-full h-[47%] rounded-[1.6rem] sm:rounded-[2rem] overflow-hidden shadow-xl border-4 border-[#fbf4e6] ring-1 ring-[#c97b3d]/50 group hover:rotate-2 transition-transform duration-500">
                                    <img alt="Fasilitas Resort" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-1000" src="{{ isset($tentang->gambar_fasilitas) ? asset('storage/' . $tentang->gambar_fasilitas) : 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&auto=format&fit=crop&q=80' }}"/>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Teks -->
                    <div class="lg:col-span-6 space-y-6 lg:space-y-8 min-w-0 reveal" style="transition-delay:120ms;">

                        <div class="hidden lg:block">
                            <div class="flex items-center gap-2.5 mb-3">
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                                <span class="text-xs font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Tentang Kami</span>
                                <span class="h-px w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                            </div>
                            <h2 class="font-condensed font-black text-5xl xl:text-6xl text-[#4a1f10] leading-[0.95]">
                                {{ $tentang->judul ?? 'Suasana di Mana Alam dan Kemewahan Menyatu' }}
                            </h2>
                        </div>

                        <div class="relative">
                            <div class="text-[#6b4a3a] leading-relaxed text-sm sm:text-base transition-all duration-500 overflow-hidden" :class="expanded ? 'max-h-[1000px]' : 'max-h-[85px] sm:max-h-[110px]'">
                                {{ $tentang->deskripsi ?? 'Kampoeng Ulin Cikidang lebih dari sekadar resor ekowisata biasa. Kami merangkul keindahan alam Sukabumi yang masih asri untuk memberikan pengalaman liburan yang tak terlupakan bagi Anda dan keluarga.' }}
                            </div>
                            <div class="mt-4">
                                <button @click="expanded = !expanded" class="btn-bata inline-flex items-center gap-3 font-bold text-xs sm:text-sm uppercase tracking-wider px-6 py-3 rounded-full">
                                    <span x-text="expanded ? 'Lebih Sedikit' : 'Selengkapnya'"></span>
                                    <span class="material-symbols-outlined text-sm transition-transform duration-300" :class="expanded ? '-rotate-90' : ''">arrow_forward</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 xs:grid-cols-2 gap-3 sm:gap-5 pt-2" x-data="{ poin1Expanded: false, poin2Expanded: false }">

                            <div class="relative group p-4 sm:p-6 bg-[#fbf4e6]/80 rounded-3xl border border-[#4a1f10]/20 flex flex-col justify-between hover:-translate-y-1 hover:shadow-lg hover:border-[#c97b3d] transition-all duration-300 overflow-hidden">
                                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                                <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]/80" aria-hidden="true"></span>
                                <div class="relative pt-0.5">
                                    <span class="font-condensed font-black text-[#c97b3d] text-xl tracking-widest block mb-0.5">01</span>
                                    <h4 class="font-bold text-[#4a1f10] text-sm sm:text-base mb-1 leading-snug">{{ $tentang->poin1_judul ?? 'Zona Terpadu' }}</h4>
                                    <div class="text-xs sm:text-sm text-[#6b4a3a] leading-relaxed transition-all duration-300 overflow-hidden" :class="poin1Expanded ? 'max-h-[500px]' : 'max-h-[3rem] sm:max-h-[3.4rem]'">
                                        {{ $tentang->poin1_desc ?? 'Semua fasilitas dalam satu kawasan yang aman, asri, dan terpadu untuk kenyamanan maksimal Anda.' }}
                                    </div>
                                </div>
                                <div class="relative mt-3 pt-3 border-t border-[#4a1f10]/15">
                                    <button @click="poin1Expanded = !poin1Expanded" class="text-xs font-bold text-[#8b2611] focus:outline-none flex items-center gap-0.5 min-h-[32px]">
                                        <span x-text="poin1Expanded ? 'Lebih sedikit' : 'Selengkapnya →'"></span>
                                    </button>
                                </div>
                            </div>

                            <div class="relative group p-4 sm:p-6 bg-[#fbf4e6]/80 rounded-3xl border border-[#4a1f10]/20 flex flex-col justify-between hover:-translate-y-1 hover:shadow-lg hover:border-[#c97b3d] transition-all duration-300 overflow-hidden">
                                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                                <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#4a1f10]/60" aria-hidden="true"></span>
                                <div class="relative pt-0.5">
                                    <span class="font-condensed font-black text-[#4a1f10] text-xl tracking-widest block mb-0.5">02</span>
                                    <h4 class="font-bold text-[#4a1f10] text-sm sm:text-base mb-1 leading-snug">{{ $tentang->poin2_judul ?? 'Akses Mudah' }}</h4>
                                    <div class="text-xs sm:text-sm text-[#6b4a3a] leading-relaxed transition-all duration-300 overflow-hidden" :class="poin2Expanded ? 'max-h-[500px]' : 'max-h-[3rem] sm:max-h-[3.4rem]'">
                                        {{ $tentang->poin2_desc ?? 'Dapat diakses dengan mudah menggunakan berbagai jenis kendaraan pribadi maupun bus pariwisata.' }}
                                    </div>
                                </div>
                                <div class="relative mt-3 pt-3 border-t border-[#4a1f10]/15">
                                    <button @click="poin2Expanded = !poin2Expanded" class="text-xs font-bold text-[#8b2611] focus:outline-none flex items-center gap-0.5 min-h-[32px]">
                                        <span x-text="poin2Expanded ? 'Lebih sedikit' : 'Selengkapnya →'"></span>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= BANNER TAGLINE ================= -->
        <section class="relative z-10 max-w-container-max mx-auto px-4 sm:px-6 lg:px-10 pb-16 sm:pb-20 reveal">
            <div class="relative bg-[#4a1f10] text-[#f7ecd9] rounded-[1.5rem] sm:rounded-[1.75rem] px-5 sm:px-6 py-10 sm:py-14 text-center overflow-hidden">
                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

                <span class="absolute top-3 left-3 w-6 h-6 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
                <span class="absolute top-3 right-3 w-6 h-6 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>
                <span class="absolute bottom-3 left-3 w-6 h-6 border-b-2 border-l-2 border-[#c97b3d] rounded-bl-lg" aria-hidden="true"></span>
                <span class="absolute bottom-3 right-3 w-6 h-6 border-b-2 border-r-2 border-[#c97b3d] rounded-br-lg" aria-hidden="true"></span>

                <svg class="animate-sway hidden lg:block absolute left-24 top-1/2 -translate-y-1/2 w-9 h-[4.5rem] text-[#f7ecd9]/20" aria-hidden="true"><use href="#ranting"/></svg>
                <svg class="animate-sway hidden lg:block absolute right-24 top-1/2 -translate-y-1/2 w-9 h-[4.5rem] text-[#f7ecd9]/20 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

                <span class="pil-garis hidden md:inline-block absolute top-5 left-12 -rotate-3">Asri</span>
                <span class="pil-garis hidden md:inline-block absolute bottom-5 left-16 rotate-3">Sejuk</span>
                <span class="pil-garis hidden md:inline-block absolute top-7 right-12 rotate-2">Hangat</span>
                <span class="pil-garis hidden md:inline-block absolute bottom-5 right-16 -rotate-2">Alami</span>

                <span class="relative material-symbols-outlined text-base block mb-2">favorite</span>
                <h3 class="relative font-condensed font-extrabold text-xl sm:text-3xl leading-tight max-w-xl mx-auto px-2 sm:px-6">
                    Ada tempat yang selalu kita ingat,<br class="hidden sm:block">
                    dan Cikidang adalah salah satunya.
                </h3>

                <div class="relative flex md:hidden flex-wrap justify-center gap-2 mt-5">
                    <span class="pil-garis">Asri</span>
                    <span class="pil-garis">Sejuk</span>
                    <span class="pil-garis">Hangat</span>
                    <span class="pil-garis">Alami</span>
                </div>
            </div>
        </section>

        <!-- ================= FASILITAS ================= -->
        <section id="fasilitas" class="pt-2 pb-20 sm:pb-24 md:pb-28 relative scroll-mt-6" x-data="{ activeIndex: 0 }">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 lg:px-10">
                <div class="text-center mb-10 sm:mb-14 reveal">
                    <div class="flex items-center justify-center gap-3 mb-3">
                        <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Fasilitas Lengkap</span>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
                    </div>
                    <h2 class="font-condensed font-black text-4xl sm:text-5xl lg:text-6xl text-[#4a1f10] leading-[0.95]">Segala yang Anda Butuhkan</h2>
                </div>

                <div class="flex flex-row overflow-x-auto lg:overflow-x-visible gap-4 sm:gap-6 h-[420px] sm:h-[450px] lg:h-[480px] pb-4 no-scrollbar snap-x snap-mandatory lg:snap-none reveal" style="transition-delay:100ms;">
                    @forelse($fasilitas ?? [] as $index => $item)
                        <div @mouseenter="activeIndex = {{ $index }}" @click="activeIndex = {{ $index }}" tabindex="0" @keydown.enter="activeIndex = {{ $index }}" class="group relative overflow-hidden rounded-[2rem] sm:rounded-[2.6rem] shadow-xl transition-all duration-700 ease-out cursor-pointer flex-shrink-0 w-[78vw] max-w-[340px] sm:w-[320px] lg:max-w-none lg:w-auto h-full flex flex-col justify-end p-6 sm:p-9 snap-center lg:snap-align-none focus:outline-none focus-visible:ring-2 focus-visible:ring-[#c97b3d]" :class="activeIndex === {{ $index }} ? 'lg:flex-[2.5] sm:w-[400px]' : 'lg:flex-[1]' ">
                            <img alt="{{ $item->nama_fasilitas }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ asset('storage/' . $item->gambar) }}"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-[#2a0f07]/95 via-[#4a1f10]/45 to-transparent transition-opacity duration-500" :class="activeIndex === {{ $index }} ? 'opacity-95' : 'opacity-80'"></div>
                            <div class="absolute inset-2.5 rounded-[1.5rem] sm:rounded-[2.1rem] border border-[#c97b3d]/50 pointer-events-none transition-colors duration-500 group-hover:border-[#c97b3d]"></div>
                            <span class="absolute top-[0.35rem] left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] pointer-events-none"></span>
                            <div class="relative z-10 text-[#f7ecd9] transform transition-all duration-500">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                    <span class="h-px w-8 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                                </div>
                                <h3 class="font-condensed text-2xl sm:text-3xl font-black leading-none mb-1">{{ $item->nama_fasilitas }}</h3>
                                <div class="overflow-hidden transition-all duration-500" :class="activeIndex === {{ $index }} ? 'max-h-40 opacity-100 mt-2' : 'max-h-0 opacity-0'">
                                    @if($item->deskripsi)
                                        <p class="text-xs sm:text-sm text-[#f7ecd9]/90 leading-relaxed">{{ $item->deskripsi }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-[#8a5a44] w-full bg-[#fbf4e6]/80 border border-dashed border-[#4a1f10]/30 rounded-[2.5rem]">
                            <p class="font-bold text-sm">Belum ada fasilitas yang ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- ================= RESTORAN & MENU PILIHAN ================= -->
        @php
            $restoMenus = \App\Models\RestoMenu::latest()->take(3)->get();
            $showcase = $restoMenus->map(function ($m) {
                $promo = $m->is_promo && $m->promo_price;
                return [
                    'id'    => $m->id,
                    'name'  => $m->name,
                    'img'   => $m->image_url ?? (Str::startsWith($m->image ?? '', 'http') ? $m->image : asset('storage/' . ($m->image ?? ''))),
                    'price' => $promo
                        ? 'Rp ' . number_format($m->promo_price, 0, ',', '.')
                        : ($m->formatted_price ?? ('Rp ' . number_format($m->price, 0, ',', '.'))),
                    'old'   => $promo ? 'Rp ' . number_format($m->price, 0, ',', '.') : null,
                    'promo' => (bool) $promo,
                    'desc'  => Str::limit(strip_tags($m->description ?? 'Hidangan khas Kampoeng Ulin yang diolah dari bahan segar pilihan.'), 110),
                    'url'   => route('restoran.show', $m->id),
                ];
            })->values();
        @endphp

        <section class="relative" id="restaurant">

            {{-- Tepi tumpal atas: krem ke coklat --}}
            <div class="tumpal-atas relative z-10" aria-hidden="true"></div>

            <div class="relative bg-[#4a1f10] text-[#f7ecd9] overflow-hidden">
                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

                {{-- Ornamen latar --}}
                <div class="absolute -top-28 -left-28 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full border-[3px] border-[#c97b3d]/25 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-12 -left-12 w-44 h-44 sm:w-64 sm:h-64 rounded-full border border-dashed border-[#f7ecd9]/20 animate-spin-slow pointer-events-none" aria-hidden="true"></div>
                <div class="absolute bottom-0 -right-32 w-80 h-80 sm:w-[30rem] sm:h-[30rem] rounded-full pointer-events-none" style="background: rgba(201,123,61,0.10);" aria-hidden="true"></div>
                <svg class="animate-sway hidden lg:block absolute left-4 bottom-10 w-14 h-28 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <svg class="animate-sway hidden lg:block absolute right-4 top-24 w-14 h-28 text-[#f7ecd9]/15 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <span class="animate-bob absolute top-[18%] left-[6%] w-3 h-3 bg-[#c97b3d]/70 pointer-events-none hidden sm:block" aria-hidden="true"></span>
                <span class="animate-bob absolute top-[60%] right-[5%] w-2.5 h-2.5 border-2 border-[#f7ecd9]/40 pointer-events-none hidden sm:block" style="animation-delay:1.2s;" aria-hidden="true"></span>

                <div class="max-w-container-max mx-auto px-4 sm:px-6 lg:px-10 relative z-20 pt-14 sm:pt-20 pb-20 sm:pb-28">

                    {{-- ===== JUDUL ===== --}}
                    <div class="text-center mb-12 sm:mb-16 reveal">
                        <div class="flex items-center justify-center gap-3 mb-4">
                            <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                            <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.3em] text-[#e9a867]">Cita Rasa Nusantara</span>
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                            <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
                        </div>
                        <h2 class="font-condensed font-black leading-[0.9] text-[#f7ecd9]" style="font-size: clamp(2.8rem, 9vw, 5.5rem);">
                            Restoran
                            <span class="block font-script font-medium text-[#e9a867] -mt-1 sm:-mt-2" style="font-size:.62em;">& menu pilihan kami</span>
                        </h2>
                    </div>

                    {{-- ===== BARIS 1: FOTO GAPURA + CERITA ===== --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-center">

                        {{-- Foto restoran dalam bingkai gapura --}}
                        <div class="lg:col-span-5 reveal reveal-zoom">
                            <div class="relative max-w-md mx-auto">
                                {{-- lingkaran dashed berputar di belakang --}}
                                <div class="absolute -inset-4 sm:-inset-6 rounded-t-[11rem] rounded-b-[2.5rem] border-2 border-dashed border-[#c97b3d]/50 pointer-events-none" aria-hidden="true"></div>
                                <span class="absolute -top-3 left-1/2 -translate-x-1/2 w-3.5 h-3.5 rotate-45 bg-[#c97b3d] z-20" aria-hidden="true"></span>

                                <div class="group relative p-2 rounded-t-[10rem] rounded-b-[2rem] border border-[#c97b3d]/70 bg-[#4a1f10] shadow-2xl">
                                    <div class="relative rounded-t-[9.4rem] rounded-b-[1.5rem] overflow-hidden h-[400px] sm:h-[500px] w-full bg-[#2a0f07]">
                                        <img src="{{ asset('images/resto.jpg') }}"
                                            alt="Restoran Kampoeng Ulin"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                            onerror="this.src='https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=800&auto=format&fit=crop&q=80'">
                                    </div>
                                </div>

                                {{-- Cap bulat berputar --}}
                                <div class="absolute -top-2 -right-2 sm:-right-6 w-24 h-24 sm:w-28 sm:h-28 z-20" aria-hidden="true">
                                    <span class="absolute inset-0 rounded-full border border-dashed border-[#f7ecd9]/70 animate-spin-slow"></span>
                                    <span class="absolute inset-2 rounded-full bg-[#c97b3d] text-[#2a0f07] flex flex-col items-center justify-center text-center shadow-xl">
                                        <span class="material-symbols-outlined text-2xl sm:text-3xl">ramen_dining</span>
                                        <span class="font-condensed font-black text-[11px] sm:text-xs leading-none mt-0.5">Khas<br>Nusantara</span>
                                    </span>
                                </div>

                                {{-- Label nama di bawah foto --}}
                                <div class="absolute -bottom-5 left-4 sm:-left-5 z-20 bg-[#f7ecd9] text-[#4a1f10] pl-3 pr-5 py-2.5 rounded-2xl shadow-xl flex items-center gap-3 hover:-rotate-2 transition-transform">
                                    <span class="relative w-10 h-10 shrink-0 flex items-center justify-center">
                                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                        <span class="material-symbols-outlined text-xl">storefront</span>
                                    </span>
                                    <span class="leading-tight">
                                        <span class="block font-condensed font-black text-base">Resto Kampoeng Ulin</span>
                                        <span class="block text-[10px] font-bold uppercase tracking-widest text-[#8b2611]">Wisata Kuliner Cikidang</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Cerita + keunggulan --}}
                        <div class="lg:col-span-7 space-y-8 reveal" style="transition-delay:120ms;">
                            <div>
                                <div class="flex items-center gap-2.5 mb-3">
                                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                                    <span class="text-xs font-extrabold text-[#e9a867] uppercase tracking-[0.25em]">Pengalaman Bersantap Spesial</span>
                                    <span class="h-px w-12 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                                </div>
                                <p class="text-[#f7ecd9]/85 leading-relaxed text-sm sm:text-lg font-medium max-w-xl">
                                    Tempat bersantap yang tenang dan lapang di tengah sejuknya alam untuk menikmati momen kebersamaan terbaik. Kami menyajikan aneka hidangan khas Nusantara pilihan yang siap melengkapi liburan istimewa Anda bersama keluarga.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 xs:grid-cols-3 gap-3 sm:gap-4">
                                @foreach ([
                                    ['eco', 'Bahan Alami', 'Tanpa pengawet buatan'],
                                    ['soup_kitchen', 'Koki Berpengalaman', 'Otentik dan teruji rasa'],
                                    ['favorite', 'Ramah Keluarga', 'Area luas dan nyaman'],
                                ] as [$ikon, $judul, $ket])
                                    <div class="group relative rounded-3xl border border-[#f7ecd9]/20 bg-[#f7ecd9]/5 p-4 sm:p-5 flex xs:flex-col items-center xs:items-start gap-3 hover:bg-[#f7ecd9]/10 hover:border-[#c97b3d] hover:-translate-y-1 transition-all duration-300">
                                        <span class="absolute -top-1.5 -right-1.5 w-3 h-3 rotate-45 bg-[#c97b3d] opacity-0 group-hover:opacity-100 transition-opacity" aria-hidden="true"></span>
                                        <span class="relative w-12 h-12 shrink-0 flex items-center justify-center">
                                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                            <span class="w-9 h-9 rounded-full bg-[#f7ecd9] text-[#4a1f10] flex items-center justify-center">
                                                <span class="material-symbols-outlined text-xl">{{ $ikon }}</span>
                                            </span>
                                        </span>
                                        <span>
                                            <span class="block font-bold text-sm text-[#f7ecd9] leading-tight">{{ $judul }}</span>
                                            <span class="block text-xs text-[#f7ecd9]/65 leading-snug mt-0.5">{{ $ket }}</span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('restoran.profile') }}" class="inline-flex items-center gap-2.5 px-8 py-3.5 min-h-[48px] rounded-full bg-[#c97b3d] text-[#2a0f07] hover:bg-[#f7ecd9] font-extrabold text-xs uppercase tracking-widest transition-all duration-300 hover:-translate-y-0.5 shadow-xl group">
                                    Lihat Menu Lengkap
                                    <span class="material-symbols-outlined text-base transition-transform group-hover:translate-x-1">arrow_right_alt</span>
                                </a>
                                <span class="hidden sm:flex items-center gap-2 text-[#f7ecd9]/60 text-xs font-bold uppercase tracking-widest">
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span> Pilihan hari ini di bawah
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- ===== BARIS 2: ETALASE MENU INTERAKTIF ===== --}}
                    <div class="mt-20 sm:mt-28 reveal">
                        @if($showcase->count() > 0)
                        <div class="max-w-5xl mx-auto"
                             x-data="{
                                items: {{ json_encode($showcase) }},
                                i: 0,
                                paused: false,
                                timer: null,
                                go(n) { this.i = (n + this.items.length) % this.items.length; },
                                next() { this.go(this.i + 1); },
                                prev() { this.go(this.i - 1); }
                             }"
                             x-init="if (items.length > 1 && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) { timer = setInterval(() => { if (!paused) next(); }, 5500); }"
                             @mouseenter="paused = true" @mouseleave="paused = false"
                             @focusin="paused = true" @focusout="paused = false">

                            {{-- Label di atas etalase --}}
                            <div class="flex items-center justify-center gap-3 mb-7" aria-hidden="true">
                                <span class="h-px flex-1 max-w-[7rem] bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                                <span class="font-condensed font-black text-xl sm:text-2xl text-[#f7ecd9] leading-none">Menu Pilihan</span>
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                                <span class="h-px flex-1 max-w-[7rem] bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
                            </div>

                            {{-- Kartu etalase --}}
                            <div class="relative bg-[#f7ecd9] text-[#4a1f10] rounded-[2rem] sm:rounded-[2.75rem] border border-[#c97b3d]/70 shadow-2xl p-3 sm:p-4">
                                <div class="absolute inset-0 rounded-[2rem] sm:rounded-[2.75rem] overflow-hidden pointer-events-none" aria-hidden="true">
                                    <div class="pola-kawung-gelap absolute inset-0"></div>
                                </div>
                                <span class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 rotate-45 bg-[#c97b3d] pointer-events-none" aria-hidden="true"></span>
                                <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-4 h-4 rotate-45 bg-[#4a1f10] pointer-events-none" aria-hidden="true"></span>

                                <div class="relative grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-8 items-stretch">

                                    {{-- ===== PANEL KIRI: PIRING DI DALAM LINGKARAN, BINGKAI GAPURA ===== --}}
                                    <div class="md:col-span-5 relative bg-[#4a1f10] text-[#f7ecd9] rounded-t-[9rem] md:rounded-t-[11rem] rounded-b-[1.5rem] md:rounded-b-[2rem] overflow-hidden px-5 sm:px-8 pt-12 sm:pt-14 pb-10 flex flex-col items-center justify-center">
                                        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                                        <span class="absolute top-4 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

                                        {{-- Panggung piring: semua lingkaran berada di dalam panel --}}
                                        <div class="relative w-full max-w-[15rem] sm:max-w-[17rem] aspect-square">
                                            <div class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d]/70 animate-spin-slow" aria-hidden="true"></div>
                                            <div class="absolute inset-[5%] rounded-full border border-[#f7ecd9]/30" aria-hidden="true"></div>
                                            <div class="absolute inset-[9%] rounded-full bg-[#6b2a14] ring-4 ring-[#c97b3d]/50 overflow-hidden shadow-[0_18px_30px_-12px_rgba(0,0,0,0.6)]">
                                                <template x-for="(it, idx) in items" :key="it.id">
                                                    <img :src="it.img" :alt="it.name" x-show="i === idx"
                                                         x-transition:enter="transition duration-700 ease-out"
                                                         x-transition:enter-start="opacity-0 scale-110 -rotate-12"
                                                         x-transition:enter-end="opacity-100 scale-100 rotate-0"
                                                         x-transition:leave="transition duration-300 ease-in"
                                                         x-transition:leave-start="opacity-100"
                                                         x-transition:leave-end="opacity-0"
                                                         class="absolute inset-0 w-full h-full object-cover"
                                                         onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80'">
                                                </template>
                                            </div>
                                        </div>

                                        {{-- Penunjuk slide --}}
                                        <div class="relative mt-6 flex items-center gap-2" x-show="items.length > 1">
                                            <template x-for="(it, idx) in items" :key="'d' + it.id">
                                                <button type="button" @click="go(idx)" :aria-label="'Tampilkan ' + it.name"
                                                        class="h-2 rounded-full transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#c97b3d]"
                                                        :class="i === idx ? 'w-7 bg-[#c97b3d]' : 'w-2 bg-[#f7ecd9]/40 hover:bg-[#f7ecd9]/70'"
                                                        style="background-image:none; box-shadow:none;"></button>
                                            </template>
                                        </div>

                                        {{-- Tumpal tipis di dasar panel --}}
                                        <div class="tumpal-krem absolute bottom-0 left-0 w-full opacity-20 pointer-events-none" aria-hidden="true"></div>
                                    </div>

                                    {{-- ===== PANEL KANAN: DETAIL MENU ===== --}}
                                    <div class="md:col-span-7 min-w-0 flex flex-col justify-center px-2 sm:px-4 py-2 md:py-6">

                                        <div class="flex items-center gap-2.5 mb-4">
                                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                                            <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.25em] text-[#8b2611] shrink-0">Sajian Pilihan</span>
                                            <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                                        </div>

                                        <div class="grid min-h-[11rem] sm:min-h-[12.5rem] content-start">
                                            <template x-for="(it, idx) in items" :key="'t' + it.id">
                                                <div x-show="i === idx"
                                                     x-transition:enter="transition duration-500 delay-150"
                                                     x-transition:enter-start="opacity-0 translate-y-3"
                                                     x-transition:enter-end="opacity-100 translate-y-0"
                                                     x-transition:leave="transition duration-150"
                                                     x-transition:leave-start="opacity-100"
                                                     x-transition:leave-end="opacity-0"
                                                     class="col-start-1 row-start-1 min-w-0">
                                                    <h3 class="font-condensed font-black text-4xl sm:text-5xl leading-[0.95] text-[#4a1f10] break-words" x-text="it.name"></h3>
                                                    <div class="mt-3 flex items-center flex-wrap gap-x-3 gap-y-1">
                                                        <span class="font-black text-2xl sm:text-3xl text-[#8b2611]" x-text="it.price"></span>
                                                        <span x-show="it.old" class="text-sm text-[#8a5a44] line-through" x-text="it.old"></span>
                                                        <span x-show="it.promo" class="bg-[#8b2611] text-[#f7ecd9] text-[10px] font-black px-2.5 py-1 rounded-full">PROMO</span>
                                                    </div>
                                                    <p class="mt-3 text-sm text-[#6b4a3a] leading-relaxed max-w-md" x-text="it.desc"></p>
                                                </div>
                                            </template>
                                        </div>

                                        {{-- Pemisah ornamen --}}
                                        <div class="flex items-center gap-2.5 my-5" aria-hidden="true">
                                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
                                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                            <span class="w-2 h-2 rotate-45 border border-[#4a1f10]/50"></span>
                                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
                                        </div>

                                        {{-- Tombol aksi --}}
                                        <div class="flex flex-wrap items-center justify-between gap-3">
                                            <a :href="items[i].url" class="btn-bata inline-flex items-center gap-2 px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider group">
                                                Lihat Detail
                                                <span class="material-symbols-outlined text-base transition-transform group-hover:translate-x-1">arrow_right_alt</span>
                                            </a>
                                            <div class="flex items-center gap-2" x-show="items.length > 1">
                                                <button type="button" @click="prev()" aria-label="Menu sebelumnya"
                                                        class="w-11 h-11 rounded-full border border-[#4a1f10]/50 text-[#4a1f10] flex items-center justify-center hover:bg-[#4a1f10] hover:text-[#f7ecd9] transition"
                                                        style="background-image:none; box-shadow:none;">
                                                    <span class="material-symbols-outlined">arrow_back</span>
                                                </button>
                                                <span class="min-w-[3rem] text-center text-xs font-bold text-[#8a5a44]" x-text="(i + 1) + ' / ' + items.length"></span>
                                                <button type="button" @click="next()" aria-label="Menu berikutnya"
                                                        class="w-11 h-11 rounded-full border border-[#4a1f10]/50 text-[#4a1f10] flex items-center justify-center hover:bg-[#4a1f10] hover:text-[#f7ecd9] transition"
                                                        style="background-image:none; box-shadow:none;">
                                                    <span class="material-symbols-outlined">arrow_forward</span>
                                                </button>
                                            </div>
                                        </div>

                                        {{-- Pilih menu lewat gambar kecil (grid rata) --}}
                                        <div class="mt-5 grid grid-cols-3 gap-2 sm:gap-3" x-show="items.length > 1">
                                            <template x-for="(it, idx) in items" :key="'th' + it.id">
                                                <button type="button" @click="go(idx)" :aria-label="'Tampilkan ' + it.name" :aria-current="i === idx"
                                                        class="flex items-center gap-2 min-w-0 rounded-2xl border p-1.5 sm:p-2 text-left transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#c97b3d]"
                                                        :class="i === idx ? 'bg-[#4a1f10] text-[#f7ecd9] border-[#c97b3d]' : 'bg-[#fbf4e6]/70 text-[#4a1f10] border-[#4a1f10]/20 hover:border-[#c97b3d]'"
                                                        style="background-image:none; box-shadow:none;">
                                                    <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full overflow-hidden shrink-0 border-2 bg-[#efdcc0] transition-colors"
                                                          :class="i === idx ? 'border-[#c97b3d]' : 'border-transparent'">
                                                        <img :src="it.img" alt="" class="w-full h-full object-cover" loading="lazy">
                                                    </span>
                                                    <span class="hidden xs:block min-w-0 flex-1 truncate text-[11px] sm:text-xs font-bold" x-text="it.name"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="max-w-xl mx-auto text-center py-10 rounded-[2rem] border border-dashed border-[#f7ecd9]/40 text-[#f7ecd9]/80">
                            <p class="font-bold text-sm">Belum ada menu restoran yang tersedia.</p>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Siluet perbukitan di dasar --}}
                <svg class="absolute bottom-0 left-0 w-full h-16 sm:h-24 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                    <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
                    <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
                </svg>
            </div>

            {{-- Tepi tumpal bawah: coklat ke krem --}}
            <div class="tumpal-bawah relative z-10" aria-hidden="true"></div>
        </section>

        <!-- ================= PAKET AKTIVITAS (V2 - GAPURA LENGKUNG) ================= -->
        @php
            $totalAktivitas = collect($paketAktivitas ?? [])->count();
            $isVid = function ($f) {
                return in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'm4v']);
            };
            $mimeOf = function ($f) {
                return strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4';
            };
        @endphp

        <section id="aktivitas" class="py-16 sm:py-20 md:py-28 relative scroll-mt-6 overflow-hidden"
                 x-data="{
                    activeIndex: 0,
                    total: {{ $totalAktivitas }},
                    lb: { open: false, src: '' },
                    go(i) {
                        if (!this.total) return;
                        this.activeIndex = (i + this.total) % this.total;
                        var t = this.$refs.track;
                        var el = t && t.children[this.activeIndex];
                        if (t && el && t.scrollWidth > t.clientWidth + 4) {
                            t.scrollTo({ left: el.offsetLeft - (t.clientWidth - el.clientWidth) / 2, behavior: 'smooth' });
                        }
                    },
                    sync() {
                        var t = this.$refs.track;
                        if (!t || t.scrollWidth <= t.clientWidth + 4) return;
                        var c = t.scrollLeft + t.clientWidth / 2, best = 0, bd = 1e9;
                        for (var i = 0; i < t.children.length; i++) {
                            var el = t.children[i];
                            var d = Math.abs(el.offsetLeft + el.clientWidth / 2 - c);
                            if (d < bd) { bd = d; best = i; }
                        }
                        this.activeIndex = best;
                    }
                 }"
                 @keydown.escape.window="lb.open = false">

            {{-- Ornamen latar --}}
            <span class="hidden lg:block absolute -left-24 top-24 w-72 h-72 rounded-full border border-dashed border-[#c97b3d]/25 animate-spin-slow pointer-events-none" aria-hidden="true"></span>
            <span class="hidden lg:block absolute -right-32 bottom-10 w-96 h-96 rounded-full border border-[#c97b3d]/15 pointer-events-none" aria-hidden="true"></span>
            <svg class="animate-sway hidden lg:block absolute right-3 top-16 w-14 h-28 text-[#4a1f10]/12 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            <div class="max-w-container-max mx-auto px-4 sm:px-6 lg:px-10 relative">

                {{-- ===== Judul ===== --}}
                <div class="text-center mb-12 sm:mb-16 reveal">
                    <div class="flex items-center justify-center gap-3 mb-4">
                        <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Paket Aktivitas</span>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
                    </div>
                    <h2 class="font-condensed font-black text-4xl sm:text-5xl lg:text-6xl text-[#4a1f10] leading-[0.95]">Bangkitkan Jiwa <span class="font-script font-semibold normal-case text-[#8b2611]">Petualang</span></h2>
                    <p class="mt-4 max-w-xl mx-auto text-sm sm:text-base text-[#6b4a3a] leading-relaxed">Pilih petualanganmu, dari keseruan bersama keluarga sampai ketenangan di tengah alam Cikidang.</p>
                </div>

                {{-- ===== Deretan gapura ===== --}}
                <div x-ref="track" @scroll.debounce.120ms="sync()"
                     class="relative flex flex-row overflow-x-auto lg:overflow-x-visible gap-4 sm:gap-5 lg:gap-4 h-[520px] sm:h-[560px] lg:h-[600px] lg:items-end pt-3 pb-6 no-scrollbar snap-x snap-mandatory lg:snap-none reveal"
                     style="transition-delay:100ms;">

                    @forelse($paketAktivitas ?? [] as $index => $item)
                    @php
                        // video pertama = sampul; sisanya (plus foto sampul asli) = kotak foto kecil
                        $media = is_array($item->media ?? null) ? array_values($item->media) : [];
                        $coverVideo = null;
                        $others = [];
                        foreach ($media as $m) {
                            if ($coverVideo === null && $isVid($m)) { $coverVideo = $m; continue; }
                            $others[] = $m;
                        }
                        $thumbs = [];
                        if ($coverVideo) {
                            $thumbs[] = ['src' => asset('storage/' . $item->gambar), 'video' => false, 'mime' => ''];
                        }
                        foreach ($others as $m) {
                            $thumbs[] = ['src' => asset('storage/' . $m), 'video' => $isVid($m), 'mime' => $mimeOf($m)];
                        }
                        $n = count($thumbs);
                        $nomor = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                        $tinggiIdle = $index % 2 ? 'lg:h-[86%]' : 'lg:h-[94%]';
                    @endphp

                    <article @mouseenter="activeIndex = {{ $index }}" @click="activeIndex = {{ $index }}"
                         class="group isolate relative cursor-pointer overflow-hidden rounded-t-[8rem] rounded-b-[2rem] sm:rounded-b-[2.5rem] shadow-[0_24px_50px_-18px_rgba(74,31,16,0.6)] transition-all duration-700 ease-out flex-shrink-0 w-[76vw] max-w-[320px] sm:w-[300px] lg:max-w-none lg:w-auto lg:min-w-[150px] h-full lg:self-end flex flex-col justify-end p-6 sm:p-8 snap-center lg:snap-align-none bg-[#2a0f07]"
                         :class="activeIndex === {{ $index }} ? 'lg:flex-[3] sm:w-[385px] lg:h-full' : 'lg:flex-[1] {{ $tinggiIdle }}'">

                        {{-- ===== SAMPUL ===== --}}
                        @if($coverVideo)
                            <div class="absolute inset-0 pointer-events-none" x-data="{ muted: true }">
                                <video x-ref="v" data-autoplay muted loop playsinline preload="none"
                                       poster="{{ asset('storage/' . $item->gambar) }}"
                                       class="absolute inset-0 w-full h-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-110">
                                    <source src="{{ asset('storage/' . $coverVideo) }}" type="{{ $mimeOf($coverVideo) }}">
                                </video>
                                <button type="button"
                                        x-show="activeIndex === {{ $index }}" x-transition.opacity
                                        @click.stop="muted = !muted; $refs.v.muted = muted"
                                        class="pointer-events-auto absolute bottom-6 right-6 z-20 w-9 h-9 rounded-full bg-[#4a1f10]/85 hover:bg-[#8b2611] text-[#f7ecd9] flex items-center justify-center backdrop-blur-sm shadow-md transition-colors focus:outline-none cursor-pointer"
                                        aria-label="Atur suara">
                                    <span class="material-symbols-outlined text-lg" x-text="muted ? 'volume_off' : 'volume_up'">volume_off</span>
                                </button>
                            </div>
                        @else
                            <img alt="{{ $item->nama_aktivitas }}" loading="lazy"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-110"
                                 src="{{ asset('storage/' . $item->gambar) }}"/>
                        @endif

                        {{-- Gradasi hangat --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-[#2a0f07] via-[#4a1f10]/50 to-[#2a0f07]/10 transition-opacity duration-500 pointer-events-none"
                             :class="activeIndex === {{ $index }} ? 'opacity-95' : 'opacity-80'"></div>

                        {{-- Bingkai dalam lengkung + belah ketupat puncak --}}
                        <div class="absolute inset-2.5 rounded-t-[7.5rem] rounded-b-[1.6rem] sm:rounded-b-[2.1rem] border border-[#c97b3d]/55 pointer-events-none transition-colors duration-500 group-hover:border-[#e8a15c]"></div>
                        <span class="absolute top-[14px] left-1/2 -translate-x-1/2 -translate-y-1/2 w-2 h-2 rotate-45 bg-[#c97b3d] pointer-events-none z-10" aria-hidden="true"></span>

                        {{-- Badge di bawah puncak lengkung --}}
                        @if($item->badge)
                        <div class="absolute top-10 left-1/2 -translate-x-1/2 max-w-[68%] bg-[#f7ecd9] px-3.5 py-1 rounded-full text-[10px] font-bold text-[#4a1f10] uppercase tracking-wider shadow-md z-10 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
                            <span class="truncate">{{ $item->badge }}</span>
                        </div>
                        @endif

                        {{-- ===== KOTAK FOTO KECIL MELAYANG (kanan atas, bisa digeser) ===== --}}
                        @if($n > 0)
                        <div class="absolute top-24 right-4 sm:right-5 z-20 flex flex-col items-end gap-2"
                             x-data="{ t: 0, n: {{ $n }}, sx: 0, moved: false }" @click.stop>

                            <div class="relative transition-all duration-500 ease-out"
                                 :class="activeIndex === {{ $index }} ? 'w-20 h-20 sm:w-24 sm:h-24' : 'w-14 h-14 sm:w-16 sm:h-16'"
                                 style="touch-action: pan-y;"
                                 @pointerdown="sx = $event.clientX; moved = false"
                                 @pointerup="moved = Math.abs($event.clientX - sx) > 24; if (moved && n > 1) { t = ($event.clientX - sx) < 0 ? (t + 1) % n : (t - 1 + n) % n }">

                                @if($n > 1)
                                    <span class="absolute inset-0 rotate-6 rounded-2xl bg-[#c97b3d]/80 shadow" aria-hidden="true"></span>
                                    <span class="absolute inset-0 -rotate-3 rounded-2xl bg-[#f7ecd9]/85 shadow" aria-hidden="true"></span>
                                @endif

                                <div class="relative w-full h-full rounded-2xl overflow-hidden border-2 border-[#f7ecd9] shadow-lg bg-[#efdcc0]">
                                    @foreach($thumbs as $i => $th)
                                        @if($th['video'])
                                            <video x-show="t === {{ $i }}" x-transition.opacity.duration.300ms
                                                   data-autoplay muted loop playsinline preload="metadata"
                                                   class="absolute inset-0 w-full h-full object-cover select-none">
                                                <source src="{{ $th['src'] }}" type="{{ $th['mime'] }}">
                                            </video>
                                        @else
                                            <img x-show="t === {{ $i }}" x-transition.opacity.duration.300ms
                                                 src="{{ $th['src'] }}" alt="Foto {{ $item->nama_aktivitas }}" loading="lazy" draggable="false"
                                                 @click.stop="if (!moved) { lb = { open: true, src: '{{ e(addslashes($th['src'])) }}' } }"
                                                 class="absolute inset-0 w-full h-full object-cover cursor-zoom-in select-none"/>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            @if($n > 1)
                            <div class="flex items-center gap-0.5 bg-[#2a0f07]/75 backdrop-blur-sm rounded-full px-1 py-0.5 text-[#f7ecd9] shadow">
                                <button type="button" @click.stop="t = (t - 1 + n) % n" class="w-5 h-5 flex items-center justify-center rounded-full hover:bg-[#c97b3d] transition-colors focus:outline-none cursor-pointer" aria-label="Foto sebelumnya">
                                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                                </button>
                                <span class="text-[10px] font-bold tabular-nums px-0.5" x-text="(t + 1) + '/' + n">1/{{ $n }}</span>
                                <button type="button" @click.stop="t = (t + 1) % n" class="w-5 h-5 flex items-center justify-center rounded-full hover:bg-[#c97b3d] transition-colors focus:outline-none cursor-pointer" aria-label="Foto berikutnya">
                                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                                </button>
                            </div>
                            @endif
                        </div>
                        @endif

                        {{-- ===== Judul vertikal (desktop, saat card belum aktif) ===== --}}
                        <div class="hidden lg:flex absolute bottom-9 inset-x-0 max-h-[60%] flex-col items-center gap-3 z-10 pointer-events-none transition-all duration-500"
                             :class="activeIndex === {{ $index }} ? 'opacity-0 translate-y-4' : 'opacity-100'">
                            <span class="font-condensed font-black text-lg text-[#e8a15c] leading-none">{{ $nomor }}</span>
                            <span class="w-px h-6 bg-gradient-to-b from-[#c97b3d] to-transparent"></span>
                            <span class="font-condensed font-black text-xl xl:text-2xl text-[#f7ecd9] tracking-wide overflow-hidden whitespace-nowrap" style="writing-mode: vertical-rl; transform: rotate(180deg); text-overflow: ellipsis;">{{ $item->nama_aktivitas }}</span>
                        </div>

                        {{-- ===== TEKS ===== --}}
                        <div class="relative z-10 text-[#f7ecd9] flex flex-col justify-end h-full pointer-events-none transition-all duration-500"
                             :class="activeIndex === {{ $index }} ? '' : 'lg:opacity-0 lg:translate-y-4'">
                            <div class="mt-auto {{ $coverVideo ? 'pr-11' : '' }}">
                                <div class="flex items-center gap-2 mb-2.5">
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                    <span class="h-px w-8 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                                    <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#e8a15c]">Aktivitas {{ $nomor }}</span>
                                </div>
                                <h4 class="font-condensed text-3xl sm:text-4xl font-black leading-[0.95] mb-1 break-words">{{ $item->nama_aktivitas }}</h4>

                                <div class="overflow-hidden transition-all duration-500"
                                     :class="activeIndex === {{ $index }} ? 'max-h-64 opacity-100 mt-3' : 'max-h-0 opacity-0'">
                                    @if($item->deskripsi)
                                    <div class="pointer-events-auto max-h-32 sm:max-h-36 overflow-y-auto pr-1 mb-4" style="scrollbar-width: thin; scrollbar-color: #c97b3d transparent;">
                                        <p class="text-xs sm:text-sm text-[#f7ecd9]/90 leading-relaxed">{{ $item->deskripsi }}</p>
                                    </div>
                                    @endif

                                    <a href="{{ safe_route('paket.index') }}"
                                       class="pointer-events-auto inline-flex items-center gap-2 text-xs font-bold text-[#2a0f07] bg-[#f7ecd9] hover:bg-[#c97b3d] hover:text-[#f7ecd9] pl-4 pr-1.5 py-1.5 rounded-full transition-colors shadow-lg">
                                        <span>Lihat Detail Paket</span>
                                        <span class="w-7 h-7 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                    @empty
                    <div class="col-span-full text-center py-12 text-[#8a5a44] w-full bg-[#fbf4e6]/80 border border-dashed border-[#4a1f10]/30 rounded-[2.5rem]">
                        <p class="font-bold text-sm">Belum ada paket aktivitas yang tersedia saat ini.</p>
                    </div>
                    @endforelse
                </div>

                {{-- ===== Navigasi: panah + titik belah ketupat + penghitung ===== --}}
                @if($totalAktivitas > 1)
                <div class="mt-6 sm:mt-8 flex items-center justify-center gap-4 sm:gap-6 reveal" style="transition-delay:200ms;">
                    <button type="button" @click="go(activeIndex - 1)"
                            class="w-10 h-10 rounded-full border border-[#c97b3d]/60 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] hover:border-[#4a1f10] flex items-center justify-center transition-colors focus:outline-none cursor-pointer" aria-label="Sebelumnya">
                        <span class="material-symbols-outlined text-xl">arrow_back</span>
                    </button>

                    <div class="flex items-center gap-2.5">
                        @for($d = 0; $d < $totalAktivitas; $d++)
                            <button type="button" @click="go({{ $d }})"
                                    class="h-2 rotate-45 transition-all duration-500 focus:outline-none cursor-pointer"
                                    :class="activeIndex === {{ $d }} ? 'w-5 bg-[#8b2611]' : 'w-2 bg-[#c97b3d]/50 hover:bg-[#c97b3d]'"
                                    aria-label="Aktivitas {{ $d + 1 }}"></button>
                        @endfor
                    </div>

                    <button type="button" @click="go(activeIndex + 1)"
                            class="w-10 h-10 rounded-full border border-[#c97b3d]/60 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] hover:border-[#4a1f10] flex items-center justify-center transition-colors focus:outline-none cursor-pointer" aria-label="Berikutnya">
                        <span class="material-symbols-outlined text-xl">arrow_forward</span>
                    </button>

                    <span class="hidden sm:inline font-condensed font-black text-lg text-[#8b2611] tabular-nums" x-text="String(activeIndex + 1).padStart(2, '0') + ' / ' + String(total).padStart(2, '0')"></span>
                </div>
                @endif
            </div>

            {{-- ============ LIGHTBOX FOTO ============ --}}
            <div x-show="lb.open" x-cloak
                 x-transition.opacity.duration.250ms
                 @click.self="lb.open = false"
                 class="fixed inset-0 z-[90] bg-[#2a0f07]/90 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8"
                 role="dialog" aria-modal="true" aria-label="Pratinjau foto">
                <div class="relative p-1.5 rounded-[2rem] border border-[#c97b3d]/70 bg-[#2a0f07]/40 max-w-5xl w-full">
                    <img :src="lb.src" alt="" class="w-full max-h-[85vh] object-contain rounded-[1.6rem] bg-[#2a0f07]">
                    <button @click="lb.open = false" type="button"
                            class="absolute -top-3 -right-3 w-10 h-10 rounded-full bg-[#f7ecd9] text-[#4a1f10] hover:bg-[#c97b3d] hover:text-white flex items-center justify-center shadow-lg transition-colors focus:outline-none cursor-pointer"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>
            </div>

            {{-- Video autoplay hanya saat terlihat di layar --}}
            <script>
                (function () {
                    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    var vids = document.querySelectorAll('#aktivitas video[data-autoplay]');
                    if (!vids.length) return;

                    if (reduce || !('IntersectionObserver' in window)) {
                        vids.forEach(function (v) { v.controls = true; });
                        return;
                    }

                    var io = new IntersectionObserver(function (entries) {
                        entries.forEach(function (e) {
                            var v = e.target;
                            if (e.isIntersecting) {
                                var p = v.play();
                                if (p && p.catch) p.catch(function () {});
                            } else {
                                v.pause();
                            }
                        });
                    }, { threshold: 0.35 });

                    vids.forEach(function (v) { io.observe(v); });
                })();
            </script>
        </section>

       <!-- ================= BERITA ================= -->
        <section x-data="{ showAll: false, lb: { open: false, src: '' } }"
                 @keydown.escape.window="lb.open = false"
                 class="py-16 sm:py-20 md:py-24 relative scroll-mt-6" id="berita">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 lg:px-10">

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-10 sm:mb-14 reveal">
                    <div class="flex items-center gap-3 sm:gap-4">
                        <span class="relative w-12 h-12 sm:w-14 sm:h-14 shrink-0 flex items-center justify-center" aria-hidden="true">
                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                                <span class="material-symbols-outlined text-lg sm:text-xl">newspaper</span>
                            </span>
                        </span>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                                <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Kabar & Wawasan</span>
                            </div>
                            <h2 class="font-condensed font-black text-3xl sm:text-5xl text-[#4a1f10] leading-[0.95]">Cerita dari Pegunungan</h2>
                        </div>
                    </div>

                    <button @click="showAll = !showAll" type="button" class="btn-coklat group inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-bold tracking-wider uppercase cursor-pointer focus:outline-none">
                        <span x-text="showAll ? 'Sembunyikan Berita' : 'Lihat Semua Berita'"></span>
                        <span class="material-symbols-outlined text-base transition-transform duration-300" :class="showAll ? 'rotate-180' : 'group-hover:translate-x-1'">
                            <template x-if="!showAll"><span>arrow_forward</span></template>
                            <template x-if="showAll"><span>expand_less</span></template>
                        </span>
                    </button>
                </div>

                @php
                    $featuredBerita = $beritas->first() ?? null;
                    $supportingBeritas = $beritas->skip(1)->take(3) ?? collect();
                    $extraBeritas = $beritas->skip(4) ?? collect();

                    $getDetailUrl = function($item) {
                        if (!$item) return '#';
                        if (\Illuminate\Support\Facades\Route::has('artikel.show')) {
                            return route('artikel.show', $item->id);
                        }
                        if (\Illuminate\Support\Facades\Route::has('berita.show')) {
                            return route('berita.show', $item->id);
                        }
                        return safe_route('artikel.index');
                    };

                    /* ---------- Helper media (kompatibel PHP 7.4+) ---------- */
                    $isVid = function ($f) {
                        return in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'm4v']);
                    };
                    $mimeOf = function ($f) {
                        return strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4';
                    };

                    /* Satu foto/video di dalam isi berita */
                    $figure = function ($src, $video, $ext, $pos, $alt, $compact) {
                        $w = $compact ? 'sm:w-[44%]' : 'sm:w-[46%]';
                        if ($pos === 'right') {
                            $cls = "mb-4 sm:mb-2 sm:float-right $w sm:ml-5 aspect-[4/3]";
                        } elseif ($pos === 'left') {
                            $cls = "mb-4 sm:mb-2 sm:float-left $w sm:mr-5 aspect-[4/3]";
                        } elseif ($pos === 'gallery') {
                            $cls = 'break-inside-avoid mb-3';
                        } else {
                            $cls = 'clear-both w-full my-5 aspect-video';
                        }
                        $mime = $ext === 'webm' ? 'video/webm' : 'video/mp4';
                        $s = e($src);

                        $h  = '<figure x-data="{ muted: true }" class="group relative overflow-hidden rounded-2xl border border-[#c97b3d]/40 bg-[#efdcc0] shadow-sm ' . $cls . '">';
                        if ($video) {
                            $vh = $pos === 'gallery' ? 'aspect-video' : 'h-full';
                            $h .= '<video x-ref="v" data-autoplay muted loop playsinline preload="metadata" class="w-full object-cover ' . $vh . '"><source src="' . $s . '" type="' . $mime . '"></video>';
                            $h .= '<button type="button" @click.stop="muted = !muted; $refs.v.muted = muted" class="absolute bottom-2.5 left-2.5 z-10 w-8 h-8 rounded-full bg-[#4a1f10]/85 hover:bg-[#8b2611] text-[#f7ecd9] flex items-center justify-center transition-colors focus:outline-none cursor-pointer" aria-label="Atur suara"><span class="material-symbols-outlined text-base" x-text="muted ? \'volume_off\' : \'volume_up\'">volume_off</span></button>';
                        } else {
                            $img = $pos === 'gallery' ? 'w-full h-auto' : 'w-full h-full object-cover';
                            $h .= '<img src="' . $s . '" alt="' . e($alt) . '" loading="lazy" @click="lb = { open: true, src: \'' . e(addslashes($src)) . '\' }" class="' . $img . ' cursor-zoom-in group-hover:scale-105 transition-transform duration-700 ease-out"/>';
                        }
                        $h .= '<span class="absolute top-2 right-2 z-10 w-2.5 h-2.5 rotate-45 bg-[#f7ecd9]/90 border border-[#c97b3d] pointer-events-none" aria-hidden="true"></span>';
                        $h .= '</figure>';
                        return $h;
                    };

                    /* Cover: video pertama otomatis jalan, kalau tidak ada pakai gambar sampul */
                    $cover = function ($item, $url, $compact, $fallback) use ($isVid, $mimeOf) {
                        $media = is_array($item->media ?? null) ? array_values($item->media) : [];
                        $coverVideo = null;
                        $photoCount = 0;
                        
                            foreach ($media as $m) {
                            if ($isVid($m)) {
                                if ($coverVideo === null) $coverVideo = $m;
                            } else {
                                $photoCount++;
                            }
                        }

                        $poster = e(asset('storage/' . $item->gambar));
                        $itemTitle = e($item->judul);
                        $safeUrl = e($url);
                        $safeFallback = e($fallback);

                        $h = '<div class="relative w-full h-full overflow-hidden" x-data="{ muted: true }">';

                        if ($coverVideo) {
                            $videoSrc = e(asset('storage/' . $coverVideo));
                            $videoType = $mimeOf($coverVideo);
                            
                            $h .= '<video class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" data-autoplay loop muted playsinline poster="' . $poster . '" preload="none" x-ref="v">';
                            $h .= '<source src="' . $videoSrc . '" type="' . $videoType . '">';
                            $h .= '</video>';
                        } else {
                            $h .= '<img alt="' . $itemTitle . '" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" loading="lazy" onerror="this.onerror=null;this.src=\'' . $safeFallback . '\'" src="' . $poster . '"/>';
                        }

                        $h .= '<a aria-label="' . $itemTitle . '" class="absolute inset-0 z-10" href="' . $safeUrl . '"></a>';

                        if ($compact) {
                            if ($coverVideo) {
                                $h .= '<span class="absolute bottom-1.5 left-1.5 z-20 w-6 h-6 rounded-full bg-[#4a1f10]/85 text-[#f7ecd9] flex items-center justify-center pointer-events-none">';
                                $h .= '<span class="material-symbols-outlined text-[14px]">play_arrow</span>';
                                $h .= '</span>';
                            }
                        } else {
                            $h .= '<div class="absolute inset-0 bg-gradient-to-t from-[#2a0f07]/55 via-transparent to-transparent pointer-events-none"></div>';
                            $h .= '<div class="absolute top-4 right-4 z-20 flex items-center gap-2 pointer-events-none">';
                            
                            if ($coverVideo) {
                                $h .= '<span class="flex items-center gap-1.5 bg-[#4a1f10]/85 backdrop-blur-sm text-[#f7ecd9] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">';
                                $h .= '<span class="relative flex w-1.5 h-1.5"><span class="absolute inline-flex w-full h-full rounded-full bg-[#e8a15c] opacity-75 animate-ping"></span><span class="relative inline-flex w-1.5 h-1.5 rounded-full bg-[#e8a15c]"></span></span>Video';
                                $h .= '</span>';
                            }
                            
                            if ($photoCount > 0) {
                                $h .= '<span class="flex items-center gap-1 bg-[#f7ecd9]/95 text-[#4a1f10] px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest shadow-sm">';
                                $h .= '<span class="material-symbols-outlined text-[13px]">photo_library</span>' . $photoCount . ' Foto';
                                $h .= '</span>';
                            }
                            
                            $h .= '</div>';
                            
                            if ($coverVideo) {
                                $h .= '<button type="button" @click.stop.prevent="muted = !muted; $refs.v.muted = muted" class="absolute bottom-4 left-4 z-20 w-10 h-10 rounded-full bg-[#4a1f10]/85 hover:bg-[#8b2611] text-[#f7ecd9] flex items-center justify-center backdrop-blur-sm shadow-md transition-colors focus:outline-none cursor-pointer" aria-label="Atur suara">';
                                $h .= '<span class="material-symbols-outlined text-xl" x-text="muted ? \'volume_off\' : \'volume_up\'">volume_off</span>';
                                $h .= '</button>';
                            }
                        }

                        $h .= '</div>';
                        return $h;
                    };
                    
                    /* Isi berita gaya koran: foto menyisip kanan / kiri / selebar kolom, sisanya galeri */
                    $body = function ($item, $compact) use ($isVid, $figure) {
                        $media = is_array($item->media ?? null) ? array_values($item->media) : [];

                        $coverKey = null;
                        foreach ($media as $k => $m) {
                            if ($isVid($m)) { $coverKey = $k; break; }
                        }
                        $queue = [];
                        foreach ($media as $k => $m) {
                            if ($k === $coverKey) continue;
                            $queue[] = [
                                'src'   => asset('storage/' . $m),
                                'video' => $isVid($m),
                                'ext'   => strtolower(pathinfo($m, PATHINFO_EXTENSION)),
                            ];
                        }

                        $text  = trim((string) ($item->deskripsi ?? ''));
                        $paras = array_values(array_filter(array_map('trim', preg_split('/\R+/u', $text) ?: [])));
                        if (count($paras) === 1 && mb_strlen($paras[0]) > 280) {
                            $sent  = preg_split('/(?<=[.!?])\s+/u', $paras[0], -1, PREG_SPLIT_NO_EMPTY);
                            $paras = array_map(function ($c) { return implode(' ', $c); }, array_chunk($sent, 3));
                        }

                        $cycle    = ['right', 'left', 'wide'];
                        $leftover = array_slice($queue, count($paras));
                        $size     = $compact ? 'text-xs' : 'text-sm sm:text-base';
                        $drop     = 'first-letter:float-left first-letter:mr-2 first-letter:mt-1 first-letter:text-5xl first-letter:leading-[0.85] first-letter:font-black first-letter:font-display first-letter:text-[#8b2611]';

                        $h = '<div class="flow-root ' . $size . ' text-[#6b4a3a] leading-relaxed text-justify hyphens-auto" lang="id">';
                        foreach ($paras as $i => $p) {
                            $m   = isset($queue[$i]) ? $queue[$i] : null;
                            $pos = $cycle[$i % 3];
                            if ($m && $pos !== 'wide') {
                                $h .= $figure($m['src'], $m['video'], $m['ext'], $pos, $item->judul, $compact);
                            }
                            $h .= '<p class="mb-3 ' . ($i === 0 ? $drop : '') . '">' . e($p) . '</p>';
                            if ($m && $pos === 'wide') {
                                $h .= $figure($m['src'], $m['video'], $m['ext'], 'wide', $item->judul, $compact);
                            }
                        }
                        if (count($leftover) > 0) {
                            $h .= '<div class="clear-both mt-5 pt-4 border-t border-dashed border-[#c97b3d]/50">';
                            $h .= '<div class="flex items-center gap-2 mb-3"><span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Galeri</span></div>';
                            $h .= '<div class="columns-2 ' . ($compact ? '' : 'sm:columns-3') . ' gap-3">';
                            foreach ($leftover as $m) {
                                $h .= $figure($m['src'], $m['video'], $m['ext'], 'gallery', $item->judul, $compact);
                            }
                            $h .= '</div></div>';
                        }
                        $h .= '</div>';
                        return $h;
                    };
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 sm:gap-12 lg:gap-16 items-start">

                    {{-- ============ BERITA UTAMA ============ --}}
                    @if($featuredBerita)
                    <div class="lg:col-span-7 reveal" x-data="{ open: false }">
                        <div class="group">
                            <div class="p-1.5 rounded-[2.4rem] border border-[#c97b3d]/50 group-hover:border-[#c97b3d] transition mb-5">
                                <div class="rounded-[2rem] overflow-hidden shadow-lg relative aspect-[16/10] sm:aspect-video w-full bg-[#efdcc0]">
                                    {!! $cover($featuredBerita, $getDetailUrl($featuredBerita), false, 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80') !!}
                                    <div class="absolute top-4 left-4 z-20 bg-[#f7ecd9] px-3.5 py-1 rounded-full shadow-sm flex items-center gap-1.5 pointer-events-none">
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                        <span class="text-[10px] font-black text-[#4a1f10] uppercase tracking-widest">{{ $featuredBerita->kategori ?? 'Berita' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center gap-2 text-xs text-[#8a5a44] font-medium mb-2">
                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                <span>{{ isset($featuredBerita->created_at) ? \Carbon\Carbon::parse($featuredBerita->created_at)->format('d M Y') : date('d M Y') }}</span>
                            </div>
                            <a href="{{ $getDetailUrl($featuredBerita) }}" class="group">
                                <h3 class="font-display text-2xl sm:text-3xl text-[#4a1f10] group-hover:text-[#8b2611] transition-colors leading-snug font-bold mb-3">
                                    {{ $featuredBerita->judul }}
                                </h3>
                            </a>

                            <p x-show="!open" class="text-[#6b4a3a] leading-relaxed text-sm sm:text-base line-clamp-3 mb-4">
                                {{ Str::limit(strip_tags($featuredBerita->deskripsi ?? ''), 150) }}
                            </p>

                            <div x-show="open" x-cloak
                                 x-transition:enter="transition ease-out duration-500"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="mb-4 pt-4 border-t border-[#4a1f10]/15">
                                {!! $body($featuredBerita, false) !!}
                            </div>

                            <button @click="open = !open" type="button" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#8b2611] hover:text-[#6d1c0b] uppercase tracking-wider transition-colors focus:outline-none cursor-pointer min-h-[36px]">
                                <span x-text="open ? 'Tutup Deskripsi' : 'Baca Selengkapnya'"></span>
                                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                            </button>
                        </div>
                    </div>
                    @else
                    <div class="lg:col-span-7 flex items-center justify-center p-12 bg-[#fbf4e6]/80 border border-dashed border-[#4a1f10]/30 rounded-[2rem] text-[#8a5a44]">
                        <p class="font-bold text-sm">Belum ada berita utama yang tersedia.</p>
                    </div>
                    @endif

                    {{-- ============ BERITA PENDUKUNG ============ --}}
                    <div class="lg:col-span-5 space-y-4">
                        @forelse($supportingBeritas as $item)
                        <div x-data="{ open: false }"
                            class="reveal relative bg-[#fbf4e6]/80 p-3.5 sm:p-4 rounded-[2rem] border border-[#4a1f10]/15 shadow-sm hover:shadow-md hover:border-[#c97b3d] hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-center overflow-hidden"
                            style="--tw-delay: {{ $loop->index * 90 }}ms; transition-delay: var(--tw-delay);">
                            <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
                            <div class="flex gap-4 items-center">
                                <div class="group w-24 h-24 sm:w-28 sm:h-28 flex-shrink-0 rounded-[1.5rem] overflow-hidden relative shadow-sm bg-[#efdcc0]">
                                    {!! $cover($item, $getDetailUrl($item), true, 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=400&auto=format&fit=crop&q=80') !!}
                                </div>

                                <div class="flex flex-col justify-center min-w-0 flex-1 py-1 pr-1">
                                    <span class="text-[#8b2611] font-extrabold text-[10px] uppercase tracking-widest mb-1 block">{{ $item->kategori ?? 'Artikel' }}</span>
                                    <a href="{{ $getDetailUrl($item) }}" class="group">
                                        <h4 class="font-display text-sm sm:text-base text-[#4a1f10] group-hover:text-[#8b2611] transition-colors leading-snug font-bold line-clamp-2 mb-2">
                                            {{ $item->judul }}
                                        </h4>
                                    </a>

                                    <div class="flex items-center justify-between mt-auto gap-2">
                                        <div class="flex items-center gap-1 text-[11px] text-[#8a5a44] font-medium">
                                            <span class="material-symbols-outlined text-[13px]">schedule</span>
                                            <span>{{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : date('d M Y') }}</span>
                                        </div>

                                        <button @click="open = !open" type="button" class="text-[11px] font-bold text-[#8b2611] hover:underline flex items-center gap-0.5 focus:outline-none cursor-pointer min-h-[32px]">
                                            <span x-text="open ? 'Tutup' : 'Selengkapnya'"></span>
                                            <span class="material-symbols-outlined text-xs transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div x-show="open" x-cloak class="mt-3 pt-3 border-t border-[#4a1f10]/15 transition-all duration-300">
                                {!! $body($item, true) !!}
                            </div>
                        </div>
                        @empty
                            @if(!$featuredBerita)
                            <div class="p-8 bg-[#fbf4e6]/80 border border-dashed border-[#4a1f10]/30 rounded-[2rem] text-[#8a5a44] text-center">
                                <p class="text-sm font-medium">Belum ada artikel pendukung.</p>
                            </div>
                            @endif
                        @endforelse
                    </div>

                </div>

                {{-- ============ BERITA LAINNYA ============ --}}
                <div x-show="showAll"
                    x-cloak
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 transform translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    class="mt-10 pt-10">

                    <div class="flex items-center gap-3 mb-6" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <h3 class="font-condensed text-2xl text-[#4a1f10] font-black leading-none">Berita Lainnya</h3>
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
                    </div>

                    @if($extraBeritas->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-start">
                            @foreach($extraBeritas as $extra)
                            <div x-data="{ open: false }" class="bg-[#fbf4e6]/80 p-4 rounded-[2rem] border border-[#4a1f10]/15 shadow-sm hover:shadow-md hover:border-[#c97b3d] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="group w-full h-48 rounded-[1.5rem] overflow-hidden relative shadow-sm bg-[#efdcc0] mb-4">
                                        {!! $cover($extra, $getDetailUrl($extra), true, 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=400&auto=format&fit=crop&q=80') !!}
                                    </div>

                                    <span class="text-[#8b2611] font-extrabold text-[10px] uppercase tracking-widest mb-1 block">{{ $extra->kategori ?? 'Artikel' }}</span>
                                    <a href="{{ $getDetailUrl($extra) }}" class="group">
                                        <h4 class="font-display text-base text-[#4a1f10] group-hover:text-[#8b2611] transition-colors leading-snug font-bold line-clamp-2 mb-2">
                                            {{ $extra->judul }}
                                        </h4>
                                    </a>

                                    <p x-show="!open" class="text-xs text-[#6b4a3a] line-clamp-2 mb-3">
                                        {{ Str::limit(strip_tags($extra->deskripsi ?? ''), 90) }}
                                    </p>

                                    <div x-show="open" x-cloak class="mb-3">
                                        {!! $body($extra, true) !!}
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-3 border-t border-[#4a1f10]/15 mt-auto">
                                    <div class="flex items-center gap-1 text-[11px] text-[#8a5a44] font-medium">
                                        <span class="material-symbols-outlined text-[13px]">schedule</span>
                                        <span>{{ isset($extra->created_at) ? \Carbon\Carbon::parse($extra->created_at)->format('d M Y') : date('d M Y') }}</span>
                                    </div>

                                    <button @click="open = !open" type="button" class="text-[11px] font-bold text-[#8b2611] hover:underline flex items-center gap-0.5 focus:outline-none cursor-pointer min-h-[32px]">
                                        <span x-text="open ? 'Tutup' : 'Selengkapnya'"></span>
                                        <span class="material-symbols-outlined text-xs transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 bg-[#fbf4e6]/80 border border-dashed border-[#4a1f10]/30 rounded-[2rem] text-[#8a5a44]">
                            <p class="text-sm font-medium">Tidak ada berita tambahan lainnya saat ini.</p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- ============ LIGHTBOX FOTO ============ --}}
            <div x-show="lb.open" x-cloak
                 x-transition.opacity.duration.250ms
                 @click.self="lb.open = false"
                 class="fixed inset-0 z-[90] bg-[#2a0f07]/90 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8"
                 role="dialog" aria-modal="true" aria-label="Pratinjau foto">
                <div class="relative p-1.5 rounded-[2rem] border border-[#c97b3d]/70 bg-[#2a0f07]/40 max-w-5xl w-full">
                    <img :src="lb.src" alt="" class="w-full max-h-[85vh] object-contain rounded-[1.6rem] bg-[#2a0f07]">
                    <button @click="lb.open = false" type="button"
                            class="absolute -top-3 -right-3 w-10 h-10 rounded-full bg-[#f7ecd9] text-[#4a1f10] hover:bg-[#c97b3d] hover:text-white flex items-center justify-center shadow-lg transition-colors focus:outline-none cursor-pointer"
                            aria-label="Tutup">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>
            </div>

            {{-- Video autoplay hanya saat terlihat di layar --}}
            <script>
                (function () {
                    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    var vids = document.querySelectorAll('#berita video[data-autoplay]');
                    if (!vids.length) return;

                    if (reduce || !('IntersectionObserver' in window)) {
                        vids.forEach(function (v) { v.controls = true; });
                        return;
                    }

                    var io = new IntersectionObserver(function (entries) {
                        entries.forEach(function (e) {
                            var v = e.target;
                            if (e.isIntersecting) {
                                var p = v.play();
                                if (p && p.catch) p.catch(function () {});
                            } else {
                                v.pause();
                            }
                        });
                    }, { threshold: 0.35 });

                    vids.forEach(function (v) { io.observe(v); });
                })();
            </script>
        </section>
        <!-- ================= LOKASI & PETA ================= -->
        <section class="py-16 sm:py-20 md:py-24 relative bg-[#f7ecd9]/70 overflow-hidden scroll-mt-6" id="lokasi">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full border-[3px] border-[#c97b3d]/20 pointer-events-none" aria-hidden="true"></div>

            <div class="max-w-container-max mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

                    <div class="lg:col-span-5 space-y-8 reveal">
                        <div>
                            <div class="flex items-center gap-2.5 mb-3">
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                                <span class="text-xs font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Kunjungi Kami</span>
                                <span class="h-px w-12 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                            </div>
                            <h2 class="font-condensed font-black text-4xl sm:text-5xl lg:text-6xl text-[#4a1f10] leading-[0.95]">
                                Temukan Jalan <span class="font-script font-semibold normal-case text-[#8b2611]">menuju kami</span>
                            </h2>
                        </div>

                        <div class="space-y-6">
                            <div class="flex items-start gap-4 pb-6 border-b border-[#4a1f10]/20">
                                <span class="relative w-11 h-11 shrink-0 flex items-center justify-center mt-0.5">
                                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                    <span class="w-8 h-8 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                                        <span class="material-symbols-outlined text-lg">location_on</span>
                                    </span>
                                </span>
                                <div>
                                    <span class="text-xs font-bold text-[#8a5a44] uppercase tracking-wider block mb-1">Alamat Lokasi</span>
                                    <p class="text-[#4a1f10] font-semibold text-base leading-relaxed">
                                        Jalan Cigelong, Cikidang, Sukabumi, Jawa Barat 43367
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 pb-6 border-b border-[#4a1f10]/20">
                                <span class="relative w-11 h-11 shrink-0 flex items-center justify-center mt-0.5">
                                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                    <span class="w-8 h-8 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                                        <span class="material-symbols-outlined text-lg">call</span>
                                    </span>
                                </span>
                                <div>
                                    <span class="text-xs font-bold text-[#8a5a44] uppercase tracking-wider block mb-1">Informasi & Reservasi</span>
                                    <a href="https://wa.me/6285817149715" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-[#4a1f10] hover:text-[#8b2611] font-bold text-lg transition-colors group">
                                        +62 858-1714-9715
                                        <span class="material-symbols-outlined text-base text-[#8a5a44] group-hover:text-[#8b2611] group-hover:translate-x-0.5 transition-all">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7 bg-[#4a1f10] text-white rounded-[2rem] shadow-xl relative overflow-hidden group">
                            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <span class="absolute top-2.5 left-2.5 w-4 h-4 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-md" aria-hidden="true"></span>
                            <span class="absolute bottom-2.5 right-2.5 w-4 h-4 border-b-2 border-r-2 border-[#c97b3d] rounded-br-md" aria-hidden="true"></span>
                            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-[#c97b3d]/20 rounded-full blur-2xl group-hover:bg-[#c97b3d]/35 transition-all duration-500"></div>

                            <div class="relative flex items-center gap-3 mb-2.5 text-[#e9a867]">
                                <span class="material-symbols-outlined text-xl">directions_bus</span>
                                <h4 class="font-extrabold uppercase tracking-widest text-xs">Akses Kendaraan</h4>
                            </div>
                            <p class="relative text-[#f7ecd9]/90 leading-relaxed text-xs sm:text-sm">
                                Jalan akses kami sudah diaspal mulus dan cukup lebar untuk bus pariwisata, SUV, maupun mobil kota standar.
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-7 reveal reveal-zoom" style="transition-delay:120ms;">
                        <div class="relative p-2 rounded-[2.8rem] border border-[#c97b3d]/60 bg-[#fbf4e6] shadow-xl">
                            <span class="absolute -top-2 -left-2 w-4 h-4 rotate-45 bg-[#c97b3d] z-20" aria-hidden="true"></span>
                            <span class="absolute -bottom-2 -right-2 w-4 h-4 rotate-45 bg-[#4a1f10] z-20" aria-hidden="true"></span>
                            <div class="rounded-[2.3rem] overflow-hidden bg-[#efdcc0] relative group aspect-[4/3] sm:aspect-video lg:aspect-square lg:max-h-[520px] w-full">

                                <div class="absolute top-4 right-4 z-10 bg-[#f7ecd9] px-4 py-2 rounded-full shadow-md flex items-center gap-2 border border-[#c97b3d]/40">
                                    <span class="w-2.5 h-2.5 rotate-45 bg-[#8b2611] animate-pulse"></span>
                                    <span class="text-xs font-bold text-[#4a1f10]">Kampoeng Ulin Cikidang</span>
                                </div>

                                <iframe class="w-full h-full border-0 sepia-[.25] hover:sepia-0 transition-all duration-700"
                                        loading="lazy"
                                        allowfullscreen=""
                                        referrerpolicy="no-referrer-when-downgrade"
                                        src="https://www.google.com/maps?q=Kampoeng+Ulin+Cikidang,+Jalan+Cigelong,+Pasir+Suren-Bojongsoka,+Cikidang,+Sukabumi&output=embed"
                                        title="Lokasi Kampoeng Ulin Cikidang">
                                </iframe>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Tepi tumpal: peralihan krem ke coklat -->
    <div class="tumpal-atas relative z-10" aria-hidden="true"></div>

    <!-- ================= FOOTER ================= -->
    <footer class="relative w-full pt-14 pb-8 px-4 sm:px-6 lg:px-10 bg-[#4a1f10] text-[#f7ecd9]/80 overflow-hidden">
        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

        <!-- Siluet perbukitan -->
        <svg class="absolute bottom-0 left-0 w-full h-20 sm:h-28 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
            <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
        </svg>
        <svg class="animate-sway hidden md:block absolute left-4 lg:left-12 bottom-6 w-10 h-20 text-[#f7ecd9]/15" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden md:block absolute right-4 lg:right-12 bottom-6 w-10 h-20 text-[#f7ecd9]/15 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative max-w-container-max mx-auto">
            <div class="flex items-center justify-center gap-2 mb-10" aria-hidden="true">
                <span class="h-px w-10 sm:w-24 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#d68a4c]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 sm:w-24 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 border-b border-[#f7ecd9]/15 pb-12">

                <div class="space-y-4 sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center gap-3">
                        <span class="relative w-11 h-11 flex items-center justify-center shrink-0" aria-hidden="true">
                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="w-2.5 h-2.5 rotate-45 bg-[#c97b3d]"></span>
                        </span>
                        <div class="font-condensed text-2xl sm:text-3xl text-[#f7ecd9] font-extrabold leading-[0.9]">Kampoeng<br>Ulin</div>
                    </div>
                    <p class="leading-relaxed text-sm max-w-xs">
                        Destinasi resor ekowisata pilihan di jantung Cikidang, Sukabumi.
                    </p>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-[#e9a867] uppercase tracking-[0.2em] text-xs flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Jelajahi</h4>
                    <ul class="space-y-2.5">
                        <li><a class="hover:text-[#e9a867] transition-colors text-sm inline-block min-h-[24px]" href="#tentang">Tentang Kami</a></li>
                        <li><a class="hover:text-[#e9a867] transition-colors text-sm inline-block min-h-[24px]" href="{{ safe_route('villas.index') }}">Villa</a></li>
                        <li><a class="hover:text-[#e9a867] transition-colors text-sm inline-block min-h-[24px]" href="#restaurant">Restoran</a></li>
                        <li><a class="hover:text-[#e9a867] transition-colors text-sm inline-block min-h-[24px]" href="#fasilitas">Fasilitas</a></li>
                        <li><a class="hover:text-[#e9a867] transition-colors text-sm inline-block min-h-[24px]" href="#aktivitas">Aktivitas</a></li>
                        <li><a class="hover:text-[#e9a867] transition-colors text-sm inline-block min-h-[24px]" href="#berita">Kabar & Berita</a></li>
                    </ul>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-[#e9a867] uppercase tracking-[0.2em] text-xs flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Kontak & Sosial Media</h4>

                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="https://wa.me/6285817149715" target="_blank" rel="noopener" class="flex items-center gap-2.5 hover:text-[#e9a867] transition-colors group">
                                <span class="w-9 h-9 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center group-hover:bg-[#f7ecd9] group-hover:text-[#4a1f10] transition-colors">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                </span>
                                <span>+62 858-1714-9715</span>
                            </a>
                        </li>

                        <li>
                            <a href="mailto:kampungulin@gmail.com" class="flex items-center gap-2.5 hover:text-[#e9a867] transition-colors group">
                                <span class="w-9 h-9 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center group-hover:bg-[#f7ecd9] group-hover:text-[#4a1f10] transition-colors">
                                    <span class="material-symbols-outlined text-base">mail</span>
                                </span>
                                <span class="break-all">kampungulin@gmail.com</span>
                            </a>
                        </li>
                    </ul>

                    <div class="pt-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#f7ecd9]/60 block mb-3">Ikuti Kami</span>
                        <div class="flex items-center gap-2.5">
                            <a href="https://www.instagram.com/kampoengulincikidang/" target="_blank" rel="noopener" class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:-translate-y-1 transition" title="Instagram">
                                <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="https://www.tiktok.com/@kampoengulincikidang" target="_blank" rel="noopener" class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:-translate-y-1 transition" title="TikTok">
                                <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.28 2.56.02 1.01.59 1.96 1.46 2.45 1.05.59 2.37.52 3.34-.17.75-.54 1.19-1.42 1.23-2.35.05-3.87.02-7.74.03-11.61z"/></svg>
                            </a>
                            <a href="https://www.facebook.com/p/Kampoeng-Ulin-Cikidang-61590404206688/" target="_blank" rel="noopener" class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] hover:-translate-y-1 transition" title="Facebook">
                                <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-[#e9a867] uppercase tracking-widest text-xs flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Jam Operasional</h4>

                    <div class="relative p-4 rounded-3xl bg-[#f7ecd9]/8 border border-[#f7ecd9]/20 space-y-3.5 overflow-hidden" style="background: rgba(247,236,217,.06);">
                        <span class="absolute top-2 right-2 w-2 h-2 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full border border-[#f7ecd9]/40 text-[#e9a867] flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-base">schedule</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-[#f7ecd9]/70 uppercase tracking-wider block">Senin - Jumat</span>
                                <span class="text-sm font-semibold text-white">08.00 - 17.00 WIB</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2" aria-hidden="true">
                            <span class="h-px flex-1 bg-[#f7ecd9]/15"></span>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                            <span class="h-px flex-1 bg-[#f7ecd9]/15"></span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-[#c97b3d]/25 border border-[#c97b3d]/60 text-[#e9a867] flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-base">weekend</span>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-[#e9a867] uppercase tracking-wider block">Sabtu - Minggu</span>
                                <span class="text-sm font-semibold text-white">07.00 - 18.00 WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-8 pb-10 sm:pb-14 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#f7ecd9]/55">
                    © {{ date('Y') }} Kampoeng Ulin Cikidang. Hak Cipta Dilindungi.
                </p>
            </div>
        </div>
    </footer>

    <!-- Tombol kembali ke atas -->
    <button id="toTop" type="button" aria-label="Kembali ke atas"
            class="to-top fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-[60] w-12 h-12 rounded-full bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d] shadow-xl flex items-center justify-center hover:bg-[#8b2611] transition-colors">
        <span class="absolute -inset-1.5 rounded-full border border-dashed border-[#c97b3d]/70 animate-spin-slow pointer-events-none" aria-hidden="true"></span>
        <span class="material-symbols-outlined">keyboard_arrow_up</span>
    </button>

    <script>
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // 1. Muncul halus saat di-scroll
            var els = document.querySelectorAll('.reveal');
            if (!('IntersectionObserver' in window) || reduce) {
                els.forEach(function (e) { e.classList.add('in'); });
            } else {
                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (x) {
                        if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
                els.forEach(function (e) { io.observe(e); });
            }

            // 2. Angka statistik menghitung naik saat terlihat
            var counters = document.querySelectorAll('[data-count]');
            function runCounter(el) {
                var target = parseInt(el.dataset.count, 10) || 0;
                var suffix = el.dataset.suffix || '';
                if (reduce) { el.textContent = target + suffix; return; }
                var dur = 1400, start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / dur, 1);
                    var eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = Math.round(target * eased) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            }
            if ('IntersectionObserver' in window && !reduce) {
                var co = new IntersectionObserver(function (entries) {
                    entries.forEach(function (x) {
                        if (x.isIntersecting) { runCounter(x.target); co.unobserve(x.target); }
                    });
                }, { threshold: 0.6 });
                counters.forEach(function (c) { c.textContent = '0' + (c.dataset.suffix || ''); co.observe(c); });
            }

            // 3. Bar progres, tombol ke atas, dan parallax hero
            var bar = document.getElementById('progress');
            var topBtn = document.getElementById('toTop');
            var heroImg = document.getElementById('heroImg');
            var ticking = false;

            function onScroll() {
                var y = window.scrollY || document.documentElement.scrollTop;
                var h = document.documentElement.scrollHeight - window.innerHeight;
                if (bar) bar.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
                if (topBtn) topBtn.classList.toggle('show', y > 600);
                if (heroImg && !reduce && y < 1200) heroImg.style.transform = 'translateY(' + (y * 0.12) + 'px)';
                ticking = false;
            }
            window.addEventListener('scroll', function () {
                if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
            }, { passive: true });
            onScroll();

            if (topBtn) {
                topBtn.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
                });
            }
        })();
    </script>

</body>
</html>