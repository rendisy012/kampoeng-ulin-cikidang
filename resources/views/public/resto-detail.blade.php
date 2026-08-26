<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu->name ?? 'Detail Menu' }} - Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=Manrope:wght@400;500;600;700&family=Work+Sans:wght@400;500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <script type="speculationrules">
    {
        "prerender": [
            {
                "source": "list",
                "urls": ["{{ route('restoran.index') }}"],
                "eagerness": "immediate"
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

        /* Glass Frame / Card Container Utama dengan nuansa Warm Cream */
        .glass-frame {
            background: #ffffff;
            box-shadow:
                inset 0 1px 1px rgba(255, 255, 255, 0.9),
                inset 0 -2px 4px rgba(74, 55, 40, 0.08),
                0 15px 35px -5px rgba(74, 55, 40, 0.15);
            border: 1px solid rgba(235, 225, 215, 0.8);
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

        @keyframes floatRotate {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(180deg); }
            100% { transform: translateY(0px) rotate(360deg); }
        }

        @keyframes leafFloat1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(10deg); }
        }

        @keyframes leafFloat2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(-12deg); }
        }

        .animate-float-rotate { animation: floatRotate 14s linear infinite; }
        .animate-leaf-1 { animation: leafFloat1 5s ease-in-out infinite; }
        .animate-leaf-2 { animation: leafFloat2 7s ease-in-out infinite; }

        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

        [x-cloak] { display: none !important; }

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

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*),
            ::view-transition-old(*),
            ::view-transition-new(*) {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen text-stone-900 flex items-center justify-center p-3 sm:p-6 lg:p-10 relative overflow-x-hidden">

    <!-- CONTAINER CARD UTAMA DENGAN POSISI RELATIVE AGAR DAUN BISA MENEMPEL DI TEPI CARD -->
    <div class="glass-frame w-full max-w-[480px] sm:max-w-[540px] rounded-[3rem] p-6 sm:p-8 relative overflow-visible flex flex-col justify-between min-h-[760px] sm:min-h-[800px] my-auto"
         style="view-transition-name: card-box-{{ $menu->id ?? '0' }}; view-transition-class: card-box;">

        <!-- 🍃 GAMBAR DAUN DEKORASI (DIPERKETAT POSISINYA AGAR MENEMPEL DI TEPI CARD) -->
        <div class="absolute -top-3 -left-3 sm:-top-4 sm:-left-4 w-12 h-12 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-1 drop-shadow-xl">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 1" class="w-full h-full object-contain transform -rotate-45" onerror="this.style.display='none'">
        </div>

        <div class="absolute -top-3 right-6 sm:right-10 w-10 h-10 sm:w-14 sm:h-14 z-[100] pointer-events-none animate-leaf-2 drop-shadow-lg">
            <img src="{{ asset('images/leaf-2.png') }}" alt="Leaf 2" class="w-full h-full object-contain transform rotate-45" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-20 -left-3 sm:-left-4 w-6 h-6 sm:w-10 sm:h-10 z-[100] pointer-events-none animate-leaf-3 opacity-90 drop-shadow-md">
            <img src="{{ asset('images/leaf-3.png') }}" alt="Leaf 3" class="w-full h-full object-contain transform rotate-12" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-1/3 -right-3 sm:-right-4 w-12 h-12 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-1 drop-shadow-lg">
            <img src="{{ asset('images/leaf-3.png') }}" alt="Leaf 4" class="w-full h-full object-contain transform rotate-90" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-1/2 -left-3 sm:-left-4 w-14 h-14 sm:w-18 sm:h-18 z-[100] pointer-events-none animate-leaf-2 drop-shadow-xl">
            <img src="{{ asset('images/leaf-4.png') }}" alt="Leaf 5" class="w-full h-full object-contain transform -rotate-15" onerror="this.style.display='none'">
        </div>

        <div class="absolute top-2/3 -right-3 sm:-right-4 w-10 h-10 sm:w-12 sm:h-12 z-[100] pointer-events-none animate-leaf-3 opacity-80 drop-shadow-sm">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 6" class="w-full h-full object-contain transform rotate-180" onerror="this.style.display='none'">
        </div>

        <div class="absolute bottom-28 -left-3 sm:-left-4 w-14 h-14 sm:w-20 sm:h-20 z-[100] pointer-events-none animate-leaf-1 drop-shadow-xl">
            <img src="{{ asset('images/leaf-5.png') }}" alt="Leaf 8" class="w-full h-full object-contain transform rotate-12" onerror="this.style.display='none'">
        </div>

        <div class="absolute -bottom-3 right-8 sm:right-16 w-12 h-12 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-2 drop-shadow-lg">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 9" class="w-full h-full object-contain transform -rotate-90" onerror="this.style.display='none'">
        </div>

        <div class="absolute -bottom-3 left-1/3 w-8 h-8 sm:w-11 sm:h-11 z-[100] pointer-events-none animate-leaf-3 opacity-95 drop-shadow-md">
            <img src="{{ asset('images/leaf-2.png') }}" alt="Leaf 10" class="w-full h-full object-contain transform rotate-30" onerror="this.style.display='none'">
        </div>


        <!-- 1. HEADER / NAVBAR -->
        <header class="flex justify-between items-center z-30 relative mb-4">
            <a href="{{ route('restoran.index') }}" class="w-10 h-10 flex items-center justify-center text-stone-800 hover:scale-110 transition" title="Kembali">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
            </a>
            
            <a href="{{ route('home') }}" class="w-10 h-10 flex items-center justify-center text-stone-800 hover:scale-110 transition" title="Beranda">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
            </a>
        </header>

        <!-- 2. JUDUL UTAMA & KATEGORI -->
        <div class="z-20 relative mb-2">
            <h1 class="text-3xl sm:text-4xl font-black text-stone-900 leading-tight tracking-tight"
                style="view-transition-name: menu-title-{{ $menu->id ?? '0' }};">
                {{ $menu->name ?? 'Detail Menu' }}
            </h1>

            @php
                $catName = strtolower($menu->category->name ?? '');
            @endphp

            <div class="flex items-center gap-2 mt-3 overflow-x-auto pb-1 scrollbar-none">
                <span class="{{ Str::contains($catName, 'makan') || $catName == '' ? 'bg-amber-900 text-white shadow-md' : 'bg-stone-100 text-stone-800' }} px-5 py-1.5 rounded-full text-xs font-bold shrink-0">
                    Makanan
                </span>
                <span class="{{ Str::contains($catName, 'minum') ? 'bg-amber-900 text-white shadow-md' : 'bg-stone-100 text-stone-800' }} px-5 py-1.5 rounded-full text-xs font-bold shrink-0">
                    Minuman
                </span>
                <span class="{{ Str::contains($catName, 'cemil') || Str::contains($catName, 'snack') ? 'bg-amber-900 text-white shadow-md' : 'bg-stone-100 text-stone-800' }} px-5 py-1.5 rounded-full text-xs font-bold shrink-0">
                    Cemilan
                </span>

                @if(isset($menu->is_promo) && $menu->is_promo)
                    <span class="bg-rose-600 text-white px-3 py-1.5 rounded-full text-xs font-bold shrink-0 shadow-md">🔥 Promo</span>
                @endif
            </div>
        </div>

        <!-- 3. KONTEN TENGAH: HARGA & DESKRIPSI (KIRI) | GAMBAR PIRING BESAR (KANAN) -->
        <div class="relative flex items-center justify-between my-auto py-4 z-20">
            
            <div class="w-1/2 space-y-5 pr-2">
                <div>
                    <p class="text-[11px] text-stone-500 font-extrabold uppercase tracking-wider mb-1">HARGA TOTAL</p>
                    <p class="text-2xl sm:text-3xl font-black text-stone-900 tracking-tight">
                        @if(isset($menu->is_promo) && $menu->is_promo && $menu->promo_price)
                            Rp {{ number_format($menu->promo_price, 0, ',', '.') }}
                            <span class="line-through text-stone-400 text-xs font-normal block mt-0.5">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        @else
                            {{ $menu->formatted_price ?? ('Rp ' . number_format($menu->price ?? 25000, 0, ',', '.')) }}
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-[11px] text-stone-500 font-extrabold uppercase tracking-wider mb-1.5">DESKRIPSI</p>
                    <p class="text-xs sm:text-sm text-stone-700 leading-relaxed font-medium line-clamp-6">
                        {{ $menu->description ?? 'Sajikan istimewa kaya rasa khas Kampoeng Ulin yang diolah dengan bahan-bahan segar pilihan.' }}
                    </p>
                </div>
            </div>

            <div class="w-1/2 relative flex items-center justify-end">
                <div class="relative z-40 w-52 h-52 sm:w-64 sm:h-64 -mr-12 sm:-mr-16 -translate-y-6 rounded-full drop-shadow-[0_25px_30px_rgba(0,0,0,0.35)] transition duration-500 hover:scale-105"
                     style="view-transition-name: food-img-{{ $menu->id ?? '0' }};">
                    <img src="{{ Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? '')) }}"
                         alt="{{ $menu->name ?? 'Food' }}"
                         class="w-full h-full object-cover rounded-full border-0 outline-none ring-0"
                         onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
                </div>
            </div>

        </div>

       <!-- 4. SECTION TAMBAHAN: MINI BANNER MENU PAKET (WARNA-WARNI KELUARGA) -->
        @php
            $paketMenus = isset($menus) ? $menus->filter(function($m) {
                return (isset($m->category) && stripos($m->category->name, 'paket') !== false) || 
                       (isset($m->name) && stripos($m->name, 'paket') !== false);
            }) : collect();

            $cardColors = ['bg-purple-600', 'bg-amber-500', 'bg-rose-600', 'bg-emerald-500'];
        @endphp

        @if($paketMenus->count() > 0)
        <div class="my-3 z-20">
            <p class="text-[10px] text-stone-500 font-extrabold uppercase tracking-wider mb-2">🔥 PAKET SPESIAL PILIHAN</p>
            <div class="flex items-center gap-4 overflow-x-auto scrollbar-none py-2 px-1">
                @foreach($paketMenus as $pIndex => $paketItem)
                    @php
                        $colorClass = $cardColors[$pIndex % count($cardColors)];
                        $isEvenCard = $pIndex % 2 === 0;
                    @endphp
                    <a href="{{ route('restoran.show', $paketItem->id) }}" 
                       class="{{ $colorClass }} text-white relative group shrink-0 w-[260px] sm:w-[280px] rounded-2xl p-3 flex {{ $isEvenCard ? 'flex-row' : 'flex-row-reverse' }} items-center justify-between gap-2 shadow-xl hover:scale-105 transition duration-300">
                        
                        <!-- Gambar Makanan Menonjol Keluar -->
                        <div class="w-24 sm:w-28 flex-shrink-0 {{ $isEvenCard ? '-ml-6' : '-mr-6' }} z-30">
                            <img src="{{ $paketItem->image_url ?? (Str::startsWith($paketItem->image ?? '', 'http') ? $paketItem->image : asset('storage/' . ($paketItem->image ?? ''))) }}" 
                                 alt="{{ $paketItem->name }}" 
                                 class="w-full h-auto object-contain filter drop-shadow-[0_8px_10px_rgba(0,0,0,0.3)]"
                                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&auto=format&fit=crop&q=80'">
                        </div>

                        <!-- Teks Info Paket -->
                        <div class="flex-1 flex flex-col justify-center {{ $isEvenCard ? 'text-left' : 'text-right' }} px-1 z-20">
                            <h5 class="text-xs sm:text-sm font-black tracking-tight leading-tight uppercase truncate">
                                {{ $paketItem->name }}
                            </h5>
                            <span class="text-[10px] font-extrabold mt-0.5 opacity-90">
                                @if($paketItem->is_promo && $paketItem->promo_price)
                                    Rp {{ number_format($paketItem->promo_price, 0, ',', '.') }}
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
        <div class="absolute bottom-28 sm:bottom-32 -right-10 sm:-right-14 w-24 h-24 sm:w-28 sm:h-28 rounded-full drop-shadow-2xl animate-float-rotate z-40 pointer-events-none">
            <img src="{{ Str::startsWith($menu->image ?? '', 'http') ? $menu->image : asset('storage/' . ($menu->image ?? '')) }}"
                 alt="Food Mini"
                 class="w-full h-full object-cover rounded-full border-0 outline-none ring-0"
                 onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c'">
        </div>


        <!-- 5. FOOTER & SOSIAL MEDIA -->
        <div class="z-30 relative pt-4 space-y-3 border-t border-black/10">
            
            <p class="text-center font-bold text-xs sm:text-sm text-stone-800 max-w-xs mx-auto leading-tight">
                Cita rasa segar Nusantara khas Kampoeng Ulin Cikidang
            </p>

            <div class="w-full max-w-xs mx-auto flex justify-center items-center gap-6 text-stone-800 py-1">
                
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 2h-3a5p5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>
                    </svg>
                </a>

            </div>

            <div class="text-center pt-1">
                <span class="text-[10px] font-bold text-stone-700 bg-stone-300/60 px-3 py-1 rounded-full border border-stone-400/40">
                    Created by Kampoeng Ulin
                </span>
            </div>

        </div>

    </div>

</body>
</html>