<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tampilan Resto - Admin Resto Kampoeng Ulin</title>
    
    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
<body x-data="{ sidebarOpen: false }" class="min-h-screen text-stone-900 relative overflow-x-hidden p-2 sm:p-4 lg:p-6 pb-28 md:pb-6">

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
                <span class="font-black text-stone-900">Kampoeng <span class="text-[#965a3e]">Ulin</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-[#965a3e] text-white hover:bg-[#7e4a32] transition shadow-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </header>

        <!-- 📑 SIDEBAR (VERTIKAL PENUH, IKON DI ATAS DAN NAMA DI BAWAH, TEMA COKLAT HANGAT) -->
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

                    <!-- Kelola Menu -->
                    <a href="{{ route('adminresto.menu.index') }}" class="w-20 py-2 rounded-2xl text-stone-600 hover:bg-white/80 hover:text-stone-900 flex flex-col items-center justify-center gap-1 transition">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="text-[9px] font-bold tracking-tight">Menu</span>
                    </a>

                    <!-- Banner & Tampilan (Aktif - Warna Coklat Hangat) -->
                    <a href="{{ route('adminresto.settings.index') }}" class="w-20 py-2 rounded-2xl bg-[#965a3e] text-white flex flex-col items-center justify-center gap-1 shadow-md transition transform hover:scale-105">
                        <svg class="w-4 h-4 stroke-current" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span class="text-[9px] font-black tracking-tight">Banner</span>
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

        <!-- Overlay Gelap Saat Mobile Sidebar Terbuka -->
        <div x-show="sidebarOpen" 
             @click="sidebarOpen = false" 
             x-cloak 
             class="fixed inset-0 bg-stone-900/40 backdrop-blur-sm z-40 lg:hidden"></div>

        <!-- 💻 MAIN CONTENT -->
        <main class="flex-1 p-2 sm:p-4 lg:p-6 flex flex-col gap-4 sm:gap-6 w-full overflow-y-auto max-h-[88vh] lg:max-h-[92vh] pr-1 scrollbar-none z-20">
            
            <!-- TOP BAR / NAVBAR ATAS -->
            <header class="glass-card-compact px-6 py-3.5 rounded-[2rem] shadow-sm flex justify-between items-center gap-4">
                <div class="flex items-center gap-2.5">
                    <span class="font-black text-stone-900 text-base tracking-tight flex items-center gap-1.5">
                        <span>Kampoeng</span> <span class="text-[#965a3e]">Ulin</span>
                    </span>
                    <span class="text-[9px] bg-amber-100 text-amber-900 font-extrabold px-2.5 py-0.5 rounded-full uppercase">admin restoran</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex flex-col text-right">
                        <span class="text-xs font-black text-stone-900 leading-tight">{{ auth()->user()->name }}</span>
                        <span class="text-[10px] text-stone-500 font-semibold">Online</span>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#965a3e] text-white font-black text-xs flex items-center justify-center shadow-md">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- HEADER SECTION -->
            <div class="glass-card-compact p-4 sm:p-6 rounded-[2rem] shadow-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
                <div>
                    <h1 class="text-lg sm:text-2xl font-black text-stone-900 leading-tight">Kelola Tampilan Resto</h1>
                    <p class="text-[11px] sm:text-xs font-semibold text-stone-600 mt-1">Atur banner promo slide dan spotlight spesial restoran</p>
                </div>
                <a href="{{ route('adminresto.menu.index') }}" class="w-full sm:w-auto text-xs font-extrabold text-[#965a3e] bg-white/70 border border-stone-200 px-4 py-2.5 rounded-2xl hover:bg-white transition flex items-center justify-center gap-2 shrink-0 shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Kelola Menu</span>
                </a>
            </div>

            <!-- NOTIFIKASI SUKSES -->
            @if(session('success'))
                <div class="p-3.5 sm:p-4 bg-emerald-500/25 backdrop-blur-md border border-emerald-500/40 text-emerald-900 rounded-2xl text-xs sm:text-sm font-bold shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-emerald-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                    <span>✨ {{ session('success') }}</span>
                </div>
            @endif

            <!-- FORM SETTINGS -->
            <form action="{{ route('adminresto.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 sm:space-y-6">
                @csrf
                @method('PUT')

                <!-- FIELD TERSEMBUNYI UNTUK MENJAGA LOGIKA DATABASE ASLI (MENCEGAH ERROR NULL) -->
                <input type="hidden" name="hero_title" value="{{ old('hero_title', $setting->hero_title ?? 'Kampoeng Ulin') }}">
                <input type="hidden" name="hero_description" value="{{ old('hero_description', $setting->hero_description ?? 'Resto & Kuliner') }}">

                <!-- SECTION 2: BANNER PROMO SLIDE (DIBUAT DALAM BENTUK TABEL YANG RINGKAS DAN RAPI) -->
                <div class="glass-card-compact p-4 sm:p-6 rounded-[2rem] shadow-md space-y-4" 
                     x-data="{ 
                         banners: {{ json_encode(old('banners', $setting->banners ?? [])) }} 
                     }">
                    
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-3 border-b border-stone-300/60 gap-3">
                        <div>
                            <h2 class="font-black text-[#965a3e] text-xs sm:text-sm tracking-wide uppercase flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#965a3e]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Banner Promo Slide (Pengelolaan Tabel)</span>
                            </h2>
                            <p class="text-[11px] text-stone-600 font-medium">Tambah, edit teks, atau hapus banner iklan dengan rapi menggunakan tabel di bawah.</p>
                        </div>
                        <button type="button" 
                                @click="banners.push({ tag: '', badge: '', title: '', desc: '', bgImage: '', image_path: '' })" 
                                class="w-full sm:w-auto bg-[#965a3e] hover:bg-[#7e4a32] text-white text-xs font-bold px-4 py-2.5 rounded-2xl shadow-md transition flex items-center justify-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            <span>+ Tambah Banner Baru</span>
                        </button>
                    </div>

                    <!-- TABEL KELOLA BANNER PROMO -->
                    <div class="overflow-x-auto rounded-2xl border border-stone-200/80 bg-white/50">
                        <table class="w-full text-left border-collapse text-xs min-w-[750px]">
                            <thead>
                                <tr class="bg-stone-100/80 border-b border-stone-200 text-stone-600 font-black uppercase text-[10px]">
                                    <th class="py-3 px-3 w-14 text-center">No</th>
                                    <th class="py-3 px-3 w-48">Tag & Badge</th>
                                    <th class="py-3 px-3">Judul & Deskripsi Promo</th>
                                    <th class="py-3 px-3 w-48">Background Image</th>
                                    <th class="py-3 px-3 w-20 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200/60 align-top">
                                <template x-for="(banner, index) in banners" :key="index">
                                    <tr class="hover:bg-white/80 transition">
                                        <!-- Nomor Urut -->
                                        <td class="py-3 px-3 text-center font-black text-stone-500 pt-4" x-text="index + 1"></td>

                                        <!-- Tag & Badge -->
                                        <td class="py-3 px-3 space-y-2">
                                            <input type="hidden" :name="`banners[${index}][existing_image]`" :value="banner.image_path">
                                            <input type="text" :name="`banners[${index}][tag]`" x-model="banner.tag" placeholder="Tag (Cth: 🔥 MOST POPULAR)" class="w-full text-xs p-2 bg-white border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#965a3e] font-semibold">
                                            <input type="text" :name="`banners[${index}][badge]`" x-model="banner.badge" placeholder="Badge (Cth: Favorit)" class="w-full text-xs p-2 bg-white border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#965a3e] font-semibold">
                                        </td>

                                        <!-- Judul & Deskripsi -->
                                        <td class="py-3 px-3 space-y-2">
                                            <input type="text" :name="`banners[${index}][title]`" x-model="banner.title" placeholder="Judul banner promo..." class="w-full text-xs p-2 bg-white border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#965a3e] font-bold">
                                            <textarea :name="`banners[${index}][desc]`" x-model="banner.desc" rows="2" placeholder="Deskripsi ringkas promo..." class="w-full text-xs p-2 bg-white border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#965a3e] font-medium"></textarea>
                                        </td>

                                        <!-- Upload Foto -->
                                        <td class="py-3 px-3 space-y-2">
                                            <input type="file" :name="`banners[${index}][bg_image]`" accept="image/*" class="text-[11px] w-full text-stone-600 bg-white p-1.5 border border-stone-200 rounded-xl file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-amber-100 file:text-[#965a3e] cursor-pointer">
                                            
                                            <template x-if="banner.bgImage">
                                                <div class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-stone-200 w-fit">
                                                    <img :src="banner.bgImage" class="h-9 w-14 object-cover rounded-lg border">
                                                    <span class="text-[10px] text-stone-500 font-bold">Aktif</span>
                                                </div>
                                            </template>
                                        </td>

                                        <!-- Tombol Hapus Baris -->
                                        <td class="py-3 px-3 text-center pt-4">
                                            <button type="button" @click="banners.splice(index, 1)" class="bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold p-2 rounded-xl border border-rose-200 transition" title="Hapus Banner">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>

                                <template x-if="banners.length === 0">
                                    <tr>
                                        <td colspan="5" class="text-center py-6 text-xs text-stone-500 font-bold bg-white/40">
                                            Belum ada banner slide promo. Klik tombol "+ Tambah Banner Baru" di atas.
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SECTION 3: SPOTLIGHT FEATURED (BAGIAN BAWAH) -->
                <div class="glass-card-compact p-4 sm:p-6 rounded-[2rem] shadow-md space-y-4"
                     x-data="{ 
                        spotlightPreview: '{{ isset($setting->spotlight_image) && $setting->spotlight_image ? (Str::startsWith($setting->spotlight_image, 'http') ? $setting->spotlight_image : asset('storage/' . $setting->spotlight_image)) : '' }}',
                        deleteSpotlight: false,
                        previewSpotlightFile(e) {
                            const file = e.target.files[0];
                            if (file) {
                                this.spotlightPreview = URL.createObjectURL(file);
                                this.deleteSpotlight = false;
                            }
                        },
                        removeSpotlight() {
                            this.spotlightPreview = '';
                            this.deleteSpotlight = true;
                            $refs.spotlightInput.value = '';
                        }
                     }">
                     
                    <input type="hidden" name="delete_spotlight_image" :value="deleteSpotlight ? '1' : '0'">

                    <div class="flex items-center gap-2 pb-3 border-b border-stone-300/60">
                        <svg class="w-5 h-5 text-[#965a3e]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        <h2 class="font-black text-[#965a3e] text-xs sm:text-sm tracking-wide uppercase">Spotlight Spesial (Bagian Bawah Resto)</h2>
                    </div>
                    
                    <div>
                        <label class="block text-[11px] sm:text-xs font-extrabold text-stone-700 uppercase tracking-wider mb-1.5">Tag Spotlight (Atas Judul)</label>
                        <input type="text" name="spotlight_tag" value="{{ old('spotlight_tag', $setting->spotlight_tag ?? '') }}" placeholder="Contoh: Sajikan Spesial" class="w-full text-xs sm:text-sm p-3 bg-white/70 border border-stone-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#965a3e] font-semibold shadow-inner">
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-extrabold text-stone-700 uppercase tracking-wider mb-1.5">Judul Spotlight</label>
                        <input type="text" name="spotlight_title" value="{{ old('spotlight_title', $setting->spotlight_title ?? '') }}" placeholder="Contoh: Cemilan Khas & Minuman Segar Alam" class="w-full text-xs sm:text-sm p-3 bg-white/70 border border-stone-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#965a3e] font-semibold shadow-inner">
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-extrabold text-stone-700 uppercase tracking-wider mb-1.5">Deskripsi Spotlight</label>
                        <textarea name="spotlight_description" rows="2" placeholder="Tuliskan deskripsi spotlight..." class="w-full text-xs sm:text-sm p-3 bg-white/70 border border-stone-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#965a3e] font-medium shadow-inner">{{ old('spotlight_description', $setting->spotlight_description ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-extrabold text-stone-700 uppercase tracking-wider mb-1.5">Foto Spotlight (Sisi Kiri)</label>
                        <input type="file" x-ref="spotlightInput" @change="previewSpotlightFile" name="spotlight_image" accept="image/*" class="text-xs w-full text-stone-600 bg-white/70 p-2 border border-stone-200 rounded-2xl file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-[#965a3e] hover:file:bg-amber-200 cursor-pointer shadow-xs">
                        
                        <template x-if="spotlightPreview">
                            <div class="mt-3 flex items-center justify-between bg-white/90 p-2.5 rounded-2xl border border-stone-200/80 shadow-sm max-w-md">
                                <div class="flex items-center gap-3">
                                    <img :src="spotlightPreview" class="w-20 h-14 sm:w-24 sm:h-16 object-cover rounded-xl border-2 border-[#965a3e] shadow-md">
                                    <div>
                                        <span class="block text-xs text-stone-800 font-bold">Foto Spotlight</span>
                                        <span class="text-[10px] text-stone-500">Pratinjau Foto Tampil</span>
                                    </div>
                                </div>
                                <button type="button" @click="removeSpotlight()" class="text-xs text-rose-600 hover:text-rose-800 font-extrabold bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-xl border border-rose-200 transition flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- TOMBOL SIMPAN -->
                <button type="submit" class="w-full bg-[#965a3e] hover:bg-[#7e4a32] text-white font-black py-3.5 sm:py-4 rounded-2xl shadow-lg transition duration-200 text-xs sm:text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Perubahan Tampilan Resto</span>
                </button>
            </form>
        </main>
    </div>

</body>
</html>