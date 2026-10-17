<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Admin Resto Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet"/>

    <noscript><style>.hero-in { opacity: 1 !important; animation: none !important; }</style></noscript>

    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
            --emas: #e9a867;
        }

        html { -webkit-text-size-adjust: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fbf4e6;
            color: #3a1a0e;
        }
        .font-ticket { font-family: 'Barlow Condensed', sans-serif; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; text-transform: none; }

        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
        .custom-scrollbar::-webkit-scrollbar { width: 7px; height: 7px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(74, 31, 16, 0.05); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(201, 123, 61, 0.55); border-radius: 8px; }

        [x-cloak] { display: none !important; }

        /* ========== KOMPONEN ========== */
        .card-clean {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            border: 1px solid rgba(201, 123, 61, 0.5);
            box-shadow: 0 18px 40px -22px rgba(74, 31, 16, 0.45);
        }
        .modal-card {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            border: 1px solid rgba(201, 123, 61, 0.55);
            box-shadow: 0 35px 70px -18px rgba(74, 31, 16, 0.5);
        }
        .field {
            width: 100%; padding: .7rem .95rem; border-radius: 1rem; font-size: .8rem; font-weight: 600;
            background: #fff; border: 1px solid rgba(201, 123, 61, .45); color: #3a1a0e;
            transition: border-color .15s, box-shadow .15s;
        }
        .field:focus { outline: none; border-color: #4a1f10; box-shadow: 0 0 0 3px rgba(201, 123, 61, .25); }
        .lbl { display: block; font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: #8b2611; margin-bottom: .3rem; }

        .chip {
            display: inline-flex; align-items: center; gap: .45rem; padding: .5rem .9rem; border-radius: 9999px;
            font-size: .72rem; font-weight: 800; white-space: nowrap; border: 1px solid rgba(74, 31, 16, .25);
            color: #4a1f10; background: rgba(251, 244, 230, .9);
            transition: all .25s cubic-bezier(.22, 1, .36, 1); cursor: pointer;
        }
        .chip:hover { border-color: #c97b3d; transform: translateY(-2px); }
        .chip.on { background: #4a1f10; color: #f7ecd9; border-color: #c97b3d; box-shadow: 0 10px 18px -10px rgba(74, 31, 16, .7); }

        .stat-card { transition: transform .3s cubic-bezier(.22, 1, .36, 1), box-shadow .3s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 22px 34px -18px rgba(74, 31, 16, .55); }

        .btn-bata { background: #8b2611; color: #fff; transition: background .2s, transform .2s, box-shadow .2s; box-shadow: 0 12px 22px -10px rgba(139, 38, 17, .6); }
        .btn-bata:hover { background: #6d1c0b; transform: translateY(-2px); }
        .btn-karamel { background: #c97b3d; color: #2a0f07; transition: background .2s, transform .2s, box-shadow .2s; box-shadow: 0 12px 22px -10px rgba(0, 0, 0, .5); }
        .btn-karamel:hover { background: #f7ecd9; transform: translateY(-2px); }

        /* ===== TABEL ELEGAN ===== */
        .menu-table { width: 100%; border-collapse: separate; border-spacing: 0 .5rem; }
        .menu-table thead th {
            background: #4a1f10; color: #f7ecd9; font-family: 'Barlow Condensed', sans-serif; font-weight: 800;
            letter-spacing: .1em; text-transform: uppercase; font-size: .78rem; padding: .85rem 1rem; text-align: left;
        }
        .menu-table thead th:first-child { border-radius: 1rem 0 0 1rem; }
        .menu-table thead th:last-child { border-radius: 0 1rem 1rem 0; }
        .menu-table tbody td {
            padding: .8rem 1rem; vertical-align: middle; background: rgba(255, 255, 255, .85);
            border-top: 1px solid rgba(74, 31, 16, .1); border-bottom: 1px solid rgba(74, 31, 16, .1);
            transition: background .2s;
        }
        .menu-table tbody td:first-child { border-left: 1px solid rgba(74, 31, 16, .1); border-radius: 1.1rem 0 0 1.1rem; position: relative; }
        .menu-table tbody td:last-child { border-right: 1px solid rgba(74, 31, 16, .1); border-radius: 0 1.1rem 1.1rem 0; }
        .menu-table tbody tr:hover td { background: #f7ecd9; }
        .menu-table tbody tr:hover td:first-child::before { top: 0; bottom: 0; }
        .menu-table tbody td:first-child::before {
            content: ''; position: absolute; left: 0; top: 18%; bottom: 18%; width: 4px; border-radius: 0 4px 4px 0;
            background: #c97b3d; transition: top .25s, bottom .25s;
        }

        .thumb { transition: transform .35s cubic-bezier(.22, 1, .36, 1); }
        .thumb-wrap:hover .thumb { transform: scale(1.12) rotate(-2deg); }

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
        .tumpal-krem {
            height: 14px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%23f7ecd9'/%3E%3C/svg%3E") repeat-x 0 0 / 28px 14px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }
        .gold-line {
            height: 3px;
            background: linear-gradient(90deg, transparent, #c97b3d, #e9a867, #c97b3d, transparent);
            background-size: 200% 100%;
            animation: shimmer 4s linear infinite;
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
        @keyframes heroIn {
            0% { opacity: 0; transform: translateY(22px); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        @keyframes pulseDiamond {
            0%, 100% { transform: rotate(45deg) scale(1); opacity: 1; }
            50% { transform: rotate(45deg) scale(1.5); opacity: .6; }
        }
        @keyframes leafFloat1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(10deg); }
        }
        @keyframes leafFloat2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(-12deg); }
        }

        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-spin-mid { animation: spinSlow 18s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .pulse-diamond { animation: pulseDiamond 1.8s ease-in-out infinite; }
        .animate-leaf-1 { animation: leafFloat1 5s ease-in-out infinite; }
        .animate-leaf-2 { animation: leafFloat2 7s ease-in-out infinite; }
        .hero-in { opacity: 0; animation: heroIn .8s cubic-bezier(.22, 1, .36, 1) forwards; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-spin-mid, .animate-bob, .animate-sway, .pulse-diamond, .gold-line, .animate-leaf-1, .animate-leaf-2 { animation: none !important; }
            .hero-in { opacity: 1; transform: none; animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
@php
    // Daftar menu (mendukung koleksi biasa maupun paginator)
    $menuList = ($menus instanceof \Illuminate\Contracts\Pagination\Paginator) ? collect($menus->items()) : collect($menus);
    $categoryList = collect($categories ?? []);

    $rows = $menuList->map(function ($menu) {
        $ingredients = is_array($menu->ingredients) ? implode(', ', $menu->ingredients) : (string) $menu->ingredients;
        $imageUrl = Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image);
        $flags = trim(($menu->is_promo ? 'promo ' : '') . ($menu->is_new ? 'new ' : '') . ($menu->is_available ? 'tersedia' : 'habis'));

        return [
            'menu'  => $menu,
            'image' => $imageUrl,
            'flags' => $flags,
            'search' => strtolower($menu->name . ' ' . ($menu->category->name ?? '')),
            'edit'  => [
                'id'                => (string) $menu->id,
                'resto_category_id' => (string) $menu->resto_category_id,
                'name'              => (string) $menu->name,
                'description'       => (string) $menu->description,
                'ingredients_input' => $ingredients,
                'price'             => (string) $menu->price,
                'promo_price'       => (string) $menu->promo_price,
                'is_promo'          => (bool) $menu->is_promo,
                'is_new'            => (bool) $menu->is_new,
                'is_available'      => (bool) $menu->is_available,
                'image_url'         => $imageUrl,
                'update_url'        => route('admin.resto.menu.update', $menu->id),
            ],
        ];
    })->values();

    $stats = [
        'total'     => $rows->count(),
        'promo'     => $menuList->where('is_promo', true)->count(),
        'new'       => $menuList->where('is_new', true)->count(),
        'available' => $menuList->where('is_available', true)->count(),
    ];

    $filterItems = $rows->map(fn($r) => ['c' => (string) $r['menu']->resto_category_id, 'f' => $r['flags'], 't' => $r['search']])->values();
@endphp
<body x-data="{ 
        sidebarOpen: false, openModal: false, openEditModal: false, editData: {}, searchQuery: '',
        cat: 'all', st: 'all',
        items: {{ json_encode($filterItems) }},
        show(c, f, t) {
            return (this.cat === 'all' || this.cat === c)
                && (this.st === 'all' || (' ' + f + ' ').includes(' ' + this.st + ' '))
                && (this.searchQuery.trim() === '' || t.includes(this.searchQuery.toLowerCase().trim()));
        },
        get visible() { return this.items.filter(i => this.show(i.c, i.f, i.t)).length; }
    }" class="min-h-screen text-stone-900 relative overflow-x-hidden p-2 sm:p-4 lg:p-6">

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

    {{-- ORNAMEN LATAR HALAMAN (di belakang konten, termasuk daun dekorasi) --}}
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
        <span class="animate-bob absolute top-[20%] left-[40%] w-3 h-3 bg-[#c97b3d]/40"></span>
        <span class="animate-bob absolute top-[62%] right-[30%] w-2.5 h-2.5 border-2 border-[#4a1f10]/25" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[85%] left-[55%] w-3 h-3 bg-[#4a1f10]/20" style="animation-delay:2s;"></span>

        {{-- Daun dekorasi di sudut layar --}}
        <img src="{{ asset('images/leaf-1.png') }}" alt="" class="absolute -top-4 -left-4 sm:-top-6 sm:-left-6 w-16 h-16 sm:w-24 sm:h-24 object-contain -rotate-45 animate-leaf-1 drop-shadow-lg opacity-90" onerror="this.style.display='none'">
        <img src="{{ asset('images/leaf-2.png') }}" alt="" class="absolute top-4 right-4 sm:right-8 w-10 h-10 sm:w-14 sm:h-14 object-contain rotate-45 animate-leaf-2 drop-shadow-md opacity-90" onerror="this.style.display='none'">
        <img src="{{ asset('images/leaf-4.png') }}" alt="" class="absolute bottom-16 -right-5 sm:-right-8 w-14 h-14 sm:w-20 sm:h-20 object-contain animate-leaf-2 drop-shadow-lg opacity-90" onerror="this.style.display='none'">
        <img src="{{ asset('images/leaf-5.png') }}" alt="" class="absolute bottom-20 -left-5 sm:-left-8 w-14 h-14 sm:w-20 sm:h-20 object-contain rotate-12 animate-leaf-1 drop-shadow-lg opacity-90" onerror="this.style.display='none'">
    </div>

    <!-- MAIN CONTAINER FULL LAYAR & MENYATU DENGAN BACKGROUND -->
    <div class="w-full min-h-[92vh] mx-auto relative overflow-visible flex flex-col lg:flex-row gap-5 z-20">

        <!-- 📱 TOPBAR / NAVBAR HP -->
        <header class="lg:hidden relative overflow-hidden rounded-2xl p-3.5 flex justify-between items-center shadow-lg z-30 bg-[#4a1f10] text-[#f7ecd9]">
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <div class="relative flex items-center gap-2.5">
                <span class="relative w-9 h-9 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <span class="font-condensed font-black text-xl leading-[0.9]">Kampoeng <span class="text-[#e9a867]">Ulin</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" aria-label="Menu" class="relative px-3.5 py-2 min-h-[44px] rounded-full border border-[#c97b3d]/70 text-[#f7ecd9] hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition cursor-pointer flex items-center gap-1.5 text-xs font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
            </button>
        </header>

        <!-- 📑 SIDEBAR TERPUSAT -->
        @include('admin.sidebar')

        <!-- Overlay Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-[#2a0f07]/50 backdrop-blur-sm z-40 lg:hidden"></div>

        <!-- 💻 MAIN CONTENT -->
        <main class="flex-1 min-w-0 flex flex-col gap-4 sm:gap-5 w-full z-20">

            <!-- HEADER PAGE -->
            <div class="hero-in relative overflow-hidden rounded-[1.75rem] sm:rounded-[2.25rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl" style="animation-delay:.1s;">
                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full border border-dashed border-[#f7ecd9]/25 animate-spin-slow pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-12 -right-12 w-44 h-44 rounded-full border border-[#c97b3d]/40 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-24 -left-20 w-64 h-64 rounded-full pointer-events-none" style="background: rgba(201,123,61,.12);" aria-hidden="true"></div>
                <svg class="animate-sway hidden md:block absolute right-10 bottom-4 w-12 h-24 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <span class="absolute top-4 left-4 w-6 h-6 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-xl" aria-hidden="true"></span>
                <span class="absolute top-4 right-4 w-6 h-6 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-xl" aria-hidden="true"></span>
                <div class="gold-line absolute top-0 inset-x-0" aria-hidden="true"></div>

                <div class="relative px-6 sm:px-10 py-8 sm:py-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex flex-col gap-2.5 min-w-0">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                            <span class="bg-[#c97b3d] text-[#2a0f07] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-[0.2em]">Manajemen Restoran</span>
                            <span class="h-px w-12 bg-gradient-to-r from-[#c97b3d] to-transparent hidden sm:block"></span>
                        </div>
                        <h1 class="font-condensed font-black leading-[0.92] text-[#f7ecd9]" style="font-size: clamp(2rem, 5.5vw, 3.6rem);">
                            Kelola Daftar
                            <span class="block font-script font-medium text-[#e9a867] normal-case" style="font-size:.8em;">Menu Resto</span>
                        </h1>
                        <p class="text-xs sm:text-sm font-medium text-[#f7ecd9]/75 max-w-2xl leading-relaxed">Kelola foto, nama, harga, dan rincian menu restoran secara real-time</p>

                        <!-- PENCARIAN MENU -->
                        <div class="relative w-full max-w-md mt-2">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-[#e9a867] pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" x-model="searchQuery" placeholder="Cari nama menu atau kategori..." autocomplete="off"
                                   class="w-full h-12 rounded-full pl-11 pr-11 text-sm font-medium text-[#f7ecd9] placeholder-[#f7ecd9]/55 bg-[#f7ecd9]/10 backdrop-blur-sm border border-[#c97b3d]/60 focus:outline-none focus:ring-2 focus:ring-[#c97b3d] focus:bg-[#f7ecd9]/15 transition">
                            <button type="button" x-show="searchQuery !== ''" x-cloak @click="searchQuery = ''" aria-label="Hapus pencarian" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-[#f7ecd9]/80 hover:text-white cursor-pointer">✕</button>
                        </div>
                    </div>

                    <button @click="openModal = true" class="btn-karamel w-full lg:w-auto px-7 py-3.5 min-h-[48px] rounded-full font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2.5 shrink-0 cursor-pointer group">
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Menu Baru</span>
                    </button>
                </div>
                <div class="tumpal-krem opacity-25" aria-hidden="true"></div>
            </div>

            @if(session('success'))
                <div class="hero-in p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs sm:text-sm font-bold flex items-center gap-2.5">
                    <span class="w-2 h-2 rotate-45 bg-emerald-500 shrink-0"></span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- 📊 KARTU STATISTIK -->
            <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
                @foreach ([
                    ['Total Menu', $stats['total'], 'M12 6v6m0 0v6m0-6h6m-6 0H6', true],
                    ['Menu Promo', $stats['promo'], 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z', false],
                    ['Varian Baru', $stats['new'], 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', false],
                    ['Tersedia', $stats['available'], 'M5 13l4 4L19 7', false],
                ] as $i => [$label, $num, $path, $dark])
                    <div class="stat-card hero-in relative overflow-hidden rounded-[1.5rem] p-4 sm:p-5 {{ $dark ? 'bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d]/60' : 'card-clean' }}" style="animation-delay: {{ .15 + $i * .08 }}s;">
                        <div class="{{ $dark ? 'pola-kawung' : 'pola-kawung-gelap' }} absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <div class="relative flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="block font-ticket font-black text-4xl sm:text-5xl leading-none {{ $dark ? 'text-[#e9a867]' : 'text-[#4a1f10]' }}"><span data-count="{{ $num }}">{{ $num }}</span></span>
                                <span class="block text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider mt-1.5 {{ $dark ? 'text-[#f7ecd9]/75' : 'text-[#8a5a44]' }}">{{ $label }}</span>
                            </div>
                            <span class="relative w-12 h-12 shrink-0 flex items-center justify-center">
                                <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                <span class="w-9 h-9 rounded-full flex items-center justify-center {{ $dark ? 'bg-[#c97b3d] text-[#2a0f07]' : 'bg-[#4a1f10] text-[#e9a867]' }}">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                                </span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- FILTER KATEGORI & STATUS -->
            <div class="hero-in card-clean relative rounded-[1.5rem] sm:rounded-[2rem] p-4 sm:p-5 space-y-3" style="animation-delay:.45s;">
                <div class="pola-kawung-gelap absolute inset-0 rounded-[inherit] pointer-events-none" aria-hidden="true"></div>
                <div class="relative flex items-center gap-2 overflow-x-auto scrollbar-none pb-1">
                    <span class="hidden sm:flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#8b2611] shrink-0 pr-1"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Kategori</span>
                    <button type="button" class="chip" :class="cat === 'all' ? 'on' : ''" @click="cat = 'all'">Semua</button>
                    @foreach($categoryList as $cat)
                        <button type="button" class="chip" :class="cat === '{{ $cat->id }}' ? 'on' : ''" @click="cat = '{{ $cat->id }}'">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2 overflow-x-auto scrollbar-none pb-1">
                        <span class="hidden sm:flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#8b2611] shrink-0 pr-1"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Status</span>
                        <button type="button" class="chip" :class="st === 'all' ? 'on' : ''" @click="st = 'all'">Semua</button>
                        <button type="button" class="chip" :class="st === 'promo' ? 'on' : ''" @click="st = 'promo'">Promo</button>
                        <button type="button" class="chip" :class="st === 'new' ? 'on' : ''" @click="st = 'new'">Baru</button>
                        <button type="button" class="chip" :class="st === 'tersedia' ? 'on' : ''" @click="st = 'tersedia'">Tersedia</button>
                        <button type="button" class="chip" :class="st === 'habis' ? 'on' : ''" @click="st = 'habis'">Habis</button>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] font-bold text-[#8a5a44] shrink-0">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        Menampilkan <span class="text-[#4a1f10] font-ticket text-lg leading-none" x-text="visible"></span> dari {{ $stats['total'] }} menu
                    </div>
                </div>
            </div>

            <!-- DAFTAR MENU RESTO -->
            <div class="hero-in card-clean relative rounded-[1.75rem] sm:rounded-[2.25rem] flex-1 flex flex-col overflow-hidden" style="animation-delay:.55s;">
                <div class="gold-line" aria-hidden="true"></div>
                <span class="absolute top-4 left-4 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg pointer-events-none z-10" aria-hidden="true"></span>
                <span class="absolute top-4 right-4 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg pointer-events-none z-10" aria-hidden="true"></span>

                {{-- TABEL (desktop) --}}
                <div class="hidden md:block overflow-x-auto custom-scrollbar p-4 sm:p-6 pt-8">
                    <table class="menu-table min-w-[720px]">
                        <thead>
                            <tr>
                                <th class="w-14 text-center">No</th>
                                <th class="w-24">Foto</th>
                                <th>Nama Menu</th>
                                <th>Harga</th>
                                <th class="text-center">Status</th>
                                <th class="text-center w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $r)
                                @php $menu = $r['menu']; @endphp
                                <tr data-cat="{{ $menu->resto_category_id }}" data-flags="{{ $r['flags'] }}" data-search="{{ e($r['search']) }}"
                                    x-show="show($el.dataset.cat, $el.dataset.flags, $el.dataset.search)"
                                    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                                    <td class="text-center font-ticket font-black text-lg text-[#8a5a44]">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="thumb-wrap w-14 h-14 sm:w-16 sm:h-16 rounded-2xl overflow-hidden border-2 border-[#c97b3d]/60 shadow-md bg-[#efdcc0]">
                                            <img src="{{ $r['image'] }}" alt="{{ $menu->name }}" class="thumb w-full h-full object-cover"
                                                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-extrabold text-[#4a1f10] text-sm sm:text-base leading-tight">{{ $menu->name }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                            <span class="text-[10px] font-extrabold text-[#8b2611] bg-[#f7ecd9] border border-[#c97b3d]/50 px-2 py-0.5 rounded-full">{{ $menu->category->name ?? 'Tanpa Kategori' }}</span>
                                            @if($menu->is_promo)<span class="text-[9px] font-black bg-[#8b2611] text-[#f7ecd9] px-2 py-0.5 rounded-full">PROMO</span>@endif
                                            @if($menu->is_new)<span class="text-[9px] font-black bg-[#c97b3d] text-[#2a0f07] px-2 py-0.5 rounded-full">BARU</span>@endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($menu->is_promo && $menu->promo_price)
                                            <span class="text-[10px] sm:text-xs text-stone-400 line-through block">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                            <div class="font-ticket font-black text-[#8b2611] text-xl leading-none">Rp {{ number_format($menu->promo_price, 0, ',', '.') }}</div>
                                        @else
                                            <div class="font-ticket font-black text-[#4a1f10] text-xl leading-none">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($menu->is_available)
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-black px-3 py-1 rounded-full border border-emerald-300"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>TERSEDIA</span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 bg-stone-200 text-stone-600 text-[10px] font-black px-3 py-1 rounded-full border border-stone-300"><span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>HABIS</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol Edit -->
                                            <button type="button"
                                                @click="editData = {{ json_encode($r['edit']) }}; openEditModal = true;"
                                                class="bg-[#f7ecd9] text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] border border-[#c97b3d]/60 px-3.5 py-2 min-h-[38px] rounded-full text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                <span>Edit</span>
                                            </button>

                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('admin.resto.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white border border-rose-200 px-3.5 py-2 min-h-[38px] rounded-full text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- KARTU (mobile) --}}
                <div class="md:hidden p-3 sm:p-5 pt-8 grid grid-cols-1 xs:grid-cols-1 gap-3.5">
                    @foreach($rows as $r)
                        @php $menu = $r['menu']; @endphp
                        <div data-cat="{{ $menu->resto_category_id }}" data-flags="{{ $r['flags'] }}" data-search="{{ e($r['search']) }}"
                             x-show="show($el.dataset.cat, $el.dataset.flags, $el.dataset.search)"
                             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                             class="relative overflow-hidden rounded-[1.5rem] border border-[#c97b3d]/40 bg-[#fbf4e6] shadow-sm">
                            <span class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#c97b3d]" aria-hidden="true"></span>
                            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                            <div class="relative p-4 pl-5 space-y-3">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-20 h-20 shrink-0 rounded-2xl overflow-hidden border-2 border-[#c97b3d]/60 shadow-md bg-[#efdcc0]">
                                        <img src="{{ $r['image'] }}" alt="{{ $menu->name }}" class="w-full h-full object-cover"
                                             onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-extrabold text-[#4a1f10] text-base leading-tight">{{ $menu->name }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                            <span class="text-[10px] font-extrabold text-[#8b2611] bg-[#f7ecd9] border border-[#c97b3d]/50 px-2 py-0.5 rounded-full">{{ $menu->category->name ?? 'Tanpa Kategori' }}</span>
                                            @if($menu->is_promo)<span class="text-[9px] font-black bg-[#8b2611] text-[#f7ecd9] px-2 py-0.5 rounded-full">PROMO</span>@endif
                                            @if($menu->is_new)<span class="text-[9px] font-black bg-[#c97b3d] text-[#2a0f07] px-2 py-0.5 rounded-full">BARU</span>@endif
                                        </div>
                                        <div class="mt-2">
                                            @if($menu->is_promo && $menu->promo_price)
                                                <span class="text-[10px] text-stone-400 line-through mr-1.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                                <span class="font-ticket font-black text-[#8b2611] text-xl leading-none">Rp {{ number_format($menu->promo_price, 0, ',', '.') }}</span>
                                            @else
                                                <span class="font-ticket font-black text-[#4a1f10] text-xl leading-none">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2" aria-hidden="true">
                                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-l from-[#c97b3d]/60 to-transparent"></span>
                                </div>

                                <div class="flex items-center justify-between gap-2">
                                    @if($menu->is_available)
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 text-[10px] font-black px-3 py-1 rounded-full border border-emerald-300"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>TERSEDIA</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-stone-200 text-stone-600 text-[10px] font-black px-3 py-1 rounded-full border border-stone-300"><span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>HABIS</span>
                                    @endif

                                    <div class="flex items-center gap-2">
                                        <button type="button"
                                            @click="editData = {{ json_encode($r['edit']) }}; openEditModal = true;"
                                            class="bg-[#f7ecd9] text-[#4a1f10] border border-[#c97b3d]/60 px-4 py-2 min-h-[40px] rounded-full text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </button>
                                        <form action="{{ route('admin.resto.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-50 text-rose-600 border border-rose-200 px-4 py-2 min-h-[40px] rounded-full text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Belum ada menu sama sekali --}}
                @if($rows->isEmpty())
                    <div class="text-center py-14 px-4 text-[#8a5a44] text-sm italic">Belum ada menu restoran. Klik "Tambah Menu Baru" untuk memulai.</div>
                @else
                    {{-- Tidak ada hasil setelah filter/pencarian --}}
                    <div x-show="visible === 0" x-cloak class="text-center py-12 px-4 space-y-3">
                        <div class="relative w-20 h-20 mx-auto flex items-center justify-center">
                            <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d] animate-spin-mid" aria-hidden="true"></span>
                            <span class="w-12 h-12 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                        </div>
                        <p class="font-condensed font-black text-2xl text-[#4a1f10] leading-none">Menu tidak ditemukan</p>
                        <p class="text-xs text-[#8a5a44]">Coba ubah kata kunci pencarian atau pilih filter lain.</p>
                        <button type="button" @click="searchQuery = ''; cat = 'all'; st = 'all'" class="btn-bata inline-flex items-center gap-2 px-6 py-2.5 min-h-[44px] rounded-full text-xs font-bold uppercase tracking-wider cursor-pointer">Atur Ulang Filter</button>
                    </div>
                @endif

                <div class="tumpal-bawah mt-auto" aria-hidden="true"></div>
            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH MENU BARU -->
    <div x-show="openModal" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @keydown.escape.window="openModal = false"
         class="fixed inset-0 bg-[#2a0f07]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 z-50 overflow-y-auto">
        <div class="modal-card relative rounded-[2rem] max-w-lg w-full p-5 sm:p-8 my-auto overflow-hidden">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

            <div class="relative flex justify-between items-start gap-3 mb-5 pt-2 pb-4 border-b border-[#4a1f10]/15">
                <div>
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Menu Baru</span></div>
                    <h2 class="font-condensed font-black text-3xl text-[#4a1f10] leading-none mt-1">Tambah Menu Baru</h2>
                    <p class="text-xs text-[#8a5a44] font-medium mt-1">Lengkapi rincian sajian hidangan restoran</p>
                </div>
                <button @click="openModal = false" aria-label="Tutup" class="w-9 h-9 shrink-0 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] flex items-center justify-center font-bold text-sm transition cursor-pointer">✕</button>
            </div>

            <form action="{{ route('admin.resto.menu.store') }}" method="POST" enctype="multipart/form-data" class="relative space-y-4">
                @csrf
                <div>
                    <label class="lbl">Kategori Menu</label>
                    <select name="resto_category_id" required class="field">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="lbl">Nama Menu</label>
                    <input type="text" name="name" required placeholder="Contoh: Nasi Goreng Spesial" class="field">
                </div>

                <div>
                    <label class="lbl">Deskripsi Ringkas</label>
                    <textarea name="description" rows="2" placeholder="Hidangan lezat khas Nusantara..." class="field resize-none font-medium"></textarea>
                </div>

                <div>
                    <label class="lbl">Bahan Utama (Pisahkan dengan Koma)</label>
                    <input type="text" name="ingredients_input" placeholder="Contoh: Ayam, Telur, Bawang Merah, Rempah" class="field">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="lbl">Harga Normal (Rp)</label>
                        <input type="number" name="price" required placeholder="25000" class="field">
                    </div>
                    <div>
                        <label class="lbl">Harga Promo (Opsional)</label>
                        <input type="number" name="promo_price" placeholder="20000" class="field">
                    </div>
                </div>

                <div x-data="{ prev: null }">
                    <label class="lbl">Upload Foto Menu</label>
                    <div class="flex items-center gap-3 p-3 rounded-2xl border-2 border-dashed border-[#c97b3d]/60 bg-white/80 hover:border-[#4a1f10] transition">
                        <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden border border-[#c97b3d]/50 bg-[#f1e3cc] flex items-center justify-center text-[#c97b3d]">
                            <template x-if="prev"><img :src="prev" class="w-full h-full object-cover" alt="Pratinjau"></template>
                            <template x-if="!prev"><svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></template>
                        </div>
                        <input type="file" name="image" accept="image/*" required
                               @change="const f = $event.target.files[0]; prev = f ? URL.createObjectURL(f) : null"
                               class="min-w-0 flex-1 text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#4a1f10] file:text-[#e9a867] hover:file:bg-[#6b2a14] cursor-pointer">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <label class="cursor-pointer">
                        <input type="checkbox" name="is_promo" value="1" class="peer sr-only">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#4a1f10]/25 bg-white text-xs font-bold text-[#4a1f10] transition peer-checked:bg-[#8b2611] peer-checked:text-[#f7ecd9] peer-checked:border-[#8b2611] peer-focus-visible:ring-2 peer-focus-visible:ring-[#c97b3d]"><span class="w-1.5 h-1.5 rotate-45 bg-current"></span>Status Promo</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="is_new" value="1" class="peer sr-only">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#4a1f10]/25 bg-white text-xs font-bold text-[#4a1f10] transition peer-checked:bg-[#c97b3d] peer-checked:text-[#2a0f07] peer-checked:border-[#c97b3d] peer-focus-visible:ring-2 peer-focus-visible:ring-[#c97b3d]"><span class="w-1.5 h-1.5 rotate-45 bg-current"></span>Varian Baru</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" checked class="peer sr-only">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#4a1f10]/25 bg-white text-xs font-bold text-[#4a1f10] transition peer-checked:bg-[#4a1f10] peer-checked:text-[#f7ecd9] peer-checked:border-[#4a1f10] peer-focus-visible:ring-2 peer-focus-visible:ring-[#c97b3d]"><span class="w-1.5 h-1.5 rotate-45 bg-current"></span>Tersedia</span>
                    </label>
                </div>

                <div class="flex justify-end gap-2.5 pt-4 border-t border-[#4a1f10]/15">
                    <button type="button" @click="openModal = false" class="px-5 py-3 min-h-[44px] bg-[#f1e3cc] hover:bg-[#e6d3b3] text-[#4a1f10] rounded-full text-xs font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="btn-bata px-6 py-3 min-h-[44px] rounded-full text-xs font-bold cursor-pointer">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MENU -->
    <div x-show="openEditModal" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @keydown.escape.window="openEditModal = false"
         class="fixed inset-0 bg-[#2a0f07]/60 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 z-50 overflow-y-auto">
        <div class="modal-card relative rounded-[2rem] max-w-lg w-full p-5 sm:p-8 my-auto overflow-hidden">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

            <div class="relative flex justify-between items-start gap-3 mb-5 pt-2 pb-4 border-b border-[#4a1f10]/15">
                <div>
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Pembaruan</span></div>
                    <h2 class="font-condensed font-black text-3xl text-[#4a1f10] leading-none mt-1">Edit Menu</h2>
                    <p class="text-xs text-[#8a5a44] font-medium mt-1">Perbarui rincian hidangan restoran</p>
                </div>
                <button @click="openEditModal = false" aria-label="Tutup" class="w-9 h-9 shrink-0 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] flex items-center justify-center font-bold text-sm transition cursor-pointer">✕</button>
            </div>

            <form :action="editData.update_url" method="POST" enctype="multipart/form-data" class="relative space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="lbl">Kategori Menu</label>
                    <select name="resto_category_id" x-model="editData.resto_category_id" required class="field">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="lbl">Nama Menu</label>
                    <input type="text" name="name" x-model="editData.name" required class="field">
                </div>

                <div>
                    <label class="lbl">Deskripsi Ringkas</label>
                    <textarea name="description" x-model="editData.description" rows="2" class="field resize-none font-medium"></textarea>
                </div>

                <div>
                    <label class="lbl">Bahan Utama (Pisahkan dengan Koma)</label>
                    <input type="text" name="ingredients_input" x-model="editData.ingredients_input" class="field">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="lbl">Harga Normal (Rp)</label>
                        <input type="number" name="price" x-model="editData.price" required class="field">
                    </div>
                    <div>
                        <label class="lbl">Harga Promo (Opsional)</label>
                        <input type="number" name="promo_price" x-model="editData.promo_price" class="field">
                    </div>
                </div>

                <div x-data="{ prev: null }">
                    <label class="lbl">Ganti Foto Menu (Opsional)</label>
                    <div class="flex items-center gap-3 p-3 rounded-2xl border-2 border-dashed border-[#c97b3d]/60 bg-white/80 hover:border-[#4a1f10] transition">
                        <div class="w-16 h-16 shrink-0 rounded-xl overflow-hidden border border-[#c97b3d]/50 bg-[#f1e3cc]">
                            <img :src="prev || editData.image_url" class="w-full h-full object-cover" alt="Foto menu" x-show="prev || editData.image_url">
                        </div>
                        <input type="file" name="image" accept="image/*"
                               @change="const f = $event.target.files[0]; prev = f ? URL.createObjectURL(f) : null"
                               class="min-w-0 flex-1 text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#4a1f10] file:text-[#e9a867] hover:file:bg-[#6b2a14] cursor-pointer">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <label class="cursor-pointer">
                        <input type="checkbox" name="is_promo" value="1" x-model="editData.is_promo" class="peer sr-only">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#4a1f10]/25 bg-white text-xs font-bold text-[#4a1f10] transition peer-checked:bg-[#8b2611] peer-checked:text-[#f7ecd9] peer-checked:border-[#8b2611] peer-focus-visible:ring-2 peer-focus-visible:ring-[#c97b3d]"><span class="w-1.5 h-1.5 rotate-45 bg-current"></span>Status Promo</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="is_new" value="1" x-model="editData.is_new" class="peer sr-only">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#4a1f10]/25 bg-white text-xs font-bold text-[#4a1f10] transition peer-checked:bg-[#c97b3d] peer-checked:text-[#2a0f07] peer-checked:border-[#c97b3d] peer-focus-visible:ring-2 peer-focus-visible:ring-[#c97b3d]"><span class="w-1.5 h-1.5 rotate-45 bg-current"></span>Varian Baru</span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" x-model="editData.is_available" class="peer sr-only">
                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#4a1f10]/25 bg-white text-xs font-bold text-[#4a1f10] transition peer-checked:bg-[#4a1f10] peer-checked:text-[#f7ecd9] peer-checked:border-[#4a1f10] peer-focus-visible:ring-2 peer-focus-visible:ring-[#c97b3d]"><span class="w-1.5 h-1.5 rotate-45 bg-current"></span>Tersedia</span>
                    </label>
                </div>

                <div class="flex justify-end gap-2.5 pt-4 border-t border-[#4a1f10]/15">
                    <button type="button" @click="openEditModal = false" class="px-5 py-3 min-h-[44px] bg-[#f1e3cc] hover:bg-[#e6d3b3] text-[#4a1f10] rounded-full text-xs font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="btn-bata px-6 py-3 min-h-[44px] rounded-full text-xs font-bold cursor-pointer">Perbarui Menu Resto</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Angka statistik menghitung naik saat halaman dibuka
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce) return;
            document.querySelectorAll('[data-count]').forEach(function (el) {
                var target = parseInt(el.dataset.count, 10) || 0;
                if (target <= 0) return;
                el.textContent = '0';
                var dur = 1100, start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / dur, 1);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                setTimeout(function () { requestAnimationFrame(step); }, 400);
            });
        })();
    </script>
</body>
</html>