<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Admin Resto Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>

    <style>
        :root {
            --skeuo-hi: rgba(255, 255, 255, 0.75);
            --skeuo-lo: rgba(58, 42, 30, 0.45);
        }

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

        /* Card / Elemen Komponen Dalam */
        .glass-card-compact {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(235, 225, 215, 0.9);
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.9),
                0 8px 20px -4px rgba(74, 55, 40, 0.1);
        }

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

        h1, h2, h3, h4, .font-display {
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.35), 0 2px 4px rgba(58, 42, 30, 0.12);
        }

        /* Animasi Daun Melayang Halus */
        @keyframes leafFloat1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(10deg); }
        }

        @keyframes leafFloat2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(-12deg); }
        }

        .animate-leaf-1 { animation: leafFloat1 5s ease-in-out infinite; }
        .animate-leaf-2 { animation: leafFloat2 7s ease-in-out infinite; }

        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{ sidebarOpen: false, openModal: false, openEditModal: false, editData: {}, searchQuery: '' }" class="min-h-screen text-stone-900 relative overflow-x-hidden p-2 sm:p-4 lg:p-6">

    <!-- 🍃 10 GAMBAR DAUN DEKORASI LUAR -->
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

    <!-- MAIN CONTAINER FULL LAYAR & MENYATU DENGAN BACKGROUND -->
    <div class="w-full min-h-[92vh] mx-auto relative overflow-visible flex flex-col lg:flex-row gap-5 z-20">

        <!-- 📱 TOPBAR / NAVBAR HP -->
        <header class="lg:hidden glass-card-compact rounded-2xl p-4 flex justify-between items-center shadow-md relative z-30">
            <div class="flex items-center gap-2">
                <span class="font-black text-stone-900">Kampoeng <span class="text-amber-800">Ulin</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-amber-800 text-white hover:bg-amber-900 transition shadow-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </header>

        <!-- 📑 SIDEBAR -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
               class="fixed lg:sticky top-2 sm:top-4 lg:top-6 h-[calc(100vh-1rem)] sm:h-[calc(100vh-2rem)] lg:h-[calc(100vh-3rem)] z-50 w-28 glass-card-compact py-5 px-2 flex flex-col items-center justify-between rounded-[2.5rem] shadow-xl transition-transform duration-300 ease-in-out shrink-0">
            
            <div class="flex flex-col items-center gap-6 w-full">
                <!-- Logo Atas -->
                <a href="{{ route('home') }}" class="w-11 h-11 rounded-2xl bg-[#965a3e] text-white flex items-center justify-center font-black shadow-md hover:scale-105 transition" title="Kampoeng Ulin">
                    KUC
                </a>

                <!-- Navigation List -->
                <nav class="flex flex-col items-center gap-3 w-full">
                    <!-- Dashboard -->
                    <a href="{{ route('adminresto.dashboard') }}" class="w-20 py-2 rounded-2xl text-stone-600 hover:bg-white/80 hover:text-stone-900 flex flex-col items-center justify-center gap-1 transition">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.2V21a1 1 0 001 1h4a1 1 0 001-1v-5a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 001 1h4a1 1 0 001-1v-7.8M3 13.2l8.354-8.354a1.5 1.5 0 012.122 0L21 13.2M3 13.2L12 4.2" />
                        </svg>
                        <span class="text-[9px] font-bold tracking-tight">Dashboard</span>
                    </a>

                    <!-- Kelola Menu (Aktif) -->
                    <a href="{{ route('adminresto.menu.index') }}" class="w-20 py-2 rounded-2xl bg-[#965a3e] text-white flex flex-col items-center justify-center gap-1 shadow-md transition transform hover:scale-105">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="text-[9px] font-black tracking-tight">Menu</span>
                    </a>

                    <!-- Banner & Tampilan -->
                    <a href="{{ route('adminresto.settings.index') }}" class="w-20 py-2 rounded-2xl text-stone-600 hover:bg-white/80 hover:text-stone-900 flex flex-col items-center justify-center gap-1 transition">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-[9px] font-bold tracking-tight">Banner</span>
                    </a>

                    <!-- Lihat Web Resto -->
                    <a href="{{ route('restoran.index') }}" target="_blank" class="w-20 py-2 rounded-2xl text-amber-900 hover:bg-amber-100/50 flex flex-col items-center justify-center gap-1 transition">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span class="text-[9px] font-bold tracking-tight">Web Resto</span>
                    </a>
                </nav>
            </div>

            <!-- Footer Sidebar / Logout -->
            <div class="w-full flex flex-col items-center">
                <form action="{{ route('logout') }}" method="POST" class="w-full flex justify-center">
                    @csrf
                    <button class="w-20 py-2 rounded-2xl bg-rose-100 text-rose-600 hover:bg-rose-600 hover:text-white flex flex-col items-center justify-center gap-1 transition shadow-sm" title="Logout">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="text-[9px] font-extrabold tracking-tight">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Overlay Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm z-40 lg:hidden"></div>

        <!-- 💻 MAIN CONTENT -->
        <main class="flex-1 flex flex-col gap-4 w-full overflow-hidden z-20">
            
            <!-- TOP BAR / NAVBAR ATAS -->
            <header class="glass-card-compact px-6 py-3.5 rounded-[2rem] shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4">
                
                <!-- KIRI: BRAND / LOGO -->
                <div class="flex items-center gap-2.5 w-full sm:w-auto justify-between sm:justify-start">
                    <span class="font-black text-stone-900 text-base tracking-tight flex items-center gap-1.5">
                        <span>Kampoeng</span> <span class="text-[#965a3e]">Ulin</span>
                    </span>
                    <span class="text-[9px] bg-amber-100 text-amber-900 font-extrabold px-2.5 py-0.5 rounded-full uppercase">admin restoran</span>
                </div>

                <!-- TENGAH: SEARCH BAR (MENGGUNAKAN .includes()) -->
                <div class="relative w-full sm:max-w-xs md:max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-stone-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama menu..." class="w-full bg-white/70 border border-stone-200/80 rounded-full pl-10 pr-4 py-2 text-xs font-medium text-stone-800 focus:outline-none focus:ring-2 focus:ring-[#965a3e]/30 transition">
                </div>

                <!-- KANAN: NOTIFIKASI & PROFIL -->
                <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                    <!-- Notifikasi -->
                    <button class="w-9 h-9 rounded-full bg-white/80 border border-stone-200/80 text-stone-700 flex items-center justify-center shadow-xs hover:bg-stone-50 transition relative">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500"></span>
                    </button>

                    <!-- Profil User -->
                    <div class="flex items-center gap-2.5 pl-2 border-l border-stone-200">
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-black text-stone-900 leading-tight">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] text-stone-500 font-semibold">Online</span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#965a3e] text-white font-black text-xs flex items-center justify-center shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>

            </header>
            
            <!-- HEADER PAGE -->
            <div class="glass-card-compact p-4 sm:p-6 rounded-[2rem] shadow-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-stone-900">Kelola Daftar Menu Resto</h1>
                    <p class="text-xs font-semibold text-stone-600 mt-0.5">Kelola foto, nama, harga, dan rincian menu restoran secara real-time</p>
                </div>
                <button @click="openModal = true" class="w-full sm:w-auto bg-[#965a3e] hover:bg-[#7e4a32] text-white px-5 py-3 rounded-2xl font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Menu Baru</span>
                </button>
            </div>

            @if(session('success'))
                <div class="bg-emerald-500/20 backdrop-blur-md border border-emerald-500/40 text-emerald-900 p-4 rounded-2xl text-xs sm:text-sm font-bold shadow-sm">
                    ✨ {{ session('success') }}
                </div>
            @endif

            <!-- TABEL RESTO MENU -->
            <div class="glass-card-compact rounded-[2rem] shadow-md p-4 sm:p-6 overflow-hidden flex-1">
                <div class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
                    <table class="w-full text-left border-collapse text-sm min-w-[550px]">
                        <thead>
                            <tr class="border-b border-stone-300/60 text-stone-600 text-xs font-black uppercase tracking-wider bg-white/40">
                                <th class="py-3 px-3 sm:px-4 w-16 sm:w-24">Foto</th>
                                <th class="py-3 px-3 sm:px-4">Nama Menu</th>
                                <th class="py-3 px-3 sm:px-4">Harga</th>
                                <th class="py-3 px-3 sm:px-4 text-center w-28 sm:w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/60">
                            @foreach($menus as $menu)
                            <tr x-show="searchQuery === '' || '{{ strtolower($menu->name) }}'.includes(searchQuery.toLowerCase())" class="hover:bg-white/50 transition">
                                <td class="py-3 px-3 sm:px-4">
                                    <img src="{{ Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}" 
                                         class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl object-cover shadow-sm border-2 border-white" 
                                         onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    <div class="font-extrabold text-stone-900 text-sm sm:text-base leading-tight">{{ $menu->name }}</div>
                                    <div class="text-[10px] sm:text-[11px] text-amber-900 font-bold mt-0.5">
                                        {{ $menu->category->name ?? 'Tanpa Kategori' }}
                                    </div>
                                </td>
                                <td class="py-3 px-3 sm:px-4">
                                    @if($menu->is_promo && $menu->promo_price)
                                        <span class="text-[10px] sm:text-xs text-stone-400 line-through block">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                        <div class="font-black text-rose-600 text-sm sm:text-base">Rp {{ number_format($menu->promo_price, 0, ',', '.') }}</div>
                                    @else
                                        <div class="font-black text-stone-900 text-sm sm:text-base">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 sm:px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                                        <!-- Tombol Edit -->
                                        <button 
                                            @click="
                                                editData = {
                                                    id: '{{ $menu->id }}',
                                                    resto_category_id: '{{ $menu->resto_category_id }}',
                                                    name: '{{ addslashes($menu->name) }}',
                                                    description: '{{ addslashes($menu->description) }}',
                                                    ingredients_input: '{{ is_array($menu->ingredients) ? implode(', ', $menu->ingredients) : addslashes($menu->ingredients) }}',
                                                    price: '{{ $menu->price }}',
                                                    promo_price: '{{ $menu->promo_price }}',
                                                    is_promo: {{ $menu->is_promo ? 'true' : 'false' }},
                                                    is_new: {{ $menu->is_new ? 'true' : 'false' }},
                                                    is_available: {{ $menu->is_available ? 'true' : 'false' }},
                                                    update_url: '{{ route('adminresto.menu.update', $menu->id) }}'
                                                };
                                                openEditModal = true;
                                            " 
                                            class="bg-amber-100/90 text-amber-900 hover:bg-amber-200 border border-amber-300/80 px-2.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span class="hidden sm:inline">Edit</span>
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('adminresto.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-50/90 text-rose-600 hover:bg-rose-100 border border-rose-200/80 px-2.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span class="hidden sm:inline">Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH MENU BARU -->
    <div x-show="openModal" class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 z-50 overflow-y-auto" x-cloak x-transition>
        <div class="glass-frame rounded-3xl max-w-lg w-full p-5 sm:p-8 shadow-2xl border border-white/80 my-auto">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-stone-900">Tambah Menu Baru</h2>
                    <p class="text-xs text-stone-600 font-medium">Lengkapi rincian sajian hidangan restoran</p>
                </div>
                <button @click="openModal = false" class="w-8 h-8 rounded-full bg-white/60 hover:bg-white text-stone-700 flex items-center justify-center font-bold text-sm shadow-xs">✕</button>
            </div>
            
            <form action="{{ route('adminresto.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 sm:space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Kategori Menu</label>
                    <select name="resto_category_id" required class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Nama Menu</label>
                    <input type="text" name="name" required placeholder="Contoh: Nasi Goreng Spesial" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Deskripsi Ringkas</label>
                    <textarea name="description" rows="2" placeholder="Hidangan lezat khas Nusantara..." class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#965a3e]"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Bahan Utama (Pisahkan dengan Koma)</label>
                    <input type="text" name="ingredients_input" placeholder="Contoh: Ayam, Telur, Bawang Merah, Rempah" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Harga Normal (Rp)</label>
                        <input type="number" name="price" required placeholder="25000" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Harga Promo (Opsional)</label>
                        <input type="number" name="promo_price" placeholder="20000" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Upload Foto Menu</label>
                    <input type="file" name="image" accept="image/*" required class="w-full p-1.5 sm:p-2 bg-white/70 border border-stone-200 rounded-2xl text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200">
                </div>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-1">
                    <label class="flex items-center gap-2 text-xs font-bold cursor-pointer text-stone-700">
                        <input type="checkbox" name="is_promo" value="1" class="rounded text-[#965a3e] w-4 h-4"> Status Promo
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold cursor-pointer text-stone-700">
                        <input type="checkbox" name="is_new" value="1" class="rounded text-[#965a3e] w-4 h-4"> Varian Baru
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold cursor-pointer text-stone-700">
                        <input type="checkbox" name="is_available" value="1" checked class="rounded text-[#965a3e] w-4 h-4"> Tersedia
                    </label>
                </div>

                <div class="flex justify-end gap-2.5 sm:gap-3 pt-4 border-t border-stone-300/60">
                    <button type="button" @click="openModal = false" class="px-4 sm:px-5 py-2.5 bg-white/60 hover:bg-white text-stone-700 rounded-2xl text-xs font-bold transition shadow-xs">Batal</button>
                    <button type="submit" class="px-4 sm:px-5 py-2.5 bg-[#965a3e] hover:bg-[#7e4a32] text-white rounded-2xl text-xs font-bold shadow-md transition">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MENU -->
    <div x-show="openEditModal" class="fixed inset-0 bg-stone-900/50 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4 z-50 overflow-y-auto" x-cloak x-transition>
        <div class="glass-frame rounded-3xl max-w-lg w-full p-5 sm:p-8 shadow-2xl border border-white/80 my-auto">
            <div class="flex justify-between items-center mb-5">
                <div>
                    <h2 class="text-lg sm:text-xl font-black text-stone-900">Edit Menu</h2>
                    <p class="text-xs text-stone-600 font-medium">Perbarui rincian hidangan restoran</p>
                </div>
                <button @click="openEditModal = false" class="w-8 h-8 rounded-full bg-white/60 hover:bg-white text-stone-700 flex items-center justify-center font-bold text-sm shadow-xs">✕</button>
            </div>
            
            <form :action="editData.update_url" method="POST" enctype="multipart/form-data" class="space-y-3.5 sm:space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Kategori Menu</label>
                    <select name="resto_category_id" x-model="editData.resto_category_id" required class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Nama Menu</label>
                    <input type="text" name="name" x-model="editData.name" required class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Deskripsi Ringkas</label>
                    <textarea name="description" x-model="editData.description" rows="2" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#965a3e]"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Bahan Utama (Pisahkan dengan Koma)</label>
                    <input type="text" name="ingredients_input" x-model="editData.ingredients_input" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Harga Normal (Rp)</label>
                        <input type="number" name="price" x-model="editData.price" required class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Harga Promo (Opsional)</label>
                        <input type="number" name="promo_price" x-model="editData.promo_price" class="w-full p-2.5 sm:p-3 bg-white/70 border border-stone-200 rounded-2xl text-xs sm:text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#965a3e]">
                    </div>
                </div>
                
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-stone-600 mb-1">Ganti Foto Menu (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full p-1.5 sm:p-2 bg-white/70 border border-stone-200 rounded-2xl text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200">
                </div>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-1">
                    <label class="flex items-center gap-2 text-xs font-bold cursor-pointer text-stone-700">
                        <input type="checkbox" name="is_promo" value="1" x-model="editData.is_promo" class="rounded text-[#965a3e] w-4 h-4"> Status Promo
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold cursor-pointer text-stone-700">
                        <input type="checkbox" name="is_new" value="1" x-model="editData.is_new" class="rounded text-[#965a3e] w-4 h-4"> Varian Baru
                    </label>
                    <label class="flex items-center gap-2 text-xs font-bold cursor-pointer text-stone-700">
                        <input type="checkbox" name="is_available" value="1" x-model="editData.is_available" class="rounded text-[#965a3e] w-4 h-4"> Tersedia
                    </label>
                </div>

                <div class="flex justify-end gap-2.5 sm:gap-3 pt-4 border-t border-stone-300/60">
                    <button type="button" @click="openEditModal = false" class="px-4 sm:px-5 py-2.5 bg-white/60 hover:bg-white text-stone-700 rounded-2xl text-xs font-bold transition shadow-xs">Batal</button>
                    <button type="submit" class="px-4 sm:px-5 py-2.5 bg-[#965a3e] hover:bg-[#7e4a32] text-white rounded-2xl text-xs font-bold shadow-md transition">Perbarui Menu</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>