<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran & Kuliner - Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Prerender halaman detail menu di background saat card di-hover/disentuh --}}
    <script type="speculationrules">
    {
        "prerender": [
            {
                "where": { "href_matches": "/restoran*" },
                "eagerness": "moderate"
            }
        ]
    }
    </script>
    
   <style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    :root {
        --skeuo-hi: rgba(255, 255, 255, 0.75);
        --skeuo-lo: rgba(58, 42, 30, 0.45);
    }

    /* BACKGROUND UTAMA: Warm Cream / Warm Oat (#fbf8f3) */
    body { 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        background-color: #fbf8f3;
        background-image: none;
        color: #1c1917;
    }

    .shadow, .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl {
        box-shadow:
            inset 0 1px 1px var(--skeuo-hi),
            inset 0 -2px 3px rgba(74, 55, 40, 0.12),
            0 1px 2px rgba(74, 55, 40, 0.18),
            0 10px 18px -6px rgba(74, 55, 40, 0.30),
            0 24px 40px -20px rgba(74, 55, 40, 0.45) !important;
    }

    .shadow-inner {
        box-shadow:
            inset 0 3px 6px rgba(74, 55, 40, 0.25),
            inset 0 -1px 1px var(--skeuo-hi) !important;
    }

    .bg-white {
        background-image: linear-gradient(180deg, #ffffff 0%, #f3ede7 100%) !important;
        color: #1c1917 !important;
    }

    /* Mini Card untuk Menu */
    .glass-card-compact {
        background: #ffffff;
        box-shadow:
            inset 0 1px 1px rgba(255, 255, 255, 0.9),
            inset 0 -2px 4px rgba(74, 55, 40, 0.08),
            0 10px 25px -5px rgba(74, 55, 40, 0.12);
        border: 1px solid rgba(235, 225, 215, 0.8);
        color: #1c1917 !important;
    }

    /* Styling Standar Tombol Bulat */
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

    /* KHUSUS TOMBOL / BUTTON PADA CARD MENU MAKANAN (Hijau Stabilo) */
    .glass-card-compact button, 
    .glass-card-compact a,
    .glass-card-compact .btn-detail {
        background: linear-gradient(180deg, #84cc16 0%, #65a30d 100%) !important;
        color: #ffffff !important;
        box-shadow:
            inset 0 1px 1px rgba(255, 255, 255, 0.4),
            inset 0 -2px 4px rgba(0, 0, 0, 0.18),
            0 6px 14px rgba(101, 163, 13, 0.35) !important;
    }

    h1, h2, h3, h4, .font-display {
        text-shadow: 0 1px 0 rgba(255, 255, 255, 0.35), 0 2px 4px rgba(58, 42, 30, 0.12);
    }

    /* Motif Dekoratif / Pattern untuk Card Paket Spesial */
    .card-pattern-dots {
        background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
        background-size: 16px 16px;
    }

    /* Animasi Daun Melayang Halus */
    @keyframes leafFloat1 {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(12deg); }
    }

    @keyframes leafFloat2 {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(10px) rotate(-14deg); }
    }

    @keyframes leafFloat3 {
        0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
        50% { transform: translateY(-6px) rotate(-8deg) scale(1.05); }
    }

    .animate-leaf-1 { animation: leafFloat1 5s ease-in-out infinite; }
    .animate-leaf-2 { animation: leafFloat2 7s ease-in-out infinite; }
    .animate-leaf-3 { animation: leafFloat3 6s ease-in-out infinite; }

    /* Sembunyikan Scrollbar */
    .scrollbar-none::-webkit-scrollbar { display: none; }
    .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

    [x-cloak] { display: none !important; }

    /* Mencegah Peringatan Error VS Code untuk View Transitions */
    @supports (view-transition-name: none) {
        @view-transition {
            navigation: auto;
        }

        ::view-transition-group(*) {
            animation-duration: 0.6s;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        ::view-transition-old(*),
        ::view-transition-new(*) {
            animation-duration: 0.4s;
            animation-timing-function: ease-in-out;
        }

        ::view-transition-group(.card-box) {
            animation-duration: 0.6s;
        }
        ::view-transition-image-pair(.card-box) {
            border-radius: inherit;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        ::view-transition-group(*),
        ::view-transition-old(*),
        ::view-transition-new(*) {
            animation: none !important;
        }
    }
</style>
</head>
<body class="min-h-screen text-stone-900 bg-[#fbf8f3] relative overflow-x-hidden">

    <div class="w-full max-w-[1240px] mx-auto p-4 sm:p-8 lg:p-10 relative overflow-visible flex flex-col justify-between min-h-screen space-y-6">

        <!-- DEKORASI DAUN MELAYANG (10 BUAH) -->
        <div class="absolute -top-6 -left-6 sm:-top-10 sm:-left-10 w-16 h-16 sm:w-24 sm:h-24 z-[100] pointer-events-none animate-leaf-1 drop-shadow-xl">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 1" class="w-full h-full object-contain transform -rotate-45" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-6 right-6 sm:right-10 w-10 h-10 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-2 drop-shadow-lg">
            <img src="{{ asset('images/leaf-2.png') }}" alt="Leaf 2" class="w-full h-full object-contain transform rotate-45" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-20 right-24 sm:right-36 w-6 h-6 sm:w-10 sm:h-10 z-[100] pointer-events-none animate-leaf-3 opacity-90 drop-shadow-md">
            <img src="{{ asset('images/leaf-3.png') }}" alt="Leaf 3" class="w-full h-full object-contain transform rotate-12" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-1/3 -left-5 sm:-left-8 w-12 h-12 sm:w-18 sm:h-18 z-[100] pointer-events-none animate-leaf-1 drop-shadow-lg">
            <img src="{{ asset('images/leaf-3.png') }}" alt="Leaf 4" class="w-full h-full object-contain transform rotate-90" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-1/2 -right-6 sm:-right-10 w-16 h-16 sm:w-22 sm:h-22 z-[100] pointer-events-none animate-leaf-2 drop-shadow-xl">
            <img src="{{ asset('images/leaf-4.png') }}" alt="Leaf 5" class="w-full h-full object-contain transform -rotate-15" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-1/2 left-4 sm:left-12 w-7 h-7 sm:w-10 sm:h-10 z-[100] pointer-events-none animate-leaf-3 opacity-80 drop-shadow-sm">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 6" class="w-full h-full object-contain transform rotate-180" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-2/3 right-8 sm:right-16 w-9 h-9 sm:w-14 sm:h-14 z-[100] pointer-events-none animate-leaf-1 opacity-90 drop-shadow-md">
            <img src="{{ asset('images/leaf-2.png') }}" alt="Leaf 7" class="w-full h-full object-contain transform -rotate-45" onerror="this.style.display='none'">
        </div>

        <div class="absolute bottom-28 -left-6 sm:-left-10 w-16 h-16 sm:w-24 sm:h-24 z-[100] pointer-events-none animate-leaf-1 drop-shadow-xl">
            <img src="{{ asset('images/leaf-5.png') }}" alt="Leaf 8" class="w-full h-full object-contain transform rotate-12" onerror="this.style.display='none'">
        </div>

        <div class="absolute bottom-16 -right-5 sm:-right-8 w-12 h-12 sm:w-18 sm:h-18 z-[100] pointer-events-none animate-leaf-2 drop-shadow-lg">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 9" class="w-full h-full object-contain transform -rotate-90" onerror="this.style.display='none'">
        </div>

        <div class="absolute -bottom-3 left-1/3 w-8 h-8 sm:w-11 sm:h-11 z-[100] pointer-events-none animate-leaf-3 opacity-95 drop-shadow-md">
            <img src="{{ asset('images/leaf-2.png') }}" alt="Leaf 10" class="w-full h-full object-contain transform rotate-30" onerror="this.style.display='none'">
        </div>


        <!-- HEADER NAVBAR -->
        <header class="flex justify-between items-center z-30 relative mb-4">
            <a href="{{ route('home') }}" class="font-black text-lg sm:text-2xl text-stone-900 tracking-wider flex items-center gap-1">
                <span>KAMPOENG</span> <span class="text-stone-600">ULIN</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="w-10 h-10 flex items-center justify-center text-stone-800 hover:scale-110 transition" title="Beranda">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                </a>
            </div>
        </header>

        <!-- HERO BANNER SECTION / SLIDER IKLAN UTAMA -->
        <section class="my-4 sm:my-8 relative z-20 pb-4" x-data="{ 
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
            
            <div class="relative z-20 h-[340px] sm:h-[400px] md:h-[440px] transition-all duration-700">
                
                <!-- Main Hero Card -->
                <div class="w-full h-full rounded-[2.5rem] sm:rounded-[3.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.15)] overflow-hidden relative border-4 border-white/90 bg-stone-900 text-stone-900">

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

                            <div class="relative z-10 w-full h-full px-6 sm:px-14 md:px-16 pb-16 pt-8 flex items-center justify-between gap-4">
                                
                                <!-- KIRI: KONTEN TEKS -->
                                <div class="flex-1 space-y-4 sm:space-y-6 max-w-xs sm:max-w-md md:max-w-lg text-left z-20">
                                    
                                    <!-- Badge Tag -->
                                    <div>
                                        <span class="text-[10px] sm:text-xs font-black uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow-md inline-block" 
                                              :class="slide.badgeColor || 'bg-amber-400 text-stone-900'" x-text="slide.tag"></span>
                                    </div>
                                    
                                    <!-- Judul Banner -->
                                    <h2 class="text-2xl sm:text-4xl lg:text-5xl font-black text-white leading-[1.12] tracking-tight drop-shadow-md" 
                                        x-text="slide.title"></h2>
                                    
                                    <!-- Deskripsi -->
                                    <p class="text-xs sm:text-sm text-stone-200 font-medium leading-relaxed drop-shadow line-clamp-2 max-w-sm" x-text="slide.desc"></p>
                                </div>

                            </div>

                        </div>
                    </template>

                    <!-- CONTAINER INDIKATOR: TANPA CARD GLASS, HANYA TITIK BULAT KECIL DI BAWAH TENGAH -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-30 flex items-center gap-1.5">
                        <template x-for="(slide, dotIndex) in slides" :key="dotIndex">
                            <button @click="active = dotIndex" 
                                    class="transition-all duration-300 cursor-pointer rounded-full shadow-md"
                                    :class="active === dotIndex ? 'w-3.5 h-1.5 bg-white' : 'w-1.5 h-1.5 bg-white/50 hover:bg-white'"></button>
                        </template>
                    </div>

                </div>

            </div>
        </section>
        <!-- BANNER PAKET SPESIAL KELUARGA (DENGAN MOTIF LENGKAP) -->
        <section class="mt-10 sm:mt-14 mb-6 sm:mb-10 relative z-20" x-data="{ 
            cardColors: [
                'bg-[#f97316]', 
                'bg-[#84cc16]', 
                'bg-[#ef4444]', 
                'bg-[#06b6d4]'
            ],
            paketList: [
                @php
                    $paketMenus = $menus->filter(function($menu) {
                        return (isset($menu->category) && stripos($menu->category->name, 'paket') !== false) || 
                               (isset($menu->name) && stripos($menu->name, 'paket') !== false);
                    });
                @endphp
                @foreach($paketMenus as $index => $paket)
                    {
                        id: '{{ $paket->id }}',
                        name: '{{ addslashes($paket->name) }}',
                        price: '{{ $paket->is_promo && $paket->promo_price ? "Rp " . number_format($paket->promo_price, 0, ",", ".") : ($paket->formatted_price ?? ("Rp " . number_format($paket->price, 0, ",", "."))) }}',
                        image: '{{ $paket->image_url ?? (Str::startsWith($paket->image ?? "", "http") ? $paket->image : asset("storage/" . ($paket->image ?? ""))) }}',
                        url: '{{ route("restoran.show", $paket->id) }}'
                    },
                @endforeach
            ]
        }">
            
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-xl sm:text-2xl font-black text-stone-900 tracking-tight">Paket Spesial Keluarga</h3>
                    <p class="text-xs sm:text-sm text-stone-600 font-medium">Pilihan menu paket spesial pilihan untuk kebersamaan</p>
                </div>
            </div>

            @if(count($paketMenus) > 0)
                <div class="flex gap-4 sm:gap-6 overflow-x-auto scrollbar-none pb-6 pt-1 px-1 snap-x">
                    <template x-for="(paket, index) in paketList" :key="index">
                        <a :href="paket.url" 
                           class="relative rounded-[2rem] sm:rounded-[2.5rem] p-5 sm:p-6 flex flex-col justify-between w-[250px] sm:w-[280px] lg:w-[290px] h-[240px] sm:h-[280px] shadow-xl overflow-hidden transform hover:scale-[1.02] transition-all duration-300 group cursor-pointer text-white snap-start flex-shrink-0"
                           :class="cardColors[index % cardColors.length]">
                           
                            <!-- Motif Geometris (Lingkaran & Garis Diagonal) -->
                            <div class="absolute inset-0 pointer-events-none z-0 opacity-20 group-hover:opacity-30 transition-opacity duration-500">
                                <div class="absolute -top-10 -right-10 w-28 h-28 border-4 border-white/40 rounded-full"></div>
                                <div class="absolute -top-6 -right-6 w-20 h-20 border-2 border-white/30 rounded-full"></div>
                                <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, rgba(255,255,255,0.15) 0, rgba(255,255,255,0.15) 2px, transparent 0, transparent 12px);"></div>
                            </div>

                            <!-- Wave Pattern (Background Bawah) -->
                            <svg class="absolute bottom-0 left-0 right-0 w-full h-24 pointer-events-none z-0 opacity-25 group-hover:scale-105 transition-transform duration-700" viewBox="0 0 1440 320" preserveAspectRatio="none">
                                <path fill="#ffffff" d="M0,192L48,197.3C96,203,192,213,288,192C384,171,480,117,576,112C672,107,768,149,864,176C960,203,1056,213,1152,197.3C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                            </svg>

                            <!-- Teks Kiri Atas -->
                            <div class="relative z-20 max-w-[60%] space-y-1">
                                <span class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider bg-black/25 px-2.5 py-0.5 rounded-full inline-block backdrop-blur-xs">Spesial Keluarga</span>
                                <h4 class="text-lg sm:text-2xl font-black leading-tight drop-shadow-md line-clamp-3" x-text="paket.name"></h4>
                            </div>

                            <!-- Gambar Produk Menjulur / Mengambang di Kanan Bawah -->
                            <div class="absolute -right-6 -bottom-6 w-44 sm:w-52 h-44 sm:h-52 flex items-center justify-center z-10 pointer-events-none group-hover:scale-110 transition duration-500">
                                <img :src="paket.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'" 
                                     class="w-full h-full object-contain filter drop-shadow-[0_20px_30px_rgba(0,0,0,0.4)] transform rotate-[-8deg]"
                                     alt="Menu Paket" 
                                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'" />
                            </div>

                            <!-- Tombol Detail di Kiri Bawah -->
                            <div class="relative z-20 pt-2">
                                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-extrabold text-white tracking-wide group-hover:translate-x-1 transition-transform">
                                    <span>Detail</span>
                                    <span class="material-symbols-outlined text-sm font-black">arrow_forward</span>
                                </span>
                            </div>

                        </a>
                    </template>
                </div>
            @else
                <div class="w-full text-center py-8 bg-white/85 rounded-3xl border border-dashed border-stone-300 shadow-sm">
                    <p class="text-stone-500 font-bold text-xs">Belum ada menu paket spesial keluarga yang ditambahkan.</p>
                </div>
            @endif
        </section>
        <!-- DAFTAR MENU -->
