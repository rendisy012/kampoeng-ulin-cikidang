<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Villa - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
            --karamel-muda: #e8a35f;
            --border: #e3cfae;
        }
        html { -webkit-text-size-adjust: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--krem);
            color: var(--coklat-tua);
        }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(74,31,16,0.05); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(201,123,61,0.5); border-radius: 8px; }
        [x-cloak] { display: none !important; }

        /* ===== ORNAMEN ===== */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.09' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.14'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.06' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .tumpal-karamel {
            height: 10px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='10'%3E%3Cpath d='M0 10h20L10 0z' fill='%23c97b3d' fill-opacity='.6'/%3E%3C/svg%3E") repeat-x 0 0 / 20px 10px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes sway { 0%, 100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
        @keyframes bob { 0%, 100% { transform: translateY(0) rotate(45deg); } 50% { transform: translateY(-10px) rotate(45deg); } }
        @keyframes rise { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: none; } }
        @keyframes shine { from { transform: translateX(-120%) skewX(-20deg); } to { transform: translateX(260%) skewX(-20deg); } }
        @keyframes pop { 0% { transform: scale(.85); } 60% { transform: scale(1.08); } 100% { transform: scale(1); } }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-rise { animation: rise .8s cubic-bezier(.16,1,.3,1) both; }

        /* ===== Kolom isian ===== */
        .fld {
            width: 100%;
            background: #fffdf8;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            padding: 12px 14px;
            font-size: 16px;
            font-weight: 600;
            color: var(--coklat-tua);
            outline: none;
            transition: border-color .25s ease, box-shadow .25s ease;
        }
        .fld::placeholder { color: #b39a82; font-weight: 400; }
        .fld:focus { border-color: var(--karamel); box-shadow: 0 0 0 4px rgba(201,123,61,.2); }
        @media (min-width: 640px) { .fld { font-size: 13.5px; } }
        .lbl { display: block; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .08em; color: var(--coklat-tua); margin-bottom: 6px; }
        .hint { font-size: 11px; color: #8a5a44; margin-top: 5px; font-weight: 600; }

        /* Saklar */
        .sw { width: 46px; height: 26px; border-radius: 9999px; background: var(--border); position: relative; transition: background .25s ease; flex-shrink: 0; }
        .sw::after {
            content: ""; position: absolute; top: 3px; left: 3px; width: 20px; height: 20px; border-radius: 9999px;
            background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,.25);
            transition: transform .3s cubic-bezier(.34,1.56,.64,1);
        }
        input:checked + .sw { background: var(--karamel); }
        input:checked + .sw::after { transform: translateX(20px); }

        /* Kartu fasilitas (dipilih) */
        input:checked + .fac-card { background: var(--coklat-tua); color: var(--krem); border-color: var(--coklat-tua); animation: pop .35s ease; }
        input:checked + .fac-card .fac-check { opacity: 1; transform: scale(1); }
        input:focus-visible + .fac-card { box-shadow: 0 0 0 3px rgba(201,123,61,.4); }
        .fac-check { opacity: 0; transform: scale(.5); transition: all .25s ease; }

        /* Tombol */
        .btn-simpan { position: relative; overflow: hidden; background: var(--coklat-tua); color: var(--karamel-muda); transition: background .25s ease, transform .15s ease; box-shadow: 0 12px 24px -10px rgba(74,31,16,.7); }
        .btn-simpan:hover { background: var(--coklat); transform: translateY(-1px); }
        .btn-simpan:active { transform: scale(.98); }
        .btn-simpan::after { content: ""; position: absolute; top: 0; bottom: 0; width: 40%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent); transform: translateX(-120%) skewX(-20deg); animation: shine 5s ease-in-out 1.5s infinite; }
        .btn-karamel { background: var(--karamel); color: #fff; transition: background .2s ease, transform .15s ease; }
        .btn-karamel:hover { background: #b8692c; transform: translateY(-1px); }

        .dropzone { border: 2px dashed rgba(201,123,61,.6); background: #fffdf8; transition: background .25s ease, border-color .25s ease; }
        .dropzone:hover { background: #fdf3e2; border-color: var(--karamel); }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-rise, .btn-simpan::after { animation: none !important; }
        }
    </style>
</head>
@php
    $villaList = ($villas ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator
        ? collect($villas->items())
        : collect($villas ?? []);
    $jumlahVilla = $villaList->count();
    $hargaMin = $villaList->pluck('weekday_price')->filter()->min();
    $hargaMax = $villaList->map(fn($v) => $v->weekend_price ?? $v->weekday_price)->filter()->max();
    $daftarFasilitas = [
        'dispenser' => ['Dispenser', '🚰'],
        'smart-tv' => ['Smart TV', '📺'],
        'water-heater' => ['Water Heater', '♨️'],
        'kamar-mandi-dalam' => ['Kamar Mandi Dalam', '🚿'],
        'kasur' => ['Kasur', '🛏️'],
        'wifi' => ['Wi-Fi', '📶'],
        'sarapan-pagi' => ['Sarapan Pagi', '🍳'],
        'selimut' => ['Selimut', '🛌'],
        'teh-dan-kopi' => ['Teh & Kopi', '☕'],
        'aula' => ['Aula', '🏛️'],
        'kolam-renang' => ['Kolam Renang', '🏊'],
        'ac' => ['AC', '❄️'],
    ];
@endphp
<body class="min-h-screen text-[#4a1f10] relative overflow-x-hidden flex flex-col m-0 p-0"
      :class="modalOpen ? 'overflow-hidden' : ''"
      x-data="{
          modalOpen: false,
          mode: 'add',
          sidebarOpen: false,
          search: '',
          names: {{ json_encode($villaList->pluck('name')->map(fn($n) => \Illuminate\Support\Str::lower($n))->values()) }},
          get noResult() { const q = this.search.toLowerCase().trim(); return q !== '' && !this.names.some(n => n.includes(q)); },
          openAdd() { window.resetVillaForm(); this.mode = 'add'; this.modalOpen = true; }
      }">

{{-- SPRITE ORNAMEN --}}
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

{{-- ORNAMEN LATAR HALAMAN --}}
<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
    <div class="pola-kawung-gelap absolute inset-0"></div>
    <div class="absolute -top-28 -right-28 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full border-[3px] border-[#c97b3d]/20"></div>
    <div class="absolute -top-12 -right-12 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#c97b3d]/15"></div>
    <div class="absolute -bottom-32 -left-32 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full" style="background: rgba(201,123,61,0.08);"></div>
    <div class="orn-dots absolute bottom-6 right-2 sm:right-10 w-28 h-28 sm:w-48 sm:h-48 opacity-20"
         style="-webkit-mask-image: radial-gradient(circle at bottom right, #000, transparent 70%); mask-image: radial-gradient(circle at bottom right, #000, transparent 70%);"></div>
    <span class="animate-bob absolute top-[30%] right-[3%] w-3 h-3 bg-[#c97b3d]/40"></span>
    <span class="animate-bob absolute top-[64%] right-[6%] w-2.5 h-2.5 border-2 border-[#4a1f10]/25" style="animation-delay:1.2s;"></span>
</div>

<!-- MAIN CONTAINER -->
<div class="relative z-10 w-full min-h-screen flex flex-col lg:flex-row gap-5 lg:gap-6 p-3 sm:p-4">

    {{-- 📱 TOPBAR HP --}}
    <header class="lg:hidden relative overflow-hidden rounded-2xl p-3.5 flex justify-between items-center z-30 bg-[#4a1f10] text-[#f7ecd9] shadow-lg">
        <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
        <div class="relative flex items-center gap-2.5">
            <span class="relative w-9 h-9 flex items-center justify-center" aria-hidden="true">
                <span class="absolute inset-0 rounded-full border border-dashed border-[#e8a35f] animate-spin-slow"></span>
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
            </span>
            <span class="font-condensed font-extrabold text-xl leading-none tracking-tight">Admin <span class="text-[#e8a35f]">Villa</span></span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="relative px-3 py-2 rounded-xl bg-[#c97b3d] text-white hover:bg-[#b8692c] transition cursor-pointer flex items-center gap-1.5 text-xs font-bold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
        </button>
    </header>

    {{-- 📑 SIDEBAR UTAMA ADMIN (TERPUSAT) --}}
    @include('admin.sidebar')

    {{-- 💻 MAIN CONTENT --}}
    <main class="flex-1 min-w-0 flex flex-col gap-5 sm:gap-6 w-full py-1">

        {{-- 🌟 HEADER SECTION --}}
        <section class="relative overflow-hidden rounded-[1.6rem] sm:rounded-[2rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl animate-rise"
                 style="background-image: radial-gradient(34rem 20rem at 90% 0%, rgba(201,123,61,.38), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="absolute -top-20 -right-16 w-60 h-60 sm:w-80 sm:h-80 rounded-full border-[3px] border-[#c97b3d]/30 pointer-events-none"></div>
            <div class="absolute -top-8 -right-4 w-36 h-36 sm:w-52 sm:h-52 rounded-full border-2 border-dashed border-[#e8a35f]/40 animate-spin-slow pointer-events-none"></div>
            <svg class="animate-sway absolute bottom-0 right-6 sm:right-16 w-12 h-24 sm:w-20 sm:h-36 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
            <div class="tumpal-karamel absolute bottom-0 left-0 right-0 pointer-events-none"></div>

            <div class="relative px-5 sm:px-10 py-6 sm:py-9 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                        <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Panel Admin</span>
                        <span class="h-px w-10 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                    </div>
                    <h1 class="font-condensed font-black leading-[0.9]" style="font-size: clamp(2rem, 6vw, 3.6rem);">Kelola Katalog Villa</h1>
                    <p class="font-script text-[#e8a35f] text-lg sm:text-2xl mt-1">Kampoeng Ulin, Cikidang</p>
                    <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-2 max-w-xl font-medium leading-relaxed">
                        Tambah & atur unit villa lengkap dengan harga weekday/weekend serta fasilitasnya.
                    </p>

                    {{-- Ringkasan --}}
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-3 mt-5">
                        <div>
                            <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ $jumlahVilla }}</p>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Unit Villa</p>
                        </div>
                        @if($hargaMin)
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] hidden min-[420px]:block"></span>
                        <div class="hidden min-[420px]:block">
                            <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ number_format($hargaMin / 1000, 0, ',', '.') }}K</p>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Termurah / Malam</p>
                        </div>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] hidden sm:block"></span>
                        <div class="hidden sm:block">
                            <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ number_format($hargaMax / 1000, 0, ',', '.') }}K</p>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Tertinggi / Malam</p>
                        </div>
                        @endif
                    </div>
                </div>

                <button type="button" @click="openAdd()" class="btn-karamel relative w-full lg:w-auto px-7 py-4 rounded-2xl font-extrabold text-xs uppercase tracking-[0.14em] shadow-xl flex items-center justify-center gap-2.5 shrink-0 cursor-pointer">
                    <span class="w-6 h-6 rounded-full bg-white/25 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </span>
                    Tambah Villa Baru
                </button>
            </div>
        </section>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold animate-rise">
                <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
                <span class="pt-0.5">{{ session('success') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 bg-rose-50 text-rose-800 border border-rose-200 rounded-2xl text-xs font-semibold animate-rise">
                <p class="font-extrabold mb-1">Data belum tersimpan, periksa kembali:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- TOOLBAR: PENCARIAN --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <h2 class="font-condensed font-black text-2xl sm:text-3xl text-[#4a1f10] leading-none truncate">Daftar Unit Villa</h2>
                <span class="h-px w-10 sm:w-20 bg-gradient-to-r from-[#c97b3d] to-transparent hidden sm:block"></span>
            </div>
            <div class="relative w-full sm:w-72">
                <input type="text" x-model="search" placeholder="Cari nama villa..." class="fld pl-11 rounded-full" style="background:#fffdf8;">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#8a5a44] pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <button type="button" x-show="search !== ''" x-cloak @click="search = ''" class="absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#f1e3cc] text-[#4a1f10] text-xs font-bold cursor-pointer" aria-label="Hapus pencarian">✕</button>
            </div>
        </div>

        {{-- DAFTAR KARTU VILLA --}}
        <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-5 sm:gap-6">
            @forelse($villaList as $villa)
            @php
                $mainImg = Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image);
                $gallery = is_array($villa->gallery) ? $villa->gallery : [];

                // Gabungkan foto utama & galeri, lalu filter agar unik
                $allImages = array_values(array_unique(array_merge([$mainImg], array_map(function($g) {
                    return Str::startsWith($g, 'http') ? $g : asset('storage/' . $g);
                }, $gallery))));
                $jmlFasilitas = is_array($villa->facilities) ? count($villa->facilities) : 0;
            @endphp

            <article class="group relative rounded-[2rem] p-1.5 bg-[#fffaf0] border border-[#c97b3d]/40 shadow-lg hover:-translate-y-1 hover:border-[#c97b3d] transition duration-300 animate-rise"
                    @style(['animation-delay: ' . (($loop->index % 6) * 70) . 'ms'])
                    data-name="{{ Str::lower($villa->name) }}"
                    x-show="search.trim() === '' || $el.dataset.name.includes(search.toLowerCase().trim())"
                    x-transition.opacity
                    x-data="{ 
                        activeIndex: 0, 
                        images: {{ json_encode($allImages) }},
                        timer: null,
                        startSlide() {
                            if(this.images.length > 1) {
                                this.timer = setInterval(() => {
                                    this.activeIndex = (this.activeIndex + 1) % this.images.length;
                                }, 3000);
                            }
                        },
                        stopSlide() {
                            clearInterval(this.timer);
                        }
                    }"
                    x-init="startSlide()"
                    @mouseenter="stopSlide()"
                    @mouseleave="startSlide()">

                <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-40" aria-hidden="true"></span>
                <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-40" aria-hidden="true"></span>

                <div class="relative rounded-[1.6rem] overflow-hidden bg-[#3a1509] text-[#f7ecd9] flex flex-col">

                    {{-- Area Gambar & Slider Otomatis --}}
                    <div class="relative w-full h-64 sm:h-72 overflow-hidden bg-[#2a0e05]">
                        <template x-for="(img, idx) in images" :key="idx">
                            <img :src="img" loading="lazy" alt="{{ $villa->name }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 transform group-hover:scale-105"
                                 :class="activeIndex === idx ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                        </template>

                        {{-- Gradasi coklat di bagian bawah gambar --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509] via-[#3a1509]/20 to-transparent z-20 pointer-events-none"></div>

                        {{-- Badge --}}
                        <div class="absolute top-4 left-4 z-30 bg-[#f7ecd9] text-[#4a1f10] px-3.5 py-1.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider flex items-center gap-1.5 shadow-md">
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span> Newly Listed
                        </div>

                        {{-- Penghitung foto --}}
                        <div class="absolute bottom-16 right-4 z-30 bg-black/35 backdrop-blur-md px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1" x-show="images.length > 1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span x-text="(activeIndex + 1) + '/' + images.length"></span>
                        </div>

                        {{-- Indikator Titik --}}
                        <div class="absolute bottom-5 inset-x-0 flex justify-center items-center gap-1.5 z-30 pointer-events-none" x-show="images.length > 1">
                            <template x-for="(img, idx) in images" :key="'dot-' + idx">
                                <span class="rounded-full transition-all duration-300"
                                      :class="activeIndex === idx ? 'bg-[#e8a35f] w-5 h-1.5' : 'bg-white/45 w-1.5 h-1.5'"></span>
                            </template>
                        </div>

                        {{-- Tombol Aksi (Edit & Hapus) --}}
                        <div class="absolute top-4 right-4 z-30 flex gap-2">
                            <button type="button" onclick="openEditModalFromButton(this)"
                                data-id="{{ $villa->id }}"
                                data-name="{{ $villa->name }}"
                                data-capacity="{{ $villa->capacity }}"
                                data-weekday="{{ $villa->weekday_price }}"
                                data-weekend="{{ $villa->weekend_price ?? $villa->weekday_price }}"
                                data-description="{{ $villa->description }}"
                                data-facilities="{{ json_encode($villa->facilities ?? []) }}"
                                data-shownotice="{{ $villa->show_notice ? '1' : '0' }}"
                                data-noticetext="{{ $villa->notice_text ?? '' }}"
                                data-images="{{ json_encode($allImages) }}"
                                class="bg-[#f7ecd9]/20 backdrop-blur-md hover:bg-[#c97b3d] text-white px-3.5 py-1.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider transition cursor-pointer border border-white/30 shadow-sm flex items-center gap-1.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </button>

                            <form action="{{ route('admin.villa.catalog.destroy', $villa->id) }}" method="POST" onsubmit="return confirm('Hapus villa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-rose-600/50 backdrop-blur-md hover:bg-rose-600 text-white px-3.5 py-1.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider transition cursor-pointer border border-rose-300/40 shadow-sm flex items-center gap-1.5">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Informasi Utama & Harga --}}
                    <div class="relative px-5 sm:px-6 pt-3 pb-3 flex justify-between items-start gap-4">
                        <div class="min-w-0">
                            <h3 class="font-condensed font-black text-2xl sm:text-3xl leading-none text-[#f7ecd9] truncate">{{ $villa->name }}</h3>
                            <div class="flex items-center gap-1.5 mt-1.5">
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] shrink-0"></span>
                                <p class="text-[11px] text-[#f7ecd9]/65 font-semibold truncate">Kampoeng Ulin, Cikidang</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="block font-condensed font-black text-2xl sm:text-3xl leading-none text-[#e8a35f]">Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}</span>
                            <span class="block text-[10px] text-[#f7ecd9]/60 font-semibold mt-1 uppercase tracking-wider">/ malam weekday</span>
                        </div>
                    </div>

                    <div class="tumpal-karamel mx-5 sm:mx-6 opacity-70" aria-hidden="true"></div>

                    {{-- Statistik --}}
                    <div class="px-5 sm:px-6 py-4 grid grid-cols-3 gap-2 text-[11px] font-semibold text-[#f7ecd9]/85">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-[#c97b3d]/20 text-[#e8a35f] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <span class="leading-tight min-w-0"><span class="block text-[9px] uppercase tracking-wider text-[#f7ecd9]/55">Kapasitas</span><span class="block truncate">{{ $villa->capacity }} Orang</span></span>
                        </div>
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-[#c97b3d]/20 text-[#e8a35f] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                            </span>
                            <span class="leading-tight min-w-0"><span class="block text-[9px] uppercase tracking-wider text-[#f7ecd9]/55">Fasilitas</span><span class="block truncate">{{ $jmlFasilitas }} Item</span></span>
                        </div>
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-[#c97b3d]/20 text-[#e8a35f] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <span class="leading-tight min-w-0"><span class="block text-[9px] uppercase tracking-wider text-[#f7ecd9]/55">Weekend</span><span class="block truncate">Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}</span></span>
                        </div>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full relative overflow-hidden py-14 px-6 text-center bg-[#fffaf0] rounded-[2rem] border-2 border-dashed border-[#c97b3d]/50">
                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                <svg class="animate-sway relative mx-auto w-12 h-24 text-[#c97b3d]/60" aria-hidden="true"><use href="#ranting"/></svg>
                <p class="relative font-condensed font-black text-2xl text-[#4a1f10] mt-2">Belum ada unit villa</p>
                <p class="relative text-xs font-semibold text-[#8a5a44] mt-1">Mulai tambahkan unit villa pertama Anda.</p>
                <button type="button" @click="openAdd()" class="btn-karamel relative mt-5 px-6 py-3 rounded-full text-xs font-extrabold uppercase tracking-wider cursor-pointer">Tambah Villa Baru</button>
            </div>
            @endforelse
        </div>

        {{-- Tidak ada hasil pencarian --}}
        <div x-show="noResult" x-cloak class="text-center py-10 bg-[#fffaf0] rounded-[2rem] border border-dashed border-[#c97b3d]/50">
            <p class="font-condensed font-black text-xl text-[#4a1f10]">Villa tidak ditemukan</p>
            <p class="text-xs text-[#8a5a44] font-semibold mt-1">Tidak ada villa dengan nama "<span x-text="search"></span>".</p>
        </div>
    </main>
</div>

{{-- ==================== MODAL TAMBAH / EDIT VILLA ==================== --}}
<div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" @keydown.escape.window="modalOpen = false">

    <div class="absolute inset-0 bg-[#2a0e05]/75 backdrop-blur-sm" @click="modalOpen = false"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

    <div class="relative w-full sm:max-w-3xl lg:max-w-5xl max-h-[96vh] sm:max-h-[92vh] flex flex-col rounded-t-[2rem] sm:rounded-[2rem] bg-[#fbf4e6] overflow-hidden shadow-[0_40px_80px_-20px_rgba(0,0,0,0.7)] border border-[#c97b3d]/40"
         x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 translate-y-10 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-8">

        {{-- Header modal --}}
        <div class="relative shrink-0 overflow-hidden bg-[#4a1f10] text-[#f7ecd9] px-5 sm:px-8 py-4 sm:py-5 flex items-center justify-between gap-4"
             style="background-image: radial-gradient(24rem 14rem at 90% 0%, rgba(201,123,61,.4), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="absolute -top-14 -right-10 w-40 h-40 rounded-full border-[3px] border-[#c97b3d]/30 pointer-events-none"></div>
            <svg class="animate-sway absolute bottom-0 right-20 w-8 h-14 text-[#f7ecd9]/15 pointer-events-none hidden sm:block" aria-hidden="true"><use href="#ranting"/></svg>
            <div class="tumpal-karamel absolute bottom-0 left-0 right-0 pointer-events-none"></div>

            <div class="relative flex items-center gap-3 min-w-0">
                <span class="relative w-11 h-11 sm:w-12 sm:h-12 flex items-center justify-center shrink-0">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#e8a35f] animate-spin-slow"></span>
                    <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#c97b3d] text-[#3a1509] flex items-center justify-center">
                        <svg class="w-3.5 h-7" aria-hidden="true"><use href="#ranting"/></svg>
                    </span>
                </span>
                <div class="min-w-0">
                    <p class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#e8a35f]" x-text="mode === 'edit' ? 'Perbarui Data' : 'Data Baru'"></p>
                    <h2 class="font-condensed font-black text-2xl sm:text-3xl leading-none truncate" x-text="mode === 'edit' ? 'Edit Unit Villa' : 'Tambah Unit Villa Baru'"></h2>
                </div>
            </div>
            <button type="button" @click="modalOpen = false" class="relative w-10 h-10 shrink-0 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 flex items-center justify-center text-[#f7ecd9] font-bold transition cursor-pointer" aria-label="Tutup">✕</button>
        </div>

        {{-- FORM (satu form untuk tambah & edit) --}}
        <form id="formVilla" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col"
              action="{{ route('admin.villa.catalog.store') }}"
              oninput="updatePreview()" onchange="updatePreview()">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="method_field" disabled>

            <div class="flex-1 min-h-0 grid lg:grid-cols-[1fr_19rem]">

                {{-- ===== KOLOM FORM ===== --}}
                <div class="overflow-y-auto custom-scrollbar p-5 sm:p-8 space-y-7 relative">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

                    {{-- 01 INFORMASI DASAR --}}
                    <section class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">01</span>
                            <div class="min-w-0">
                                <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Informasi Dasar</h3>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Nama dan kapasitas unit villa</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        <div class="grid sm:grid-cols-[1fr_11rem] gap-4">
                            <div>
                                <label class="lbl" for="f_name">Nama Villa</label>
                                <input type="text" id="f_name" name="name" required placeholder="Contoh: Villa Kupu-Kupu" class="fld">
                            </div>
                            <div>
                                <label class="lbl" for="f_capacity">Kapasitas (Orang)</label>
                                <div class="flex items-stretch rounded-[14px] border-[1.5px] border-[#e3cfae] bg-[#fffdf8] overflow-hidden focus-within:border-[#c97b3d] focus-within:shadow-[0_0_0_4px_rgba(201,123,61,.2)] transition">
                                    <button type="button" onclick="stepCapacity(-1)" class="w-11 shrink-0 text-lg font-black text-[#4a1f10] hover:bg-[#f1e3cc] transition cursor-pointer" aria-label="Kurangi">−</button>
                                    <input type="number" id="f_capacity" name="capacity" required min="1" placeholder="10" class="w-full text-center bg-transparent outline-none font-extrabold text-base sm:text-sm text-[#4a1f10] py-3 [appearance:textfield]">
                                    <button type="button" onclick="stepCapacity(1)" class="w-11 shrink-0 text-lg font-black text-[#4a1f10] hover:bg-[#f1e3cc] transition cursor-pointer" aria-label="Tambah">+</button>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 02 HARGA --}}
                    <section class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">02</span>
                            <div class="min-w-0">
                                <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Harga Per Malam</h3>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Tarif weekday dan weekend dipisah</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-[#fff1dc] border border-[#c97b3d]/30">
                            <div>
                                <label class="lbl" for="f_weekday">Harga Weekday (Sen-Kam)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-extrabold text-[#8b2611] bg-[#f7ecd9] rounded-lg px-2 py-1">Rp</span>
                                    <input type="number" id="f_weekday" name="weekday_price" required min="0" placeholder="500000" class="fld pl-14 [appearance:textfield]">
                                </div>
                                <p class="hint" id="hint_weekday">= Rp 0</p>
                            </div>
                            <div>
                                <label class="lbl" for="f_weekend">Harga Weekend (Jum-Min)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] font-extrabold text-[#8b2611] bg-[#f7ecd9] rounded-lg px-2 py-1">Rp</span>
                                    <input type="number" id="f_weekend" name="weekend_price" required min="0" placeholder="750000" class="fld pl-14 [appearance:textfield]">
                                </div>
                                <p class="hint" id="hint_weekend">= Rp 0</p>
                            </div>
                        </div>
                    </section>

                    {{-- 03 DESKRIPSI --}}
                    <section class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">03</span>
                            <div class="min-w-0">
                                <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Deskripsi</h3>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Ceritakan keunggulan unit ini</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>
                        <textarea id="f_description" name="description" rows="3" placeholder="Tuliskan deskripsi menarik mengenai unit villa ini..." class="fld resize-y"></textarea>
                    </section>

                    {{-- 04 FASILITAS --}}
                    <section class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">04</span>
                            <div class="min-w-0">
                                <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Fasilitas Unit</h3>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Ketuk untuk memilih fasilitas</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-[11px] font-bold text-[#8a5a44]"><span id="fac_count" class="font-black text-[#4a1f10]">0</span> dari {{ count($daftarFasilitas) }} dipilih</span>
                            <div class="flex gap-2">
                                <button type="button" onclick="selectAllFacilities(true)" class="px-3 py-1.5 rounded-full bg-[#f1e3cc] hover:bg-[#e8d5b4] text-[10px] font-extrabold uppercase tracking-wider text-[#4a1f10] transition cursor-pointer">Pilih Semua</button>
                                <button type="button" onclick="selectAllFacilities(false)" class="px-3 py-1.5 rounded-full border border-[#e3cfae] hover:bg-[#f1e3cc] text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44] transition cursor-pointer">Reset</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            @foreach($daftarFasilitas as $key => [$label, $emoji])
                            <label class="cursor-pointer block">
                                <input type="checkbox" name="facilities[]" value="{{ $key }}" class="facility-checkbox sr-only">
                                <span class="fac-card flex items-center gap-2 px-3 py-2.5 rounded-xl border-[1.5px] border-[#e3cfae] bg-[#fffdf8] text-[#4a1f10] text-xs font-bold transition select-none hover:border-[#c97b3d]">
                                    <span class="text-base leading-none shrink-0">{{ $emoji }}</span>
                                    <span class="flex-1 leading-tight">{{ $label }}</span>
                                    <svg class="fac-check w-3.5 h-3.5 text-[#e8a35f] shrink-0" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </section>

                    {{-- 05 PEMBERITAHUAN --}}
                    <section class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">05</span>
                            <div class="min-w-0">
                                <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Pemberitahuan Tamu</h3>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional, tampil di halaman detail villa</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        <label class="flex items-center justify-between gap-4 cursor-pointer p-4 rounded-2xl bg-[#fffdf8] border-[1.5px] border-[#e3cfae] hover:border-[#c97b3d] transition">
                            <span class="min-w-0">
                                <span class="block text-xs font-extrabold text-[#4a1f10] uppercase tracking-wider">Tampilkan Pemberitahuan Khusus</span>
                                <span class="block text-[11px] text-[#8a5a44] font-medium mt-0.5">Misalnya perlengkapan yang tidak disediakan</span>
                            </span>
                            <input type="checkbox" id="f_show_notice" name="show_notice" value="1" onchange="toggleNoticeBox(this.checked)" class="sr-only">
                            <span class="sw"></span>
                        </label>

                        <div id="notice_box_container" class="mt-3" style="display: none;">
                            <label class="lbl" for="f_notice_text">Isi Pesan / Pemberitahuan</label>
                            <textarea id="f_notice_text" name="notice_text" rows="2" class="fld resize-y" placeholder="Contoh: Unit villa ini tidak menyediakan perlengkapan mandi..."></textarea>
                        </div>
                    </section>

                    {{-- 06 FOTO --}}
                    <section class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">06</span>
                            <div class="min-w-0">
                                <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Galeri Foto</h3>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5" id="foto_hint">Foto utama wajib diisi</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        {{-- Foto saat ini (hanya saat edit) --}}
                        <div id="current_photos_box" class="mb-4 hidden">
                            <p class="lbl">Foto Saat Ini</p>
                            <div id="current_photos" class="flex gap-2 overflow-x-auto no-scrollbar pb-1"></div>
                        </div>

                        {{-- Foto utama --}}
                        <p class="lbl" id="lbl_main">1. Foto Utama / Tampak Depan</p>
                        <label class="dropzone relative flex items-center gap-4 p-3 sm:p-4 rounded-2xl cursor-pointer">
                            <span id="main_preview_box" class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl bg-[#f1e3cc] border border-[#e3cfae] overflow-hidden flex items-center justify-center shrink-0 text-[#c97b3d]">
                                <svg id="main_placeholder" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <img id="main_preview_img" class="hidden w-full h-full object-cover" alt="Pratinjau foto utama">
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-extrabold text-[#4a1f10]" id="main_file_label">Klik untuk memilih foto utama</span>
                                <span class="block text-[11px] text-[#8a5a44] font-medium mt-0.5">Format JPG, JPEG, atau PNG</span>
                            </span>
                            <input type="file" id="f_image" name="image" accept=".jpg, .jpeg, .png" required onchange="previewMain(this)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        </label>

                        {{-- Galeri pendukung --}}
                        <div class="flex items-center justify-between gap-2 mt-5 mb-2">
                            <p class="lbl !mb-0">2. Galeri Foto Pendukung</p>
                            <button type="button" onclick="addPhotoInput('container-galeri')" class="px-3.5 py-2 rounded-full bg-[#4a1f10] hover:bg-[#6b2a14] text-[#e8a35f] text-[10px] font-extrabold uppercase tracking-wider transition cursor-pointer flex items-center gap-1.5 shrink-0">
                                <span class="text-sm leading-none">+</span> Tambah Kotak Foto
                            </button>
                        </div>
                        <p class="text-[11px] text-[#8a5a44] font-medium mb-3">Setiap kotak bisa berisi banyak foto sekaligus. Klik "+ Tambah Kotak Foto" untuk menambah kotak lain.</p>

                        <div id="container-galeri" class="space-y-2.5">
                            <div class="galeri-row flex items-center gap-2 bg-[#fffdf8] p-2.5 rounded-xl border border-[#e3cfae]">
                                <div class="flex-1 min-w-0">
                                    <label class="block font-bold text-[#4a1f10]/80 text-[10px] mb-1">Galeri Foto (Bisa Pilih Banyak)</label>
                                    <input type="file" name="images[]" accept=".jpg, .jpeg, .png" multiple onchange="refreshGaleriPreview()" class="galeri-input w-full text-xs font-bold file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#f1e3cc] file:text-[#4a1f10] file:font-extrabold cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div id="galeri_preview" class="grid grid-cols-4 sm:grid-cols-6 gap-2 mt-3"></div>
                    </section>
                </div>

                {{-- ===== KOLOM PRATINJAU (DESKTOP) ===== --}}
                <aside class="hidden lg:flex flex-col gap-4 overflow-y-auto custom-scrollbar p-6 bg-[#4a1f10] text-[#f7ecd9] relative">
                    <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
                    <div class="absolute -bottom-20 -left-16 w-56 h-56 rounded-full border-[3px] border-[#c97b3d]/25 pointer-events-none"></div>
                    <svg class="animate-sway absolute bottom-2 right-3 w-10 h-20 text-[#f7ecd9]/10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

                    <div class="relative flex items-center gap-2">
                        <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Pratinjau Kartu</p>
                        <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                    </div>

                    <div class="relative rounded-[1.6rem] p-1.5 bg-[#fffaf0]/10 border border-[#c97b3d]/50">
                        <div class="rounded-[1.3rem] overflow-hidden bg-[#3a1509]">
                            <div class="relative h-40 bg-[#2a0e05] flex items-center justify-center text-[#c97b3d]/60">
                                <svg id="prev_placeholder" class="w-10 h-20" aria-hidden="true"><use href="#ranting"/></svg>
                                <img id="prev_img" class="hidden absolute inset-0 w-full h-full object-cover" alt="Pratinjau">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509] via-transparent to-transparent"></div>
                                <span class="absolute top-3 left-3 bg-[#f7ecd9] text-[#4a1f10] px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wider">Newly Listed</span>
                            </div>
                            <div class="p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p id="prev_name" class="font-condensed font-black text-xl leading-none truncate">Nama Villa</p>
                                        <p class="text-[10px] text-[#f7ecd9]/60 font-semibold mt-1">Kampoeng Ulin, Cikidang</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p id="prev_wd" class="font-condensed font-black text-xl leading-none text-[#e8a35f]">Rp 0</p>
                                        <p class="text-[9px] text-[#f7ecd9]/55 font-semibold mt-1 uppercase tracking-wider">/ malam</p>
                                    </div>
                                </div>
                                <div class="tumpal-karamel my-3 opacity-70"></div>
                                <div class="grid grid-cols-3 gap-1 text-[10px] font-semibold text-[#f7ecd9]/80">
                                    <span><span class="block text-[8px] uppercase tracking-wider text-[#f7ecd9]/50">Kapasitas</span><span id="prev_cap">0</span> Orang</span>
                                    <span><span class="block text-[8px] uppercase tracking-wider text-[#f7ecd9]/50">Fasilitas</span><span id="prev_fac">0</span> Item</span>
                                    <span><span class="block text-[8px] uppercase tracking-wider text-[#f7ecd9]/50">Weekend</span><span id="prev_we">Rp 0</span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ul class="relative space-y-2.5 text-[11px] text-[#f7ecd9]/75 font-medium leading-relaxed">
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Foto utama dipakai sebagai gambar pertama di katalog.</li>
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Harga weekday dan weekend ditampilkan sesuai hari tamu mencari villa.</li>
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Pratinjau ini hanya gambaran, data baru tersimpan setelah menekan tombol simpan.</li>
                    </ul>
                </aside>
            </div>

            {{-- Footer tombol (selalu terlihat) --}}
            <div class="shrink-0 relative flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 px-5 sm:px-8 py-4 bg-[#fbf4e6] border-t border-[#c97b3d]/30">
                <button type="button" @click="modalOpen = false" class="px-6 py-3.5 rounded-full border-[1.5px] border-[#e3cfae] hover:bg-[#f1e3cc] text-xs font-extrabold uppercase tracking-[0.14em] text-[#4a1f10] transition cursor-pointer">Batal</button>
                <button type="submit" class="btn-simpan px-8 py-3.5 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] cursor-pointer flex items-center justify-center gap-2">
                    <span x-text="mode === 'edit' ? 'Perbarui Villa' : 'Simpan Villa'"></span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT: FORM TAMBAH/EDIT, PRATINJAU, DAN KOTAK FOTO DINAMIS -->
<script>
    const STORE_URL = "{{ route('admin.villa.catalog.store') }}";
    const UPDATE_BASE = "{{ url('admin/villa/catalog') }}/";

    function rp(n) {
        n = parseInt(n, 10);
        return 'Rp ' + (isNaN(n) ? 0 : n).toLocaleString('id-ID');
    }

    function stepCapacity(delta) {
        const el = document.getElementById('f_capacity');
        const v = parseInt(el.value || '0', 10) + delta;
        el.value = Math.max(1, v);
        updatePreview();
    }

    function selectAllFacilities(state) {
        document.querySelectorAll('.facility-checkbox').forEach(cb => cb.checked = state);
        updatePreview();
    }

    function toggleNoticeBox(show) {
        document.getElementById('notice_box_container').style.display = show ? 'block' : 'none';
    }

    function updatePreview() {
        const g = id => document.getElementById(id);
        const name = g('f_name').value.trim();
        g('prev_name').textContent = name || 'Nama Villa';
        g('prev_cap').textContent = g('f_capacity').value || 0;
        g('prev_wd').textContent = rp(g('f_weekday').value);
        g('prev_we').textContent = rp(g('f_weekend').value);
        g('hint_weekday').textContent = '= ' + rp(g('f_weekday').value);
        g('hint_weekend').textContent = '= ' + rp(g('f_weekend').value);
        const jml = document.querySelectorAll('.facility-checkbox:checked').length;
        g('prev_fac').textContent = jml;
        g('fac_count').textContent = jml;
    }

    function setPrevImage(src) {
        const img = document.getElementById('prev_img');
        const ph = document.getElementById('prev_placeholder');
        if (src) { img.src = src; img.classList.remove('hidden'); ph.classList.add('hidden'); }
        else { img.removeAttribute('src'); img.classList.add('hidden'); ph.classList.remove('hidden'); }
    }

    function previewMain(input) {
        const file = input.files && input.files[0];
        const img = document.getElementById('main_preview_img');
        const ph = document.getElementById('main_placeholder');
        const label = document.getElementById('main_file_label');
        if (file) {
            const url = URL.createObjectURL(file);
            img.src = url; img.classList.remove('hidden'); ph.classList.add('hidden');
            label.textContent = file.name;
            setPrevImage(url);
        } else {
            img.classList.add('hidden'); ph.classList.remove('hidden');
            label.textContent = 'Klik untuk memilih foto utama';
        }
    }

    function refreshGaleriPreview() {
        const box = document.getElementById('galeri_preview');
        box.innerHTML = '';
        document.querySelectorAll('.galeri-input').forEach(inp => {
            Array.from(inp.files || []).forEach(f => {
                const d = document.createElement('div');
                d.className = 'aspect-square rounded-xl overflow-hidden border border-[#e3cfae] bg-[#f1e3cc]';
                d.innerHTML = '<img class="w-full h-full object-cover" alt="Pratinjau galeri">';
                d.firstChild.src = URL.createObjectURL(f);
                box.appendChild(d);
            });
        });
    }

    function addPhotoInput(containerId) {
        const container = document.getElementById(containerId || 'container-galeri');
        const div = document.createElement('div');
        div.className = 'galeri-row flex items-center gap-2 bg-[#fffdf8] p-2.5 rounded-xl border border-[#e3cfae]';
        div.innerHTML = `
            <div class="flex-1 min-w-0">
                <label class="block font-bold text-[#4a1f10]/80 text-[10px] mb-1">Galeri Foto Tambahan (Bisa Pilih Banyak)</label>
                <input type="file" name="images[]" accept=".jpg, .jpeg, .png" multiple onchange="refreshGaleriPreview()" class="galeri-input w-full text-xs font-bold file:mr-2 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#f1e3cc] file:text-[#4a1f10] file:font-extrabold cursor-pointer">
            </div>
            <button type="button" onclick="this.parentElement.remove(); refreshGaleriPreview();" class="w-9 h-9 shrink-0 rounded-full bg-rose-100 hover:bg-rose-200 text-rose-600 flex items-center justify-center font-bold text-xs transition cursor-pointer" title="Hapus Kotak Ini">✕</button>
        `;
        container.appendChild(div);
    }

    // Kembalikan form ke kondisi "tambah baru"
    function resetVillaForm() {
        const form = document.getElementById('formVilla');
        form.reset();
        form.action = STORE_URL;
        document.getElementById('method_field').disabled = true;
        document.getElementById('f_image').required = true;
        document.getElementById('foto_hint').textContent = 'Foto utama wajib diisi';
        document.getElementById('lbl_main').textContent = '1. Foto Utama / Tampak Depan';
        // hapus kotak galeri tambahan (sisakan satu)
        document.querySelectorAll('#container-galeri .galeri-row').forEach((row, i) => { if (i > 0) row.remove(); });
        document.getElementById('galeri_preview').innerHTML = '';
        document.getElementById('current_photos_box').classList.add('hidden');
        document.getElementById('current_photos').innerHTML = '';
        previewMain({ files: [] });
        setPrevImage(null);
        toggleNoticeBox(false);
        updatePreview();
    }

    // Isi form dari tombol Edit pada kartu villa
    function openEditModalFromButton(btn) {
        resetVillaForm();

        const g = id => document.getElementById(id);
        const facilities = JSON.parse(btn.getAttribute('data-facilities') || '[]');
        const images = JSON.parse(btn.getAttribute('data-images') || '[]');
        const showNotice = btn.getAttribute('data-shownotice') === '1';

        g('f_name').value = btn.getAttribute('data-name') || '';
        g('f_capacity').value = btn.getAttribute('data-capacity') || '';
        g('f_weekday').value = btn.getAttribute('data-weekday') || '';
        g('f_weekend').value = btn.getAttribute('data-weekend') || '';
        g('f_description').value = btn.getAttribute('data-description') || '';

        document.querySelectorAll('.facility-checkbox').forEach(cb => { cb.checked = facilities.includes(cb.value); });

        g('f_show_notice').checked = showNotice;
        g('f_notice_text').value = btn.getAttribute('data-noticetext') || '';
        toggleNoticeBox(showNotice);

        // Mode edit: PUT ke URL villa, foto utama tidak wajib
        const form = g('formVilla');
        form.action = UPDATE_BASE + btn.getAttribute('data-id');
        g('method_field').disabled = false;
        g('f_image').required = false;
        g('foto_hint').textContent = 'Kosongkan jika tidak ingin mengubah foto';
        g('lbl_main').textContent = '1. Ganti Foto Utama Baru (Opsional)';

        // Foto saat ini
        if (images.length) {
            g('current_photos_box').classList.remove('hidden');
            g('current_photos').innerHTML = images.map(src =>
                '<img src="' + src + '" class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-[#e3cfae] shrink-0" alt="Foto saat ini">'
            ).join('');
            setPrevImage(images[0]);
        }

        updatePreview();

        const root = Alpine.$data(document.body);
        root.mode = 'edit';
        root.modalOpen = true;
    }

    function closeEditModal() {
        Alpine.$data(document.body).modalOpen = false;
    }

    document.addEventListener('DOMContentLoaded', updatePreview);
</script>
</body>
</html>