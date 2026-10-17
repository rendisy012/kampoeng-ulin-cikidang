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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --bata: #8b2611;
            --karamel: #c97b3d;
            --karamel-muda: #e8a35f;
            --border: #e3cfae;
        }
        html { -webkit-text-size-adjust: 100%; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--krem); color: var(--coklat-tua); overflow-x: hidden; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }
        [x-cloak] { display: none !important; }

        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }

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
        @keyframes rise { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
        @keyframes shine { from { transform: translateX(-120%) skewX(-20deg); } to { transform: translateX(260%) skewX(-20deg); } }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-rise { animation: rise .8s cubic-bezier(.16,1,.3,1) both; }

        /* ===== Isian ===== */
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

        .dropzone { border: 2px dashed rgba(201,123,61,.6); background: #fffdf8; transition: background .25s ease, border-color .25s ease; }
        .dropzone:hover { background: #fdf3e2; border-color: var(--karamel); }

        .btn-simpan { position: relative; overflow: hidden; background: var(--coklat-tua); color: var(--karamel-muda); transition: background .25s ease, transform .15s ease; box-shadow: 0 16px 30px -10px rgba(74,31,16,.75); }
        .btn-simpan:hover { background: var(--coklat); transform: translateY(-1px); }
        .btn-simpan:active { transform: scale(.99); }
        .btn-simpan::after { content: ""; position: absolute; top: 0; bottom: 0; width: 30%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent); transform: translateX(-120%) skewX(-20deg); animation: shine 5s ease-in-out 1.5s infinite; }
        .btn-karamel { background: var(--karamel); color: #fff; transition: background .2s ease, transform .15s ease; }
        .btn-karamel:hover { background: #b8692c; transform: translateY(-1px); }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-rise, .btn-simpan::after { animation: none !important; }
        }
    </style>
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen text-[#4a1f10] relative p-2 sm:p-4 lg:p-6">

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
    <span class="animate-bob absolute top-[64%] left-[2%] w-2.5 h-2.5 border-2 border-[#4a1f10]/25" style="animation-delay:1.2s;"></span>
</div>

<!-- MAIN CONTAINER -->
<div class="w-full mx-auto relative flex flex-col lg:flex-row gap-5 z-20">

    <!-- 📱 TOPBAR HP -->
    <header class="lg:hidden relative overflow-hidden rounded-2xl p-3.5 flex justify-between items-center z-30 bg-[#4a1f10] text-[#f7ecd9] shadow-lg">
        <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
        <div class="relative flex items-center gap-2.5">
            <span class="relative w-9 h-9 flex items-center justify-center" aria-hidden="true">
                <span class="absolute inset-0 rounded-full border border-dashed border-[#e8a35f] animate-spin-slow"></span>
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
            </span>
            <span class="font-condensed font-extrabold text-xl leading-none tracking-tight">Kampoeng <span class="text-[#e8a35f]">Ulin</span></span>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="relative px-3 py-2 rounded-xl bg-[#c97b3d] text-white hover:bg-[#b8692c] transition cursor-pointer flex items-center gap-1.5 text-xs font-bold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
        </button>
    </header>

    <!-- 📑 SIDEBAR TERPUSAT -->
    @include('admin.sidebar')

    <!-- Overlay gelap saat sidebar HP terbuka -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-[#2a0e05]/55 backdrop-blur-sm z-40 lg:hidden"></div>

    <!-- 💻 MAIN CONTENT -->
    <main class="flex-1 flex flex-col gap-4 sm:gap-6 w-full z-20 min-w-0">

        <!-- TOP BAR ATAS -->
        <header class="relative overflow-hidden px-4 sm:px-6 py-3 rounded-[1.6rem] sm:rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 shadow-md flex justify-between items-center gap-4 animate-rise">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
            <div class="relative flex items-center gap-2.5 min-w-0">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <span class="font-condensed font-black text-xl sm:text-2xl leading-none tracking-tight text-[#4a1f10] truncate">Kampoeng <span class="text-[#8b2611]">Ulin</span></span>
                <span class="hidden min-[420px]:inline-block text-[9px] bg-[#4a1f10] text-[#e8a35f] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider">admin restoran</span>
            </div>

            <div class="relative flex items-center gap-3 shrink-0">
                <div class="hidden sm:flex flex-col text-right leading-tight">
                    <span class="text-xs font-extrabold text-[#4a1f10]">{{ auth()->user()->name }}</span>
                    <span class="text-[10px] text-[#8a5a44] font-semibold flex items-center justify-end gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Online</span>
                </div>
                <div class="relative w-10 h-10">
                    <span class="absolute -inset-1 rounded-full border border-dashed border-[#c97b3d]/70 animate-spin-slow"></span>
                    <div class="relative w-full h-full rounded-full bg-[#4a1f10] text-[#e8a35f] font-condensed font-black text-base flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- HEADER SECTION -->
        <section class="relative overflow-hidden rounded-[1.6rem] sm:rounded-[2rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl animate-rise"
                 style="background-image: radial-gradient(30rem 16rem at 90% 0%, rgba(201,123,61,.38), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="absolute -top-16 -right-12 w-48 h-48 sm:w-64 sm:h-64 rounded-full border-[3px] border-[#c97b3d]/30 pointer-events-none"></div>
            <div class="absolute -top-6 -right-2 w-28 h-28 sm:w-40 sm:h-40 rounded-full border-2 border-dashed border-[#e8a35f]/40 animate-spin-slow pointer-events-none"></div>
            <svg class="animate-sway absolute bottom-0 right-6 sm:right-16 w-10 h-20 sm:w-14 sm:h-28 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
            <div class="tumpal-karamel absolute bottom-0 left-0 right-0 pointer-events-none"></div>

            <div class="relative px-5 sm:px-8 py-5 sm:py-7 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Pengaturan Restoran</span>
                        <span class="h-px w-10 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                    </div>
                    <h1 class="font-condensed font-black leading-[0.92]" style="font-size: clamp(1.8rem, 5vw, 3rem);">Kelola Tampilan Resto</h1>
                    <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-1.5 font-medium max-w-xl">Atur banner promo slide dan spotlight spesial restoran</p>
                </div>
                <a href="{{ route('admin.resto.menu.index') }}" class="btn-karamel relative w-full sm:w-auto text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-full shadow-lg flex items-center justify-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Kelola Menu</span>
                </a>
            </div>
        </section>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs sm:text-sm font-bold animate-rise">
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

        <!-- FORM SETTINGS -->
        <form action="{{ route('admin.resto.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 sm:space-y-6 pb-4">
            @csrf
            @method('PUT')

            <!-- FIELD TERSEMBUNYI UNTUK MENJAGA LOGIKA DATABASE ASLI (MENCEGAH ERROR NULL) -->
            <input type="hidden" name="hero_title" value="{{ old('hero_title', $setting->hero_title ?? 'Kampoeng Ulin') }}">
            <input type="hidden" name="hero_description" value="{{ old('hero_description', $setting->hero_description ?? 'Resto & Kuliner') }}">

            @php
                $spotlightUrl = (isset($setting->spotlight_image) && $setting->spotlight_image)
                    ? (Str::startsWith($setting->spotlight_image, 'http') ? $setting->spotlight_image : asset('storage/' . $setting->spotlight_image))
                    : '';
            @endphp

            <!-- ==================== 01: BANNER PROMO SLIDE ==================== ==================== -->
            <section class="relative rounded-[1.6rem] sm:rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 shadow-lg p-1.5 sm:p-2" x-data="bannerManager()"
                     data-banners="{{ json_encode(old('banners', $setting->banners ?? [])) }}"
                     data-storage="{{ asset('storage') }}/">
                <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>
                <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-10" aria-hidden="true"></span>

                <div class="relative overflow-hidden rounded-[1.3rem] sm:rounded-[1.6rem] bg-[#fffdf8] border border-[#e3cfae] p-4 sm:p-6 space-y-5">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

                    <div class="relative flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-lg shrink-0">01</span>
                            <div class="min-w-0">
                                <h2 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Banner Promo Slide</h2>
                                <p class="text-[11px] sm:text-xs text-[#8a5a44] font-medium mt-1">Tambah, edit teks, atau hapus banner iklan. Pratinjau langsung tampil di tiap banner.</p>
                            </div>
                        </div>
                        <button type="button" @click="addBanner()"
                                class="btn-karamel w-full sm:w-auto text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-full shadow-md flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                            <span class="w-5 h-5 rounded-full bg-white/25 flex items-center justify-center text-sm leading-none">+</span>
                            Tambah Banner Baru
                        </button>
                    </div>

                    <!-- DAFTAR BANNER -->
                    <div class="relative space-y-4">
                        <template x-for="(banner, index) in banners" :key="banner.uid">
                            <article class="rounded-2xl border border-[#e3cfae] bg-[#fffaf0] overflow-hidden shadow-sm">
                                <div class="flex items-center justify-between gap-3 px-4 py-2.5 bg-[#f7ecd9] border-b border-[#e3cfae]">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-7 h-7 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-sm shrink-0" x-text="index + 1"></span>
                                        <span class="font-condensed font-extrabold text-lg text-[#4a1f10] leading-none truncate" x-text="banner.title ? banner.title : 'Banner Baru'"></span>
                                    </div>
                                    <button type="button" @click="removeBanner(index)" class="shrink-0 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold px-3 py-1.5 rounded-full border border-rose-200 transition cursor-pointer flex items-center gap-1.5 text-[11px] uppercase tracking-wider" title="Hapus Banner">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </div>

                                <div class="p-4 grid lg:grid-cols-[1fr_17rem] gap-5">
                                    <!-- Kolom isian -->
                                    <div class="space-y-3.5 min-w-0">
                                        <input type="hidden" :name="`banners[${index}][existing_image]`" :value="banner.image_path">

                                        <div class="grid sm:grid-cols-2 gap-3.5">
                                            <div>
                                                <label class="lbl">Tag</label>
                                                <input type="text" :name="`banners[${index}][tag]`" x-model="banner.tag" placeholder="Cth: 🔥 MOST POPULAR" class="fld">
                                            </div>
                                            <div>
                                                <label class="lbl">Badge</label>
                                                <input type="text" :name="`banners[${index}][badge]`" x-model="banner.badge" placeholder="Cth: Favorit" class="fld">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="lbl">Judul Banner Promo</label>
                                            <input type="text" :name="`banners[${index}][title]`" x-model="banner.title" placeholder="Judul banner promo..." class="fld">
                                        </div>

                                        <div>
                                            <label class="lbl">Deskripsi Ringkas</label>
                                            <textarea :name="`banners[${index}][desc]`" x-model="banner.desc" rows="2" placeholder="Deskripsi ringkas promo..." class="fld resize-y"></textarea>
                                        </div>

                                        <div>
                                            <label class="lbl">Background Image</label>
                                            <label class="dropzone relative flex items-center gap-3 p-3 rounded-2xl cursor-pointer">
                                                <span class="w-16 h-12 rounded-xl bg-[#f1e3cc] border border-[#e3cfae] overflow-hidden flex items-center justify-center shrink-0 text-[#c97b3d]">
                                                    <img x-show="imgOf(banner)" :src="imgOf(banner)" class="w-full h-full object-cover" alt="" x-cloak>
                                                    <svg x-show="!imgOf(banner)" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="block text-xs font-extrabold text-[#4a1f10] truncate" x-text="banner._fileName || (imgOf(banner) ? 'Klik untuk mengganti gambar' : 'Klik untuk memilih gambar')"></span>
                                                    <span class="block text-[11px] font-semibold text-[#8a5a44] mt-0.5" x-text="imgOf(banner) ? 'Gambar aktif' : 'Format gambar (JPG, PNG, dll)'"></span>
                                                </span>
                                                <input type="file" :name="`banners[${index}][bg_image]`" accept="image/*" @change="onBannerFile(banner, $event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Pratinjau banner -->
                                    <div class="min-w-0">
                                        <p class="lbl flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Pratinjau</p>
                                        <div class="relative h-44 rounded-2xl overflow-hidden bg-[#3a1509] border-[3px] border-[#f7ecd9] shadow-lg">
                                            <img x-show="imgOf(banner)" :src="imgOf(banner)" class="absolute inset-0 w-full h-full object-cover" alt="" x-cloak>
                                            <div class="absolute inset-0 bg-gradient-to-r from-[#3a1509]/90 via-[#3a1509]/55 to-[#3a1509]/10"></div>
                                            <div class="absolute inset-0 pola-kawung opacity-60"></div>
                                            <div class="relative h-full p-3.5 flex flex-col justify-center gap-1.5 text-[#f7ecd9]">
                                                <span class="self-start max-w-full truncate bg-[#c97b3d] text-white px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider" x-text="banner.tag || 'TAG'"></span>
                                                <p class="font-condensed font-black text-xl leading-[0.95] line-clamp-3" x-text="banner.title || 'Judul Banner'"></p>
                                                <p class="text-[10px] text-[#f7ecd9]/80 font-medium leading-snug line-clamp-2" x-text="banner.desc || 'Deskripsi ringkas promo.'"></p>
                                            </div>
                                            <span x-show="banner.badge" class="absolute top-2.5 right-2.5 bg-[#f7ecd9] text-[#4a1f10] px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider" x-text="banner.badge" x-cloak></span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </template>

                        <template x-if="banners.length === 0">
                            <div class="relative overflow-hidden text-center py-10 px-6 rounded-2xl border-2 border-dashed border-[#c97b3d]/50 bg-[#fffaf0]">
                                <svg class="animate-sway mx-auto w-10 h-20 text-[#c97b3d]/50" aria-hidden="true"><use href="#ranting"/></svg>
                                <p class="font-condensed font-black text-xl text-[#4a1f10] mt-2">Belum ada banner slide promo</p>
                                <p class="text-xs text-[#8a5a44] font-semibold mt-1">Klik tombol "Tambah Banner Baru" di atas.</p>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- ==================== 02: SPOTLIGHT ==================== -->
            <section class="relative rounded-[1.6rem] sm:rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 shadow-lg p-1.5 sm:p-2" x-data="spotlightManager()"
                     data-tag="{{ old('spotlight_tag', $setting->spotlight_tag ?? '') }}"
                     data-title="{{ old('spotlight_title', $setting->spotlight_title ?? '') }}"
                     data-description="{{ old('spotlight_description', $setting->spotlight_description ?? '') }}"
                     data-preview="{{ $spotlightUrl }}">
                <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>
                <span class="absolute -bottom-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-10" aria-hidden="true"></span>

                <div class="relative overflow-hidden rounded-[1.3rem] sm:rounded-[1.6rem] bg-[#fffdf8] border border-[#e3cfae] p-4 sm:p-6 space-y-5">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <input type="hidden" name="delete_spotlight_image" :value="deleteSpotlight ? '1' : '0'">

                    <div class="relative flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-lg shrink-0">02</span>
                        <div class="min-w-0">
                            <h2 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Spotlight Spesial</h2>
                            <p class="text-[11px] sm:text-xs text-[#8a5a44] font-medium mt-1">Bagian bawah halaman restoran</p>
                        </div>
                    </div>

                    <div class="relative grid lg:grid-cols-[1fr_20rem] gap-6">
                        <!-- Isian -->
                        <div class="space-y-3.5 min-w-0">
                            <div>
                                <label class="lbl">Tag Spotlight (Atas Judul)</label>
                                <input type="text" name="spotlight_tag" x-model="tag" placeholder="Contoh: Sajikan Spesial" class="fld">
                            </div>
                            <div>
                                <label class="lbl">Judul Spotlight</label>
                                <input type="text" name="spotlight_title" x-model="title" placeholder="Contoh: Cemilan Khas & Minuman Segar Alam" class="fld">
                            </div>
                            <div>
                                <label class="lbl">Deskripsi Spotlight</label>
                                <textarea name="spotlight_description" x-model="description" rows="3" placeholder="Tuliskan deskripsi spotlight..." class="fld resize-y"></textarea>
                            </div>

                            <div>
                                <label class="lbl">Foto Spotlight (Sisi Kiri)</label>
                                <label class="dropzone relative flex items-center gap-3 p-3 rounded-2xl cursor-pointer">
                                    <span class="w-16 h-16 rounded-full bg-[#f1e3cc] border-2 border-[#c97b3d]/60 overflow-hidden flex items-center justify-center shrink-0 text-[#c97b3d]">
                                        <img x-show="preview" :src="preview" class="w-full h-full object-cover" alt="" x-cloak>
                                        <svg x-show="!preview" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-extrabold text-[#4a1f10] truncate" x-text="fileName || (preview ? 'Klik untuk mengganti foto' : 'Klik untuk memilih foto')"></span>
                                        <span class="block text-[11px] font-semibold text-[#8a5a44] mt-0.5" x-text="preview ? 'Pratinjau foto tampil' : 'Format gambar (JPG, PNG, dll)'"></span>
                                    </span>
                                    <input type="file" x-ref="spotlightInput" @change="previewSpotlightFile" name="spotlight_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                </label>

                                <button type="button" x-show="preview" x-cloak @click="removeSpotlight()" class="mt-2.5 text-[11px] text-rose-600 hover:text-rose-800 font-extrabold uppercase tracking-wider bg-rose-50 hover:bg-rose-100 px-3.5 py-2 rounded-full border border-rose-200 transition flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus Foto
                                </button>
                            </div>
                        </div>

                        <!-- Pratinjau spotlight -->
                        <div class="min-w-0">
                            <p class="lbl flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Pratinjau</p>
                            <div class="relative overflow-hidden rounded-2xl bg-[#f7ecd9] border border-[#e3cfae] p-4 flex items-center gap-4">
                                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                                <div class="relative w-24 h-24 shrink-0 flex items-center justify-center">
                                    <span class="absolute inset-0 rounded-full" style="background: rgba(201,123,61,0.18);"></span>
                                    <span class="absolute -inset-2 rounded-full border-2 border-dashed border-[#c97b3d]/50 animate-spin-slow"></span>
                                    <img x-show="preview" :src="preview" class="relative w-full h-full object-cover rounded-full border-[3px] border-[#fffdf8] shadow-lg" alt="" x-cloak>
                                    <svg x-show="!preview" class="relative w-8 h-16 text-[#c97b3d]/60" aria-hidden="true"><use href="#ranting"/></svg>
                                </div>
                                <div class="relative min-w-0 space-y-1.5">
                                    <span class="inline-block max-w-full truncate bg-[#c97b3d] text-white px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider" x-text="tag || 'Sajikan Spesial'"></span>
                                    <p class="font-condensed font-black text-xl leading-[0.95] text-[#4a1f10] line-clamp-3" x-text="title || 'Judul Spotlight'"></p>
                                    <p class="text-[10px] text-[#6b4a3a] font-medium leading-snug line-clamp-3" x-text="description || 'Deskripsi spotlight akan tampil di sini.'"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TOMBOL SIMPAN (MENEMPEL DI BAWAH LAYAR) -->
            <div class="sticky bottom-3 z-30">
                <button type="submit" class="btn-simpan w-full font-extrabold py-4 rounded-full text-xs sm:text-sm uppercase tracking-[0.14em] flex items-center justify-center gap-2.5 cursor-pointer border-[3px] border-[#f7ecd9]">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Perubahan Tampilan Resto</span>
                </button>
            </div>
        </form>
    </main>
</div>

<script>
    // Data awal dibaca dari atribut data-* pada elemen x-data (tanpa Blade di dalam <script>)

    // ===== Pengelola banner promo =====
    function bannerManager() {
        return {
            banners: [],
            storageBase: '',

            init() {
                const d = this.$el.dataset;
                this.storageBase = d.storage || '';

                let awal = [];
                try { awal = JSON.parse(d.banners || '[]'); } catch (e) { awal = []; }
                if (!Array.isArray(awal)) { awal = Object.values(awal || {}); }

                this.banners = awal.map(b => Object.assign(
                    { tag: '', badge: '', title: '', desc: '', bgImage: '', image_path: '' },
                    b,
                    {
                        image_path: (b && (b.image_path || b.existing_image)) || '',
                        uid: Math.random().toString(36).slice(2),
                        _preview: null,
                        _fileName: ''
                    }
                ));
            },

            addBanner() {
                this.banners.push({ uid: Math.random().toString(36).slice(2), tag: '', badge: '', title: '', desc: '', bgImage: '', image_path: '', _preview: null, _fileName: '' });
            },
            removeBanner(index) { this.banners.splice(index, 1); },
            imgOf(b) {
                if (b._preview) return b._preview;
                if (b.bgImage) return b.bgImage;
                if (b.image_path) return /^https?:/.test(b.image_path) ? b.image_path : this.storageBase + b.image_path;
                return '';
            },
            onBannerFile(b, e) {
                const file = e.target.files && e.target.files[0];
                if (file) { b._preview = URL.createObjectURL(file); b._fileName = file.name; }
            }
        };
    }

    // ===== Pengelola spotlight =====
    function spotlightManager() {
        return {
            tag: '',
            title: '',
            description: '',
            preview: '',
            fileName: '',
            deleteSpotlight: false,

            init() {
                const d = this.$el.dataset;
                this.tag = d.tag || '';
                this.title = d.title || '';
                this.description = d.description || '';
                this.preview = d.preview || '';
            },

            previewSpotlightFile(e) {
                const file = e.target.files[0];
                if (file) {
                    this.preview = URL.createObjectURL(file);
                    this.fileName = file.name;
                    this.deleteSpotlight = false;
                }
            },
            removeSpotlight() {
                this.preview = '';
                this.fileName = '';
                this.deleteSpotlight = true;
                this.$refs.spotlightInput.value = '';
            }
        };
    }
</script>
</body>
</html>