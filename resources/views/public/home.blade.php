<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kampoeng Ulin Cikidang — Cinta Pada Pandangan Pertama, Saatnya Kabur Sejenak!</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#2563EB", 
                        "chocolate-deep": "#4a3728",
                        "chocolate-warm": "#6d4c41",
                        "beige-warm": "#d7ccc8",
                        "cream": "#ffffff",
                        "on-surface": "#1b1b1b",
                        "surface-variant": "#e5e2e1",
                        "outline": "#72796e",
                        "secondary": "#7a5649",
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "1rem",
                        "2xl": "2rem",
                        "3xl": "3.5rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "inter": ["Inter", "sans-serif"],
                        "display": ["Playfair Display", "serif"],
                        "sans": ["Manrope", "sans-serif"],
                        "body": ["Work Sans", "sans-serif"],
                        "resto": ["Plus Jakarta Sans", "sans-serif"]
                    }
                },
            },
        }
    </script>
    <style>
        :root {
            --green-deep: #1B3022;
            --gold: #D4AF37;
            --ink: #1b1b1b;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        @keyframes blurFadeUp {
            0% { opacity: 0; filter: blur(20px); transform: translateY(40px); }
            100% { opacity: 1; filter: blur(0); transform: translateY(0); }
        }

        .animate-blur-fade-up {
            opacity: 0;
            animation: blurFadeUp 1s ease-out forwards;
        }

        /* Styling Hero Shape Responsive */
        .sunergy-hero-shape {
            border-top-left-radius: 48px;
            border-top-right-radius: 48px;
            border-bottom-left-radius: 64px;
            border-bottom-right-radius: 64px;
            
            /* Smooth Quadratic Bezier Curve (Layar Desktop > 1024px) */
            clip-path: polygon(
                0 0, 
                100% 0, 

                /* SISI KANAN: Ultra Smooth Curve */
                100% calc(100% - 110px),
                99.9% calc(100% - 96px),
                99.6% calc(100% - 87px),
                99.0% calc(100% - 80px),
                98.1% calc(100% - 75px),
                97.0% calc(100% - 72px),
                95.5% calc(100% - 70.5px),
                94.0% calc(100% - 70px),

                /* GARIS LANDAI TENGAH */
                50% calc(100% - 70px),

                /* SISI KIRI: Ultra Smooth Transition */
                47.5% calc(100% - 69.8px),
                45.5% calc(100% - 68.5px),
                44.0% calc(100% - 65.0px),
                42.5% calc(100% - 58.0px),
                41.0% calc(100% - 47.0px),
                39.5% calc(100% - 33.0px),
                38.0% calc(100% - 19.0px),
                36.8% calc(100% - 8.5px),
                35.8% calc(100% - 2.5px),
                35.0% calc(100% - 0.5px),
                34.2% 100%, 

                0 100%
            );
            
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.3);
        }

        /* Responsif: Layar Tablet & HP (Layar <= 1024px) */
        @media (max-width: 1024px) {
            .sunergy-hero-shape {
                clip-path: none !important; /* Nonaktifkan clip-path di HP/Tablet agar tampilan bersih */
                border-radius: 32px !important;
            }
        }

        body {
            background-color: #ffffff;
            color: #1b1b1b;
        }

        [x-cloak] { display: none !important; }

         /* Kurva lengkungan halus bertingkat agar transisi di HP & Desktop sangat mulus */
        .sunergy-hero-shape {
            border-radius: 2rem; /* Lengkungan sangat halus di HP */
        }
        @media (min-width: 640px) {
            .sunergy-hero-shape {
                border-radius: 3rem; /* Lengkungan ekstra halus di Tablet */
            }
        }
        @media (min-width: 1024px) {
            .sunergy-hero-shape {
                border-radius: 3.5rem; /* Lengkungan sempurna di Desktop */
            }
        }

        /* Hide scrollbar untuk carousel HP */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

    </style>
