<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran & Kuliner - Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;0,800;1,500;1,600&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&display=swap" rel="stylesheet">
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
        font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
    }

    :root {
        --coklat-tua: #4a1f10;
        --coklat: #6b2a14;
        --krem: #f7ecd9;
        --krem-muda: #fbf4e6;
        --bata: #8b2611;
        --karamel: #c97b3d;
        --skeuo-hi: rgba(255, 255, 255, 0.75);
        --skeuo-lo: rgba(58, 42, 30, 0.45);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #fbf4e6;
        background-image: none;
        color: #3a1a0e;
    }

    .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
    .font-script { font-family: 'Playfair Display', serif; font-style: italic; }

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

    .glass-card-compact button,
    .glass-card-compact a,
    .glass-card-compact .btn-detail {
        background: linear-gradient(180deg, #d68a4c 0%, #b8692c 100%) !important;
        color: #ffffff !important;
        box-shadow:
            inset 0 1px 1px rgba(255, 255, 255, 0.4),
            inset 0 -2px 4px rgba(0, 0, 0, 0.18),
            0 6px 14px rgba(184, 105, 44, 0.35) !important;
    }

    h1, h2, h3, h4, .font-display {
        text-shadow: none;
    }

    .card-pattern-dots {
        background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
        background-size: 16px 16px;
    }

    /* ========== ORNAMEN (selaras dengan restokuc) ========== */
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
    .orn-dots {
        background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
        background-size: 16px 16px;
    }
    .orn-dots-light {
        background-image: radial-gradient(rgba(255, 255, 255, 0.9) 1.3px, transparent 1.3px);
        background-size: 14px 14px;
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
    @media (prefers-reduced-motion: reduce) {
        .animate-spin-slow, .animate-bob, .animate-sway { animation: none !important; }
    }

    /* Sembunyikan Scrollbar */
    .scrollbar-none::-webkit-scrollbar { display: none; }
    .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

    [x-cloak] { display: none !important; }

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
<body x-data="{ search: '' }" class="min-h-screen flex flex-col text-stone-900 bg-[#fbf4e6] relative overflow-x-hidden">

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

    <!-- ORNAMEN LATAR HALAMAN -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10" aria-hidden="true">
        <div class="absolute -top-28 -left-28 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute -top-12 -left-12 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[38%] -right-32 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full" style="background: rgba(201,123,61,0.09);"></div>
        <div class="absolute top-[42%] -right-16 w-48 h-48 sm:w-72 sm:h-72 rounded-full border-2 border-[#4a1f10]/10"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full" style="background: rgba(74,31,16,0.05);"></div>

        <div class="orn-dots absolute top-24 right-2 sm:right-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute bottom-24 left-2 sm:left-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>

        <svg class="animate-sway hidden lg:block absolute left-3 top-[46%] w-12 h-24 text-[#4a1f10]/10"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden lg:block absolute right-3 top-[18%] w-12 h-24 text-[#4a1f10]/10 -scale-x-100"><use href="#ranting"/></svg>

        <span class="animate-bob absolute top-[20%] left-[5%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[55%] left-[3%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[32%] right-[4%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
        <span class="animate-bob absolute top-[78%] right-[6%] w-3 h-3 bg-[#4a1f10]/25" style="animation-delay:2s;"></span>
    </div>


    <!-- HEADER NAVBAR -->
    <header class="relative z-10 w-full">
        <!-- Pita coklat bermotif kawung + tumpal, sama seperti navbar restokuc -->
        <div class="relative bg-[#4a1f10] h-2 sm:h-2.5 overflow-hidden" aria-hidden="true">
            <div class="pola-kawung absolute inset-0"></div>
        </div>
        <div class="tumpal-bawah" aria-hidden="true"></div>

        <div class="w-full max-w-[1240px] mx-auto flex items-center justify-between gap-4 py-3 px-4 sm:px-8 lg:px-10">

            <!-- KIRI: LOGO -->
            <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-2.5 sm:gap-3 group">
                <span class="relative w-9 h-9 sm:w-12 sm:h-12 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="flex items-center gap-1.5 sm:gap-2" style="font-family:'Playfair Display', serif; font-weight:800;">
                        <span class="text-2xl sm:text-4xl tracking-tight" style="color:#4a1f10;">Kampoeng</span>
                        <span class="text-lg sm:text-2xl px-2 sm:px-3 py-0.5 sm:py-1 rounded-lg sm:rounded-xl -rotate-3 group-hover:rotate-0 transition-transform duration-300"
                              style="background:#4a1f10; color:#fbf4e6; box-shadow:0 6px 12px -4px rgba(74,31,16,0.55);">Ulin</span>
                    </span>
                    <span class="mt-1 sm:mt-1.5 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        <span class="text-[8px] sm:text-[11px] font-extrabold uppercase tracking-[0.35em] sm:tracking-[0.45em]" style="color:#92400e;">Cikidang</span>
                    </span>
                </span>
            </a>

            <!-- KANAN: IKON KE HALAMAN RESTOKUC -->
            <a href="{{ route('restoran.profile') }}" title="Halaman Restokuc"
               class="shrink-0 w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-[#4a1f10]/50 flex items-center justify-center hover:bg-[#4a1f10] hover:text-[#f7ecd9] hover:scale-105 transition"
               style="color:#4a1f10; background-image:none; box-shadow:none;">
                <span class="material-symbols-outlined" style="font-size:24px;">storefront</span>
            </a>
        </div>

        <!-- garis ornamen di bawah navbar -->
        <div class="w-full max-w-[1240px] mx-auto px-4 sm:px-8 lg:px-10" aria-hidden="true">
            <div class="flex items-center gap-3">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-1.5 h-1.5 rotate-45 border border-[#4a1f10]/50"></span>
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
            </div>
        </div>
    </header>

    <div class="w-full max-w-[1240px] mx-auto p-4 sm:p-8 lg:p-10 relative overflow-visible flex flex-col flex-1 space-y-6">

        <!-- SEARCH: DI ATAS CARD PAKET, MENGAMBANG SAAT SCROLL -->
        <div class="sticky top-3 z-50 w-full">
            <input type="text" x-model="search"
                   @input.debounce.400ms="if (search.trim() !== '') document.getElementById('menu').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                   @keydown.enter="document.getElementById('menu').scrollIntoView({ behavior: 'smooth', block: 'start' })"
                   placeholder="Cari menu favoritmu..."
                   autocomplete="off"
                   class="w-full h-12 sm:h-14 rounded-full border border-[#c97b3d]/60 pl-12 sm:pl-14 pr-14 text-sm sm:text-base font-medium text-[#f7ecd9] placeholder-[#f7ecd9]/60 focus:ring-2 focus:ring-[#c97b3d] focus:border-[#c97b3d] focus:outline-none"
                   style="background:#4a1f10; box-shadow: 0 8px 18px -8px rgba(74,31,16,0.6), inset 0 0 0 3px rgba(247,236,217,0.06);">
            <!-- belah ketupat penanda di kiri -->
            <span class="absolute left-5 sm:left-6 top-1/2 -translate-y-1/2 flex items-center gap-1 pointer-events-none" aria-hidden="true">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <span class="w-1.5 h-1.5 rotate-45 border border-[#f7ecd9]/60"></span>
            </span>
            <button type="button" x-show="search !== ''" x-cloak @click="search = ''"
                    class="absolute right-4 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-[#f7ecd9] hover:text-white" title="Hapus"
                    style="background-image:none; box-shadow:none;">
                <span class="material-symbols-outlined">close</span>
            </button>
            <span x-show="search === ''" class="absolute right-5 top-1/2 -translate-y-1/2 flex items-center text-[#f7ecd9] pointer-events-none">
                <span class="material-symbols-outlined">search</span>
            </span>
        </div>

        <!-- BANNER PAKET SPESIAL KELUARGA -->
        <section class="mt-0 mb-6 sm:mb-10 relative z-20" x-data="{
            cardColors: [
                'bg-[#8b2611]',
                'bg-[#4a1f10]',
                'bg-[#b8692c]',
                'bg-[#6b2a14]'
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
                        isPromo: {{ ($paket->is_promo && $paket->promo_price) ? 'true' : 'false' }},
                        oldPrice: '{{ "Rp " . number_format($paket->price, 0, ",", ".") }}',
                        url: '{{ route("restoran.show", $paket->id) }}'
                    },
                @endforeach
            ]
        }">

            @if(count($paketMenus) > 0)
                <div class="flex gap-8 overflow-x-auto scrollbar-none -mx-4 px-4 py-4 pb-8 snap-x snap-mandatory">
                    <template x-for="(paket, index) in paketList" :key="index">
                        <a :href="paket.url"
                           class="relative rounded-[1.75rem] sm:rounded-[2.25rem] overflow-hidden flex-shrink-0 snap-center group cursor-pointer text-white w-full min-w-full h-[210px] sm:h-[290px] lg:h-[340px] transition-transform duration-300 hover:scale-[1.01]"
                           :class="cardColors[index % cardColors.length]"
                           style="box-shadow: 0 14px 30px -10px rgba(74,31,16,0.6);">

                            <!-- Pola kawung batik di seluruh card -->
                            <div class="pola-kawung absolute inset-0 pointer-events-none z-0" style="opacity:.9;"></div>

                            <!-- Bingkai ganda + belah ketupat di empat sudut (seperti hero restokuc) -->
                            <div class="absolute inset-2 sm:inset-3.5 rounded-[1.3rem] sm:rounded-[1.8rem] border border-[#f7ecd9]/45 pointer-events-none z-10" aria-hidden="true"></div>
                            <span class="absolute top-[0.3rem] left-[0.3rem] sm:top-2 sm:left-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#f7ecd9] z-10" aria-hidden="true"></span>
                            <span class="absolute top-[0.3rem] right-[0.3rem] sm:top-2 sm:right-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#f7ecd9] z-10" aria-hidden="true"></span>
                            <span class="absolute bottom-[0.3rem] left-[0.3rem] sm:bottom-2 sm:left-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#f7ecd9] z-10" aria-hidden="true"></span>
                            <span class="absolute bottom-[0.3rem] right-[0.3rem] sm:bottom-2 sm:right-2 w-2.5 h-2.5 sm:w-3 sm:h-3 rotate-45 bg-[#f7ecd9] z-10" aria-hidden="true"></span>

                            <!-- Lingkaran besar di belakang piring -->
                            <div class="absolute top-1/2 -translate-y-1/2 right-[6%] w-[70%] aspect-square rounded-full border-[3px] border-white/15 pointer-events-none z-0 group-hover:scale-105 transition duration-700"></div>
                            <div class="absolute top-1/2 -translate-y-1/2 right-[-2%] w-[85%] aspect-square rounded-full border-2 border-dashed border-[#f7ecd9]/25 pointer-events-none z-0 animate-spin-slow"></div>
                            <div class="absolute -top-16 left-[38%] w-40 h-40 rounded-full pointer-events-none z-0" style="background: rgba(255,255,255,0.06);"></div>

                            <!-- Ranting daun -->
                            <svg class="animate-sway hidden sm:block absolute bottom-6 left-4 lg:left-6 w-9 h-[4.5rem] lg:w-11 lg:h-[5.5rem] text-[#f7ecd9]/20 pointer-events-none z-0" aria-hidden="true"><use href="#ranting"/></svg>

                            <!-- Tumpal tipis di dasar card -->
                            <div class="absolute bottom-0 left-0 w-full h-3 sm:h-4 pointer-events-none z-0 opacity-25"
                                @style([
                                    "background: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%23f7ecd9'/%3E%3C/svg%3E\") repeat-x 0 0 / 32px 16px;"
                                ])></div>

                            <!-- Deret belah ketupat -->
                            <div class="absolute top-5 sm:top-8 left-[42%] pointer-events-none z-0 flex gap-2 opacity-40">
                                <span class="w-2 h-2 sm:w-3 sm:h-3 rotate-45 bg-[#f7ecd9]"></span>
                                <span class="w-2 h-2 sm:w-3 sm:h-3 rotate-45 border-2 border-[#f7ecd9]"></span>
                                <span class="w-2 h-2 sm:w-3 sm:h-3 rotate-45 bg-[#f7ecd9]"></span>
                            </div>

                            <!-- Gambar piring di kanan (terpotong tepi card) -->
                            <div class="absolute top-1/2 -translate-y-1/2 -right-8 sm:-right-16 h-[120%] aspect-square z-10 pointer-events-none group-hover:scale-105 transition duration-500">
                                <img :src="paket.image || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'"
                                     class="w-full h-full object-cover rounded-full"
                                     style="box-shadow: 0 18px 30px -8px rgba(0,0,0,0.45); border: 4px solid rgba(247,236,217,0.35);"
                                     alt="Menu Paket"
                                     onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'" />
                            </div>

                            <!-- Teks kiri -->
                            <div class="relative z-20 h-full w-[52%] sm:w-[50%] pl-6 sm:pl-14 lg:pl-20 py-4 sm:py-8 flex flex-col justify-center min-h-0">
                                <div class="flex items-center gap-2 mb-1.5 sm:mb-3">
                                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                                    <span class="text-[8px] sm:text-[10px] font-extrabold uppercase tracking-[0.25em] sm:tracking-[0.3em] text-[#f7ecd9]/85">Spesial Keluarga</span>
                                    <span class="h-px w-6 sm:w-12 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                                </div>

                                <h4 class="font-extrabold uppercase leading-[1.02] line-clamp-3 break-words"
                                    :class="paket.name.length > 28
                                        ? 'text-[18px] sm:text-[32px] lg:text-[40px]'
                                        : (paket.name.length > 16
                                            ? 'text-[22px] sm:text-[42px] lg:text-[52px]'
                                            : 'text-[28px] sm:text-[52px] lg:text-[64px]')"
                                    style="font-family:'Barlow Condensed','Plus Jakarta Sans',sans-serif; text-shadow:none;"
                                    x-text="paket.name"></h4>

                                <div class="mt-1.5 sm:mt-3 flex items-center flex-wrap gap-x-2 gap-y-0.5">
                                    <span x-show="paket.isPromo" class="bg-[#f7ecd9] text-[#8b2611] font-black text-[8px] sm:text-xs px-2 py-0.5 rounded-full">PROMO</span>
                                </div>
                                <div class="mt-1 flex items-baseline flex-wrap gap-x-2">
                                    <span class="font-black text-white text-lg sm:text-3xl" style="text-shadow:none;" x-text="paket.price"></span>
                                    <span x-show="paket.isPromo" class="text-[10px] sm:text-sm text-white/70 line-through" x-text="paket.oldPrice"></span>
                                </div>

                                <span class="mt-2.5 sm:mt-5 inline-flex items-center gap-2 self-start bg-[#f7ecd9] text-[#4a1f10] font-bold text-[11px] sm:text-sm px-4 sm:px-6 py-2 sm:py-3 rounded-full group-hover:gap-3 transition-all"
                                      style="box-shadow: 0 6px 14px rgba(0,0,0,0.3);">
                                    Pesan Sekarang
                                    <span class="material-symbols-outlined text-[16px] sm:text-[20px]">arrow_forward</span>
                                </span>
                            </div>

                            <!-- Indikator titik -->
                            <div class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
                                <template x-for="(dot, dotIndex) in paketList" :key="dotIndex">
                                    <span class="rounded-full transition-all"
                                          :class="dotIndex === index ? 'w-3 h-1.5 bg-white' : 'w-1.5 h-1.5 bg-white/50'"></span>
                                </template>
                            </div>

                        </a>
                    </template>
                </div>
            @else
                <div class="w-full text-center py-8 bg-white/85 rounded-3xl border border-dashed border-[#4a1f10]/30 shadow-sm">
                    <p class="text-[#8a5a44] font-bold text-xs">Belum ada menu paket spesial keluarga yang ditambahkan.</p>
                </div>
            @endif
        </section>

        <!-- PEMISAH ORNAMEN -->
        <div class="flex items-center gap-3 relative z-20" aria-hidden="true">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/60"></span>
            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
            <span class="w-1.5 h-1.5 rotate-45 border border-[#4a1f10]/50"></span>
            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/60"></span>
        </div>

        <!-- DAFTAR MENU -->
<section id="menu" class="my-12 sm:my-20 relative z-20 scroll-mt-24"
         x-data="{
            activeCategory: 'semua',
            bar: { left: 0, width: 0 },
            barReady: false,
            sync() {
                const el = this.$root.querySelector('[data-cat=\'' + this.activeCategory + '\']');
                if (!el) { this.bar = { left: 0, width: 0 }; return; }
                this.bar = { left: el.offsetLeft, width: el.offsetWidth };
                if (!this.barReady) requestAnimationFrame(() => requestAnimationFrame(() => { this.barReady = true; }));
                const c = el.parentElement;
                c.scrollTo({ left: el.offsetLeft - c.clientWidth / 2 + el.offsetWidth / 2, behavior: 'smooth' });
            },
            searchIndex: [@foreach($menus as $m)'{{ addslashes(strtolower($m->name . ' ' . ($m->category->name ?? ''))) }}',@endforeach],
            get noResult() { const q = search.toLowerCase().trim(); return q !== '' && !this.searchIndex.some(t => t.includes(q)); }
         }">

    <svg class="animate-sway hidden xl:block absolute -left-2 top-0 w-12 h-24 text-[#4a1f10]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-8 mb-5 sm:mb-10">
        <div class="flex items-center gap-3 sm:gap-4">
            <!-- Ikon dalam lingkaran dashed berputar (pola header section restokuc) -->
            <span class="relative w-12 h-12 sm:w-16 sm:h-16 shrink-0 flex items-center justify-center" aria-hidden="true">
                <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                <span class="w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-[#4a1f10] text-[#f7ecd9] flex items-center justify-center">
                    <span class="material-symbols-outlined text-xl sm:text-2xl">restaurant</span>
                </span>
            </span>
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.3em]" style="color:#92400e;">Pilihan Kami</span>
                    <span class="h-px w-10 sm:w-16 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                </div>
                <h2 class="font-condensed text-5xl sm:text-7xl font-black text-[#4a1f10] tracking-tight leading-[0.9]" style="text-shadow:none;">Menu</h2>
            </div>
        </div>

        <!-- FILTER KATEGORI -->
        <div class="relative flex items-center justify-start sm:justify-end gap-6 sm:gap-8 overflow-x-auto scrollbar-none pb-2 text-sm sm:text-base min-w-0 w-full sm:w-auto"
             x-init="$nextTick(() => sync()); if (document.fonts) document.fonts.ready.then(() => sync())"
             x-effect="activeCategory; $nextTick(() => sync())"
             @resize.window="sync()">

            <!-- GARIS BAWAH GESER (SLIDING) -->
            <span class="absolute bottom-1 h-[3px] rounded-full pointer-events-none"
                  style="background:#c97b3d; will-change:left,width;"
                  :style="`left:${bar.left}px; width:${bar.width}px; transition:${barReady ? 'left .55s cubic-bezier(.22,1,.36,1), width .7s cubic-bezier(.22,1,.36,1)' : 'none'}`"></span>
            <button data-cat="semua" @click="activeCategory = 'semua'; search = ''"
                    class="relative pb-1.5 shrink-0 font-bold transition-colors duration-300 focus:outline-none"
                    :class="activeCategory === 'semua' ? 'text-[#4a1f10]' : 'text-[#8a5a44] hover:text-[#4a1f10]'">
                Semua
            </button>

            <button data-cat="paket" @click="activeCategory = 'paket'; search = ''"
                    class="relative pb-1.5 shrink-0 font-bold transition-colors duration-300 focus:outline-none"
                    :class="activeCategory === 'paket' ? 'text-[#4a1f10]' : 'text-[#8a5a44] hover:text-[#4a1f10]'">
                Paket
            </button>

            <button data-cat="makanan" @click="activeCategory = 'makanan'; search = ''"
                    class="relative pb-1.5 shrink-0 font-bold transition-colors duration-300 focus:outline-none"
                    :class="activeCategory === 'makanan' ? 'text-[#4a1f10]' : 'text-[#8a5a44] hover:text-[#4a1f10]'">
                Makanan
            </button>

            <button data-cat="minuman" @click="activeCategory = 'minuman'; search = ''"
                    class="relative pb-1.5 shrink-0 font-bold transition-colors duration-300 focus:outline-none"
                    :class="activeCategory === 'minuman' ? 'text-[#4a1f10]' : 'text-[#8a5a44] hover:text-[#4a1f10]'">
                Minuman
            </button>

            <button data-cat="cemilan" @click="activeCategory = 'cemilan'; search = ''"
                    class="relative pb-1.5 shrink-0 font-bold transition-colors duration-300 focus:outline-none"
                    :class="activeCategory === 'cemilan' ? 'text-[#4a1f10]' : 'text-[#8a5a44] hover:text-[#4a1f10]'">
                Cemilan
            </button>

            {{-- Kategori tambahan dari database (selain Paket, Makanan, Minuman, Cemilan) --}}
            @if(isset($categories) && count($categories) > 0)
                @foreach($categories as $category)
                    @continue(Str::contains(strtolower($category->name), ['paket', 'makan', 'minum', 'cemil', 'snack']))
                    <button data-cat="{{ $category->id }}" @click="activeCategory = '{{ $category->id }}'; search = ''"
                            class="relative pb-1.5 shrink-0 font-bold transition-colors duration-300 focus:outline-none"
                            :class="activeCategory === '{{ $category->id }}' ? 'text-[#4a1f10]' : 'text-[#8a5a44] hover:text-[#4a1f10]'">
                        {{ $category->name }}
                    </button>
                @endforeach
            @endif
        </div>
    </div>

    <!-- GRID MENU: CARD FOTO PENUH DENGAN BINGKAI ORNAMEN -->
    <div class="grid grid-cols-4 gap-1.5 pt-2 sm:grid-cols-[repeat(5,minmax(0,190px))] sm:justify-center sm:gap-3">
        @forelse($menus as $menu)
            @php
                $isPaket = (isset($menu->category) && stripos($menu->category->name, 'paket') !== false) ||
                           (isset($menu->name) && stripos($menu->name, 'paket') !== false);
                $catName = strtolower($menu->category->name ?? '');
            $isMakanan = str_contains($catName, 'makan');
            $isMinuman = str_contains($catName, 'minum');
            $isCemilan = str_contains($catName, 'cemil') || str_contains($catName, 'snack');
            @endphp

            <div data-search="{{ strtolower($menu->name . ' ' . ($menu->category->name ?? '')) }}"
                 x-show="search.trim() !== ''
                            ? $el.dataset.search.includes(search.toLowerCase().trim())
                            : (activeCategory === 'semua' ||
                               (activeCategory === 'paket' && {{ $isPaket ? 'true' : 'false' }}) ||
                               (activeCategory === 'makanan' && {{ $isMakanan ? 'true' : 'false' }}) ||
                               (activeCategory === 'minuman' && {{ $isMinuman ? 'true' : 'false' }}) ||
                               (activeCategory === 'cemilan' && {{ $isCemilan ? 'true' : 'false' }}) ||
                               String(activeCategory) === '{{ (string)$menu->resto_category_id }}')"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="w-full min-w-0">

                <a href="{{ route('restoran.show', $menu->id) }}"
                    class="group relative block w-full aspect-[3/3.9] rounded-[0.75rem] sm:rounded-[1.1rem] overflow-hidden bg-[#4a1f10] cursor-pointer"
                    @style([
                        'view-transition-name: card-box-' . $menu->id . ';',
                        'view-transition-class: card-box;',
                        'box-shadow: 0 12px 28px -8px rgba(74,31,16,0.5);'
                    ])>

                    <!-- FOTO FULL CARD -->
                    <img src="{{ $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? ''))) }}"
                        alt="{{ $menu->name }}"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        @style([
                            'view-transition-name: food-img-' . $menu->id . ';'
                        ])
                        onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=80'">

                    <!-- GRADASI COKLAT TUA DI BAWAH -->
                    <div class="absolute inset-0 pointer-events-none"
                         style="background: linear-gradient(to top, rgba(40,15,6,0.96) 0%, rgba(58,22,10,0.85) 30%, rgba(74,31,16,0.3) 50%, transparent 68%);"></div>

                    <!-- BINGKAI TIPIS KARAMEL (muncul jelas saat hover) -->
                    <div class="absolute inset-[3px] sm:inset-[5px] rounded-[0.55rem] sm:rounded-[0.85rem] border border-[#c97b3d]/50 group-hover:border-[#c97b3d] transition pointer-events-none z-10" aria-hidden="true"></div>

                    <!-- BADGE KIRI ATAS -->
                    <div class="absolute top-2 left-2 sm:top-3.5 sm:left-3.5 z-10 flex flex-wrap gap-0.5 sm:gap-1">
                        @if($isPaket)
                            <span class="bg-[#f7ecd9] text-[#4a1f10] font-black text-[5px] sm:text-[9px] px-1 sm:px-1.5 py-0.5 rounded-full">PAKET</span>
                        @endif
                        @if($menu->is_promo)
                            <span class="bg-[#8b2611] text-[#f7ecd9] font-black text-[5px] sm:text-[9px] px-1 sm:px-1.5 py-0.5 rounded-full">PROMO</span>
                        @endif
                        @if($menu->is_new)
                            <span class="bg-[#c97b3d] text-[#3b1708] font-black text-[5px] sm:text-[9px] px-1 sm:px-1.5 py-0.5 rounded-full">BARU</span>
                        @endif
                    </div>

                    <!-- TOMBOL "..." KANAN ATAS -->
                    <span class="absolute top-2 right-2 sm:top-3.5 sm:right-3.5 z-10 w-4 h-4 sm:w-6 sm:h-6 rounded-full flex items-center justify-center"
                          style="background:#f7ecd9 !important; background-image:none !important; box-shadow:0 2px 8px rgba(0,0,0,0.25);">
                        <span class="material-symbols-outlined text-[#4a1f10] text-[12px] sm:text-[18px]">more_horiz</span>
                    </span>

                    <!-- KONTEN BAWAH -->
                    <div class="absolute bottom-0 inset-x-0 z-10 p-2 sm:p-4 text-center">
                        <div class="flex items-center justify-center gap-1 sm:gap-1.5">
                            <span class="hidden sm:block w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
                            <h4 class="font-extrabold text-[#f7ecd9] text-[8px] sm:text-xs leading-tight line-clamp-1"
                                @style([
                                    'text-shadow: none;',
                                    'view-transition-name: menu-title-' . $menu->id . ';'
                                ])>{{ $menu->name }}</h4>
                            <span class="hidden sm:block w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
                        </div>

                        <div class="mt-0.5 sm:mt-2 flex items-baseline justify-center gap-1 sm:gap-2 flex-wrap">
                            @if($menu->is_promo && $menu->promo_price)
                                <span class="text-[8px] sm:text-sm font-black text-white">Rp {{ number_format($menu->promo_price, 0, ',', '.') }}</span>
                                <span class="hidden sm:inline text-[10px] text-[#f7ecd9]/60 line-through">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-[8px] sm:text-sm font-black text-white">
                                    {{ $menu->formatted_price ?? ('Rp ' . number_format($menu->price, 0, ',', '.')) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-[#8a5a44] font-bold text-sm">Belum ada menu yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
    <div x-show="noResult" x-cloak class="text-center py-12">
        <p class="text-[#8a5a44] font-bold text-sm">Menu "<span x-text="search"></span>" tidak ditemukan.</p>
    </div>
</section>


<!-- SPOTLIGHT / SAJIAN SPESIAL -->
<section class="relative z-30 my-12 sm:my-20">
    <div class="relative bg-[#fbf4e6]/70 border border-[#4a1f10]/25 rounded-3xl p-4 sm:p-8 overflow-hidden flex flex-row items-center justify-between gap-3 sm:gap-8">
        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <span class="absolute -top-2 -left-2 w-5 h-5 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
        <span class="absolute -bottom-2 -right-2 w-5 h-5 rotate-45 bg-[#4a1f10]/60" aria-hidden="true"></span>

        <!-- Siku ornamen di empat sudut -->
        <span class="absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg pointer-events-none" aria-hidden="true"></span>
        <span class="absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg pointer-events-none" aria-hidden="true"></span>
        <span class="absolute bottom-3 left-3 w-5 h-5 border-b-2 border-l-2 border-[#c97b3d] rounded-bl-lg pointer-events-none" aria-hidden="true"></span>
        <span class="absolute bottom-3 right-3 w-5 h-5 border-b-2 border-r-2 border-[#c97b3d] rounded-br-lg pointer-events-none" aria-hidden="true"></span>

        <svg class="animate-sway hidden md:block absolute right-8 bottom-4 w-9 h-[4.5rem] text-[#4a1f10]/15 pointer-events-none -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative flex-shrink-0 flex justify-start items-center z-40 ml-2 sm:ml-6">
        <div class="relative w-28 h-28 sm:w-64 sm:h-64 flex items-center justify-center">
            <!-- Ornamen lingkaran (di luar foto) -->
            <div class="absolute -inset-3 sm:-inset-5 rounded-full border-2 border-dashed border-[#c97b3d]/50 animate-spin-slow pointer-events-none"></div>
            <div class="absolute -inset-6 sm:-inset-10 rounded-full border border-[#c97b3d]/25 pointer-events-none"></div>
            <span class="absolute -top-4 sm:-top-7 left-2 w-2 h-2 sm:w-3 sm:h-3 rotate-45 bg-[#c97b3d] pointer-events-none z-10"></span>
            <span class="absolute -bottom-5 sm:-bottom-8 right-4 w-2 h-2 sm:w-2.5 sm:h-2.5 rotate-45 border-2 border-[#4a1f10]/50 pointer-events-none z-10"></span>

            <!-- Foto di dalam lingkaran: selalu bulat, mengikuti bentuk lingkaran -->
            <div class="relative w-full h-full rounded-full overflow-hidden"
                style="background: rgba(201,123,61,0.14); border: 4px solid rgba(201,123,61,0.45); box-shadow: 0 14px 28px -8px rgba(74,31,16,0.45);">
                <img src="{{ isset($setting->spotlight_image) ? (Str::startsWith($setting->spotlight_image, 'http') ? $setting->spotlight_image : asset('storage/' . $setting->spotlight_image)) : 'https://images.unsplash.com/photo-1576107232684-1279f3908594?w=600&auto=format&fit=crop&q=80' }}"
                    alt="Special Item"
                    class="absolute inset-0 w-full h-full object-cover rounded-full">
            </div>
        </div>

        <div class="relative flex-1 space-y-2 sm:space-y-4 pl-3 sm:pl-6 pr-2 sm:pr-10">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <span class="text-[10px] sm:text-xs font-black uppercase tracking-widest text-[#3b1708] bg-[#d68a4c] px-2.5 py-1 rounded-full inline-block">
                    {{ $setting->spotlight_badge ?? 'Sajikan Spesial' }}
                </span>
                <span class="h-px w-6 sm:w-14 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
            </div>
            <h2 class="text-base sm:text-3xl lg:text-4xl font-black text-[#4a1f10] leading-tight">
                {{ $setting->spotlight_title ?? 'Cemilan Khas & Minuman Segar Alam' }}
            </h2>
            <p class="text-xs sm:text-sm lg:text-base text-[#6b4a3a] leading-relaxed font-medium line-clamp-3 sm:line-clamp-none">
                {{ $setting->spotlight_description ?? 'Diolah dari bahan-bahan segar pilihan lokal Cikidang dengan racikan khas.' }}
            </p>
        </div>
    </div>
</section>


</div>
<!-- /container utama -->

<!-- Tepi tumpal: peralihan krem ke coklat -->
<div class="tumpal-atas relative z-30 mt-10" aria-hidden="true"></div>

<!-- FOOTER & SOSIAL MEDIA: PALING BAWAH HALAMAN -->
<footer class="relative z-30 w-full bg-[#4a1f10] pt-10 pb-8 px-4 space-y-4 overflow-hidden">

    <!-- ornamen footer -->
    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <!-- Siluet perbukitan -->
    <svg class="absolute bottom-0 left-0 w-full h-20 sm:h-28 pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#f7ecd9" fill-opacity="0.06" d="M0,120V70C120,30 220,20 340,50C460,80 540,10 680,20C820,30 900,90 1040,70C1180,50 1300,10 1440,40V120Z"/>
        <path fill="#c97b3d" fill-opacity="0.10" d="M0,120V95C160,70 300,65 460,85C620,105 760,60 920,70C1080,80 1260,110 1440,80V120Z"/>
    </svg>

    <svg class="animate-sway hidden md:block absolute left-6 lg:left-16 bottom-4 w-10 h-20 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
    <svg class="animate-sway hidden md:block absolute right-6 lg:right-16 bottom-4 w-10 h-20 text-[#f7ecd9]/15 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

    <div class="absolute -bottom-14 -right-10 w-40 h-40 rounded-full border-4 border-[#c97b3d]/25 pointer-events-none"></div>

    <div class="relative flex items-center justify-center gap-2" aria-hidden="true">
        <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-transparent to-[#c97b3d]/70"></span>
        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
        <span class="w-2 h-2 rotate-45 bg-[#d68a4c]"></span>
        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
        <span class="h-px w-10 sm:w-20 bg-gradient-to-l from-transparent to-[#c97b3d]/70"></span>
    </div>

    <div class="relative text-center">
        <h3 class="font-condensed text-xl sm:text-2xl font-bold text-[#f7ecd9]">Kampoeng Ulin Cikidang</h3>
        <p class="font-bold text-xs sm:text-sm text-[#f7ecd9]/80 max-w-sm mx-auto leading-tight mt-1">
            Cita rasa segar Nusantara khas Kampoeng Ulin Cikidang
        </p>
    </div>

    <div class="relative w-full max-w-xs mx-auto flex justify-center items-center gap-3 py-2">

        <a href="https://wa.me/6285694052034?text=Halo%20Kampoeng%20Ulin%2C%20saya%20ingin%20bertanya%20dan%20memesan%20menu." target="_blank" rel="noopener noreferrer"
           class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="WhatsApp"
           style="background-image:none; box-shadow:none;">
            <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
        </a>

        <a href="https://www.instagram.com/kampoengulincikidang/" target="_blank" rel="noopener noreferrer"
           class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="Instagram"
           style="background-image:none; box-shadow:none;">
            <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
            </svg>
        </a>

        <a href="https://www.tiktok.com/@kampoengulincikidang" target="_blank" rel="noopener noreferrer"
           class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="TikTok"
           style="background-image:none; box-shadow:none;">
            <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.98-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.67 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.82.57-1.31 1.56-1.3 2.56.01 1.01.55 1.97 1.4 2.48.98.58 2.22.61 3.2.06.87-.48 1.42-1.41 1.45-2.41.03-3.39.01-6.78.02-10.17z"/>
            </svg>
        </a>

        <a href="https://www.facebook.com/p/Kampoeng-Ulin-Cikidang-61590404206688/" target="_blank" rel="noopener noreferrer"
           class="group w-10 h-10 rounded-full border border-[#f7ecd9]/40 flex items-center justify-center hover:bg-[#f7ecd9] transition" title="Facebook"
           style="background-image:none; box-shadow:none;">
            <svg class="w-4 h-4 fill-current text-[#f7ecd9] group-hover:text-[#4a1f10] transition" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
        </a>

    </div>

    <div class="relative text-center pt-2 pb-2 sm:pb-8">
        <span class="text-[10px] font-bold text-[#f7ecd9] bg-white/10 px-3 py-1 rounded-full border border-white/20">
            Created by Kampoeng Ulin
        </span>
    </div>

</footer>

</body>
</html>