<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Resto - Kampoeng Ulin</title>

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
<body x-data="{ sidebarOpen: false, searchQuery: '' }" class="min-h-screen text-stone-900 relative overflow-x-hidden p-2 sm:p-4 lg:p-6">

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

    <!-- MAIN CONTAINER -->
    <div class="w-full min-h-[92vh] mx-auto relative overflow-visible flex flex-col lg:flex-row gap-5 z-20">

        <!-- 📱 TOPBAR / NAVBAR HP -->
        <header class="lg:hidden glass-card-compact rounded-2xl p-4 flex justify-between items-center shadow-md relative z-30">
            <div class="flex items-center gap-2">
                <span class="font-black text-stone-900">Kampoeng <span class="text-[#965a3e]">Ulin</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-[#965a3e] text-white hover:bg-[#7e4a32] transition shadow-md">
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
                    <a href="{{ route('adminresto.dashboard') }}" class="w-20 py-2 rounded-2xl bg-[#965a3e] text-white flex flex-col items-center justify-center gap-1 shadow-md transition transform hover:scale-105">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.2V21a1 1 0 001 1h4a1 1 0 001-1v-5a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 001 1h4a1 1 0 001-1v-7.8M3 13.2l8.354-8.354a1.5 1.5 0 012.122 0L21 13.2M3 13.2L12 4.2" />
                        </svg>
                        <span class="text-[9px] font-black tracking-tight">Dashboard</span>
                    </a>

                    <!-- Kelola Menu -->
                    <a href="{{ route('adminresto.menu.index') }}" class="w-20 py-2 rounded-2xl text-stone-600 hover:bg-white/80 hover:text-stone-900 flex flex-col items-center justify-center gap-1 transition">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="text-[9px] font-bold tracking-tight">Menu</span>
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
        <main class="flex-1 flex flex-col gap-4 w-full overflow-hidden">
            
            <!-- TOP BAR / NAVBAR ATAS -->
            <header class="glass-card-compact px-6 py-3.5 rounded-[2rem] shadow-sm flex flex-col sm:flex-row justify-between items-center gap-4">
                
                <!-- KIRI: BRAND / LOGO -->
                <div class="flex items-center gap-2.5 w-full sm:w-auto justify-between sm:justify-start">
                    <span class="font-black text-stone-900 text-base tracking-tight flex items-center gap-1.5">
                        <span>Kampoeng</span> <span class="text-[#965a3e]">Ulin</span>
                    </span>
                    <span class="text-[9px] bg-amber-100 text-amber-900 font-extrabold px-2.5 py-0.5 rounded-full uppercase">admin restoran</span>
                </div>

                <!-- TENGAH: SEARCH BAR (MENGGUNAKAN .includes() AGAR KATA TENGAH/AKHIR SEPERTI 'liwet' TERBACA) -->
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

            <!-- HERO BANNER SECTION -->
            <section class="relative rounded-[2rem] overflow-hidden p-6 sm:p-8 bg-gradient-to-r from-[#804d35] via-[#965a3e] to-[#71402a] text-white shadow-xl flex flex-col sm:flex-row justify-between items-center">
                <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
                
                <div class="relative z-10 max-w-xl space-y-3">
                    <span class="bg-white/20 text-amber-100 text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-widest backdrop-blur-sm">Kampoeng Ulin Resto</span>
                    <h2 class="text-2xl sm:text-4xl font-black tracking-tight leading-tight">Kelola Kuliner & Pengalaman Terbaik</h2>
                    <p class="text-xs sm:text-sm text-amber-100 font-medium leading-relaxed">
                        Pantau daftar menu spesial, atur promo menarik, dan perbarui tampilan banner restoran Anda dengan mudah dan cepat.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('adminresto.menu.index') }}" class="inline-flex items-center gap-2 bg-white text-[#965a3e] hover:bg-amber-50 px-5 py-2.5 rounded-full font-extrabold text-xs shadow-lg transition transform hover:scale-105">
                            <span>Tambah Menu Baru</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <div class="relative z-10 hidden md:flex items-center justify-center p-4">
                    <div class="w-40 h-40 rounded-full bg-white/15 backdrop-blur-md flex items-center justify-center shadow-inner border border-white/30 p-2">
                        <img src="{{ asset('images/hero-resto.jpg') }}" alt="Hero Illustration" class="w-full h-full object-cover rounded-full shadow-md" onerror="this.src='https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=300&auto=format&fit=crop&q=80'">
                    </div>
                </div>
            </section>

            <!-- WIDGET GRID (4 KARTU) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Card 1 -->
                <div class="glass-card-compact p-4 rounded-[2rem] shadow-sm flex flex-col justify-between border border-stone-200/60 bg-gradient-to-br from-amber-50/70 to-orange-50/50">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black text-amber-900 bg-amber-200/60 px-2.5 py-0.5 rounded-full">STATUS HARI INI</span>
                            <span class="text-xs font-extrabold text-stone-600">Aktif</span>
                        </div>
                        <h4 class="font-extrabold text-stone-900 text-sm">Statistik Menu Resto</h4>
                        <ul class="text-[11px] text-stone-600 space-y-1 mt-2 font-medium">
                            <li class="flex justify-between"><span>Total Menu:</span> <strong class="text-stone-900">{{ $totalMenu ?? 0 }} Item</strong></li>
                            <li class="flex justify-between"><span>Promo Aktif:</span> <strong class="text-rose-600">{{ $totalPromo ?? 0 }} Menu</strong></li>
                            <li class="flex justify-between"><span>Varian Baru:</span> <strong class="text-[#965a3e]">{{ $totalVarianBaru ?? 0 }} Menu</strong></li>
                        </ul>
                    </div>
                    <div class="pt-3 mt-3 border-t border-stone-200/60 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-stone-500">Diperbarui Barusan</span>
                        <a href="{{ route('adminresto.menu.index') }}" class="text-[11px] font-black text-amber-900 hover:underline">Kelola &rarr;</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="glass-card-compact p-4 rounded-[2rem] shadow-sm flex flex-col justify-between border border-stone-200/60 bg-white/70">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full overflow-hidden shadow-md border-2 border-white mb-2">
                            <img src="{{ asset('images/promo-card.jpg') }}" alt="Promo" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=200&auto=format&fit=crop&q=80'">
                        </div>
                        <h4 class="font-extrabold text-stone-900 text-xs">Menu Promo Aktif</h4>
                        <span class="text-[10px] text-stone-500 font-medium block mt-0.5">Diskon & Penawaran Spesial</span>
                    </div>
                    <div class="mt-3 text-center">
                        <span class="inline-block bg-rose-100 text-rose-700 text-[10px] font-black px-3 py-1 rounded-full shadow-xs">{{ $totalPromo ?? 0 }} Item Berjalan</span>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="glass-card-compact p-4 rounded-[2rem] shadow-sm flex flex-col justify-between border border-stone-200/60 bg-white/70">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto rounded-full overflow-hidden shadow-md border-2 border-white mb-2">
                            <img src="{{ asset('images/new-card.jpg') }}" alt="Baru" class="w-full h-full object-cover" onerror="this.src='https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=200&auto=format&fit=crop&q=80'">
                        </div>
                        <h4 class="font-extrabold text-stone-900 text-xs">Koleksi Varian Baru</h4>
                        <span class="text-[10px] text-stone-500 font-medium block mt-0.5">Sajian Kuliner Terkini</span>
                    </div>
                    <div class="mt-3 text-center">
                        <span class="inline-block bg-amber-100 text-[#965a3e] text-[10px] font-black px-3 py-1 rounded-full shadow-xs">{{ $totalVarianBaru ?? 0 }} Item Baru</span>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="glass-card-compact p-4 rounded-[2rem] shadow-sm flex flex-col justify-between border border-amber-200 bg-amber-50/90 text-stone-800">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[10px] font-black text-amber-900 uppercase">Sticky Note Admin</span>
                            <span class="text-[10px] text-stone-400 font-bold">Catatan</span>
                        </div>
                        <p class="text-[11px] text-stone-700 font-medium leading-relaxed mt-1">
                            1. Periksa ketersediaan stok bahan baku harian.<br>
                            2. Pastikan foto banner promosi memiliki resolusi jernih.<br>
                            3. Tanggapi ulasan pelanggan dengan ramah.
                        </p>
                    </div>
                    <div class="pt-2 mt-2 border-t border-amber-200/60 text-[10px] font-extrabold text-amber-900 text-right">
                        Kampoeng Ulin Cikidang
                    </div>
                </div>

            </div>

            <!-- TABEL DAFTAR MENU -->
            <div class="glass-card-compact rounded-[2rem] shadow-sm p-4 sm:p-5 flex-1 overflow-hidden">
                <div class="flex justify-between items-center mb-3">
                    <div>
                        <h3 class="font-black text-stone-900 text-sm sm:text-base">Daftar Menu Terbaru Ditambahkan</h3>
                        <p class="text-[11px] text-stone-500">Tabel pengelolaan item kuliner restoran secara real-time</p>
                    </div>
                    <a href="{{ route('adminresto.menu.index') }}" class="text-xs font-black text-[#965a3e] hover:underline flex items-center gap-1">
                        <span>Lihat Semua</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

                <!-- Responsive Table Wrapper -->
                <div class="overflow-x-auto rounded-2xl border border-white/60 bg-white/50">
                    <table class="w-full text-left border-collapse text-xs min-w-[550px]">
                        <thead>
                            <tr class="bg-stone-100/70 border-b border-stone-200/70 text-stone-500 font-black uppercase text-[10px]">
                                <th class="py-2.5 px-4">Foto</th>
                                <th class="py-2.5 px-4">Nama Menu</th>
                                <th class="py-2.5 px-4">Kategori</th>
                                <th class="py-2.5 px-4">Harga</th>
                                <th class="py-2.5 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200/40">
                            @php
                                $displayMenus = isset($menus) ? $menus : (isset($recentMenus) ? $recentMenus : collect([]));
                            @endphp
                            
                            @forelse($displayMenus as $menu)
                            <tr x-show="searchQuery === '' || '{{ strtolower($menu->name) }}'.includes(searchQuery.toLowerCase())" class="hover:bg-white/80 transition">
                                <td class="py-2.5 px-4">
                                    <img src="{{ $menu->image_url ?? (Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? ''))) }}" 
                                         class="w-10 h-10 rounded-xl object-cover shadow-xs border border-white" 
                                         onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                                </td>
                                <td class="py-2.5 px-4 font-extrabold text-stone-900">{{ $menu->name }}</td>
                                <td class="py-2.5 px-4">
                                    <span class="bg-stone-900 text-white text-[9px] font-extrabold px-2.5 py-0.5 rounded-full">
                                        {{ $menu->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-4 font-extrabold text-[#965a3e]">
                                    {{ $menu->formatted_price ?? ('Rp ' . number_format($menu->price, 0, ',', '.')) }}
                                </td>
                                <td class="py-2.5 px-4 space-x-1 whitespace-nowrap">
                                    @if($menu->is_promo)
                                        <span class="bg-rose-100 text-rose-700 border border-rose-200 text-[9px] font-extrabold px-2 py-0.5 rounded-full">PROMO</span>
                                    @endif
                                    @if($menu->is_new)
                                        <span class="bg-amber-100 text-[#965a3e] border border-amber-200 text-[9px] font-extrabold px-2 py-0.5 rounded-full">BARU</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-stone-500 text-xs font-semibold">Belum ada menu yang ditambahkan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>