<section id="menu" x-data="{ activeCategory: 'semua' }" class="my-12 sm:my-20 relative z-20">
    <div class="text-center mb-8 sm:mb-12">
        <h2 class="text-2xl sm:text-4xl font-black text-stone-900 tracking-tight">Daftar Menu</h2>
        <p class="text-xs sm:text-sm text-stone-600 font-medium mt-1">Daftar pilihan makanan, minuman, dan paket spesial yang tersedia</p>

        <!-- TOMBOL FILTER KATEGORI -->
        <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-4 mt-5 px-4 py-2 text-[11px] sm:text-sm font-extrabold tracking-wide">
            <button @click="activeCategory = 'semua'" 
                    class="transition relative pb-1 px-3 py-1.5 rounded-full cursor-pointer focus:outline-none shrink-0"
                    :class="activeCategory === 'semua' ? 'bg-amber-900 text-white font-black shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'">
                Semua
            </button>

            <button @click="activeCategory = 'paket'" 
                    class="transition relative pb-1 px-3 py-1.5 rounded-full cursor-pointer focus:outline-none inline-flex items-center shrink-0"
                    :class="activeCategory === 'paket' ? 'bg-amber-900 text-white font-black shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'">
                <span class="bg-amber-500 text-stone-950 text-[6px] px-1 py-0.5 rounded-full uppercase leading-tight font-black shadow-xs mr-1.5">Spesial</span>
                <span>Paket</span>
            </button>

            @if(isset($categories) && count($categories) > 0)
                @foreach($categories as $category)
                    <button @click="activeCategory = '{{ $category->id }}'" 
                            class="transition relative pb-1 px-3 py-1.5 rounded-full cursor-pointer focus:outline-none shrink-0"
                            :class="activeCategory === '{{ $category->id }}' ? 'bg-amber-900 text-white font-black shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'">
                        {{ $category->name }}
                    </button>
                @endforeach
            @endif
        </div>
    </div>

    <!-- GRID MENU: 3 KOLOM DI HP & 4 KOLOM DI DESKTOP -->
    <div class="grid grid-cols-3 sm:grid-cols-3 lg:grid-cols-4 gap-y-14 sm:gap-y-28 gap-x-2.5 sm:gap-x-6 pt-6 justify-items-center">
        @forelse($menus as $menu)
            @php
                $isPaket = (isset($menu->category) && stripos($menu->category->name, 'paket') !== false) || 
                           (isset($menu->name) && stripos($menu->name, 'paket') !== false);
            @endphp

            <div x-show="activeCategory === 'semua' || 
                         (activeCategory === 'paket' && {{ $isPaket ? 'true' : 'false' }}) || 
                         String(activeCategory) === '{{ (string)$menu->resto_category_id }}'"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="w-full">
                
                <a href="{{ route('restoran.show', $menu->id) }}" class="relative group flex flex-col items-center w-full cursor-pointer block"
                    style="view-transition-name: card-box-{{ $menu->id }}; view-transition-class: card-box;">
                    
                    <div class="absolute -top-9 sm:-top-14 left-1/2 -translate-x-1/2 w-24 h-24 sm:w-40 sm:h-40 rounded-full overflow-hidden drop-shadow-xl z-20 group-hover:scale-105 transition duration-300"
                         style="view-transition-name: food-img-{{ $menu->id }};">
                        <img src="{{ $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? ''))) }}" 
                             alt="{{ $menu->name }}" 
                             class="w-full h-full object-cover rounded-full"
                             onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'">
                    </div>

                    <!-- CARD PRODUK MENU -->
                    <div class="glass-card-compact rounded-[1.2rem] sm:rounded-[2.2rem] pt-14 sm:pt-28 pb-2.5 px-2 sm:px-4 relative z-10 flex flex-col justify-between w-full max-w-[130px] sm:max-w-[220px] mx-auto shadow-md group-hover:bg-white transition duration-300 min-h-[170px] sm:min-h-[220px]">
                        <div>
                            <div class="flex items-center gap-1 font-black text-[8px] sm:text-[10px] mb-1 flex-wrap">
                                @if($isPaket)
                                    <span class="bg-amber-500 text-stone-950 text-[6px] sm:text-[9px] px-1.5 py-0.2 rounded-full shadow-xs">PAKET</span>
                                @endif
                                @if($menu->is_promo)
                                    <span class="bg-rose-500 text-white px-1.5 py-0.5 rounded-full shadow-xs text-[7px] sm:text-[9px]">PROMO</span>
                                @endif
                                @if($menu->is_new)
                                    <span class="bg-emerald-500 text-white px-1.5 py-0.5 rounded-full shadow-xs text-[7px] sm:text-[9px]">NEW</span>
                                @endif
                                @if(!$isPaket && !$menu->is_promo && !$menu->is_new)
                                    <span class="text-amber-800 font-bold text-[8px] sm:text-[10px]">⭐ Recommended</span>
                                @endif
                            </div>

                            <h4 class="font-extrabold text-stone-900 text-[11px] sm:text-sm mb-1 line-clamp-2 min-h-[1.8rem] sm:min-h-[2.5rem]"
                                style="view-transition-name: menu-title-{{ $menu->id }};">{{ $menu->name }}</h4>
                            
                            <p class="text-[9px] sm:text-[11px] text-stone-600 line-clamp-2 leading-tight mb-2 font-medium opacity-90">
                                {{ $menu->description ?? 'Sajikan istimewa kaya rasa khas Kampoeng Ulin.' }}
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-1.5 border-t border-stone-900/5 gap-1 sm:gap-0">
                            <div>
                                @if($menu->is_promo && $menu->promo_price)
                                    <span class="text-[8px] sm:text-[10px] text-stone-400 line-through block">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    <p class="text-[10px] sm:text-sm font-black text-rose-600">
                                        Rp {{ number_format($menu->promo_price, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-[10px] sm:text-sm font-black text-stone-900">
                                        {{ $menu->formatted_price ?? ('Rp ' . number_format($menu->price, 0, ',', '.')) }}
                                    </p>
                                @endif
                            </div>

                            <!-- TOMBOL DETAIL HIJAU -->
                            <span class="bg-emerald-600 hover:bg-emerald-700 text-white px-2 py-0.5 sm:px-3 sm:py-1 rounded-full font-bold text-[9px] sm:text-xs shadow-sm transition transform group-hover:scale-105 text-center">
                                Detail
                            </span>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-stone-500 font-bold text-sm">Belum ada menu yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</section>


<!-- SPOTLIGHT / SAJIAN SPESIAL -->
<section class="flex flex-row items-center justify-between gap-3 sm:gap-8 my-12 sm:my-20 relative z-30 pt-4">
    <div class="flex-shrink-0 flex justify-start items-center relative z-40">
        <div class="w-28 h-28 sm:w-64 sm:h-64 flex items-center justify-center">
            <img src="{{ isset($setting->spotlight_image) ? (Str::startsWith($setting->spotlight_image, 'http') ? $setting->spotlight_image : asset('storage/' . $setting->spotlight_image)) : 'https://images.unsplash.com/photo-1576107232684-1279f3908594?w=600&auto=format&fit=crop&q=80' }}" 
                 alt="Special Item" 
                 class="max-w-full max-h-full object-contain filter drop-shadow-xl">
        </div>
    </div>

    <div class="flex-1 space-y-2 sm:space-y-4 pl-1 sm:pl-4">
        <!-- BADGE SAJIKAN SPESIAL HIJAU STABILO -->
        <span class="text-[10px] sm:text-xs font-black uppercase tracking-widest text-lime-950 bg-lime-400 px-2.5 py-1 rounded-full inline-block shadow-xs">
            {{ $setting->spotlight_badge ?? 'Sajikan Spesial' }}
        </span>
        <h2 class="text-base sm:text-3xl lg:text-4xl font-black text-stone-900 leading-tight">
            {{ $setting->spotlight_title ?? 'Cemilan Khas & Minuman Segar Alam' }}
        </h2>
        <p class="text-xs sm:text-sm lg:text-base text-stone-600 leading-relaxed font-medium line-clamp-3 sm:line-clamp-none">
            {{ $setting->spotlight_description ?? 'Diolah dari bahan-bahan segar pilihan lokal Cikidang dengan racikan khas.' }}
        </p>
    </div>
</section>


<!-- FOOTER & SOSIAL MEDIA -->
<div class="z-30 relative pt-6 space-y-4 border-t border-black/10">
    
    <p class="text-center font-bold text-xs sm:text-sm text-stone-800 max-w-sm mx-auto leading-tight">
        Cita rasa segar Nusantara khas Kampoeng Ulin Cikidang
    </p>

    <div class="w-full max-w-xs mx-auto flex justify-center items-center gap-6 text-stone-800 py-2">
        
        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" 
           class="p-2 hover:text-emerald-700 transition-transform transform hover:scale-110" title="WhatsApp">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 005.626-1.98l3.124.819-.838-3.041A9 9 0 1012 21z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 8.75c-.25 0-.75.25-.875.875s-.375 1.125.125 1.875c.5 1 1.75 2.875 3.75 3.75 1 .5 1.375.375 1.875.125s.875-.625.875-.875-.25-.625-.625-.75l-1.125-.5c-.25-.125-.5-.125-.625.125l-.375.5c-.125.125-.375.125-.625 0a6.002 6.002 0 01-2.25-2.25c-.125-.25-.125-.5 0-.625l.5-.375c.25-.125.25-.375.125-.625l-.5-1.125c-.125-.375-.375-.375-.625-.375z"/>
            </svg>
        </a>

        <a href="https://www.instagram.com/kampoengulincikidang/" target="_blank" rel="noopener noreferrer" 
           class="p-2 hover:text-pink-700 transition-transform transform hover:scale-110" title="Instagram">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke-linecap="round" stroke-linejoin="round"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        <a href="https://www.tiktok.com/@kampoengulincikidang" target="_blank" rel="noopener noreferrer" 
           class="p-2 hover:text-stone-600 transition-transform transform hover:scale-110" title="TikTok">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12a4 4 0 104 4V4a5 5 0 005 5"/>
            </svg>
        </a>

        <a href="https://www.facebook.com/p/Kampoeng-Ulin-Cikidang-61590404206688/" target="_blank" rel="noopener noreferrer" 
           class="p-2 hover:text-blue-700 transition-transform transform hover:scale-110" title="Facebook">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
            </svg>
        </a>

    </div>

    <div class="text-center pt-2">
        <span class="text-[10px] font-bold text-stone-700 bg-stone-300/60 px-3 py-1 rounded-full border border-stone-400/40">
            Created by Kampoeng Ulin
        </span>
    </div>

</div>

</body>
</html>