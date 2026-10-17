<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu->name ?? 'Detail Menu' }} - Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;0,800;1,500;1,600&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&display=swap" rel="stylesheet">

    <script type="speculationrules">
    {
        "prerender": [
            {
                "source": "list",
                "urls": ["{{ route('restoran.menu') }}"],
                "eagerness": "immediate"
            }
        ]
    }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }

        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fbf4e6;
            background-image: none;
            color: #3a1a0e;
        }

        h1, h2, h3, h4, .font-display { text-shadow: none; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }

        .shadow, .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl {
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.6),
                inset 0 -2px 3px rgba(74, 31, 16, 0.12),
                0 1px 2px rgba(74, 31, 16, 0.18),
                0 10px 18px -6px rgba(74, 31, 16, 0.30),
                0 24px 40px -20px rgba(74, 31, 16, 0.40) !important;
        }

        /* Card utama */
        .glass-frame {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.9),
                0 25px 50px -12px rgba(74, 31, 16, 0.30);
            border: 1px solid rgba(201, 123, 61, 0.30);
        }

        a.rounded-full, button.rounded-full {
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.25),
                inset 0 -2px 4px rgba(0, 0, 0, 0.25),
                0 6px 14px rgba(74, 31, 16, 0.35);
            transition: box-shadow .15s ease, transform .15s ease;
        }
        a.rounded-full:active, button.rounded-full:active { transform: translateY(1px); }

        /* ========== ORNAMEN (selaras restokuc & resto) ========== */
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
        .tumpal-atas-krem {
            height: 14px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%23f7ecd9'/%3E%3C/svg%3E") repeat-x 0 0 / 28px 14px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }
        .orn-dots-light {
            background-image: radial-gradient(rgba(255, 255, 255, 0.9) 1.3px, transparent 1.3px);
            background-size: 14px 14px;
        }
        .orn-stripes {
            background-image: repeating-linear-gradient(135deg, rgba(201,123,61,0.55) 0, rgba(201,123,61,0.55) 2px, transparent 2px, transparent 10px);
        }

        @keyframes floatRotate {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(180deg); }
            100% { transform: translateY(0px) rotate(360deg); }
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
        .animate-float-rotate { animation: floatRotate 14s linear infinite; }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }

        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

        [x-cloak] { display: none !important; }

        @view-transition { navigation: auto; }

        ::view-transition-group(*) {
            animation-duration: 0.6s;
            animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
        ::view-transition-old(*),
        ::view-transition-new(*) {
            animation-duration: 0.4s;
            animation-timing-function: ease-in-out;
        }
        ::view-transition-group(.card-box) { animation-duration: 0.6s; }
        ::view-transition-image-pair(.card-box) { border-radius: inherit; }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) { animation: none !important; }
            .animate-float-rotate, .animate-spin-slow, .animate-bob, .animate-sway { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen text-stone-900 flex items-center justify-center p-3 sm:p-6 lg:p-10 relative overflow-x-hidden">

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

    <!-- ORNAMEN LATAR HALAMAN (DI LUAR CARD) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0" aria-hidden="true">
        <div class="absolute -top-24 -left-24 w-72 h-72 sm:w-96 sm:h-96 rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute -top-10 -left-10 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute -bottom-32 -right-32 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full" style="background: rgba(201,123,61,0.10);"></div>
        <div class="absolute -bottom-12 -right-12 w-48 h-48 sm:w-72 sm:h-72 rounded-full border-2 border-[#4a1f10]/10"></div>

        <div class="orn-dots absolute top-8 right-2 sm:right-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute bottom-8 left-2 sm:left-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>

        <!-- ranting daun di sisi layar lebar -->
        <svg class="animate-sway hidden lg:block absolute left-[8%] bottom-6 w-14 h-28 text-[#4a1f10]/12"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden lg:block absolute right-[8%] top-10 w-14 h-28 text-[#4a1f10]/12 -scale-x-100"><use href="#ranting"/></svg>

        <span class="animate-bob absolute top-[22%] left-[6%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[60%] left-[10%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[30%] right-[7%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
        <span class="animate-bob absolute top-[75%] right-[12%] w-3 h-3 bg-[#4a1f10]/25" style="animation-delay:2s;"></span>
    </div>

    <!-- CONTAINER CARD UTAMA -->
    <div class="glass-frame w-full max-w-[480px] sm:max-w-[540px] rounded-[3rem] p-6 sm:p-8 relative z-10 overflow-visible flex flex-col justify-between min-h-[760px] sm:min-h-[800px] my-auto"
        @style([
            'view-transition-name: card-box-' . ($menu->id ?? '0') . ';',
            'view-transition-class: card-box;'
        ])>

        <!-- ORNAMEN DALAM CARD (TERPOTONG MENGIKUTI SUDUT CARD) -->
        <div class="absolute inset-0 rounded-[3rem] overflow-hidden pointer-events-none z-0" aria-hidden="true">
            <!-- pola kawung halus di seluruh card -->
            <div class="pola-kawung-gelap absolute inset-0"></div>

            <!-- segitiga pojok kiri atas -->
            <div class="absolute top-0 left-0 w-28 h-28 sm:w-36 sm:h-36" style="background: rgba(201,123,61,0.20); clip-path: polygon(0 0, 100% 0, 0 100%);"></div>
            <div class="absolute top-0 left-0 w-16 h-16 sm:w-20 sm:h-20" style="background: rgba(74,31,16,0.14); clip-path: polygon(0 0, 100% 0, 0 100%);"></div>

            <!-- titik-titik pojok kanan atas -->
            <div class="orn-dots absolute top-0 right-0 w-44 h-44 opacity-25"
                 style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>

            <!-- lingkaran konsentris di belakang piring -->
            <div class="absolute top-[34%] -right-28 w-80 h-80 rounded-full border-[3px] border-[#c97b3d]/20"></div>
            <div class="absolute top-[38%] -right-16 w-60 h-60 rounded-full" style="background: rgba(201,123,61,0.08);"></div>

            <!-- garis diagonal kiri bawah -->
            <div class="orn-stripes absolute bottom-0 left-0 w-28 h-36 opacity-25" style="clip-path: polygon(0 0, 100% 100%, 0 100%);"></div>

            <!-- gelombang bawah -->
            <svg class="absolute bottom-0 left-0 w-full h-28" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <path fill="#c97b3d" fill-opacity="0.12" d="M0,224L60,213.3C120,203,240,181,360,192C480,203,600,245,720,250.7C840,256,960,224,1080,197.3C1200,171,1320,149,1380,138.7L1440,128L1440,320L0,320Z"></path>
            </svg>
        </div>

        <!-- BINGKAI DALAM: garis karamel + belah ketupat di empat sudut -->
        <div class="absolute inset-2.5 sm:inset-3 rounded-[2.6rem] border border-[#c97b3d]/45 pointer-events-none z-0" aria-hidden="true"></div>
        <span class="absolute top-1 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-0 pointer-events-none" aria-hidden="true"></span>
        <span class="absolute top-[3.2rem] left-[0.15rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d]/80 z-0 pointer-events-none" aria-hidden="true"></span>
        <span class="absolute top-[3.2rem] right-[0.15rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d]/80 z-0 pointer-events-none" aria-hidden="true"></span>

        <!-- 1. HEADER / NAVBAR -->
        <header class="flex justify-between items-center z-30 relative mb-4 mt-1">
            <a href="{{ route('restoran.menu') }}" class="w-11 h-11 rounded-full flex items-center justify-center hover:scale-110 transition" style="background:#4a1f10; color:#fbf4e6;" title="Kembali">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
            </a>

            <!-- Logo mini dengan lingkaran dashed berputar -->
            <div class="flex items-center gap-2">
                <span class="relative w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <div class="flex flex-col items-start leading-none">
                    <span class="flex items-center gap-1.5" style="font-family:'Playfair Display', serif; font-weight:800;">
                        <span class="text-xl sm:text-2xl" style="color:#4a1f10;">Kampoeng</span>
                        <span class="text-xs sm:text-sm px-2 py-0.5 rounded-md -rotate-3" style="background:#4a1f10; color:#fbf4e6;">Ulin</span>
                    </span>
                    <span class="mt-1 text-[8px] font-extrabold uppercase tracking-[0.4em]" style="color:#92400e;">Cikidang</span>
                </div>
            </div>

            <a href="{{ route('home') }}" class="w-11 h-11 rounded-full flex items-center justify-center hover:scale-110 transition" style="background:#4a1f10; color:#fbf4e6;" title="Beranda">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
            </a>
        </header>

        <!-- 2. JUDUL UTAMA & KATEGORI -->
        <div class="z-20 relative mb-2">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <span class="text-[10px] font-extrabold uppercase tracking-[0.3em]" style="color:#92400e;">Menu Pilihan</span>
                <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                <span class="w-1.5 h-1.5 rotate-45 border border-[#4a1f10]/50"></span>
            </div>

            <h1 class="font-condensed text-4xl sm:text-5xl font-black leading-[0.95] tracking-tight"
                @style([
                    'color: #4a1f10;',
                    'view-transition-name: menu-title-' . ($menu->id ?? '0') . ';'
                ])>
                {{ $menu->name ?? 'Detail Menu' }}
            </h1>

            @php
                $catName = strtolower($menu->category->name ?? '');
                $pillOn  = 'bg-[#4a1f10] text-[#fbf4e6] shadow-md';
                $pillOff = 'bg-[#f1e3cc] text-[#4a1f10] border border-[#c97b3d]/30';
            @endphp

            <div class="flex items-center gap-2 mt-3 overflow-x-auto pb-1 scrollbar-none">
                <span class="{{ Str::contains($catName, 'makan') || $catName == '' ? $pillOn : $pillOff }} px-5 py-1.5 rounded-full text-xs font-bold shrink-0">Makanan</span>
                <span class="{{ Str::contains($catName, 'minum') ? $pillOn : $pillOff }} px-5 py-1.5 rounded-full text-xs font-bold shrink-0">Minuman</span>
                <span class="{{ Str::contains($catName, 'cemil') || Str::contains($catName, 'snack') ? $pillOn : $pillOff }} px-5 py-1.5 rounded-full text-xs font-bold shrink-0">Cemilan</span>

                @if(isset($menu->is_promo) && $menu->is_promo)
                    <span class="bg-[#8b2611] text-[#f7ecd9] px-3 py-1.5 rounded-full text-xs font-bold shrink-0 shadow-md">🔥 Promo</span>
                @endif
            </div>
        </div>

        <!-- 3. KONTEN TENGAH: HARGA & DESKRIPSI (KIRI) | GAMBAR PIRING BESAR (KANAN) -->
        <div class="relative flex items-center justify-between my-auto py-4 z-20">

            <div class="w-1/2 space-y-5 pr-2">
                <div class="relative border-l-4 border-[#c97b3d] pl-3">
                    <span class="absolute -left-[0.55rem] -top-1 w-2 h-2 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <span class="absolute -left-[0.55rem] -bottom-1 w-2 h-2 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider mb-1" style="color:#92400e;">HARGA TOTAL</p>
                    <p class="text-2xl sm:text-3xl font-black tracking-tight" style="color:#8b2611;">
                        @if(isset($menu->is_promo) && $menu->is_promo && $menu->promo_price)
                            Rp {{ number_format($menu->promo_price, 0, ',', '.') }}
                            <span class="line-through text-[#8a5a44] text-xs font-normal block mt-0.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        @else
                            {{ $menu->formatted_price ?? ('Rp ' . number_format($menu->price ?? 25000, 0, ',', '.')) }}
                        @endif
                    </p>
                </div>

                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider" style="color:#92400e;">DESKRIPSI</p>
                        <span class="h-px w-8 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                    </div>
                    <p class="text-xs sm:text-sm text-[#6b4a3a] leading-relaxed font-medium line-clamp-6">
                        {{ $menu->description ?? 'Sajikan istimewa kaya rasa khas Kampoeng Ulin yang diolah dengan bahan-bahan segar pilihan.' }}
                    </p>
                </div>
            </div>

            <div class="w-1/2 relative flex items-center justify-end">
                <div class="relative z-40 w-52 h-52 sm:w-64 sm:h-64 -mr-12 sm:-mr-16 -translate-y-6 transition duration-500 hover:scale-105">
                    <!-- cincin ornamen di sekeliling piring -->
                    <div class="absolute -inset-4 sm:-inset-5 rounded-full border-2 border-dashed border-[#c97b3d]/60 animate-spin-slow pointer-events-none"></div>
                    <div class="absolute -inset-9 sm:-inset-11 rounded-full border border-[#c97b3d]/30 pointer-events-none"></div>
                    <div class="absolute -inset-2 rounded-full border-[3px] border-[#f7ecd9] pointer-events-none"></div>
                    <span class="absolute -top-6 left-2 w-3 h-3 rotate-45 bg-[#c97b3d] pointer-events-none"></span>
                    <span class="absolute -bottom-7 left-10 w-2.5 h-2.5 rotate-45 border-2 border-[#4a1f10]/50 pointer-events-none"></span>
                    <span class="absolute top-1/2 -left-8 sm:-left-10 w-2 h-2 rotate-45 bg-[#4a1f10]/50 pointer-events-none"></span>

                   <div class="w-full h-full rounded-full drop-shadow-[0_25px_30px_rgba(74,31,16,0.45)]"
                        @style(['view-transition-name: food-img-' . ($menu->id ?? '0') . ';'])>
                        <img src="{{ $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? ''))) }}"
                            alt="{{ $menu->name ?? 'Food' }}"
                            class="w-full h-full object-cover rounded-full border-0 outline-none ring-0"
                            onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                    </div>
                </div>
            </div>

        </div>

        <!-- PEMISAH ORNAMEN -->
        <div class="flex items-center gap-3 my-1 z-20 relative" aria-hidden="true">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
            <span class="w-1.5 h-1.5 rotate-45 border border-[#4a1f10]/50"></span>
            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
        </div>

        <!-- 4. SECTION TAMBAHAN: MINI BANNER MENU PAKET -->
        @php
            $paketMenus = isset($menus) ? $menus->filter(function($m) {
                return (isset($m->category) && stripos($m->category->name, 'paket') !== false) ||
                       (isset($m->name) && stripos($m->name, 'paket') !== false);
            }) : collect();

            $cardColors = ['bg-[#8b2611]', 'bg-[#4a1f10]', 'bg-[#b8692c]', 'bg-[#6b2a14]'];
        @endphp

        @if($paketMenus->count() > 0)
        <div class="my-3 z-20 relative">
            <div class="flex items-center gap-2 mb-1">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.25em]" style="color:#92400e;">Paket Spesial Pilihan</p>
                <span class="h-px w-10 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
            </div>
            <div class="flex items-center gap-5 overflow-x-auto scrollbar-none -mx-3 px-3 py-4">
                @foreach($paketMenus as $pIndex => $paketItem)
                    @php
                        $colorClass = $cardColors[$pIndex % count($cardColors)];
                        $isEvenCard = $pIndex % 2 === 0;
                    @endphp
                    <a href="{{ route('restoran.show', $paketItem->id) }}"
                       class="{{ $colorClass }} text-white relative group shrink-0 w-[260px] sm:w-[280px] rounded-2xl p-3 flex {{ $isEvenCard ? 'flex-row' : 'flex-row-reverse' }} items-center justify-between gap-2 shadow-xl hover:scale-[1.02] transition duration-300">

                        <!-- Motif kartu paket -->
                        <div class="absolute inset-0 rounded-2xl overflow-hidden pointer-events-none z-0">
                            <div class="pola-kawung absolute inset-0"></div>
                            <div class="absolute -top-8 {{ $isEvenCard ? '-right-8' : '-left-8' }} w-24 h-24 rounded-full border-4 border-white/20"></div>
                            <div class="absolute -top-4 {{ $isEvenCard ? '-right-4' : '-left-4' }} w-14 h-14 rounded-full border-2 border-dashed border-[#f7ecd9]/30"></div>
                            <div class="tumpal-atas-krem absolute bottom-0 left-0 w-full opacity-25"></div>
                        </div>

                        <!-- Bingkai tipis + belah ketupat di sudut -->
                        <div class="absolute inset-1 rounded-[0.85rem] border border-[#f7ecd9]/35 pointer-events-none z-10"></div>
                        <span class="absolute top-[1px] {{ $isEvenCard ? 'right-[1px]' : 'left-[1px]' }} w-2 h-2 rotate-45 bg-[#f7ecd9] z-10 pointer-events-none"></span>
                        <span class="absolute bottom-[1px] {{ $isEvenCard ? 'right-[1px]' : 'left-[1px]' }} w-2 h-2 rotate-45 bg-[#c97b3d] z-10 pointer-events-none"></span>

                        <!-- Gambar Makanan Menonjol Keluar -->
                        <div class="w-24 sm:w-28 flex-shrink-0 {{ $isEvenCard ? '-ml-6' : '-mr-6' }} z-30">
                            <img src="{{ $paketItem->image_url ?? (Str::startsWith($paketItem->image ?? '', 'http') ? $paketItem->image : asset('storage/' . ($paketItem->image ?? ''))) }}"
                                 alt="{{ $paketItem->name }}"
                                 class="w-full h-auto object-contain filter drop-shadow-[0_8px_10px_rgba(0,0,0,0.3)]"
                                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&auto=format&fit=crop&q=80'">
                        </div>

                        <!-- Teks Info Paket -->
                        <div class="flex-1 flex flex-col justify-center {{ $isEvenCard ? 'text-left' : 'text-right' }} px-1 z-20 min-w-0">
                            <h5 class="text-xs sm:text-sm font-black tracking-tight leading-tight uppercase truncate">
                                {{ $paketItem->name }}
                            </h5>
                            <span class="text-[10px] font-extrabold mt-0.5">
                                @if($paketItem->is_promo && $paketItem->promo_price)
                                    Rp {{ number_format($paketItem->promo_price, 0, ',', '.') }}
                                    <span class="line-through opacity-70 font-medium ml-1">Rp {{ number_format($paketItem->price, 0, ',', '.') }}</span>
                                @else
                                    Rp {{ number_format($paketItem->price, 0, ',', '.') }}
                                @endif
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- PIRING KECIL ROTASI -->
        <div class="absolute bottom-48 sm:bottom-52 -right-10 sm:-right-14 w-24 h-24 sm:w-28 sm:h-28 rounded-full drop-shadow-2xl animate-float-rotate z-40 pointer-events-none">
            <img src="{{ $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? ''))) }}"
                 alt="Food Mini"
                 class="w-full h-full object-cover rounded-full border-0 outline-none ring-0"
                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
        </div>

        <!-- Tepi tumpal: peralihan krem ke coklat -->
        <div class="tumpal-atas z-30 relative -mx-6 sm:-mx-8 mt-4" aria-hidden="true"></div>

        <!-- 5. FOOTER & SOSIAL MEDIA -->
        <div class="z-30 relative -mx-6 sm:-mx-8 -mb-6 sm:-mb-8 px-6 pt-5 pb-5 bg-[#4a1f10] rounded-b-[3rem] space-y-3 overflow-hidden">

            <!-- ornamen footer -->
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

            <!-- Siluet perbukitan -->
            <svg class="absolute bottom-0 left-0 w-full h-16 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
                <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
            </svg>

            <svg class="animate-sway absolute left-3 bottom-2 w-7 h-14 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
            <svg class="animate-sway absolute right-3 bottom-2 w-7 h-14 text-[#f7ecd9]/15 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            <div class="absolute -bottom-12 -right-8 w-32 h-32 rounded-full border-4 border-[#c97b3d]/25 pointer-events-none"></div>

            <div class="relative flex items-center justify-center gap-2" aria-hidden="true">
                <span class="h-px w-10 sm:w-16 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#d68a4c]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 sm:w-16 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
            </div>

            <p class="relative text-center font-bold text-xs sm:text-sm text-[#f7ecd9] max-w-xs mx-auto leading-tight">
                Cita rasa segar Nusantara khas Kampoeng Ulin Cikidang
            </p>

            <div class="relative w-full max-w-xs mx-auto flex justify-center items-center gap-3 py-1">

                <a href="https://wa.me/6285694052034?text={{ urlencode('Halo Kampoeng Ulin, saya ingin memesan ' . ($menu->name ?? 'menu ini') . '.') }}" target="_blank" rel="noopener noreferrer"
                   class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="WhatsApp"
                   style="box-shadow:none;">
                    <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                </a>

                <a href="https://www.instagram.com/kampoengulincikidang/" target="_blank" rel="noopener noreferrer"
                   class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="Instagram"
                   style="box-shadow:none;">
                    <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>

                <a href="https://www.tiktok.com/@kampoengulincikidang" target="_blank" rel="noopener noreferrer"
                   class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="TikTok"
                   style="box-shadow:none;">
                    <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.98-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.67 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.3 2.56.01 1.01.55 1.97 1.4 2.48.98.58 2.22.61 3.2.06.87-.48 1.42-1.41 1.45-2.41.03-3.39.01-6.78.02-10.17z"/>
                    </svg>
                </a>

                <a href="https://www.facebook.com/p/Kampoeng-Ulin-Cikidang-61590404206688/" target="_blank" rel="noopener noreferrer"
                   class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="Facebook"
                   style="box-shadow:none;">
                    <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>

            </div>

            <div class="relative text-center pt-1">
                <span class="text-[10px] font-bold text-[#f7ecd9] bg-white/10 px-3 py-1 rounded-full border border-white/20">
                    Created by Kampoeng Ulin
                </span>
            </div>

        </div>

    </div>

</body>
</html>