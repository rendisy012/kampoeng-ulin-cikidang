@php
    // Data disiapkan di paling atas supaya bisa dipakai di <body> (x-data) maupun di <main>
    $daftar = ($fasilitas ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator
        ? collect($fasilitas->items())
        : collect($fasilitas ?? []);

    $namaFasilitas = $daftar->pluck('nama_fasilitas')
        ->map(fn($n) => \Illuminate\Support\Str::lower($n))
        ->values();

    $jmlFoto = 0;
    $jmlVideo = 0;
    foreach ($daftar as $f) {
        $e = strtolower(pathinfo($f->gambar ?? '', PATHINFO_EXTENSION));
        in_array($e, ['mp4', 'webm', 'mov']) ? $jmlVideo++ : $jmlFoto++;
    }
@endphp
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Fasilitas - Admin Kampoeng Ulin</title>

    <script src="https://cdn.tailwindcss.com"></script>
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--krem); color: var(--coklat-tua); }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }
        [x-cloak] { display: none !important; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(74,31,16,0.05); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(201,123,61,0.5); border-radius: 8px; }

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
        @keyframes popIn { 0% { opacity: 0; transform: scale(.85); } 100% { opacity: 1; transform: scale(1); } }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-rise { animation: rise .8s cubic-bezier(.16,1,.3,1) both; }
        .pop-in { animation: popIn .3s cubic-bezier(.34,1.56,.64,1) both; }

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

        .dropzone { border: 2px dashed rgba(201,123,61,.6); background: #fffdf8; transition: background .25s ease, border-color .25s ease, transform .25s ease; }
        .dropzone:hover, .dropzone.aktif { background: #fdf3e2; border-color: var(--karamel); }
        .dropzone.aktif { transform: scale(1.01); }

        .btn-simpan { position: relative; overflow: hidden; background: var(--coklat-tua); color: var(--karamel-muda); transition: background .25s ease, transform .15s ease; box-shadow: 0 12px 24px -10px rgba(74,31,16,.7); }
        .btn-simpan:hover { background: var(--coklat); transform: translateY(-1px); }
        .btn-simpan:active { transform: scale(.98); }
        .btn-simpan::after { content: ""; position: absolute; top: 0; bottom: 0; width: 40%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent); transform: translateX(-120%) skewX(-20deg); animation: shine 5s ease-in-out 1.5s infinite; }
        .btn-karamel { background: var(--karamel); color: #fff; transition: background .2s ease, transform .15s ease; }
        .btn-karamel:hover { background: #b8692c; transform: translateY(-1px); }

        /* ===== Tombol mengambang (FAB) ===== */
        @keyframes fabPulse { 0% { transform: scale(1); opacity: .55; } 80%, 100% { transform: scale(1.75); opacity: 0; } }
        .fab-pulse { animation: fabPulse 2.6s cubic-bezier(.2,.6,.3,1) infinite; }
        .fab {
            position: relative; display: flex; align-items: center; height: 60px; min-width: 60px;
            border-radius: 9999px; overflow: hidden; color: #fff; cursor: pointer;
            background: linear-gradient(135deg, #f0b36f 0%, #c97b3d 52%, #a35a24 100%);
            box-shadow: 0 16px 32px -10px rgba(74,31,16,.7), 0 0 0 4px rgba(247,236,217,.95), inset 0 1px 0 rgba(255,255,255,.45);
            transition: transform .3s cubic-bezier(.34,1.56,.64,1), box-shadow .3s ease, filter .3s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .fab:focus-visible { outline: 3px solid #4a1f10; outline-offset: 5px; }
        .fab:active { transform: scale(.92); }
        .fab-icon { width: 60px; height: 60px; flex: none; display: flex; align-items: center; justify-content: center; }
        .fab-icon svg { width: 28px; height: 28px; transition: transform .5s cubic-bezier(.34,1.56,.64,1); filter: drop-shadow(0 1px 1px rgba(74,31,16,.35)); }
        .fab-label {
            max-width: 0; opacity: 0; padding-left: 0; padding-right: 0; box-sizing: content-box; white-space: nowrap; overflow: hidden;
            font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; font-weight: 800;
            font-size: 15px; letter-spacing: .14em;
            transition: max-width .5s cubic-bezier(.16,1,.3,1), opacity .3s ease, padding .5s cubic-bezier(.16,1,.3,1);
        }
        .fab-shine { position: absolute; inset: 0; pointer-events: none; overflow: hidden; border-radius: inherit; }
        .fab-shine::after { content: ""; position: absolute; top: 0; bottom: 0; width: 40%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.5), transparent); transform: translateX(-130%) skewX(-20deg); }
        @media (hover: hover) {
            .fab:hover { transform: translateY(-4px); filter: saturate(1.1); box-shadow: 0 22px 38px -10px rgba(74,31,16,.75), 0 0 0 4px rgba(247,236,217,.95), inset 0 1px 0 rgba(255,255,255,.45); }
            .fab:hover:active { transform: translateY(-1px) scale(.95); }
            .fab:hover .fab-icon svg { transform: rotate(90deg) scale(1.1); }
            .fab:hover .fab-shine::after { transform: translateX(320%) skewX(-20deg); transition: transform .9s ease; }
        }
        @media (hover: hover) and (min-width: 640px) {
            .fab:hover .fab-label, .fab:focus-visible .fab-label { max-width: 9rem; opacity: 1; padding-left: 26px; padding-right: 2px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-rise, .pop-in, .btn-simpan::after, .fab-pulse { animation: none !important; }
            .fab, .fab-icon svg, .fab-label, .fab-shine::after { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen text-[#4a1f10] relative overflow-x-hidden flex flex-col lg:flex-row gap-5 lg:gap-6 p-3 sm:p-4"
      :class="(modal || viewer.open) ? 'overflow-hidden' : ''"
      x-data="fasilitasApp(@js($namaFasilitas))">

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

{{-- 📱 TOPBAR HP --}}
<header class="lg:hidden relative overflow-hidden rounded-2xl p-3.5 flex justify-between items-center z-30 bg-[#4a1f10] text-[#f7ecd9] shadow-lg">
    <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
    <div class="relative flex items-center gap-2.5">
        <span class="relative w-9 h-9 flex items-center justify-center" aria-hidden="true">
            <span class="absolute inset-0 rounded-full border border-dashed border-[#e8a35f] animate-spin-slow"></span>
            <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
        </span>
        <span class="font-condensed font-extrabold text-xl leading-none tracking-tight">Admin <span class="text-[#e8a35f]">Web</span></span>
    </div>
    <button @click="sidebarOpen = !sidebarOpen" class="relative px-3 py-2 rounded-xl bg-[#c97b3d] text-white hover:bg-[#b8692c] transition cursor-pointer flex items-center gap-1.5 text-xs font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
            <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
    </button>
</header>

<!-- Include Sidebar dari adminweb -->
@include('admin.sidebar')

<main class="relative z-10 flex-1 min-w-0 flex flex-col gap-5 sm:gap-6 w-full py-1 pb-28">

    <!-- Header Halaman -->
    <section class="relative overflow-hidden rounded-[1.6rem] sm:rounded-[2rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl animate-rise"
             style="background-image: radial-gradient(30rem 16rem at 90% 0%, rgba(201,123,61,.38), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
        <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
        <div class="absolute -top-16 -right-12 w-48 h-48 sm:w-64 sm:h-64 rounded-full border-[3px] border-[#c97b3d]/30 pointer-events-none"></div>
        <div class="absolute -top-6 -right-2 w-28 h-28 sm:w-40 sm:h-40 rounded-full border-2 border-dashed border-[#e8a35f]/40 animate-spin-slow pointer-events-none"></div>
        <svg class="animate-sway absolute bottom-0 right-6 sm:right-16 w-10 h-20 sm:w-14 sm:h-28 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
        <div class="tumpal-karamel absolute bottom-0 left-0 right-0 pointer-events-none"></div>

        <div class="relative px-5 sm:px-8 py-6 sm:py-8 flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Panel Admin</span>
                    <span class="h-px w-10 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>
                <h1 class="font-condensed font-black leading-[0.92]" style="font-size: clamp(1.9rem, 5.5vw, 3.2rem);">Kelola Fasilitas</h1>
                <p class="font-script text-[#e8a35f] text-lg sm:text-2xl mt-1">sudut-sudut menarik Kampoeng Ulin</p>
                <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-2 max-w-xl font-medium leading-relaxed">Kelola fasilitas utama dan pendukung lengkap dengan foto atau video yang tampil di website.</p>
            </div>

            <div class="flex items-stretch gap-2.5 shrink-0">
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ $daftar->count() }}</p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Fasilitas</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ $jmlFoto }}</p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Foto</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ $jmlVideo }}</p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Video</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Flash Message Success -->
    @if(session('success'))
        <div class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold animate-rise">
            <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
            <span class="pt-0.5">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 bg-rose-50 text-rose-800 border border-rose-200 rounded-2xl text-xs font-semibold animate-rise">
            <p class="font-extrabold mb-1">Fasilitas belum tersimpan, periksa kembali:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Toolbar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
            <h2 class="font-condensed font-black text-2xl sm:text-3xl text-[#4a1f10] leading-none truncate">Daftar Fasilitas</h2>
            <span class="shrink-0 min-w-[1.75rem] h-7 px-2 rounded-full bg-[#4a1f10] text-[#e8a35f] text-xs font-extrabold flex items-center justify-center">{{ $daftar->count() }}</span>
        </div>
        <div class="relative w-full sm:w-72">
            <input type="text" x-model="search" placeholder="Cari nama fasilitas..." class="fld pl-11 rounded-full">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#8a5a44] pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
            <button type="button" x-show="search !== ''" x-cloak @click="search = ''" class="absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#f1e3cc] text-[#4a1f10] text-xs font-bold cursor-pointer" aria-label="Hapus pencarian">✕</button>
        </div>
    </div>

    <!-- Daftar Fasilitas (kartu) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
        @forelse($daftar as $item)
        @php
            $src = asset('storage/' . $item->gambar);
            $eks = strtolower(pathinfo($item->gambar ?? '', PATHINFO_EXTENSION));
            $isVideo = in_array($eks, ['mp4', 'webm', 'mov']);
        @endphp
        <article class="group relative p-1.5 rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 shadow-lg hover:-translate-y-1 hover:border-[#c97b3d] transition duration-300 animate-rise"
                :style="{ animationDelay: '{{ ($loop->index % 6) * 70 }}ms' }"
                data-title="{{ \Illuminate\Support\Str::lower($item->nama_fasilitas) }}"
                x-show="search.trim() === '' || $el.dataset.title.includes(search.toLowerCase().trim())"
                x-transition.opacity>
            <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-20" aria-hidden="true"></span>
            <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-20" aria-hidden="true"></span>

            <div class="rounded-[1.6rem] overflow-hidden bg-[#fffdf8] flex flex-col h-full">
                {{-- Media (foto / video). Klik untuk melihat ukuran penuh --}}
                <button type="button"
                        class="relative block w-full h-48 sm:h-52 bg-[#3a1509] overflow-hidden cursor-zoom-in text-left"
                        data-src="{{ $src }}"
                        data-kind="{{ $isVideo ? 'video' : 'foto' }}"
                        data-nama="{{ $item->nama_fasilitas }}"
                        @click="openViewer($el.dataset.src, $el.dataset.kind, $el.dataset.nama)"
                        @mouseenter="hoverPlay($el)" @mouseleave="hoverStop($el)"
                        aria-label="Lihat {{ $isVideo ? 'video' : 'foto' }} {{ $item->nama_fasilitas }}">
                    @if($isVideo)
                        <video src="{{ $src }}#t=0.5" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" muted loop playsinline preload="metadata"></video>
                    @else
                        <img src="{{ $src }}" alt="{{ $item->nama_fasilitas }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    @endif
                    <span class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/80 via-transparent to-transparent pointer-events-none"></span>

                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow flex items-center gap-1.5 {{ $isVideo ? 'bg-[#8b2611] text-white' : 'bg-[#f7ecd9] text-[#4a1f10]' }}">
                        @if($isVideo)
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Video
                        @else
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> Foto
                        @endif
                    </span>

                    @if($isVideo)
                    <span class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <span class="w-14 h-14 rounded-full bg-white/85 text-[#4a1f10] flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:opacity-0 transition duration-300">
                            <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </span>
                    @endif

                    <span class="absolute bottom-3 right-3 bg-black/45 backdrop-blur-md text-white px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition duration-300">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/></svg>
                        Perbesar
                    </span>
                </button>

                <div class="relative flex-1 p-4 sm:p-5 flex flex-col gap-3">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <div class="relative flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44]">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        Fasilitas #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="relative font-condensed font-black text-2xl leading-[0.95] text-[#4a1f10] line-clamp-2">{{ $item->nama_fasilitas }}</h3>
                    <p class="relative text-xs text-[#6b4a3a] font-medium leading-relaxed line-clamp-3">{{ !empty($item->deskripsi) ? $item->deskripsi : 'Belum ada deskripsi untuk fasilitas ini.' }}</p>

                    <div class="tumpal-karamel relative mt-auto opacity-70" aria-hidden="true"></div>
                    <div class="relative flex justify-end">
                        <form action="{{ route('admin.web.fasilitas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white px-4 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider transition cursor-pointer border border-rose-200 hover:border-rose-600">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-full relative overflow-hidden py-14 px-6 text-center bg-[#fffaf0] rounded-[2rem] border-2 border-dashed border-[#c97b3d]/50">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
            <svg class="animate-sway relative mx-auto w-12 h-24 text-[#c97b3d]/60" aria-hidden="true"><use href="#ranting"/></svg>
            <p class="relative font-condensed font-black text-2xl text-[#4a1f10] mt-2">Belum ada data fasilitas</p>
            <p class="relative text-xs font-semibold text-[#8a5a44] mt-1">Mulai tambahkan fasilitas pertama lengkap dengan foto atau video.</p>
            <button type="button" @click="openAdd()" class="btn-karamel relative mt-5 px-6 py-3 rounded-full text-xs font-extrabold uppercase tracking-wider cursor-pointer">Tambah Fasilitas</button>
        </div>
        @endforelse
    </div>

    <div x-show="noResult" x-cloak class="text-center py-10 bg-[#fffaf0] rounded-[2rem] border border-dashed border-[#c97b3d]/50">
        <p class="font-condensed font-black text-xl text-[#4a1f10]">Fasilitas tidak ditemukan</p>
        <p class="text-xs text-[#8a5a44] font-semibold mt-1">Tidak ada fasilitas dengan nama "<span x-text="search"></span>".</p>
    </div>
</main>

{{-- TOMBOL MENGAMBANG: TAMBAH FASILITAS --}}
<div x-show="!modal && !viewer.open" x-cloak
     x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-50 translate-y-6" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-75"
     class="fixed z-40 right-5 bottom-5 sm:right-8 sm:bottom-8 flex justify-end"
     style="margin-bottom: env(safe-area-inset-bottom, 0px);">
    <span class="fab-pulse absolute right-0 bottom-0 w-[60px] h-[60px] rounded-full bg-[#c97b3d] pointer-events-none" aria-hidden="true"></span>
    <button type="button" @click="openAdd()" class="fab" aria-label="Tambah fasilitas baru" title="Tambah fasilitas baru">
        <span class="fab-shine" aria-hidden="true"></span>
        <span class="fab-label">Tambah Fasilitas</span>
        <span class="fab-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        </span>
    </button>
</div>

{{-- ==================== PEMUTAR / PERBESAR MEDIA ==================== --}}
<div x-show="viewer.open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-8"
     @keydown.escape.window="closeViewer()"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    <div class="absolute inset-0 bg-[#1f0a03]/90 backdrop-blur-sm" @click="closeViewer()"></div>

    <div class="relative w-full max-w-5xl max-h-full flex flex-col items-center gap-3">
        <div class="w-full flex items-center justify-between gap-3 text-[#f7ecd9]">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f] shrink-0"></span>
                <p class="font-condensed font-black text-xl sm:text-2xl leading-none truncate" x-text="viewer.title"></p>
            </div>
            <button type="button" @click="closeViewer()" class="w-10 h-10 shrink-0 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 flex items-center justify-center font-bold transition cursor-pointer" aria-label="Tutup">✕</button>
        </div>
        <div class="relative w-full rounded-[1.4rem] overflow-hidden border border-[#c97b3d]/50 bg-black shadow-2xl flex items-center justify-center" style="max-height: 80vh;">
            <template x-if="viewer.open && viewer.kind === 'foto'">
                <img :src="viewer.src" :alt="viewer.title" class="max-w-full object-contain" style="max-height: 80vh;">
            </template>
            <template x-if="viewer.open && viewer.kind === 'video'">
                <video :src="viewer.src" controls autoplay playsinline class="max-w-full" style="max-height: 80vh;"></video>
            </template>
        </div>
    </div>
</div>

{{-- ==================== MODAL TAMBAH FASILITAS ==================== --}}
<div x-show="modal" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4" @keydown.escape.window="modal = false">

    <div class="absolute inset-0 bg-[#2a0e05]/75 backdrop-blur-sm" @click="modal = false"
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
                    <p class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#e8a35f]">Fasilitas Baru</p>
                    <h3 class="font-condensed font-black text-2xl sm:text-3xl leading-none truncate">Tambah Fasilitas Baru</h3>
                </div>
            </div>
            <button type="button" @click="modal = false" class="relative w-10 h-10 shrink-0 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 flex items-center justify-center text-[#f7ecd9] font-bold transition cursor-pointer" aria-label="Tutup">✕</button>
        </div>

        {{-- FORM --}}
        <form action="{{ route('admin.web.fasilitas.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col">
            @csrf

            <div class="flex-1 min-h-0 grid lg:grid-cols-[1fr_19rem]">

                {{-- ===== KOLOM FORM ===== --}}
                <div class="overflow-y-auto custom-scrollbar p-5 sm:p-8 space-y-7 relative">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

                    {{-- 01 NAMA --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">01</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Nama Fasilitas</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Nama area atau fasilitas yang ditampilkan</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>
                        <div>
                            <label class="lbl" for="f_nama">Nama Fasilitas</label>
                            <input type="text" id="f_nama" name="nama_fasilitas" x-model="form.nama" required placeholder="Contoh: Kolam Renang" class="fld">
                        </div>
                    </section>

                    {{-- 02 DESKRIPSI --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">02</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Deskripsi Singkat</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional. Keterangan singkat fasilitas</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>
                        <textarea name="deskripsi" x-model="form.deskripsi" rows="4" placeholder="Keterangan singkat fasilitas..." class="fld resize-y"></textarea>
                        <p class="text-[11px] font-semibold text-[#8a5a44]"><span x-text="form.deskripsi.length"></span> karakter</p>
                    </section>

                    {{-- 03 FOTO / VIDEO --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">03</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Foto atau Video</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Wajib diisi. Pilih satu foto atau satu video fasilitas</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        {{-- Input asli yang dikirim ke server --}}
                        <input type="file" name="gambar" x-ref="file" required
                               accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.webm,.mov,image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime"
                               @change="onFile($event)" class="sr-only" tabindex="-1">

                        {{-- Belum ada file --}}
                        <div x-show="!fileUrl" class="dropzone relative flex flex-col items-center justify-center text-center gap-2 px-4 py-9 rounded-2xl cursor-pointer"
                             :class="dragging ? 'aktif' : ''"
                             @click="$refs.file.click()"
                             @dragover.prevent="dragging = true"
                             @dragleave.prevent="dragging = false"
                             @drop.prevent="dragging = false; dropFile($event.dataTransfer.files)">
                            <span class="w-14 h-14 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </span>
                            <span class="text-sm font-extrabold text-[#4a1f10]">Tarik file ke sini atau klik untuk memilih</span>
                            <span class="text-[11px] font-bold text-[#8b2611]">Hanya FOTO dan VIDEO · JPG, PNG, WEBP, GIF, MP4, WEBM, MOV</span>
                            <span class="text-[11px] font-medium text-[#8a5a44]">Dokumen (PDF, Word, Excel, ZIP, dll) tidak diperbolehkan</span>
                        </div>

                        {{-- File sudah dipilih --}}
                        <div x-show="fileUrl" x-cloak class="pop-in relative rounded-2xl overflow-hidden border border-[#c97b3d]/40 bg-[#3a1509]">
                            <div class="relative aspect-video flex items-center justify-center">
                                <template x-if="fileKind === 'foto'">
                                    <img :src="fileUrl" alt="Pratinjau" class="w-full h-full object-cover">
                                </template>
                                <template x-if="fileKind === 'video'">
                                    <video :src="fileUrl" controls playsinline preload="metadata" class="w-full h-full object-contain bg-black"></video>
                                </template>
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow pointer-events-none"
                                      :class="fileKind === 'video' ? 'bg-[#8b2611] text-white' : 'bg-[#f7ecd9] text-[#4a1f10]'"
                                      x-text="fileKind"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3 px-4 py-3 bg-[#4a1f10] text-[#f7ecd9]">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold truncate" x-text="fileName"></p>
                                    <p class="text-[11px] font-semibold text-[#f7ecd9]/65" x-text="fmtSize(fileSize)"></p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" @click="$refs.file.click()" class="px-3.5 py-2 rounded-full bg-[#c97b3d] hover:bg-[#b8692c] text-white text-[10px] font-extrabold uppercase tracking-wider transition cursor-pointer">Ganti</button>
                                    <button type="button" @click="clearFile()" class="px-3.5 py-2 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 text-[10px] font-extrabold uppercase tracking-wider transition cursor-pointer">Hapus</button>
                                </div>
                            </div>
                        </div>

                        <div x-show="fileError" x-cloak class="flex items-start gap-2 text-[11px] font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2.5">
                            <span class="w-4 h-4 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 text-[10px]">!</span>
                            <span x-text="fileError"></span>
                        </div>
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

                    <div class="relative p-1.5 rounded-[1.6rem] bg-[#fffaf0]/10 border border-[#c97b3d]/50">
                        <div class="rounded-[1.3rem] overflow-hidden bg-[#fffdf8] text-[#4a1f10]">
                            <div class="relative h-36 bg-[#3a1509] flex items-center justify-center text-[#c97b3d]/60">
                                <svg x-show="!fileUrl" class="w-10 h-20" aria-hidden="true"><use href="#ranting"/></svg>
                                <template x-if="fileUrl && fileKind === 'foto'">
                                    <img :src="fileUrl" class="absolute inset-0 w-full h-full object-cover" alt="Pratinjau">
                                </template>
                                <template x-if="fileUrl && fileKind === 'video'">
                                    <video :src="fileUrl + '#t=0.5'" class="absolute inset-0 w-full h-full object-cover" muted preload="metadata" playsinline></video>
                                </template>
                                <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/75 via-transparent to-transparent"></div>
                                <span x-show="fileUrl" x-cloak class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wider"
                                      :class="fileKind === 'video' ? 'bg-[#8b2611] text-white' : 'bg-[#f7ecd9] text-[#4a1f10]'" x-text="fileKind"></span>
                                <span x-show="fileKind === 'video'" x-cloak class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                    <span class="w-10 h-10 rounded-full bg-white/85 text-[#4a1f10] flex items-center justify-center shadow-lg">
                                        <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </span>
                                </span>
                            </div>
                            <div class="p-4 space-y-1.5">
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44] flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Fasilitas baru</p>
                                <p class="font-condensed font-black text-xl leading-[0.95] line-clamp-2" x-text="form.nama || 'Nama Fasilitas'"></p>
                                <p class="text-[10px] text-[#6b4a3a] font-medium leading-snug line-clamp-3" x-text="form.deskripsi || 'Deskripsi fasilitas akan tampil di sini.'"></p>
                            </div>
                        </div>
                    </div>

                    <ul class="relative space-y-2.5 text-[11px] text-[#f7ecd9]/75 font-medium leading-relaxed">
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Media utama bisa berupa satu foto atau satu video.</li>
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Format foto: JPG, PNG, WEBP, GIF. Format video: MP4, WEBM, MOV.</li>
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Format lain (dokumen, ZIP, SVG, dll) otomatis ditolak.</li>
                    </ul>
                </aside>
            </div>

            {{-- Footer tombol --}}
            <div class="shrink-0 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 px-5 sm:px-8 py-4 bg-[#fbf4e6] border-t border-[#c97b3d]/30">
                <button type="button" @click="modal = false" class="px-6 py-3.5 rounded-full border-[1.5px] border-[#e3cfae] hover:bg-[#f1e3cc] text-xs font-extrabold uppercase tracking-[0.14em] text-[#4a1f10] transition cursor-pointer">Batal</button>
                <button type="submit" class="btn-simpan px-8 py-3.5 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] cursor-pointer flex items-center justify-center gap-2">
                    Simpan Fasilitas
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Daftar nama fasilitas (huruf kecil) dikirim dari Blade lewat atribut x-data di <body>,
    // jadi di dalam <script> ini murni JavaScript tanpa sintaks Blade.
    function fasilitasApp(names = []) {
        // Hanya foto dan video. Dokumen apa pun (PDF, Word, Excel, ZIP, SVG, dll) ditolak.
        const FOTO = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        const VIDEO = ['video/mp4', 'video/webm', 'video/quicktime'];
        const EKS_FOTO = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        const EKS_VIDEO = ['mp4', 'webm', 'mov'];

        const ekstensi = (nama) => (nama.split('.').pop() || '').toLowerCase();
        const jenisFile = (file) => {
            const eks = ekstensi(file.name);
            if (FOTO.includes(file.type) && EKS_FOTO.includes(eks)) return 'foto';
            if (VIDEO.includes(file.type) && EKS_VIDEO.includes(eks)) return 'video';
            return null;
        };

        return {
            sidebarOpen: false,
            modal: false,
            search: '',
            names: names,

            form: { nama: '', deskripsi: '' },

            fileUrl: null,
            fileName: '',
            fileKind: '',
            fileSize: 0,
            fileError: '',
            dragging: false,

            viewer: { open: false, src: '', kind: 'foto', title: '' },

            get noResult() {
                const q = this.search.toLowerCase().trim();
                return q !== '' && !this.names.some(n => n.includes(q));
            },

            openAdd() {
                this.form = { nama: '', deskripsi: '' };
                this.clearFile();
                this.modal = true;
            },

            // ===== Pemutar media =====
            openViewer(src, kind, title) {
                this.viewer = { open: true, src: src, kind: kind, title: title };
            },
            closeViewer() {
                this.viewer.open = false;
                this.viewer.src = '';
            },
            hoverPlay(el) {
                const v = el.querySelector('video');
                if (v) { const p = v.play(); if (p && p.catch) p.catch(() => {}); }
            },
            hoverStop(el) {
                const v = el.querySelector('video');
                if (v) { v.pause(); v.currentTime = 0.5; }
            },

            // ===== Foto / video fasilitas =====
            onFile(e) {
                const file = e.target.files && e.target.files[0];
                this.fileError = '';
                if (!file) { this.clearFile(); return; }
                this.terapkan(file);
            },
            dropFile(fileList) {
                const file = fileList && fileList[0];
                if (!file) return;
                this.fileError = '';
                if (!this.terapkan(file)) return;
                // Masukkan file yang di-drop ke input asli supaya ikut terkirim saat disimpan
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.file.files = dt.files;
            },
            terapkan(file) {
                const kind = jenisFile(file);
                if (!kind) {
                    this.fileError = 'File "' + file.name + '" ditolak. Hanya foto (JPG, PNG, WEBP, GIF) dan video (MP4, WEBM, MOV) yang boleh diunggah, dokumen tidak diperbolehkan.';
                    this.clearFile(true);
                    return false;
                }
                if (this.fileUrl) URL.revokeObjectURL(this.fileUrl);
                this.fileUrl = URL.createObjectURL(file);
                this.fileName = file.name;
                this.fileKind = kind;
                this.fileSize = file.size;
                return true;
            },
            clearFile(keepError) {
                if (this.$refs.file) this.$refs.file.value = '';
                if (this.fileUrl) URL.revokeObjectURL(this.fileUrl);
                this.fileUrl = null;
                this.fileName = '';
                this.fileKind = '';
                this.fileSize = 0;
                if (!keepError) this.fileError = '';
            },
            fmtSize(b) {
                if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
                return Math.max(1, Math.round(b / 1024)) + ' KB';
            }
        };
    }
</script>
</body>
</html>