</head>
<body class="bg-white font-sans text-gray-900 selection:bg-black selection:text-white">

    @php
        function safe_route($name, $params = [], $fallback = '#') {
            return \Illuminate\Support\Facades\Route::has($name)
                ? route($name, $params)
                : $fallback;
        }
    @endphp

    <main class="relative overflow-x-hidden bg-white">
        <!-- ================= HERO SECTION UTAMA ================= -->
        <section class="relative w-full bg-white text-gray-900 font-inter flex flex-col pb-2 sm:pb-4" x-data="{ mobileMenuOpen: false }">
            
            <!-- BINGKAI UTAMA HERO -->
            <div class="px-2 sm:px-4 md:px-6 pt-2 sm:pt-4 max-w-[1760px] mx-auto w-full">
                <!-- Bingkai Putih Halus dengan Ring & Shadow Mulus -->
                <div class="sunergy-hero-shape relative w-full min-h-[420px] xs:min-h-[480px] sm:min-h-[680px] lg:min-h-[780px] overflow-hidden flex flex-col justify-between p-4 xs:p-6 sm:p-10 md:p-14 shadow-2xl ring-4 sm:ring-8 ring-white/90">
                    
                    <!-- Background Video & Overlay Gelap -->
                    <div class="absolute inset-0 z-0">
                        <video autoplay loop muted playsinline class="w-full h-full object-cover">
                            <source src="{{ asset('images/hero-desktop.mp4') }}" type="video/mp4" />
                        </video>
                        <video autoplay loop muted playsinline class="absolute inset-0 block md:hidden w-full h-full object-cover">
                            <source src="{{ asset('images/hero-mobile.mp4') }}" type="video/mp4" />
                        </video>
                        <div class="absolute inset-0 bg-black/40"></div>
                    </div>

                    <!-- NAVBAR DI DALAM HERO -->
                    <nav class="relative z-50 flex items-center justify-between w-full">
                        <div class="flex items-center">
                            <a href="{{ route('home') }}" class="text-sm xs:text-base sm:text-xl font-bold tracking-widest text-white uppercase hover:opacity-80 transition-opacity">
                                KAMPOENG ULIN
                            </a>
                        </div>

                        <!-- Menu Desktop -->
                        <div class="hidden lg:flex items-center gap-8 bg-white/10 backdrop-blur-md px-6 py-2.5 rounded-full border border-white/15 shadow-sm">
                            <a href="{{ route('home') }}" class="text-sm font-semibold text-white transition-colors">Beranda</a>
                            <a href="{{ route('villas.index') }}" class="text-sm font-medium text-gray-200 hover:text-white transition-colors">Destinasi</a>
                            <a href="{{ route('restoran.index') }}" class="text-sm font-medium text-gray-200 hover:text-white transition-colors">Restoran</a>
                            <a href="{{ safe_route('paket.index') }}" class="text-sm font-medium text-gray-200 hover:text-white transition-colors">Aktivitas</a>
                            <a href="#berita" class="text-sm font-medium text-gray-200 hover:text-white transition-colors">Tentang</a>
                        </div>

                        <div class="flex items-center gap-2 sm:gap-3">
                            @auth
                                @php
                                    $user = auth()->user();
                                    $dashboardRoute = match (optional($user->role)->name) {
                                        'admin_web'   => route('adminweb.dashboard'),
                                        'admin_villa' => route('adminvilla.dashboard'),
                                        'admin_resto' => route('adminresto.dashboard'),
                                        default       => route('user.profile'),
                                    };
                                @endphp
                                <a href="{{ $dashboardRoute }}" class="flex items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/20 backdrop-blur-md text-white hover:bg-white/30 transition-colors" aria-label="Dashboard">
                                    <span class="material-symbols-outlined text-[16px] sm:text-[18px]">person</span>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="flex items-center justify-center px-3.5 py-1.5 sm:px-5 sm:py-2 rounded-full bg-white text-gray-900 text-xs sm:text-sm font-medium hover:bg-gray-100 transition-colors shadow-sm">
                                    Masuk
                                </a>
                            @endauth

                            <button @click="mobileMenuOpen = !mobileMenuOpen" class="flex lg:hidden items-center justify-center w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white/20 backdrop-blur-md text-white relative focus:outline-none" aria-label="Toggle Menu">
                                <span x-show="!mobileMenuOpen" class="material-symbols-outlined text-[18px] sm:text-[20px] absolute">menu</span>
                                <span x-show="mobileMenuOpen" x-cloak class="material-symbols-outlined text-[18px] sm:text-[20px] absolute">close</span>
                            </button>
                        </div>

                        <!-- Mobile Menu Drawer -->
                        <div x-show="mobileMenuOpen" x-cloak class="absolute top-[45px] sm:top-[60px] left-0 right-0 z-40 bg-white/95 backdrop-blur-md border border-gray-100 rounded-2xl p-3 sm:p-4 shadow-2xl lg:hidden text-gray-900">
                            <div class="flex flex-col space-y-1 sm:space-y-2">
                                <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="py-1.5 px-3 text-xs sm:text-sm font-medium hover:bg-gray-100 rounded-lg">Beranda</a>
                                <a href="{{ route('villas.index') }}" @click="mobileMenuOpen = false" class="py-1.5 px-3 text-xs sm:text-sm font-medium hover:bg-gray-100 rounded-lg">Destinasi</a>
                                <a href="{{ route('restoran.index') }}" @click="mobileMenuOpen = false" class="py-1.5 px-3 text-xs sm:text-sm font-medium hover:bg-gray-100 rounded-lg">Restoran</a>
                                <a href="{{ safe_route('paket.index') }}" @click="mobileMenuOpen = false" class="py-1.5 px-3 text-xs sm:text-sm font-medium hover:bg-gray-100 rounded-lg">Aktivitas</a>
                                <a href="#berita" @click="mobileMenuOpen = false" class="py-1.5 px-3 text-xs sm:text-sm font-medium hover:bg-gray-100 rounded-lg">Tentang</a>
                            </div>
                        </div>
                    </nav>

                    <!-- KONTEN UTAMA DALAM HERO -->
                    <div class="relative z-10 w-full flex flex-row justify-between items-center my-auto py-2 sm:py-12 gap-2 sm:gap-8">
                        
                        <!-- Teks Utama (Kiri) -->
                        <div class="max-w-[65%] xs:max-w-[62%] sm:max-w-2xl space-y-2.5 sm:space-y-5">
                            <span class="bg-white/15 backdrop-blur-md px-2.5 py-1 sm:px-4 sm:py-1.5 rounded-full text-[9px] xs:text-[10px] sm:text-xs font-bold text-white tracking-widest uppercase border border-white/25 inline-block">
                                Ekowisata • Alam • Kenyamanan
                            </span>
                            <h1 class="text-2xl xs:text-4xl sm:text-6xl lg:text-7xl font-bold tracking-tight text-white leading-[1.1] font-display">
                                Kampoeng <br><span class="text-emerald-400 font-serif italic font-normal">Ulin.</span>
                            </h1>
                            <p class="text-[11px] xs:text-xs sm:text-base text-gray-200 line-clamp-3 xs:line-clamp-none max-w-lg leading-relaxed">
                                Resor ekowisata terpadu di Cikidang, Sukabumi. Tempat pelarian sempurna untuk menyatu dengan alam dan ketenangan.
                            </p>
                            <div class="pt-1.5 sm:pt-3">
                                <a href="{{ safe_route('villas.index') }}" class="bg-white hover:bg-gray-100 text-gray-900 rounded-full font-bold px-3.5 py-2 xs:px-5 xs:py-2.5 sm:px-8 sm:py-4 text-[10px] xs:text-xs sm:text-sm inline-flex items-center gap-1.5 sm:gap-3 transition-all shadow-xl hover:scale-105 transform">
                                    <span>Jelajahi Sekarang</span>
                                    <span class="material-symbols-outlined text-[14px] sm:text-[18px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>

                        <!-- FLOATING CARDS TRANSPARAN ESTETIK (Kanan Bawah) -->
                        <div class="flex flex-col items-end gap-1.5 sm:gap-3.5 self-end">
                            <!-- Card Harga Tiket -->
                            <div class="bg-white/10 backdrop-blur-md px-2.5 py-1.5 sm:px-8 sm:py-5 rounded-xl sm:rounded-[2rem] shadow-xl border border-white/20 text-center min-w-[95px] xs:min-w-[120px] sm:min-w-[230px] transform hover:scale-105 transition-all duration-300">
                                <span class="text-xs xs:text-sm sm:text-3xl font-black text-white font-display block drop-shadow">
                                    Rp {{ number_format($tiketJam->harga_tiket ?? 15000, 0, ',', '.') }}
                                </span>
                                <span class="text-[7px] xs:text-[8px] sm:text-[11px] font-bold text-emerald-200 uppercase tracking-widest block mt-0.5">
                                    {{ $tiketJam->judul_tiket ?? 'Tiket Masuk' }}
                                </span>
                            </div>

                            <!-- Card Jam Operasional -->
                            <div class="bg-white/10 backdrop-blur-md px-2 py-1 sm:px-6 sm:py-3 rounded-lg sm:rounded-2xl shadow-xl border border-white/20 flex items-center gap-1 sm:gap-3 transform hover:scale-105 transition-all duration-300">
                                <span class="material-symbols-outlined text-emerald-300 text-[10px] sm:text-[18px]">schedule</span>
                                <span class="text-[8px] xs:text-[9px] sm:text-xs font-bold text-white tracking-wide whitespace-nowrap">
                                    {{ $tiketJam->jam_buka ?? '07.00' }} - {{ $tiketJam->jam_tutup ?? '18.00' }} WIB
                                </span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </section>
        <!-- ================= SECTION BAWAH (PROMO BANNER & VILLA UNGGULAN SCROLLABLE) ================= -->
        <div class="w-full max-w-[1536px] mx-auto px-2 sm:px-6 lg:px-8 pt-2 sm:pt-4 pb-8 sm:pb-12 bg-white relative z-30">
            <div class="grid grid-cols-12 gap-2 sm:gap-6 lg:gap-8 items-start">
                
                <!-- KIRI: PROMO BANNER & STATS BAR (5 Kolom) -->
                <div class="col-span-5 flex flex-col gap-2 sm:gap-5 w-full">
                    
                    <!-- Card Promo Banner -->
                    <div class="rounded-[20px] sm:rounded-[36px] lg:rounded-[40px] overflow-hidden relative shadow-lg min-h-[140px] xs:min-h-[160px] sm:min-h-[230px] flex items-stretch" style="background: var(--green-deep);">
                        <div class="flex items-stretch w-full">
                            
                            <!-- Teks Promo -->
                            <div class="pl-2.5 pr-1 py-2.5 xs:py-3.5 sm:pl-7 sm:pr-4 sm:py-8 w-2/3 flex flex-col justify-center relative z-10">
                                <span class="inline-block text-[7px] xs:text-[8px] sm:text-[11px] font-extrabold tracking-widest uppercase text-[color:var(--gold)] mb-0.5">Promo Terbatas</span>
                                <h3 class="font-display text-[10px] xs:text-xs sm:text-2xl lg:text-3xl font-bold text-white leading-tight">Nginap Lama,<br>Lebih Hemat</h3>
                                <p class="text-white/80 text-[7px] xs:text-[8px] sm:text-xs mt-0.5 sm:mt-2 line-clamp-2 leading-tight">
                                    Booking akhir pekan dan nikmati suasana Cikidang.
                                </p>
                                <div class="mt-1.5 sm:mt-5">
                                    <a href="{{ safe_route('villas.index') }}" class="inline-flex items-center gap-1 bg-white text-[color:var(--ink)] px-2 py-0.5 xs:px-2.5 xs:py-1 sm:px-5 sm:py-2.5 rounded-full text-[7px] xs:text-[9px] sm:text-xs font-bold hover:bg-stone-100 transition shadow-md hover:scale-105 transform duration-200">
                                        Lihat Villa
                                    </a>
                                </div>
                            </div>

                            <!-- Gambar Promo -->
                            <div class="w-1/3 relative overflow-hidden">
                                @php
                                    $heroImageUrl = isset($heroImageUrl) ? $heroImageUrl : asset('images/1.jpg');
                                @endphp
                                @if($heroImageUrl)
                                <img src="{{ $heroImageUrl }}" alt="Promo Kampoeng Ulin" class="absolute inset-0 w-full h-full object-cover object-center">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-r from-[color:var(--green-deep)] via-[color:var(--green-deep)]/40 to-transparent"></div>
                            </div>

                        </div>
                    </div>

                    <!-- Stats Bar -->
                    <div class="bg-white rounded-[20px] sm:rounded-[36px] lg:rounded-[40px] p-1.5 xs:p-2 sm:p-6 shadow-sm border border-stone-100 grid grid-cols-3 gap-0.5 sm:gap-2 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="flex items-center gap-0.5 sm:gap-1.5 mb-0.5 text-blue-600">
                                <span class="material-symbols-outlined text-[10px] xs:text-[12px] sm:text-[20px]">villa</span>
                                <h4 class="text-[9px] xs:text-[11px] sm:text-lg font-extrabold text-gray-900">7+</h4>
                            </div>
                            <span class="text-[6px] xs:text-[7px] sm:text-[10px] text-gray-400 uppercase tracking-widest font-bold">Destinasi</span>
                        </div>
                        <div class="border-x border-stone-100 flex flex-col items-center justify-center px-0.5">
                            <div class="flex items-center gap-0.5 sm:gap-1.5 mb-0.5 text-blue-600">
                                <span class="material-symbols-outlined text-[10px] xs:text-[12px] sm:text-[20px]">restaurant_menu</span>
                                <h4 class="text-[9px] xs:text-[11px] sm:text-lg font-extrabold text-gray-900">2000+</h4>
                            </div>
                            <span class="text-[6px] xs:text-[7px] sm:text-[10px] text-gray-400 uppercase tracking-widest font-bold">Pengalaman</span>
                        </div>
                        <div class="flex flex-col items-center justify-center">
                            <div class="flex items-center gap-0.5 sm:gap-1.5 mb-0.5 text-blue-600">
                                <span class="material-symbols-outlined text-[10px] xs:text-[12px] sm:text-[20px]">sentiment_very_satisfied</span>
                                <h4 class="text-[9px] xs:text-[11px] sm:text-lg font-extrabold text-gray-900">18K+</h4>
                            </div>
                            <span class="text-[6px] xs:text-[7px] sm:text-[10px] text-gray-400 uppercase tracking-widest font-bold">Tamu Puas</span>
                        </div>
                    </div>

                </div>

                <!-- KANAN: VILLA UNGGULAN (7 Kolom - BISA DI-SCROLL KE SAMPING DI HP) -->
                <div class="col-span-7 -mt-2 sm:-mt-6 lg:-mt-16 relative z-30 w-full overflow-hidden">
                    
                    <!-- Header Section Kanan -->
                    <div class="flex justify-between items-center mb-1.5 sm:mb-5 px-1 lg:pl-4">
                        <h2 class="text-[10px] xs:text-xs sm:text-lg font-bold text-stone-900 font-display">Villa Unggulan</h2>
                        <a href="{{ safe_route('villas.index') }}" class="text-[8px] xs:text-[10px] sm:text-xs font-bold text-blue-600 hover:underline flex items-center gap-0.5">
                            Lihat Semua <span>→</span>
                        </a>
                    </div>

                    <!-- CAROUSEL VILLA -->
                    <div class="flex lg:grid lg:grid-cols-3 gap-2 sm:gap-5 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-2">
                        @forelse($villas ?? [] as $villa)
                        @php
                            $todayName = now()->format('D');
                            $isTodayWeekend = in_array($todayName, ['Fri', 'Sat']);
                            $activePrice = $isTodayWeekend ? ($villa->weekend_price ?? $villa->weekday_price) : $villa->weekday_price;
                        @endphp
                        
                        <a href="{{ route('villas.show', $villa->id) }}" class="snap-start flex-shrink-0 w-[125px] xs:w-[155px] lg:w-auto relative h-[140px] xs:h-[160px] sm:h-[300px] rounded-[20px] sm:rounded-[36px] overflow-hidden shadow-md sm:shadow-lg hover:shadow-2xl group flex flex-col justify-between p-2 sm:p-5 transition-all duration-300 block bg-white">
                            <img loading="lazy" src="{{ Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image) }}" alt="{{ $villa->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
                            <!-- Top Badge & Fav -->
                            <div class="relative z-10 flex justify-between items-center">
                                <span class="bg-white/95 backdrop-blur-md px-1.5 py-0.5 sm:px-3.5 sm:py-1 rounded-full text-[6px] xs:text-[8px] sm:text-[10px] font-extrabold text-stone-900 shadow-sm flex items-center gap-0.5">
                                    ⭐ Prime
                                </span>
                                <div class="w-4 h-4 sm:w-8 sm:h-8 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white hover:bg-white/40 transition">
                                    <span class="material-symbols-outlined text-[9px] sm:text-[16px]">favorite</span>
                                </div>
                            </div>
                            <!-- Bottom Info -->
                            <div class="relative z-10 text-white flex flex-col justify-end">
                                <h4 class="text-[7px] xs:text-[8px] sm:text-xs font-medium text-gray-200">Mulai: Rp {{ number_format($activePrice, 0, ',', '.') }}</h4>
                                <h3 class="text-[9px] xs:text-[10px] sm:text-base font-bold text-white line-clamp-1 mt-0.5">{{ $villa->name }}</h3>
                                
                                <div class="flex items-center justify-between pt-1 sm:pt-3 mt-1 sm:mt-2.5 border-t border-white/20 text-[7px] xs:text-[8px] sm:text-[11px] text-gray-300">
                                    <div class="flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[9px] sm:text-[15px]">hotel</span>
                                        <span>{{ $villa->capacity }} Org</span>
                                    </div>
                                    <div class="flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-[9px] sm:text-[15px]">home</span>
                                        <span>Resort</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="col-span-full w-full py-4 sm:py-10 text-center bg-white rounded-[20px] sm:rounded-[36px] border border-stone-200 shadow-sm">
                            <p class="text-stone-500 font-bold text-[10px] sm:text-xs">Belum ada unit villa yang tersedia saat ini.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <!-- 3. About Us (Tentang Kami) -->
        <section class="pt-6 pb-20 sm:pb-24 md:pb-28 bg-white overflow-hidden relative" x-data="{ expanded: false }">
            <div class="absolute top-1/2 left-0 -translate-y-1/2 w-80 h-80 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-amber-200/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                    
                    <!-- HEADER TENTANG KAMI & JUDUL (Mobile) -->
                    <div class="block lg:hidden text-center sm:text-left">
                        <span class="text-emerald-500 font-extrabold text-xs uppercase tracking-[0.3em] mb-2 block">Tentang Kami</span>
                        <h2 class="font-display text-2xl sm:text-4xl text-stone-900 font-black leading-[1.15]">
                            {{ $tentang->judul ?? 'Suasana di Mana Alam dan Kemewahan Menyatu' }}
                        </h2>
                    </div>

                    <!-- KIRI / TENGAH: 3 GAMBAR TATA LETAK ESTETIK -->
                    <div class="lg:col-span-6 relative w-full flex justify-center py-2 sm:py-4">
                        <div class="relative w-full max-w-lg h-[320px] xs:h-[380px] sm:h-[440px] md:h-[480px] flex items-center">
                            
                            <div class="absolute left-0 w-[55%] h-[90%] rounded-[2rem] sm:rounded-[2.5rem] overflow-hidden shadow-2xl z-10 group">
                                <img alt="Tentang Kampoeng Ulin" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000" src="{{ isset($tentang->gambar_utama) ? asset('storage/' . $tentang->gambar_utama) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYRgdbYPUZTY_SlC90mBmuZNf2hTW5nDGKf3rz9KI5-ZjpgpK-0V1vS5K5FP_p9xXwUiCMYjDexOm5lBi079Kcye45e3xlULaSJcB1lBmwZZJwCtczHx0u2_10AXMmpYl0Ej4spOjuVYGVbnymOq-y7fU5YrSYbv1Vad7sZNHIpnAsKjyLpoqIZRDJvrpDXuhyAZEnMUr34_mwQGlB2--DFQFEU7AqUKzfm5jLm6gsoDAxV7Kx3JIo-g' }}"/>
                            </div>

                            <div class="absolute right-0 w-[42%] h-[90%] flex flex-col justify-between z-20">
                                <div class="w-full h-[47%] rounded-[1.8rem] sm:rounded-[2.2rem] overflow-hidden shadow-xl border-4 border-white group">
                                    <img alt="Suasana Alam" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000" src="{{ isset($tentang->gambar_suasana) ? asset('storage/' . $tentang->gambar_suasana) : 'https://images.unsplash.com/photo-1433086966358-54859d0ed716?w=600&auto=format&fit=crop&q=80' }}"/>
                                </div>
                                <div class="w-full h-[47%] rounded-[1.8rem] sm:rounded-[2.2rem] overflow-hidden shadow-xl border-4 border-white group">
                                    <img alt="Fasilitas Resort" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000" src="{{ isset($tentang->gambar_fasilitas) ? asset('storage/' . $tentang->gambar_fasilitas) : 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600&auto=format&fit=crop&q=80' }}"/>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- KANAN: DESKRIPSI & POIN-POIN -->
                    <div class="lg:col-span-6 space-y-6 lg:space-y-8 min-w-0">
                        
                        <!-- Header khusus Desktop -->
                        <div class="hidden lg:block">
                            <span class="text-emerald-500 font-extrabold text-xs uppercase tracking-[0.3em] mb-3 block">Tentang Kami</span>
                            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-stone-900 font-black leading-[1.15]">
                                {{ $tentang->judul ?? 'Suasana di Mana Alam dan Kemewahan Menyatu' }}
                            </h2>
                        </div>                
                        
                        <!-- Deskripsi Teks -->
                        <div class="relative">
                            <div class="font-body text-stone-600 leading-relaxed text-sm sm:text-base transition-all duration-500 overflow-hidden" :class="expanded ? 'max-h-[1000px]' : 'max-h-[85px] sm:max-h-[110px]'">
                                {{ $tentang->deskripsi ?? 'Kampoeng Ulin Cikidang lebih dari sekadar resor ekowisata biasa. Kami merangkul keindahan alam Sukabumi yang masih asri untuk memberikan pengalaman liburan yang tak terlupakan bagi Anda dan keluarga.' }}
                            </div>
                            <div class="mt-4">
                                <button @click="expanded = !expanded" class="inline-flex items-center gap-3 text-emerald-600 font-bold text-sm bg-emerald-50 px-6 py-3 rounded-full hover:bg-emerald-600 hover:text-white transition-all duration-300">
                                    <span x-text="expanded ? 'Lebih Sedikit' : 'Selengkapnya'"></span>
                                    <span class="material-symbols-outlined text-sm transition-transform duration-300" :class="expanded ? 'rotate-180' : ''">arrow_forward</span>
                                </button>
                            </div>
                        </div>

                        <!-- Kartu Poin 01 & 02 (Bersebelahan di HP & Desktop) -->
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-5 pt-2" x-data="{ poin1Expanded: false, poin2Expanded: false }">
                            
                            <!-- Poin 01 -->
                            <div class="relative group p-3.5 xs:p-4 sm:p-6 bg-stone-50/70 rounded-[1.5rem] sm:rounded-[2.2rem] shadow-sm border border-stone-200/80 flex flex-col justify-between hover:bg-white transition-all">
                                <div class="pt-0.5">
                                    <span class="font-display font-black text-amber-700/80 text-xs sm:text-sm tracking-widest block mb-0.5">01</span>
                                    <h4 class="font-bold text-stone-900 text-xs sm:text-base mb-1 leading-tight sm:leading-snug">{{ $tentang->poin1_judul ?? 'Zona Terpadu' }}</h4>
                                    <div class="text-[10px] xs:text-xs sm:text-sm text-stone-600 leading-relaxed transition-all duration-300 overflow-hidden" :class="poin1Expanded ? 'max-h-[500px]' : 'max-h-[2.6rem] sm:max-h-[3rem]'">
                                        {{ $tentang->poin1_desc ?? 'Semua fasilitas dalam satu kawasan yang aman, asri, dan terpadu untuk kenyamanan maksimal Anda.' }}
                                    </div>
                                </div>
                                <div class="mt-2 sm:mt-4 pt-2 sm:pt-3 border-t border-stone-200/50">
                                    <button @click="poin1Expanded = !poin1Expanded" class="text-[10px] sm:text-xs font-bold text-amber-800 focus:outline-none flex items-center gap-0.5">
                                        <span x-text="poin1Expanded ? 'Lebih sedikit' : 'Selengkapnya →'"></span>
                                    </button>
                                </div>
                            </div>

                            <!-- Poin 02 -->
                            <div class="relative group p-3.5 xs:p-4 sm:p-6 bg-stone-50/70 rounded-[1.5rem] sm:rounded-[2.2rem] shadow-sm border border-stone-200/80 flex flex-col justify-between hover:bg-white transition-all">
                                <div class="pt-0.5">
                                    <span class="font-display font-black text-emerald-600/80 text-xs sm:text-sm tracking-widest block mb-0.5">02</span>
                                    <h4 class="font-bold text-stone-900 text-xs sm:text-base mb-1 leading-tight sm:leading-snug">{{ $tentang->poin2_judul ?? 'Akses Mudah' }}</h4>
                                    <div class="text-[10px] xs:text-xs sm:text-sm text-stone-600 leading-relaxed transition-all duration-300 overflow-hidden" :class="poin2Expanded ? 'max-h-[500px]' : 'max-h-[2.6rem] sm:max-h-[3rem]'">
                                        {{ $tentang->poin2_desc ?? 'Dapat diakses dengan mudah menggunakan berbagai jenis kendaraan pribadi maupun bus pariwisata.' }}
                                    </div>
                                </div>
                                <div class="mt-2 sm:mt-4 pt-2 sm:pt-3 border-t border-stone-200/50">
                                    <button @click="poin2Expanded = !poin2Expanded" class="text-[10px] sm:text-xs font-bold text-emerald-600 focus:outline-none flex items-center gap-0.5">
                                        <span x-text="poin2Expanded ? 'Lebih sedikit' : 'Selengkapnya →'"></span>
                                    </button>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </section>

        <!-- 5. Fasilitas -->
        <section class="pt-4 pb-20 sm:pb-24 md:pb-28 bg-white" x-data="{ activeIndex: 0 }">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="text-center mb-12 sm:mb-16">
                    <span class="text-primary font-extrabold text-xs uppercase tracking-[0.3em] mb-3 block">Fasilitas Lengkap</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-chocolate-deep">Segala yang Anda Butuhkan</h2>
                </div>

                <div class="flex flex-row overflow-x-auto lg:overflow-x-visible gap-5 sm:gap-6 h-[420px] sm:h-[450px] lg:h-[480px] pb-4 no-scrollbar snap-x sm:snap-none">
                    @forelse($fasilitas ?? [] as $index => $item)
                        <div @mouseenter="activeIndex = {{ $index }}" @click="activeIndex = {{ $index }}" class="group relative overflow-hidden rounded-[2.2rem] sm:rounded-[2.8rem] shadow-xl transition-all duration-700 ease-out cursor-pointer flex-shrink-0 w-[280px] sm:w-[320px] lg:w-auto h-full flex flex-col justify-end p-7 sm:p-9 snap-start" :class="activeIndex === {{ $index }} ? 'lg:flex-[2.5] w-[340px] sm:w-[400px]' : 'lg:flex-[1]' ">
                            <img alt="{{ $item->nama_fasilitas }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ asset('storage/' . $item->gambar) }}"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-chocolate-deep/95 via-chocolate-deep/45 to-transparent transition-opacity duration-500" :class="activeIndex === {{ $index }} ? 'opacity-90' : 'opacity-80'"></div>
                            <div class="relative z-10 text-white transform transition-all duration-500">
                                <h3 class="font-display text-xl sm:text-2xl md:text-3xl font-bold mb-2">{{ $item->nama_fasilitas }}</h3>
                                <div class="overflow-hidden transition-all duration-500" :class="activeIndex === {{ $index }} ? 'max-h-40 opacity-100 mt-2' : 'max-h-0 opacity-0'">
                                    @if($item->deskripsi)
                                        <p class="text-xs sm:text-sm text-white/85 leading-relaxed">{{ $item->deskripsi }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-slate-500 w-full bg-stone-50 rounded-[2.5rem]">
                            <p class="font-bold text-sm">Belum ada fasilitas yang ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>    
        <!-- 7. Restaurant & Menu Pilihan -->
        <section class="pt-12 pb-24 sm:pb-28 md:pb-32 relative overflow-hidden font-['Plus_Jakarta_Sans'] bg-gradient-to-b from-amber-50/50 via-stone-50/80 to-stone-50 shadow-[inset_0_15px_30px_-15px_rgba(0,0,0,0.05),inset_0_-15px_30px_-15px_rgba(0,0,0,0.05)]" id="restaurant">
            
            <!-- PELEBURAN PERBATASAN ATAS & BAWAH (FADE BLEND EFEK) -->
            <div class="absolute top-0 left-0 right-0 h-16 bg-gradient-to-b from-white via-white/80 to-transparent pointer-events-none z-10"></div>
            <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-white via-white/80 to-transparent pointer-events-none z-10"></div>

            <!-- AKSEN BACKGROUND WARNA MERAH, HIJAU & ORANYE (AMBIENT GLOW) -->
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0 opacity-40">
                <!-- Glow Oranye (Atas Kiri) -->
                <div class="absolute -top-10 -left-10 w-72 h-72 sm:w-96 sm:h-96 bg-[#f97316] rounded-full blur-[100px] transform -translate-x-1/2"></div>
                <!-- Glow Hijau (Tengah Kanan) -->
                <div class="absolute top-1/3 -right-10 w-80 h-80 sm:w-[30rem] sm:h-[30rem] bg-[#84cc16] rounded-full blur-[120px]"></div>
                <!-- Glow Merah (Bawah Kiri/Tengah) -->
                <div class="absolute -bottom-10 left-1/3 w-72 h-72 sm:w-96 sm:h-96 bg-[#ef4444] rounded-full blur-[110px]"></div>
            </div>

            <!-- Animasi Dekorasi Daun Melayang -->
            <style>
                @keyframes floatSlow {
                    0%, 100% { transform: translateY(0px) rotate(0deg); }
                    50% { transform: translateY(-12px) rotate(6deg); }
                }
                @keyframes floatReverse {
                    0%, 100% { transform: translateY(0px) rotate(0deg); }
                    50% { transform: translateY(10px) rotate(-8deg); }
                }
                .animate-leaf-1 { animation: floatSlow 5s ease-in-out infinite; }
                .animate-leaf-2 { animation: floatReverse 6s ease-in-out infinite 1s; }
                .animate-leaf-3 { animation: floatSlow 7s ease-in-out infinite 0.5s; }
                .animate-leaf-4 { animation: floatReverse 5.5s ease-in-out infinite 1.5s; }
                .animate-leaf-5 { animation: floatSlow 6.5s ease-in-out infinite 2s; }
            </style>

            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter relative z-20 pt-4">            
                
                <div class="text-center mb-12 sm:mb-16">
                    <span class="text-emerald-500 font-extrabold text-xs uppercase tracking-[0.3em] mb-3 block">Cita Rasa Nusantara</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-stone-900 font-bold">Restoran & Menu Pilihan</h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                    
                    <!-- KIRI: Foto Resto -->
                    <div class="lg:col-span-6">
                        <div class="relative group p-2 rounded-[2.8rem] bg-white/70 backdrop-blur-md border border-stone-200/80 shadow-2xl">
                            <div class="rounded-[2.2rem] overflow-hidden h-[360px] sm:h-[420px] w-full relative">
                                <img src="{{ asset('images/resto.jpg') }}" 
                                    alt="Restoran Kampoeng Ulin" 
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" 
                                    onerror="this.src='https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600&auto=format&fit=crop&q=80'">
                                
                                <!-- Gradient Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>

                                <!-- Tag Badge Elegan -->
                                <div class="absolute top-5 left-5 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full shadow-md">
                                    <span class="text-xs font-bold text-stone-800 tracking-wider uppercase">Resto Kampoeng Ulin</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KANAN: Card Menu & Teks Deskripsi -->
                    <div class="lg:col-span-6 flex flex-col justify-center space-y-6 relative">
                        
                        <!-- DEKORASI DAUN MELAYANG -->
                        <img src="{{ asset('images/leaf-1.png') }}" alt="Daun 1" class="absolute -top-10 right-4 w-10 sm:w-14 h-auto pointer-events-none z-40 animate-leaf-1 opacity-90 drop-shadow-md">
                        <img src="{{ asset('images/leaf-2.png') }}" alt="Daun 2" class="absolute top-1/3 -left-8 sm:-left-10 w-9 sm:w-12 h-auto pointer-events-none z-40 animate-leaf-2 opacity-85 drop-shadow-md">
                        <img src="{{ asset('images/leaf-3.png') }}" alt="Daun 3" class="absolute top-1/2 -right-6 w-11 sm:w-16 h-auto pointer-events-none z-40 animate-leaf-3 opacity-90 drop-shadow-md">
                        <img src="{{ asset('images/leaf-4.png') }}" alt="Daun 4" class="absolute -bottom-4 left-6 w-8 sm:w-12 h-auto pointer-events-none z-40 animate-leaf-4 opacity-80 drop-shadow-sm">
                        <img src="{{ asset('images/leaf-5.png') }}" alt="Daun 5" class="absolute bottom-12 -right-4 w-10 sm:w-14 h-auto pointer-events-none z-40 animate-leaf-5 opacity-85 drop-shadow-md">

                        <!-- 3 Card Menu (Jarak Lebih Renggang & Pas di HP) -->
                        <div class="flex justify-center pb-6 px-2 sm:px-0">
                            @php
                                $restoMenus = \App\Models\RestoMenu::latest()->take(3)->get();
                                $cardColors = [
                                    'bg-[#f97316]', 
                                    'bg-[#84cc16]',  
                                    'bg-[#ef4444]'    
                                ];
                            @endphp

                            <!-- gap-4 di HP & gap-6 di layar besar membuat jarak antar-card lebih lega -->
                            <div class="grid grid-cols-3 gap-4 sm:gap-6 w-full max-w-[390px] sm:max-w-lg mx-auto">
                                @forelse($restoMenus as $index => $menu)
                                    @php
                                        $colorClass = $cardColors[$index % count($cardColors)];
                                        $menuImgUrl = $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? '')));
                                    @endphp

                                    <div class="relative pb-2 overflow-visible mt-2">
                                        
                                        <!-- Card Vertikal -->
                                        <a href="{{ route('restoran.show', $menu->id) }}" class="relative group flex flex-col justify-between rounded-[1.5rem] sm:rounded-[1.75rem] pt-3 pb-8 px-1.5 sm:px-3 text-white shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 cursor-pointer block h-[210px] sm:h-[230px] w-full overflow-hidden {{ $colorClass }}">
                                            
                                            <!-- Motif Geometris -->
                                            <div class="absolute inset-0 pointer-events-none z-0 opacity-20 group-hover:opacity-30 transition-opacity duration-500">
                                                <div class="absolute -top-10 -right-10 w-28 h-28 border-4 border-white/40 rounded-full"></div>
                                                <div class="absolute -top-6 -right-6 w-20 h-20 border-2 border-white/30 rounded-full"></div>
                                                <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, rgba(255,255,255,0.15) 0, rgba(255,255,255,0.15) 2px, transparent 0, transparent 12px);"></div>
                                            </div>

                                            <!-- Wave Pattern -->
                                            <svg class="absolute bottom-0 left-0 right-0 w-full h-20 pointer-events-none z-0 opacity-25 group-hover:scale-105 transition-transform duration-700" viewBox="0 0 1440 320" preserveAspectRatio="none">
                                                <path fill="#ffffff" d="M0,192L48,197.3C96,203,192,213,288,192C384,171,480,117,576,112C672,107,768,149,864,176C960,203,1056,213,1152,197.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                                            </svg>

                                            <!-- Nama Menu -->
                                            <div class="relative z-20 text-center pt-2">
                                                <h3 class="font-black text-xs sm:text-lg tracking-tight drop-shadow-md text-white line-clamp-1">
                                                    {{ $menu->name }}
                                                </h3>
                                            </div>

                                            <div class="mt-auto"></div>
                                        </a>

                                        <!-- Gambar Menu (Ukuran Asli) -->
                                        <div class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 z-30 w-32 h-32 sm:w-36 sm:h-36 flex items-center justify-center pointer-events-none">
                                            <img src="{{ $menuImgUrl }}" 
                                                alt="{{ $menu->name }}" 
                                                class="w-[135%] h-[135%] max-w-none object-contain filter drop-shadow-[0_14px_20px_rgba(0,0,0,0.38)] group-hover:scale-110 transition-transform duration-500"
                                                onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'">
                                        </div>

                                    </div>
                                @empty
                                    <div class="col-span-full text-center py-10 bg-stone-50 rounded-[2rem] w-full">
                                        <p class="text-stone-500 font-bold text-xs">Belum ada menu restoran yang tersedia.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        <!-- Teks & Tombol di Bawah Card Menu -->
                        <div class="space-y-4 pt-4">
                            <div>
                                <span class="text-xs font-bold text-stone-500 uppercase tracking-widest block mb-2">Pengalaman Bersantap Spesial</span>
                                <p class="text-stone-700 leading-relaxed text-sm sm:text-base font-medium">
                                    Tempat bersantap yang tenang dan lapang di tengah sejuknya alam untuk menikmati momen kebersamaan terbaik. Kami menyajikan aneka hidangan khas Nusantara pilihan yang siap melengkapi liburan istimewa Anda bersama keluarga.
                                </p>
                            </div>
                            <div>
                                <!-- Tombol dengan warna hijau emerald segar yang harmonis -->
                                <a href="{{ route('restoran.index') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-9 py-4 rounded-full font-bold transition-all duration-300 text-xs uppercase tracking-widest text-center shadow-lg shadow-emerald-600/25 transform hover:-translate-y-0.5">
                                    Lihat Menu Lengkap
                                </a>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </section>
        <!-- 8. Activity Packages (Aktivitas) -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-white" x-data="{ activeIndex: 0 }">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="text-center mb-10 sm:mb-14 md:mb-20">
                    <!-- Wujud teks header diubah menjadi hijau -->
                    <span class="text-emerald-600 font-extrabold text-xs uppercase tracking-widest mb-3 sm:mb-4 block">Paket Aktivitas</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-chocolate-deep">Bangkitkan Jiwa Petualang</h2>
                </div>
                <div class="flex flex-row overflow-x-auto lg:overflow-x-visible gap-5 sm:gap-6 h-[400px] sm:h-[450px] lg:h-[480px] pb-4 no-scrollbar snap-x sm:snap-none">
                    @forelse($paketAktivitas ?? [] as $index => $item)
                    <a href="{{ safe_route('paket.index') }}" @mouseenter="activeIndex = {{ $index }}" @click="activeIndex = {{ $index }}" class="group relative cursor-pointer block overflow-hidden rounded-[2.2rem] sm:rounded-[2.5rem] shadow-lg transition-all duration-700 ease-out flex-shrink-0 w-[260px] sm:w-[300px] lg:w-auto h-full flex flex-col justify-end p-6 sm:p-8 snap-start" :class="activeIndex === {{ $index }} ? 'lg:flex-[2.5] w-[320px] sm:w-[385px]' : 'lg:flex-[1]' ">
                        <img alt="{{ $item->nama_aktivitas }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ asset('storage/' . $item->gambar) }}"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent transition-opacity duration-500" :class="activeIndex === {{ $index }} ? 'opacity-95' : 'opacity-70'"></div>
                        @if($item->badge)
                        <!-- Wujud teks badge diubah menjadi hijau -->
                        <div class="absolute top-4 left-4 bg-white px-3.5 py-1 rounded-full text-[9px] sm:text-[10px] font-bold text-emerald-700 uppercase shadow-md z-10">{{ $item->badge }}</div>
                        @endif
                        <div class="relative z-10 text-white transform transition-all duration-500">
                            <h4 class="font-display text-lg sm:text-xl font-bold leading-snug mb-1">{{ $item->nama_aktivitas }}</h4>
                            <div class="overflow-hidden transition-all duration-500" :class="activeIndex === {{ $index }} ? 'max-h-32 opacity-100 mt-2' : 'max-h-0 opacity-0'">
                                @if($item->deskripsi)
                                <p class="text-xs sm:text-sm text-white/85 font-body leading-relaxed">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-full text-center py-12 text-stone-500 w-full bg-stone-50 rounded-[2.5rem]">
                        <p class="font-bold text-sm">Belum ada paket aktivitas yang tersedia saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>
        <!-- 9. News & Articles (Berita) -->
        <section x-data="{ showAll: false }" class="py-16 sm:py-20 md:py-24 bg-white font-['Plus_Jakarta_Sans']" id="berita">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                
                <!-- Header Section -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mb-10 sm:mb-14">
                    <div>
                        <!-- Diubah ke text-emerald-600 -->
                        <span class="text-emerald-600 font-extrabold text-xs uppercase tracking-[0.3em] mb-2 block">Kabar & Wawasan</span>
                        <h2 class="font-display text-3xl sm:text-4xl text-stone-900 font-bold">Cerita dari Pegunungan</h2>
                    </div>

                    <!-- Tombol Lihat Semua Berita / Sembunyikan Berita -->
                    <button @click="showAll = !showAll" type="button" class="group inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-stone-100 hover:bg-[#1B3022] text-stone-700 hover:text-white transition-all duration-300 text-xs font-bold tracking-wider uppercase shadow-sm cursor-pointer focus:outline-none">
                        <span x-text="showAll ? 'Sembunyikan Berita' : 'Lihat Semua Berita'"></span>
                        <span class="material-symbols-outlined text-base transition-transform duration-300" :class="showAll ? 'rotate-180' : 'group-hover:translate-x-1'">
                            <template x-if="!showAll"><span>arrow_forward</span></template>
                            <template x-if="showAll"><span>expand_less</span></template>
                        </span>
                    </button>
                </div>
                
                @php
                    $featuredBerita = $beritas->first() ?? null;
                    // 3 berita pendukung di tampilan utama
                    $supportingBeritas = $beritas->skip(1)->take(3) ?? collect();
                    // Berita selebihnya (mulai dari data ke-5 dan seterusnya)
                    $extraBeritas = $beritas->skip(4) ?? collect();
                    
                    // Helper route aman tanpa mengubah fungsi sistem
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
                @endphp

                <!-- TAMPILAN UTAMA BERITA -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 sm:gap-12 lg:gap-16 items-start">
                    
                    <!-- BERITA UTAMA (BESAR) -->
                    @if($featuredBerita)
                    <div class="lg:col-span-7" x-data="{ open: false }">
                        <div class="block">
                            <!-- Foto Utama -->
                            <a href="{{ $getDetailUrl($featuredBerita) }}" class="group block">
                                <div class="rounded-[2.2rem] overflow-hidden mb-5 shadow-lg relative aspect-[16/10] sm:aspect-video w-full bg-stone-100">
                                    <img alt="{{ $featuredBerita->judul }}" 
                                        loading="lazy" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" 
                                        src="{{ asset('storage/' . $featuredBerita->gambar) }}"
                                        onerror="this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800&auto=format&fit=crop&q=80'"/>
                                    
                                    <!-- Overlay & Badge Kategori -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60"></div>
                                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-3.5 py-1 rounded-full shadow-sm">
                                        <span class="text-[10px] font-black text-stone-800 uppercase tracking-widest">{{ $featuredBerita->kategori ?? 'Berita' }}</span>
                                    </div>
                                </div>
                            </a>
                            
                            <!-- Konten Teks Utama -->
                            <div>
                                <div class="flex items-center gap-2 text-xs text-stone-400 font-medium mb-2">
                                    <span class="material-symbols-outlined text-sm">calendar_today</span>
                                    <span>{{ isset($featuredBerita->created_at) ? \Carbon\Carbon::parse($featuredBerita->created_at)->format('d M Y') : date('d M Y') }}</span>
                                </div>
                                <a href="{{ $getDetailUrl($featuredBerita) }}" class="group">
                                    <!-- Diubah ke group-hover:text-emerald-600 -->
                                    <h3 class="font-display text-2xl sm:text-3xl text-stone-900 group-hover:text-emerald-600 transition-colors leading-snug font-bold mb-3">
                                        {{ $featuredBerita->judul }}
                                    </h3>
                                </a>

                                <!-- Deskripsi Singkat -->
                                <p x-show="!open" class="text-stone-600 leading-relaxed text-sm sm:text-base line-clamp-3 mb-4">
                                    {{ Str::limit(strip_tags($featuredBerita->deskripsi ?? ''), 150) }}
                                </p>

                                <!-- Deskripsi Penuh (Saat Klik Selengkapnya) -->
                                <div x-show="open" x-cloak class="text-stone-600 leading-relaxed text-sm sm:text-base mb-4 space-y-3 transition-all duration-300">
                                    {!! nl2br(e($featuredBerita->deskripsi ?? '')) !!}
                                </div>
                                
                                <!-- Tombol Toggle Selengkapnya / Tutup (Diubah ke text-emerald-600) -->
                                <button @click="open = !open" type="button" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-[#1B3022] uppercase tracking-wider transition-colors focus:outline-none cursor-pointer">
                                    <span x-text="open ? 'Tutup Deskripsi' : 'Baca Selengkapnya'"></span>
                                    <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="lg:col-span-7 flex items-center justify-center p-12 bg-stone-50 rounded-[2rem] text-stone-400">
                        <p class="font-bold text-sm">Belum ada berita utama yang tersedia.</p>
                    </div>
                    @endif

                    <!-- BERITA PENDUKUNG (3 BERITA AWAL SISI KANAN) -->
                    <div class="lg:col-span-5 space-y-4">
                        @forelse($supportingBeritas as $item)
                        <div x-data="{ open: false }" class="bg-white p-3.5 sm:p-4 rounded-[2rem] border border-stone-100 shadow-sm hover:shadow-md hover:border-stone-200 transition-all duration-300 flex flex-col justify-center">
                            <div class="flex gap-4 items-center">
                                <a href="{{ $getDetailUrl($item) }}" class="w-24 h-24 sm:w-28 sm:h-28 flex-shrink-0 rounded-[1.5rem] overflow-hidden relative shadow-sm bg-stone-100 block group">
                                    <img alt="{{ $item->judul }}" 
                                        loading="lazy" 
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" 
                                        src="{{ asset('storage/' . $item->gambar) }}"
                                        onerror="this.src='https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=400&auto=format&fit=crop&q=80'"/>
                                </a>

                                <div class="flex flex-col justify-center min-w-0 flex-1 py-1 pr-1">
                                    <!-- Diubah ke text-emerald-600 -->
                                    <span class="text-emerald-600 font-extrabold text-[10px] uppercase tracking-widest mb-1 block">{{ $item->kategori ?? 'Artikel' }}</span>
                                    <a href="{{ $getDetailUrl($item) }}" class="group">
                                        <!-- Diubah ke group-hover:text-emerald-600 -->
                                        <h4 class="font-display text-sm sm:text-base text-stone-900 group-hover:text-emerald-600 transition-colors leading-snug font-bold line-clamp-2 mb-2">
                                            {{ $item->judul }}
                                        </h4>
                                    </a>
                                    
                                    <div class="flex items-center justify-between mt-auto">
                                        <div class="flex items-center gap-1 text-[11px] text-stone-400 font-medium">
                                            <span class="material-symbols-outlined text-[13px]">schedule</span>
                                            <span>{{ isset($item->created_at) ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : date('d M Y') }}</span>
                                        </div>
                                        
                                        <!-- Diubah ke text-emerald-600 -->
                                        <button @click="open = !open" type="button" class="text-[11px] font-bold text-emerald-600 hover:underline flex items-center gap-0.5 focus:outline-none cursor-pointer">
                                            <span x-text="open ? 'Tutup' : 'Selengkapnya'"></span>
                                            <span class="material-symbols-outlined text-xs transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div x-show="open" x-cloak class="mt-3 pt-3 border-t border-stone-100 text-xs text-stone-600 leading-relaxed transition-all duration-300">
                                {!! nl2br(e($item->deskripsi ?? '')) !!}
                            </div>
                        </div>
                        @empty
                            @if(!$featuredBerita)
                            <div class="p-8 bg-stone-50 rounded-[2rem] text-stone-400 text-center">
                                <p class="text-sm font-medium">Belum ada artikel pendukung.</p>
                            </div>
                            @endif
                        @endforelse
                    </div>

                </div>

                <!-- LIST BERITA TAMBAHAN (MUNCUL SAAT KLIK LIHAT SEMUA BERITA) -->
                <div x-show="showAll" 
                    x-cloak 
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 transform translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    class="mt-10 pt-10 border-t border-stone-100">
                    
                    <h3 class="font-display text-xl text-stone-900 font-bold mb-6">Berita Lainnya</h3>

                    @if($extraBeritas->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($extraBeritas as $extra)
                            <div x-data="{ open: false }" class="bg-white p-4 rounded-[2rem] border border-stone-100 shadow-sm hover:shadow-md hover:border-stone-200 transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <!-- Thumbnail Foto -->
                                    <a href="{{ $getDetailUrl($extra) }}" class="w-full h-48 rounded-[1.5rem] overflow-hidden relative shadow-sm bg-stone-100 block group mb-4">
                                        <img alt="{{ $extra->judul }}" 
                                            loading="lazy" 
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" 
                                            src="{{ asset('storage/' . $extra->gambar) }}"
                                            onerror="this.src='https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?w=400&auto=format&fit=crop&q=80'"/>
                                    </a>

                                    <!-- Diubah ke text-emerald-600 -->
                                    <span class="text-emerald-600 font-extrabold text-[10px] uppercase tracking-widest mb-1 block">{{ $extra->kategori ?? 'Artikel' }}</span>
                                    <a href="{{ $getDetailUrl($extra) }}" class="group">
                                        <!-- Diubah ke group-hover:text-emerald-600 -->
                                        <h4 class="font-display text-base text-stone-900 group-hover:text-emerald-600 transition-colors leading-snug font-bold line-clamp-2 mb-2">
                                            {{ $extra->judul }}
                                        </h4>
                                    </a>
                                    
                                    <p x-show="!open" class="text-xs text-stone-500 line-clamp-2 mb-3">
                                        {{ Str::limit(strip_tags($extra->deskripsi ?? ''), 90) }}
                                    </p>

                                    <div x-show="open" x-cloak class="text-xs text-stone-600 mb-3 space-y-2">
                                        {!! nl2br(e($extra->deskripsi ?? '')) !!}
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-3 border-t border-stone-50 mt-auto">
                                    <div class="flex items-center gap-1 text-[11px] text-stone-400 font-medium">
                                        <span class="material-symbols-outlined text-[13px]">schedule</span>
                                        <span>{{ isset($extra->created_at) ? \Carbon\Carbon::parse($extra->created_at)->format('d M Y') : date('d M Y') }}</span>
                                    </div>

                                    <!-- Diubah ke text-emerald-600 -->
                                    <button @click="open = !open" type="button" class="text-[11px] font-bold text-emerald-600 hover:underline flex items-center gap-0.5 focus:outline-none cursor-pointer">
                                        <span x-text="open ? 'Tutup' : 'Selengkapnya'"></span>
                                        <span class="material-symbols-outlined text-xs transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 bg-stone-50 rounded-[2rem] text-stone-400">
                            <p class="text-sm font-medium">Tidak ada berita tambahan lainnya saat ini.</p>
                        </div>
                    @endif
                </div>

            </div>
        </section>
       <!-- 10. Location & Maps -->
        <section class="py-16 sm:py-20 md:py-24 bg-stone-50/50 font-['Plus_Jakarta_Sans']" id="lokasi">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
                    
                    <!-- Kolom Informasi (Kiri) -->
                    <div class="lg:col-span-5 space-y-8">
                        <!-- Header Section -->
                        <div>
                            <!-- Diubah dari text-primary ke text-emerald-600 -->
                            <span class="text-emerald-600 font-extrabold text-xs uppercase tracking-[0.25em] mb-2.5 block">Kunjungi Kami</span>
                            <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl text-stone-900 font-bold leading-tight">
                                Temukan Jalan Menuju Kami
                            </h2>
                        </div>

                        <!-- Tampilan Informasi Clean & Minimalis (Tanpa Card) -->
                        <div class="space-y-6">
                            <!-- Alamat Utama -->
                            <div class="flex items-start gap-4 pb-6 border-b border-stone-200/80">
                                <div class="w-10 h-10 rounded-full bg-emerald-100/80 text-emerald-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-xl">location_on</span>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-1">Alamat Lokasi</span>
                                    <p class="text-stone-800 font-medium text-base leading-relaxed">
                                        Jalan Cigelong, Cikidang, Sukabumi, Jawa Barat 43367
                                    </p>
                                </div>
                            </div>

                            <!-- Informasi Kontak / Reservasi -->
                            <div class="flex items-start gap-4 pb-6 border-b border-stone-200/80">
                                <div class="w-10 h-10 rounded-full bg-emerald-100/80 text-emerald-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-xl">call</span>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-stone-400 uppercase tracking-wider block mb-1">Informasi & Reservasi</span>
                                    <a href="https://wa.me/6285817149715" target="_blank" class="inline-flex items-center gap-2 text-stone-900 hover:text-emerald-700 font-bold text-lg transition-colors group">
                                        +62 858-1714-9715
                                        <span class="material-symbols-outlined text-base text-stone-400 group-hover:text-emerald-700 group-hover:translate-x-0.5 transition-all">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Box Akses Kendaraan -->
                        <div class="p-6 sm:p-7 bg-stone-900 text-white rounded-[2rem] shadow-xl relative overflow-hidden group">
                            <!-- Subtle Accent Effect -->
                            <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all duration-500"></div>

                            <div class="flex items-center gap-3 mb-2.5 text-emerald-400">
                                <span class="material-symbols-outlined text-xl">directions_bus</span>
                                <h4 class="font-extrabold uppercase tracking-widest text-xs">Akses Kendaraan</h4>
                            </div>
                            <p class="text-stone-300 leading-relaxed text-xs sm:text-sm relative z-10">
                                Jalan akses kami sudah diaspal mulus dan cukup lebar untuk bus pariwisata, SUV, maupun mobil kota standar.
                            </p>
                        </div>
                    </div>

                    <!-- Kolom Google Maps (Kanan) -->
                    <div class="lg:col-span-7">
                        <div class="rounded-[2.5rem] overflow-hidden shadow-xl border-4 border-white bg-stone-100 relative group aspect-[4/3] sm:aspect-video lg:aspect-square lg:max-h-[520px] w-full">
                            
                            <!-- Badge Petunjuk -->
                            <div class="absolute top-4 right-4 z-10 bg-white/95 backdrop-blur-md px-4 py-2 rounded-full shadow-md flex items-center gap-2 border border-stone-100">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-xs font-bold text-stone-800">Kampoeng Ulin Cikidang</span>
                            </div>

                            <!-- Frame Maps -->
                            <iframe class="w-full h-full border-0 grayscale-[15%] hover:grayscale-0 transition-all duration-700" 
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
        </section>
    <!-- 11. Footer -->
    <footer class="w-full pt-16 pb-8 px-4 sm:px-6 md:px-gutter bg-stone-900 text-stone-300 font-['Plus_Jakarta_Sans']">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 max-w-container-max mx-auto border-b border-stone-800 pb-12">
            
            <!-- Brand Info -->
            <div class="space-y-4 sm:col-span-2 md:col-span-1">
                <div class="font-display text-2xl text-white font-bold tracking-tight">Kampoeng Ulin</div>
                <p class="text-stone-400 leading-relaxed text-sm">
                    Destinasi resor ekowisata pilihan di jantung Cikidang, Sukabumi.
                </p>
            </div>

            <!-- Jelajahi (Diperbarui dengan Fasilitas & Aktivitas) -->
            <div class="space-y-4">
                <h4 class="font-bold text-white uppercase tracking-[0.2em] text-xs">Jelajahi</h4>
                <ul class="space-y-2.5">
                    <li><a class="text-stone-400 hover:text-emerald-400 transition-colors text-sm" href="{{ safe_route('home') }}">Tentang Kami</a></li>
                    <li><a class="text-stone-400 hover:text-emerald-400 transition-colors text-sm" href="{{ safe_route('villas.index') }}">Villa</a></li>
                    <li><a class="text-stone-400 hover:text-emerald-400 transition-colors text-sm" href="#restaurant">Restoran</a></li>
                    <li><a class="text-stone-400 hover:text-emerald-400 transition-colors text-sm" href="#fasilitas">Fasilitas</a></li>
                    <li><a class="text-stone-400 hover:text-emerald-400 transition-colors text-sm" href="#aktivitas">Aktivitas</a></li>
                    <li><a class="text-stone-400 hover:text-emerald-400 transition-colors text-sm" href="#berita">Kabar & Berita</a></li>
                </ul>
            </div>

            <!-- Kontak Kami & Sosial Media -->
            <div class="space-y-4">
                <h4 class="font-bold text-white uppercase tracking-[0.2em] text-xs">Kontak & Sosial Media</h4>
                
                <ul class="space-y-3 text-sm">
                    <!-- WhatsApp / Telepon -->
                    <li>
                        <a href="https://wa.me/6285817149715" target="_blank" class="flex items-center gap-2.5 text-stone-400 hover:text-emerald-400 transition-colors group">
                            <span class="w-8 h-8 rounded-full bg-stone-800 text-emerald-400 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                            </span>
                            <span>+62 858-1714-9715</span>
                        </a>
                    </li>
                    
                    <!-- Email -->
                    <li>
                        <a href="mailto:kampungulin@gmail.com" class="flex items-center gap-2.5 text-stone-400 hover:text-emerald-400 transition-colors group">
                            <span class="w-8 h-8 rounded-full bg-stone-800 text-stone-300 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <span class="material-symbols-outlined text-base">mail</span>
                            </span>
                            <span>kampungulin@gmail.com</span>
                        </a>
                    </li>
                </ul>

                <!-- Media Sosial Icons -->
                <div class="pt-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500 block mb-3">Ikuti Kami</span>
                    <div class="flex items-center gap-2.5">
                        <a href="https://instagram.com" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 text-stone-300 hover:bg-gradient-to-tr hover:from-amber-500 hover:via-rose-500 hover:to-purple-600 hover:text-white flex items-center justify-center transition-all duration-300 shadow-sm" title="Instagram">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="https://tiktok.com" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 text-stone-300 hover:bg-black hover:text-white flex items-center justify-center transition-all duration-300 shadow-sm" title="TikTok">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.28 2.56.02 1.01.59 1.96 1.46 2.45 1.05.59 2.37.52 3.34-.17.75-.54 1.19-1.42 1.23-2.35.05-3.87.02-7.74.03-11.61z"/></svg>
                        </a>
                        <a href="https://facebook.com" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 text-stone-300 hover:bg-blue-600 hover:text-white flex items-center justify-center transition-all duration-300 shadow-sm" title="Facebook">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.592 0 9 1.592 9 4.615V8z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Jam Operasional (Desain Estetik Card-Style) -->
            <div class="space-y-4">
                <h4 class="font-bold text-white uppercase tracking-widest text-xs">Jam Operasional</h4>
                
                <div class="p-4 rounded-2xl bg-stone-800/60 border border-stone-800 space-y-3.5">
                    <!-- Hari Kerja -->
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-stone-700/50 text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-base">schedule</span>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider block">Senin - Jumat</span>
                            <span class="text-sm font-semibold text-white">08.00 - 17.00 WIB</span>
                        </div>
                    </div>

                    <div class="border-t border-stone-700/40"></div>

                    <!-- Akhir Pekan -->
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-base">weekend</span>
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider block">Sabtu - Minggu</span>
                            <span class="text-sm font-semibold text-white">07.00 - 18.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <!-- Copyright -->
        <div class="max-w-container-max mx-auto mt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
            <p class="text-[11px] font-bold uppercase tracking-widest text-stone-500">
                © {{ date('Y') }} Kampoeng Ulin Cikidang. Hak Cipta Dilindungi.
            </p>
        </div>
    </footer>

    
</body>
</html>