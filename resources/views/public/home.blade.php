<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Kampoeng Ulin Cikidang — Cinta Pada Pandangan Pertama, Saatnya Kabur Sejenak!</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#154212", 
                        "chocolate-deep": "#4a3728",
                        "chocolate-warm": "#6d4c41",
                        "beige-warm": "#d7ccc8",
                        "cream": "#fdfaf7",
                        "on-surface": "#1b1b1b",
                        "surface-variant": "#e5e2e1",
                        "outline": "#72796e",
                        "secondary": "#7a5649",
                        "leaf-green": "#4CAF50",
                        "wood-brown": "#C08552",
                        "sky-blue": "#56CCF2",
                        "water-aqua": "#21C7C7",
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "1rem",
                        "2xl": "2rem",
                        "3xl": "3.5rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sm": "12px",
                        "gutter": "24px",
                        "md": "24px",
                        "xs": "4px",
                        "base": "8px",
                        "lg": "48px",
                        "xl": "100px",
                        "container-max": "1200px"
                    },
                    "fontFamily": {
                        "inter": ["Inter", "sans-serif"],
                        "display": ["Playfair Display", "serif"],
                        "sans": ["Manrope", "sans-serif"],
                        "body": ["Work Sans", "sans-serif"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* Blur Fade Up Keyframes (tidak diubah, hanya visual masuk) */
        @keyframes blurFadeUp {
            0% {
                opacity: 0;
                filter: blur(20px);
                transform: translateY(40px);
            }
            100% {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0);
            }
        }

        .animate-blur-fade-up {
            opacity: 0;
            animation: blurFadeUp 1s ease-out forwards;
        }

        /* Bottom Mask Overlay Blur */
        .bottom-blur-mask {
            -webkit-mask-image: linear-gradient(to top, black 0%, transparent 45%);
            mask-image: linear-gradient(to top, black 0%, transparent 45%);
        }

        /* =========================================================
           SKEOMORPHISM DESIGN SYSTEM
           Material nyata, cahaya dari atas, bayangan berlapis
           (drop shadow + inset highlight + inset shadow) untuk kesan
           permukaan timbul (raised) & bisa ditekan (pressed).
           Semua aturan di bawah menimpa utility Tailwind yang sudah
           dipakai di markup, jadi HTML/Blade/Alpine TIDAK diubah.
           ========================================================= */

        :root {
            --skeuo-hi: rgba(255, 255, 255, 0.75);
            --skeuo-lo: rgba(58, 42, 30, 0.45);
        }

        /* Tekstur kertas/kanvas halus di seluruh halaman */
        body {
            background-color: #fdfaf7;
            background-image:
                radial-gradient(rgba(74, 55, 40, 0.05) 1px, transparent 1.2px),
                linear-gradient(180deg, rgba(255, 255, 255, 0.5), rgba(215, 204, 200, 0.15));
            background-size: 3px 3px, 100% 100%;
        }

        /* Semua bayangan Tailwind (shadow, shadow-sm..2xl) diganti
           menjadi bayangan timbul realistis bermaterial */
        .shadow, .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl {
            box-shadow:
                inset 0 1px 1px var(--skeuo-hi),
                inset 0 -2px 3px rgba(74, 55, 40, 0.12),
                0 1px 2px rgba(74, 55, 40, 0.18),
                0 10px 18px -6px rgba(74, 55, 40, 0.30),
                0 24px 40px -20px rgba(74, 55, 40, 0.45) !important;
        }

        /* Bayangan cekung/masuk ke dalam (mis. bar tiket) */
        .shadow-inner {
            box-shadow:
                inset 0 3px 6px rgba(74, 55, 40, 0.25),
                inset 0 -1px 1px var(--skeuo-hi) !important;
        }

        /* Kartu/permukaan putih diberi gradasi lembut + sedikit kilau
           agar terlihat seperti keramik/porselen, bukan flat */
        .bg-white {
            background-image: linear-gradient(180deg, #ffffff 0%, #f3ede7 100%) !important;
        }

        /* Panel kaca (glassmorphism) diubah jadi panel material
           solid dengan efek kilap & bisa "ditekan" — dipakai untuk
           tombol navbar, tombol pencarian, ikon dashboard/login */
        .liquid-glass {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.32) 0%, rgba(255, 255, 255, 0.06) 45%, rgba(0, 0, 0, 0.22) 100%);
            background-blend-mode: normal;
            -webkit-backdrop-filter: blur(2px);
            backdrop-filter: blur(2px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.5),
                inset 0 -3px 6px rgba(0, 0, 0, 0.35),
                0 6px 14px rgba(0, 0, 0, 0.35);
            position: relative;
            overflow: hidden;
            transition: box-shadow .15s ease, transform .15s ease;
        }

        .liquid-glass:active {
            box-shadow:
                inset 0 2px 6px rgba(0, 0, 0, 0.5),
                inset 0 -1px 1px rgba(255, 255, 255, 0.15);
            transform: translateY(1px);
        }

        .liquid-glass::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1.4px;
            background: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.55) 0%,
                rgba(255, 255, 255, 0.18) 20%,
                rgba(255, 255, 255, 0) 40%,
                rgba(255, 255, 255, 0) 60%,
                rgba(255, 255, 255, 0.12) 80%,
                rgba(255, 255, 255, 0.4) 100%
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        /* Panel-panel "kaca buram" (backdrop-blur) diubah jadi
           material solid mengkilap, khas skeomorphism */
        .backdrop-blur-md, .backdrop-blur-lg, .backdrop-blur-2xl {
            -webkit-backdrop-filter: none !important;
            backdrop-filter: none !important;
            background-image: linear-gradient(180deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.55) 100%);
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.9),
                inset 0 -2px 4px rgba(74, 55, 40, 0.15),
                0 8px 16px rgba(74, 55, 40, 0.25) !important;
        }

        /* Tombol/badge bulat & lonjong (rounded-full) diberi kesan
           kubah mengkilap seperti tombol fisik */
        a.rounded-full, button.rounded-full {
            background-blend-mode: overlay;
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.35),
                inset 0 -2px 4px rgba(0, 0, 0, 0.18),
                0 6px 14px rgba(74, 55, 40, 0.35);
            transition: box-shadow .15s ease, transform .15s ease;
        }

        a.rounded-full:active, button.rounded-full:active {
            transform: translateY(1px);
            box-shadow:
                inset 0 2px 5px rgba(0, 0, 0, 0.3),
                inset 0 -1px 1px rgba(255, 255, 255, 0.15);
        }

        /* Tekstur kayu halus untuk panel cokelat tua (footer, kartu
           "Akses Kendaraan", dsb) agar terasa material sungguhan */
        .bg-chocolate-deep {
            background-image:
                repeating-linear-gradient(100deg, rgba(255, 255, 255, 0.035) 0px, rgba(255, 255, 255, 0.035) 1px, transparent 1px, transparent 9px),
                linear-gradient(180deg, #59422f 0%, #4a3728 55%, #3c2c1f 100%) !important;
        }

        /* Judul/heading dicetak timbul (embossed) supaya terasa
           seperti dipahat/dicetak pada material */
        h1, h2, h3, h4, .font-display {
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.35), 0 2px 4px rgba(58, 42, 30, 0.12);
        }

        /* Border tipis diberi highlight atas supaya seperti tepi
           yang terpahat (beveled edge) */
        .border, .border-2, .border-4 {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4);
        }

        :root {
            --nature-green: #4CAF50;
            --nature-brown: #C08552;
            --nature-sky: #56CCF2;
            --nature-water: #21C7C7;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-cream font-sans text-chocolate-deep selection:bg-white selection:text-black">

    @php
        function safe_route($name, $params = [], $fallback = '#') {
            return \Illuminate\Support\Facades\Route::has($name)
                ? route($name, $params)
                : $fallback;
        }
    @endphp

    <main class="relative">
       <!-- ================= HERO SECTION (CINEMATIC CENTERED DESIGN) ================= -->
        <section class="relative w-screen min-h-[90vh] md:h-screen overflow-hidden bg-black text-white font-inter flex flex-col justify-between selection:bg-white selection:text-black" x-data="{ mobileMenuOpen: false }">
            
            <!-- BACKGROUND VIDEO -->
            <div class="absolute inset-0 z-0 overflow-hidden">
                <!-- Video untuk Desktop / Laptop (disembunyikan di layar mobile) -->
                <video autoplay loop muted playsinline class="hidden md:block w-full h-full object-cover pointer-events-none">
                    <source src="{{ asset('images/hero-desktop.mp4') }}" type="video/mp4" />
                </video>

                <!-- Video untuk Mobile / HP (disembunyikan di layar desktop) -->
                <video autoplay loop muted playsinline class="block md:hidden w-full h-full object-cover pointer-events-none">
                    <source src="{{ asset('images/hero-mobile.mp4') }}" type="video/mp4" />
                </video>
            </div>

            <!-- DARK OVERLAY AGAR TEKS TERBACA JELAS -->
            <div class="absolute inset-0 bg-black/40 pointer-events-none z-[1]"></div>

            <!-- NAVBAR (TETAP UTUH SESUAI ASLINYA) -->
            <nav class="relative z-50 flex items-center justify-between px-4 sm:px-6 md:px-12 py-4 md:py-6">
                <!-- Left: Logo -->
                <div class="animate-blur-fade-up flex items-center" style="animation-delay: 0ms;">
                    <a href="{{ route('home') }}" class="text-lg sm:text-xl font-bold tracking-widest text-white uppercase hover:opacity-80 transition-opacity flex items-center h-8 md:h-10">
                        KAMPOENG ULIN
                    </a>
                </div>

                <!-- Center: Links (Desktop) -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="animate-blur-fade-up text-sm text-gray-200 hover:text-white transition-colors" style="animation-delay: 100ms;">Beranda</a>
                    <a href="{{ route('villas.index') }}" class="animate-blur-fade-up text-sm text-gray-200 hover:text-white transition-colors" style="animation-delay: 150ms;">Villa</a>
                    <a href="{{ route('restoran.index') }}" class="animate-blur-fade-up text-sm text-gray-200 hover:text-white transition-colors" style="animation-delay: 200ms;">Restoran</a>
                    <a href="{{ safe_route('paket.index') }}" class="animate-blur-fade-up text-sm text-gray-200 hover:text-white transition-colors" style="animation-delay: 250ms;">Aktivitas</a>
                    <a href="#berita" class="animate-blur-fade-up text-sm text-gray-200 hover:text-white transition-colors" style="animation-delay: 300ms;">Cerita</a>
                </div>

                <!-- Right: Actions -->
                <div class="flex items-center gap-3">
                    <button @click="searchOpen = !searchOpen" class="animate-blur-fade-up hidden sm:flex items-center gap-2 rounded-full liquid-glass px-4 md:px-6 py-2 text-sm font-medium text-white hover:bg-white/10 transition-colors" style="animation-delay: 350ms;">
                        <span>Cari Villa</span>
                        <span class="material-symbols-outlined text-[18px]">search</span>
                    </button>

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
                        <a href="{{ $dashboardRoute }}" class="animate-blur-fade-up hidden sm:flex items-center justify-center w-10 h-10 rounded-full liquid-glass text-white hover:bg-white/10 transition-colors" style="animation-delay: 400ms;" aria-label="Dashboard">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="animate-blur-fade-up hidden sm:flex items-center justify-center w-10 h-10 rounded-full liquid-glass text-white hover:bg-white/10 transition-colors" style="animation-delay: 400ms;" aria-label="Masuk">
                            <span class="material-symbols-outlined text-[18px]">login</span>
                        </a>
                    @endauth

                    <!-- Hamburger Menu Toggle Button (below lg) -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="animate-blur-fade-up flex lg:hidden items-center justify-center w-10 h-10 rounded-full liquid-glass text-white relative focus:outline-none" style="animation-delay: 350ms;" aria-label="Toggle Menu">
                        <div class="relative w-[18px] h-[18px] flex items-center justify-center">
                            <span x-show="!mobileMenuOpen" class="material-symbols-outlined absolute transition-all duration-500 ease-out">menu</span>
                            <span x-show="mobileMenuOpen" x-cloak class="material-symbols-outlined absolute transition-all duration-500 ease-out">close</span>
                        </div>
                    </button>
                </div>

                <!-- MOBILE MENU DROPDOWN -->
                <div x-show="mobileMenuOpen" x-cloak class="absolute top-[72px] left-4 right-4 z-40 bg-gray-900/95 backdrop-blur-lg border-t border-b border-gray-800 rounded-2xl p-4 shadow-2xl transition-all duration-500 ease-out lg:hidden">
                    <div class="flex flex-col space-y-1">
                        <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="py-3 px-3 text-sm font-medium text-gray-200 rounded-lg hover:bg-gray-800/50 hover:text-white transition-all">Beranda</a>
                        <a href="{{ route('villas.index') }}" @click="mobileMenuOpen = false" class="py-3 px-3 text-sm font-medium text-gray-200 rounded-lg hover:bg-gray-800/50 hover:text-white transition-all">Villa</a>
                        <a href="{{ route('restoran.index') }}" @click="mobileMenuOpen = false" class="py-3 px-3 text-sm font-medium text-gray-200 rounded-lg hover:bg-gray-800/50 hover:text-white transition-all">Restoran</a>
                        <a href="{{ safe_route('paket.index') }}" @click="mobileMenuOpen = false" class="py-3 px-3 text-sm font-medium text-gray-200 rounded-lg hover:bg-gray-800/50 hover:text-white transition-all">Aktivitas</a>
                        <a href="#berita" @click="mobileMenuOpen = false" class="py-3 px-3 text-sm font-medium text-gray-200 rounded-lg hover:bg-gray-800/50 hover:text-white transition-all">Cerita</a>
                    </div>

                    <div class="sm:hidden border-t border-gray-800/80 mt-3 pt-3 flex items-center gap-3">
                        <button @click="searchOpen = !searchOpen; mobileMenuOpen = false" class="flex-1 flex items-center justify-center gap-2 rounded-full liquid-glass py-2.5 text-sm font-medium text-white">
                            <span>Cari</span>
                            <span class="material-symbols-outlined text-[18px]">search</span>
                        </button>
                        @auth
                            <a href="{{ $dashboardRoute }}" class="w-10 h-10 flex items-center justify-center rounded-full liquid-glass text-white" aria-label="Dashboard">
                                <span class="material-symbols-outlined text-[18px]">person</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-10 h-10 flex items-center justify-center rounded-full liquid-glass text-white" aria-label="Masuk">
                                <span class="material-symbols-outlined text-[18px]">login</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </nav>

            <!-- HERO CONTENT (CENTERED) -->
            <div class="relative z-10 flex-1 flex flex-col items-center justify-center text-center px-4 sm:px-6 md:px-12 pb-16">
                <div class="max-w-3xl mx-auto flex flex-col items-center">
                    
                    <!-- Title -->
                    <h1 class="animate-blur-fade-up text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold tracking-tight leading-[1.15] mb-6 text-white" style="animation-delay: 200ms;">
                        Jelajahi Keindahan<br>Di Balik Pegunungan
                    </h1>
                    <!-- Short Description -->
                    <p class="animate-blur-fade-up text-sm sm:text-base md:text-lg text-gray-200 mb-8 max-w-xl font-normal leading-relaxed" style="animation-delay: 400ms;">
                        Resor ekowisata terpadu di Cikidang, Sukabumi. Tempat pelarian sempurna untuk menyatu dengan alam dan ketenangan.
                    </p>
                    <!-- Center Button -->
                    <div class="animate-blur-fade-up" style="animation-delay: 600ms;">
                        <a href="{{ safe_route('villas.index') }}" class="bg-[#586235] hover:bg-[#47502b] text-white rounded-full font-medium px-8 py-3.5 text-sm sm:text-base inline-flex items-center gap-2 transition-all shadow-xl">
                            <span>Jelajahi Sekarang</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- 3. About Us (Tentang Kami) -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-cream overflow-hidden relative" x-data="{ expanded: false }">
            
            <div class="absolute top-1/2 left-0 -translate-y-1/2 w-72 h-72 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-amber-200/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                    
                    <div class="lg:col-span-6 relative w-full flex justify-center py-6">
                        <div class="relative w-full max-w-lg h-[360px] sm:h-[460px] md:h-[500px]">
                            
                            <div class="absolute top-0 left-0 w-[72%] h-[78%] rounded-[2rem] sm:rounded-[2.5rem] overflow-hidden shadow-2xl transition-all duration-700 hover:scale-[1.02] z-20 group">
                                <img alt="Tentang Kampoeng Ulin" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000" src="{{ isset($tentang->gambar_utama) ? asset('storage/' . $tentang->gambar_utama) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDYRgdbYPUZTY_SlC90mBmuZNf2hTW5nDGKf3rz9KI5-ZjpgpK-0V1vS5K5FP_p9xXwUiCMYjDexOm5lBi079Kcye45e3xlULaSJcB1lBmwZZJwCtczHx0u2_10AXMmpYl0Ej4spOjuVYGVbnymOq-y7fU5YrSYbv1Vad7sZNHIpnAsKjyLpoqIZRDJvrpDXuhyAZEnMUr34_mwQGlB2--DFQFEU7AqUKzfm5jLm6gsoDAxV7Kx3JIo-g' }}"/>
                                <div class="absolute inset-0 bg-gradient-to-t from-stone-950/50 via-transparent to-transparent"></div>
                                <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl shadow-lg border border-white/20">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-primary block">Ekowisata Asri</span>
                                    <span class="text-xs font-bold text-stone-900">Jantung Cikidang</span>
                                </div>
                            </div>

                            <div class="absolute top-4 right-0 w-[46%] h-[44%] rounded-[1.75rem] sm:rounded-[2rem] overflow-hidden shadow-xl border-4 border-cream transition-all duration-700 hover:scale-105 hover:z-30 z-10 group">
                                <img alt="Suasana Alam" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000" src="{{ isset($tentang->gambar_suasana) ? asset('storage/' . $tentang->gambar_suasana) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuCu5HH9g38op8wQ9ffksPQ63z-sh_fRKNQE6NBsb3kTANgT9ZcunniuZbKLqDGRcVSpS72Ff3hE7Z7tsXcztarvFma4WL2zJKN-1QgULEgWJQgzbX_Te6tB48t3dYPWJ8tQp4ukf2HUd5ip1TjQTIhvrYUBqHO1iElXqYq8KE4dCK78ZBfw7R01QZrJ0hZvGPgOpGeVDy19QXDsGxivBR6DY4h0CPrrR2GdBL2VHKNhHKksv8ZeSJ0CkA' }}"/>
                            </div>

                            <div class="absolute bottom-0 right-4 w-[52%] h-[45%] rounded-[1.75rem] sm:rounded-[2rem] overflow-hidden shadow-2xl border-4 border-cream transition-all duration-700 hover:scale-105 hover:z-30 z-20 group">
                                <img alt="Fasilitas Resort" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-1000" src="{{ isset($tentang->gambar_fasilitas) ? asset('storage/' . $tentang->gambar_fasilitas) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuC1RsCl6rT46Fs2dEl7_xf7CPffoLjGfz0UiA1gMLUoFmDoDCfbV_0wx0ae_bRA6aXWMlwiSQwDykDFvMx0VcjGUjT6TYT0xSRlrAfDCVwmt2MIjr2OKN-ild2GlYUpT5gSxWhmdMJrGQbS4h2cybjoxUrn4-rIx9_gfz7UaLeB3agoZc28BLK5g8q_Q2NrEiK9d-KO9v5B_dzKm2HCmamo0_SgAzTXqwENLZoIi1OFrjq1lzreRF2XSg' }}"/>
                            </div>

                            <div class="absolute -bottom-6 -left-6 w-36 h-36 bg-amber-300/30 rounded-full -z-10 blur-3xl"></div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 space-y-6 lg:space-y-8 min-w-0">
                        <div>
                            <span class="text-primary font-bold text-xs uppercase tracking-[0.25em] mb-3 block">Tentang Kami</span>
                            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-stone-900 font-black leading-[1.15]">
                                {{ $tentang->judul ?? 'Suasana di Mana Alam dan Kemewahan Menyatu' }}
                            </h2>
                        </div>                 
                        
                        <div class="relative">
                            <div class="font-body text-stone-600 leading-relaxed text-sm sm:text-base transition-all duration-500 overflow-hidden" :class="expanded ? 'max-h-[1000px]' : 'max-h-[85px] sm:max-h-[110px]'">
                                {{ $tentang->deskripsi ?? 'Kampoeng Ulin Cikidang lebih dari sekadar resor ekowisata biasa. Kami merangkul keindahan alam Sukabumi yang masih asri untuk memberikan pengalaman liburan yang tak terlupakan bagi Anda dan keluarga. Dilengkapi dengan fasilitas modern yang menyatu harmonis bersama alam, setiap sudut dirancang untuk menciptakan ketenangan, kenyamanan, dan kehangatan sejati.' }}
                            </div>
                            <div x-show="!expanded" class="absolute bottom-0 left-0 w-full h-10 bg-gradient-to-t from-cream to-transparent pointer-events-none"></div>
                            
                            <div class="mt-4">
                                <button @click="expanded = !expanded" class="inline-flex items-center gap-3 text-primary font-bold text-sm group focus:outline-none bg-primary/10 px-5 py-2.5 rounded-full hover:bg-primary hover:text-white transition-all duration-300">
                                    <span x-text="expanded ? 'Lebih Sedikit' : 'Selengkapnya'"></span>
                                    <span class="material-symbols-outlined text-sm transition-transform duration-300" :class="expanded ? 'rotate-180' : ''">arrow_forward</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2" x-data="{ 
                            poin1Expanded: false,
                            poin2Expanded: false 
                        }">
                            <div class="relative group p-5 sm:p-6 bg-white rounded-[2rem] shadow-md hover:shadow-xl transition-all duration-300 border border-stone-200/60 flex flex-col justify-between">
                                <div class="absolute -top-3 left-6 w-6 h-6 bg-gradient-to-br from-amber-500 to-amber-700 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                    <div class="w-1.5 h-1.5 bg-amber-200 rounded-full"></div>
                                </div>
                                
                                <div class="pt-2">
                                    <span class="font-display font-black text-amber-600/70 text-base tracking-wider block mb-1">01</span>
                                    <h4 class="font-bold text-stone-900 text-base mb-1.5 leading-snug">{{ $tentang->poin1_judul ?? 'Zona Terpadu' }}</h4>
                                    <div class="text-xs sm:text-sm text-stone-600 leading-relaxed transition-all duration-300 overflow-hidden" :class="poin1Expanded ? 'max-h-[500px]' : 'max-h-[3rem]'">
                                        {{ $tentang->poin1_desc ?? 'Semua fasilitas dalam satu kawasan yang aman, asri, dan terpadu untuk kenyamanan maksimal Anda selama berlibur.' }}
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-stone-100">
                                    <button @click="poin1Expanded = !poin1Expanded" class="text-xs font-bold text-amber-700 hover:text-amber-800 focus:outline-none flex items-center gap-1">
                                        <span x-text="poin1Expanded ? 'Lebih sedikit' : 'Selengkapnya →'"></span>
                                    </button>
                                </div>
                            </div>

                            <div class="relative group p-5 sm:p-6 bg-white rounded-[2rem] shadow-md hover:shadow-xl transition-all duration-300 border border-stone-200/60 flex flex-col justify-between">
                                <div class="absolute -top-3 left-6 w-6 h-6 bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                    <div class="w-1.5 h-1.5 bg-indigo-200 rounded-full"></div>
                                </div>
                                
                                <div class="pt-2">
                                    <span class="font-display font-black text-indigo-500/70 text-base tracking-wider block mb-1">02</span>
                                    <h4 class="font-bold text-stone-900 text-base mb-1.5 leading-snug">{{ $tentang->poin2_judul ?? 'Akses Mudah' }}</h4>
                                    <div class="text-xs sm:text-sm text-stone-600 leading-relaxed transition-all duration-300 overflow-hidden" :class="poin2Expanded ? 'max-h-[500px]' : 'max-h-[3rem]'">
                                        {{ $tentang->poin2_desc ?? 'Dapat diakses dengan mudah menggunakan berbagai jenis kendaraan, baik mobil pribadi, SUV, maupun bus pariwisata.' }}
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-stone-100">
                                    <button @click="poin2Expanded = !poin2Expanded" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 focus:outline-none flex items-center gap-1">
                                        <span x-text="poin2Expanded ? 'Lebih sedikit' : 'Selengkapnya →'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- 4. Ticket Info (Tiket Masuk - Desain Tiket Lebih Memanjang & Proporsional) -->
        <section class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter mb-16 sm:mb-20 md:mb-24 lg:mb-xl">
            <div class="relative w-full max-w-5xl mx-auto bg-gradient-to-r from-white/20 via-white/10 to-white/20 backdrop-blur-2xl rounded-[2.5rem] p-3 sm:p-4 shadow-[0_20px_50px_rgba(0,0,0,0.15)] border border-white/40 flex flex-col md:flex-row items-center justify-between gap-4 overflow-hidden">
                
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-primary/20 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-amber-400/20 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative z-10 flex-[1.3] flex flex-col px-6 sm:px-8 py-3 w-full">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-primary to-amber-600 flex items-center justify-center text-white shadow-md flex-shrink-0">
                            <span class="material-symbols-outlined text-2xl">confirmation_number</span>
                        </div>
                        <div class="w-full">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-stone-500 block mb-0.5">{{ $tiketJam->judul_tiket ?? 'Tiket Masuk Umum' }}</span>
                            <h3 class="font-display text-lg sm:text-xl font-bold text-stone-900 leading-snug">
                                {{ $tiketJam->sub_judul ?? 'Liburan Seru Menyatu dengan Alam' }}
                            </h3>
                            
                            <div class="flex flex-wrap items-center gap-3 mt-2 pt-2 border-t border-stone-200/50">
                                <span class="text-xl sm:text-2xl font-black text-primary font-display">
                                    Rp {{ number_format($tiketJam->harga_tiket ?? 15000, 0, ',', '.') }}
                                </span>
                                <span class="px-3.5 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-bold uppercase tracking-wider">
                                    {{ $tiketJam->label_gratis ?? 'Gratis untuk Tamu Villa' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hidden md:block w-px h-14 bg-stone-300/60 mx-2"></div>

                <div class="relative z-10 flex-[1.1] flex items-center justify-between px-6 sm:px-8 py-3.5 bg-white/60 backdrop-blur-md rounded-full shadow-inner w-full md:w-auto gap-4 flex-shrink-0 border border-white/60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
                            <span class="material-symbols-outlined text-xl">schedule</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-bold uppercase tracking-widest text-stone-400 block">Jam Operasional</span>
                            <p class="text-sm sm:text-base font-black text-stone-900 font-display whitespace-nowrap leading-tight">
                                {{ $tiketJam->jam_buka ?? '07.00' }} - {{ $tiketJam->jam_tutup ?? '18.00' }}
                            </p>
                        </div>
                    </div>
                    <span class="text-[11px] text-stone-500 italic font-medium hidden sm:inline-block border-l pl-4 border-stone-200 whitespace-nowrap">
                        {{ $tiketJam->keterangan_hari ?? 'Setiap hari termasuk libur' }}
                    </span>
                </div>

            </div>
        </section>
        <!-- fasilitas -->
    <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-beige-warm/10" x-data="{ activeIndex: 0 }">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="text-center mb-10 sm:mb-14 md:mb-16">
                    <span class="text-primary font-bold text-xs uppercase tracking-widest mb-3 sm:mb-4 block">Fasilitas Lengkap</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-chocolate-deep">Segala yang Anda Butuhkan</h2>
                </div>

                <div class="flex flex-row overflow-x-auto lg:overflow-x-visible gap-4 sm:gap-6 h-[400px] sm:h-[420px] lg:h-[450px] pb-4 no-scrollbar snap-x sm:snap-none">
                    @forelse($fasilitas ?? [] as $index => $item)
                        <div @mouseenter="activeIndex = {{ $index }}"
                             @click="activeIndex = {{ $index }}"
                             class="group relative overflow-hidden rounded-[1.75rem] sm:rounded-[2.5rem] shadow-xl transition-all duration-700 ease-out cursor-pointer flex-shrink-0 w-[260px] sm:w-[300px] lg:w-auto h-full flex flex-col justify-end p-6 sm:p-8 md:p-10 snap-start"
                             :class="activeIndex === {{ $index }} ? 'lg:flex-[2.5] w-[320px] sm:w-[385px]' : 'lg:flex-[1]' ">
                            
                            <img alt="{{ $item->nama_fasilitas }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ asset('storage/' . $item->gambar) }}"/>
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-chocolate-deep/95 via-chocolate-deep/50 to-transparent transition-opacity duration-500" :class="activeIndex === {{ $index }} ? 'opacity-90' : 'opacity-80'"></div>

                            <div class="relative z-10 text-white transform transition-all duration-500">
                                <h3 class="font-display text-xl sm:text-2xl md:text-3xl font-bold mb-2">{{ $item->nama_fasilitas }}</h3>
                                
                                <div class="overflow-hidden transition-all duration-500" :class="activeIndex === {{ $index }} ? 'max-h-40 opacity-100 mt-2' : 'max-h-0 opacity-0'">
                                    @if($item->deskripsi)
                                        <p class="text-xs sm:text-sm text-white/80 leading-relaxed">{{ $item->deskripsi }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-10 text-slate-500 w-full">
                            <p>Belum ada fasilitas yang ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>     
        <!-- 6. Featured Villas (Villa) -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl relative z-10" id="villas">
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 sm:mb-12 gap-5 sm:gap-6">
                <div>
                    <span class="text-primary font-bold text-xs uppercase tracking-widest mb-3 block">Pilihan Akomodasi</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-stone-900 font-black">Villa Unggulan Kami</h2>
                </div>
                <a href="{{ safe_route('villas.index') }}" class="bg-[#c29b68] text-white px-8 py-3.5 rounded-full text-xs font-bold hover:bg-[#b08855] hover:shadow-lg transition-all duration-300 text-center shadow-md shrink-0">Lihat Semua Villa</a>
            </div>

            <div class="flex flex-row overflow-x-auto gap-6 no-scrollbar pb-4 snap-x">
                @forelse($villas ?? [] as $villa)
                @php
                    $todayName = now()->format('D'); // Fri, Sat, Sun, Mon, Tue, Wed, Thu
                    // Weekend hanya berlaku malam Sabtu & malam Minggu (Jumat & Sabtu)
                    $isTodayWeekend = in_array($todayName, ['Fri', 'Sat']);
                    $activePrice = $isTodayWeekend ? ($villa->weekend_price ?? $villa->weekday_price) : $villa->weekday_price;
                @endphp
                <div class="relative min-w-[280px] sm:min-w-[320px] lg:min-w-[360px] w-[82%] sm:w-[320px] lg:w-[360px] h-[360px] sm:h-[400px] rounded-[2rem] sm:rounded-[2.5rem] overflow-hidden shadow-lg sm:shadow-xl hover:shadow-2xl flex flex-col justify-end group shrink-0 snap-start transition-shadow duration-500">

                    <img loading="lazy" src="{{ Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image) }}" alt="{{ $villa->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 ease-out">

                    <div class="absolute inset-0 bg-gradient-to-t from-stone-950/85 via-stone-950/20 to-transparent"></div>

                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-full text-xs font-black text-stone-900 shadow-md">
                        👥 Kapasitas {{ $villa->capacity }} Orang
                    </div>

                    <div class="relative p-6 flex justify-between items-end gap-2">
                        <div class="space-y-1 min-w-0">
                            <h3 class="text-xl sm:text-2xl font-black text-white leading-snug truncate">{{ $villa->name }}</h3>
                            <div class="pt-1 flex items-center gap-3 text-xs text-stone-200 font-semibold">
                                <span class="text-emerald-400">
                                    Rp {{ number_format($activePrice, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ safe_route('villas.show', $villa->slug ?? $villa->id) }}" class="bg-white/95 backdrop-blur-md px-4 py-3 rounded-2xl shadow-lg text-stone-900 font-extrabold text-sm whitespace-nowrap hover:bg-white transition shrink-0">
                            Detail →
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-16 text-center bg-white/60 rounded-3xl border border-stone-200 w-full">
                    <p class="text-stone-500 font-bold text-sm">Belum ada unit villa yang tersedia saat ini.</p>
                </div>
                @endforelse
            </div>

        </div>
    </section>
             <!-- 7. Restaurant & Menu Pilihan -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-[#FAF9F5] relative overflow-hidden" id="restaurant">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">             
                <!-- Header Judul Atas -->
                <div class="text-center mb-12 sm:mb-16">
                    <span class="text-primary font-bold text-xs uppercase tracking-[0.2em] mb-3 block">Cita Rasa Nusantara</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-stone-900 font-bold">Restoran & Menu Pilihan</h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 sm:gap-12 lg:gap-16 items-center">
                    <!-- SISI KIRI: Grid 4 Foto Menu (Ukuran Gambar Lebih Proporsional & Tanpa Background) -->
                    <div class="lg:col-span-7 grid grid-cols-2 gap-6 sm:gap-8">
                        @php
                            // Mengambil 4 menu terbaru dari database restoran
                            $restoMenus = \App\Models\RestoMenu::latest()->take(4)->get();
                        @endphp

                        @forelse($restoMenus as $menu)
                        <div class="group cursor-pointer flex flex-col items-center text-center sm:text-left sm:items-start">
                            <div class="w-full h-36 sm:h-44 mb-3 overflow-hidden flex items-center justify-center">
                                <img alt="{{ $menu->name }}" loading="lazy" class="max-h-full max-w-full object-contain filter drop-shadow-md group-hover:scale-105 transition-transform duration-700" src="{{ Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? '')) }}" onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'"/>
                            </div>
                            <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-snug">{{ $menu->name }}</h4>
                            <p class="text-xs text-stone-600 mt-1 line-clamp-2 leading-relaxed">{{ $menu->description ?? 'Sajian istimewa kaya rasa khas Kampoeng Ulin.' }}</p>
                        </div>
                        @empty
                        <!-- Fallback Statis jika database kosong -->
                        <div class="group cursor-pointer flex flex-col items-center text-center sm:text-left sm:items-start">
                            <div class="w-full h-36 sm:h-44 mb-3 overflow-hidden flex items-center justify-center">
                                <img alt="Sate Maranggi" loading="lazy" class="max-h-full max-w-full object-contain filter drop-shadow-md group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=500&auto=format&fit=crop&q=80"/>
                            </div>
                            <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-snug">Sate Maranggi</h4>
                            <p class="text-xs text-stone-600 mt-1 line-clamp-2 leading-relaxed">Daging sapi pilihan dengan bumbu rahasia.</p>
                        </div>
                        <div class="group cursor-pointer flex flex-col items-center text-center sm:text-left sm:items-start">
                            <div class="w-full h-36 sm:h-44 mb-3 overflow-hidden flex items-center justify-center">
                                <img alt="Sop Iga Spesial" loading="lazy" class="max-h-full max-w-full object-contain filter drop-shadow-md group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80"/>
                            </div>
                            <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-snug">Sop Iga Spesial</h4>
                            <p class="text-xs text-stone-600 mt-1 line-clamp-2 leading-relaxed">Kaldu gurih dengan iga sapi super empuk.</p>
                        </div>
                        <div class="group cursor-pointer flex flex-col items-center text-center sm:text-left sm:items-start">
                            <div class="w-full h-36 sm:h-44 mb-3 overflow-hidden flex items-center justify-center">
                                <img alt="Ayam Bakar Sunda" loading="lazy" class="max-h-full max-w-full object-contain filter drop-shadow-md group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1604382355076-af4b0eb60143?w=500&auto=format&fit=crop&q=80"/>
                            </div>
                            <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-snug">Ayam Bakar Sunda</h4>
                            <p class="text-xs text-stone-600 mt-1 line-clamp-2 leading-relaxed">Ayam kampung segar dengan rempah tradisional.</p>
                        </div>
                        <div class="group cursor-pointer flex flex-col items-center text-center sm:text-left sm:items-start">
                            <div class="w-full h-36 sm:h-44 mb-3 overflow-hidden flex items-center justify-center">
                                <img alt="Es Kelapa Muda" loading="lazy" class="max-h-full max-w-full object-contain filter drop-shadow-md group-hover:scale-105 transition-transform duration-700" src="https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=500&auto=format&fit=crop&q=80"/>
                            </div>
                            <h4 class="font-display font-bold text-stone-900 text-sm sm:text-base leading-snug">Es Kelapa Muda</h4>
                            <p class="text-xs text-stone-600 mt-1 line-clamp-2 leading-relaxed">Segar langsung dari pohonnya.</p>
                        </div>
                        @endforelse
                    </div>
                    <!-- SISI KANAN: Teks, Poin Keunggulan, dan Tombol -->
                    <div class="lg:col-span-5 space-y-6 sm:space-y-8">
                        <div>
                            <span class="text-xs font-bold text-stone-500 uppercase tracking-widest block mb-2">Makan di Tengah Alam yang Asri</span>
                            <p class="text-stone-700 leading-relaxed text-sm sm:text-base">
                                Restoran kami menyajikan hidangan autentik khas Sunda dan Nusantara yang diolah dengan bahan-bahan lokal segar. Nikmati sensasi bersantap di area terbuka dengan hembusan angin sejuk dan suara alam yang menenangkan.
                            </p>
                        </div>

                        <!-- Poin Checklist Keunggulan -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full border border-amber-600 text-amber-600 flex items-center justify-center flex-shrink-0 text-xs font-bold">✓</span>
                                <span class="font-bold text-stone-900 text-sm">Bahan Baku Segar & Lokal</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full border border-amber-600 text-amber-600 flex items-center justify-center flex-shrink-0 text-xs font-bold">✓</span>
                                <span class="font-bold text-stone-900 text-sm">Koki Berpengalaman Spesialis Sunda</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-5 h-5 rounded-full border border-amber-600 text-amber-600 flex items-center justify-center flex-shrink-0 text-xs font-bold">✓</span>
                                <span class="font-bold text-stone-900 text-sm">Area Restoran Luas & Terbuka</span>
                            </div>
                        </div>

                        <!-- Tombol Lihat Menu Lengkap -->
                        <div>
                            <a href="{{ route('restoran.index') }}" class="inline-block bg-[#1B3022] hover:bg-[#2A4734] text-white px-8 py-4 rounded-full font-bold transition-all duration-300 text-xs uppercase tracking-widest text-center shadow-lg">
                                Lihat Menu Lengkap
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- 8. Activity Packages (Aktivitas) -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-cream" x-data="{ activeIndex: 0 }">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="text-center mb-10 sm:mb-14 md:mb-20">
                    <span class="text-primary font-bold text-xs uppercase tracking-widest mb-3 sm:mb-4 block">Paket Aktivitas</span>
                    <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-chocolate-deep">Bangkitkan Jiwa Petualang</h2>
                </div>
                <div class="flex flex-row overflow-x-auto lg:overflow-x-visible gap-4 sm:gap-6 h-[400px] sm:h-[450px] lg:h-[480px] pb-4 no-scrollbar snap-x sm:snap-none">
                    @forelse($paketAktivitas ?? [] as $index => $item)
                    <a href="{{ safe_route('paket.index') }}" 
                       @mouseenter="activeIndex = {{ $index }}"
                       @click="activeIndex = {{ $index }}"
                       class="group relative cursor-pointer block overflow-hidden rounded-[1.75rem] sm:rounded-[2.25rem] lg:rounded-[2.5rem] shadow-lg transition-all duration-700 ease-out flex-shrink-0 w-[260px] sm:w-[300px] lg:w-auto h-full flex flex-col justify-end p-6 sm:p-8 snap-start"
                       :class="activeIndex === {{ $index }} ? 'lg:flex-[2.5] w-[320px] sm:w-[385px]' : 'lg:flex-[1]' ">
                        <img alt="{{ $item->nama_aktivitas }}" loading="lazy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="{{ asset('storage/' . $item->gambar) }}"/>
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent transition-opacity duration-500" :class="activeIndex === {{ $index }} ? 'opacity-95' : 'opacity-70'"></div>

                        @if($item->badge)
                        <div class="absolute top-4 left-4 bg-white px-3 py-1 rounded-full text-[9px] sm:text-[10px] font-bold text-primary uppercase shadow-md z-10">{{ $item->badge }}</div>
                        @endif

                        <div class="relative z-10 text-white transform transition-all duration-500">
                            <h4 class="font-display text-lg sm:text-xl font-bold leading-snug mb-1">{{ $item->nama_aktivitas }}</h4>
                            
                            <div class="overflow-hidden transition-all duration-500" :class="activeIndex === {{ $index }} ? 'max-h-32 opacity-100 mt-2' : 'max-h-0 opacity-0'">
                                @if($item->deskripsi)
                                <p class="text-xs sm:text-sm text-white/80 font-body leading-relaxed">{{ $item->deskripsi }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-full text-center py-10 text-stone-500 w-full">
                        <p>Belum ada paket aktivitas yang tersedia saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section>
        <!-- 9. News & Articles (Berita) -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-beige-warm/20" id="berita">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10 sm:mb-14 md:mb-16">
                    <h2 class="font-display text-3xl sm:text-4xl text-chocolate-deep">Cerita dari Pegunungan</h2>
                    <a href="{{ safe_route('artikel.index') }}" class="text-sm font-bold text-primary hover:underline flex items-center gap-1">Lihat Semua Berita <span class="material-symbols-outlined text-base">arrow_forward</span></a>
                </div>
                
                @php
                    $featuredBerita = $beritas->first() ?? null;
                    $supportingBeritas = $beritas->skip(1)->take(3) ?? collect();
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 sm:gap-12 lg:gap-16">
                    <!-- Featured Post (Berita Utama) -->
                    @if($featuredBerita)
                    <div class="lg:col-span-7 group cursor-pointer">
                        <div class="rounded-[1.75rem] sm:rounded-[2.5rem] lg:rounded-[3rem] overflow-hidden mb-6 sm:mb-8 lg:mb-10 shadow-xl sm:shadow-2xl relative aspect-video">
                            <img alt="{{ $featuredBerita->judul }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000" src="{{ asset('storage/' . $featuredBerita->gambar) }}"/>
                        </div>
                        <span class="text-primary font-bold text-[10px] uppercase tracking-widest mb-3 sm:mb-4 block">{{ $featuredBerita->kategori }}</span>
                        <h3 class="font-display text-2xl sm:text-3xl lg:text-4xl text-chocolate-deep group-hover:text-primary transition-colors leading-tight mb-4 sm:mb-6">
                            {{ $featuredBerita->judul }}
                        </h3>
                        <p class="text-chocolate-warm leading-relaxed text-base sm:text-lg">
                            {{ Str::limit($featuredBerita->deskripsi, 120) }}
                        </p>
                    </div>
                    @else
                    <div class="lg:col-span-7 flex items-center justify-center p-10 bg-white/50 rounded-3xl text-stone-500">
                        <p>Belum ada berita utama yang tersedia.</p>
                    </div>
                    @endif

                    <!-- Supporting Articles (Artikel Pendukung dengan Card) -->
                    <div class="lg:col-span-5 space-y-4 sm:space-y-6">
                        @forelse($supportingBeritas as $item)
                        <div class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl shadow-sm border border-chocolate-warm/5 flex gap-4 sm:gap-6 group cursor-pointer hover:shadow-md transition-all">
                            <div class="w-24 h-24 sm:w-28 sm:h-28 flex-shrink-0 rounded-xl sm:rounded-2xl overflow-hidden shadow">
                                <img alt="{{ $item->judul }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="{{ asset('storage/' . $item->gambar) }}"/>
                            </div>
                            <div class="flex flex-col justify-center min-w-0 py-1">
                                <span class="text-primary font-bold text-[9px] uppercase tracking-widest mb-1 block">{{ $item->kategori }}</span>
                                <h4 class="font-display text-sm sm:text-base lg:text-lg text-chocolate-deep group-hover:text-primary transition-colors leading-snug line-clamp-2">{{ $item->judul }}</h4>
                                <p class="text-[10px] sm:text-xs text-chocolate-warm/50 mt-2 font-bold uppercase tracking-widest">{{ $item->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        @empty
                        @if(!$featuredBerita)
                            <p class="text-stone-400 text-sm">Belum ada artikel pendukung.</p>
                        @endif
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. Location & Maps (Maps) -->
        <section class="py-16 sm:py-20 md:py-24 lg:py-xl bg-cream" id="lokasi">
            <div class="max-w-container-max mx-auto px-4 sm:px-6 md:px-gutter">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-14 lg:gap-20 items-stretch">
                    <div class="space-y-8 sm:space-y-10 lg:space-y-12">
                        <div>
                            <span class="text-primary font-bold text-xs uppercase tracking-widest mb-3 sm:mb-4 block">Kunjungi Kami</span>
                            <h2 class="font-display text-3xl sm:text-4xl md:text-5xl text-chocolate-deep">Temukan Jalan Menuju Kami</h2>
                        </div>
                        <div class="space-y-6 sm:space-y-8 lg:space-y-10">
                            <div class="flex gap-5 sm:gap-8 items-center">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-[1.25rem] sm:rounded-[1.5rem] bg-chocolate-warm/5 flex items-center justify-center text-chocolate-deep flex-shrink-0 border border-chocolate-warm/10">
                                    <span class="material-symbols-outlined text-2xl sm:text-3xl">location_on</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-chocolate-deep text-base sm:text-lg">Alamat</h4>
                                    <p class="text-chocolate-warm/70 text-sm sm:text-base">Jalan Cigelong, Cikidang, Sukabumi, Jawa Barat 43367</p>
                                </div>
                            </div>
                            <div class="flex gap-5 sm:gap-8 items-center">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-[1.25rem] sm:rounded-[1.5rem] bg-chocolate-warm/5 flex items-center justify-center text-chocolate-deep flex-shrink-0 border border-chocolate-warm/10">
                                    <span class="material-symbols-outlined text-2xl sm:text-3xl">call</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-chocolate-deep text-base sm:text-lg">Informasi Kontak</h4>
                                    <p class="text-chocolate-warm/70 text-sm sm:text-base">+62 858-1714-9715</p>
                                    <p class="text-chocolate-warm/70 text-sm sm:text-base">hello@kampoengulin.com</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-7 sm:p-10 bg-chocolate-deep text-beige-warm rounded-[2rem] sm:rounded-[3rem] shadow-xl sm:shadow-2xl relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16 blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
                            <div class="flex items-center gap-4 mb-4 sm:mb-6">
                                <span class="material-symbols-outlined text-beige-warm">directions_bus</span>
                                <h4 class="font-bold uppercase tracking-widest text-xs">Akses Kendaraan</h4>
                            </div>
                            <p class="text-beige-warm/70 leading-relaxed font-body text-sm sm:text-base">Jalan akses kami sudah diaspal mulus dan cukup lebar untuk bus pariwisata, SUV, maupun mobil kota standar. Akses langsung dari jalan raya utama.</p>
                        </div>
                    </div>
                    <div class="rounded-[2rem] sm:rounded-[2.75rem] lg:rounded-[3.5rem] overflow-hidden shadow-xl sm:shadow-2xl shadow-chocolate-deep/20 h-[320px] sm:h-[420px] lg:h-auto min-h-[320px] sm:min-h-[420px] lg:min-h-[500px] relative border-4 sm:border-8 border-white">
                        <iframe class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Kampoeng+Ulin+Cikidang,+Jalan+Cigelong,+Pasir+Suren-Bojongsoka,+Cikidang,+Sukabumi&output=embed" title="Lokasi Kampoeng Ulin Cikidang"></iframe>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- 11. Footer -->
    <footer class="w-full pt-16 sm:pt-20 md:pt-24 lg:pt-xl pb-8 sm:pb-10 px-4 sm:px-6 md:px-gutter bg-chocolate-deep text-beige-warm">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 sm:gap-12 md:gap-16 lg:gap-20 max-w-container-max mx-auto border-b border-white/5 pb-12 sm:pb-16 lg:pb-20">
            <div class="space-y-6 sm:space-y-8 sm:col-span-2 md:col-span-1">
                <div class="font-display text-2xl sm:text-3xl text-white font-bold">Kampoeng Ulin</div>
                <p class="font-body text-beige-warm/60 leading-relaxed text-sm sm:text-base max-w-sm">
                    Destinasi resor ekowisata pilihan di jantung Cikidang. Rasakan pengalaman menyatu dengan alam dengan kenyamanan premium.
                </p>
                <div class="flex gap-4">
                    <a class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-primary transition-all duration-300 border border-white/10" href="#">
                        <span class="material-symbols-outlined text-xl">share</span>
                    </a>
                    <a class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-primary transition-all duration-300 border border-white/10" href="#">
                        <span class="material-symbols-outlined text-xl">camera</span>
                    </a>
                </div>
            </div>
            <div class="space-y-6 sm:space-y-8">
                <h4 class="font-bold text-white uppercase tracking-[0.2em] text-xs">Jelajahi</h4>
                <ul class="space-y-3 sm:space-y-4">
                    <li><a class="text-beige-warm/60 hover:text-white transition-all text-sm" href="{{ safe_route('home') }}">Tentang Kami</a></li>
                    <li><a class="text-beige-warm/60 hover:text-white transition-all text-sm" href="#restaurant">Restoran</a></li>
                    <li><a class="text-beige-warm/60 hover:text-white transition-all text-sm" href="#villas">Villa</a></li>
                    <li><a class="text-beige-warm/60 hover:text-white transition-all text-sm" href="#restaurant">Fasilitas</a></li>
                    <li><a class="text-beige-warm/60 hover:text-white transition-all text-sm" href="{{ safe_route('paket.index') }}">Paket Aktivitas</a></li>
                </ul>
            </div>
            <div class="space-y-6 sm:space-y-8">
                <h4 class="font-bold text-white uppercase tracking-[0.2em] text-xs">Kontak Kami</h4>
                <ul class="space-y-3 sm:space-y-4">
                    <li>
                        <a class="flex items-center gap-3 text-beige-warm/60 hover:text-white transition-all text-sm group" href="https://whatsapp.com" target="_blank">
                            <span class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-[#25D366] group-hover:text-white transition-all duration-300 border border-white/10 shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </span>
                            <span>WhatsApp</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 text-beige-warm/60 hover:text-white transition-all text-sm group" href="https://instagram.com" target="_blank">
                            <span class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-[#E4405F] group-hover:text-white transition-all duration-300 border border-white/10 shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </span>
                            <span>Instagram</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 text-beige-warm/60 hover:text-white transition-all text-sm group" href="https://tiktok.com" target="_blank">
                            <span class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-black group-hover:text-white transition-all duration-300 border border-white/10 shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                            </span>
                            <span>TikTok</span>
                        </a>
                    </li>
                    <li>
                        <a class="flex items-center gap-3 text-beige-warm/60 hover:text-white transition-all text-sm group" href="https://facebook.com" target="_blank">
                            <span class="w-8 h-8 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-[#1877F2] group-hover:text-white transition-all duration-300 border border-white/10 shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.37 14.5 5 15.5 5H18V0h-3.808C10.59 0 9 1.581 9 4.615V8z"/></svg>
                            </span>
                            <span>Facebook</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="space-y-6 sm:space-y-8">
                <h4 class="font-bold text-white uppercase tracking-[0.2em] text-xs">Jam Operasional</h4>
                <ul class="space-y-3 sm:space-y-4 text-sm text-beige-warm/60">
                    <li class="flex justify-between">
                        <span>Senin - Jumat:</span>
                        <span class="text-white font-medium">08.00 - 17.00</span>
                    </li>
                    <li class="flex justify-between">
                        <span>Sabtu - Minggu:</span>
                        <span class="text-white font-medium">07.00 - 18.00</span>
                    </li>
                    <li class="pt-2 text-xs text-beige-warm/40 italic">
                        * Layanan reservasi villa & tiket dibuka setiap hari.
                    </li>
                </ul>
            </div>
        </div>
        <div class="max-w-container-max mx-auto mt-8 sm:mt-10 flex flex-col md:flex-row justify-between items-center gap-4 sm:gap-6 text-center md:text-left">
            <p class="text-[10px] font-bold uppercase tracking-widest text-beige-warm/40">© {{ date('Y') }} Kampoeng Ulin Cikidang. Hak Cipta Dilindungi.</p>
            <div class="flex gap-6 sm:gap-10">
                <span class="text-[10px] font-bold uppercase tracking-widest text-beige-warm/40 cursor-pointer hover:text-white transition-all">Syarat & Ketentuan</span>
                <span class="text-[10px] font-bold uppercase tracking-widest text-beige-warm/40 cursor-pointer hover:text-white transition-all">Kebijakan Privasi</span>
            </div>
        </div>
    </footer>

</body>
</html>