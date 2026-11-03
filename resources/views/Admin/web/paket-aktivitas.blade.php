@php
    // Data disiapkan di paling atas supaya bisa dipakai di <body> (x-data) maupun di <main>
    $daftar = ($paket ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator
        ? collect($paket->items())
        : collect($paket ?? []);

    // Ambil media tambahan sebagai array biasa (aman untuk array / JSON string / Collection)
    $ambilMedia = function ($p) {
        $m = $p->media ?? [];
        if ($m instanceof \Illuminate\Support\Collection) $m = $m->all();
        if (is_string($m)) $m = json_decode($m, true) ?: [];
        return is_array($m) ? array_values($m) : [];
    };
    $adalahVideo = fn($f) => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov']);

    // Indeks pencarian untuk Alpine (judul + deskripsi, dan label)
    $indeks = $daftar->map(fn($p) => [
        'teks'  => \Illuminate\Support\Str::lower($p->nama_aktivitas . ' ' . ($p->deskripsi ?? '')),
        'badge' => \Illuminate\Support\Str::lower($p->badge ?? ''),
    ])->values();

    $daftarBadge = $daftar->pluck('badge')->filter()->unique()->values();
    $totalMedia = $daftar->sum(fn($p) => 1 + count($ambilMedia($p)));
    $totalBerlabel = $daftar->filter(fn($p) => !empty($p->badge))->count();
@endphp
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Aktivitas - Admin Kampoeng Ulin</title>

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
            .fab:hover .fab-label, .fab:focus-visible .fab-label { max-width: 10rem; opacity: 1; padding-left: 26px; padding-right: 2px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-rise, .pop-in, .btn-simpan::after, .fab-pulse { animation: none !important; }
            .fab, .fab-icon svg, .fab-label, .fab-shine::after { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen text-[#4a1f10] relative overflow-x-hidden flex flex-col lg:flex-row gap-5 lg:gap-6 p-3 sm:p-4"
      :class="(modal || viewer.open || del.open) ? 'overflow-hidden' : ''"
      @keydown.escape.window="modal = false; viewer.open = false; del.open = false"
      @keydown.arrow-left.window="viewer.open && geser(-1)"
      @keydown.arrow-right.window="viewer.open && geser(1)"
      x-data="paketApp(@js($indeks))">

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

        <div class="relative px-5 sm:px-8 py-6 sm:py-8 pb-8 sm:pb-10 flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div class="min-w-0">
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Panel Admin</span>
                    <span class="h-px w-10 sm:w-16 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>
                <h1 class="font-condensed font-black leading-[0.92]" style="font-size: clamp(1.9rem, 5.5vw, 3.2rem);">Kelola Paket Aktivitas</h1>
                <p class="font-script text-[#e8a35f] text-lg sm:text-2xl mt-1">hayu urang ulin!</p>
                <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-2 max-w-xl font-medium leading-relaxed">Atur paket wisata, permainan alam, dan wahana unggulan lengkap dengan foto dan video untuk para tamu Kampoeng Ulin.</p>
            </div>

            <div class="flex items-stretch gap-2.5 shrink-0">
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center" x-data="hitungNaik({{ $daftar->count() }})">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]" x-text="n">0</p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Aktivitas</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center" x-data="hitungNaik({{ $totalMedia }})">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]" x-text="n">0</p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Foto &amp; Video</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center" x-data="hitungNaik({{ $totalBerlabel }})">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]" x-text="n">0</p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Berlabel</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Flash Message Success -->
    @if(session('success'))
        <div x-data="{ s: true }" x-init="setTimeout(() => s = false, 6000)" x-show="s" x-transition.opacity
             class="flex items-start gap-3 p-4 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold animate-rise">
            <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">✓</span>
            <span class="pt-0.5 flex-1">{{ session('success') }}</span>
            <button type="button" @click="s = false" class="w-6 h-6 rounded-full hover:bg-emerald-100 text-emerald-700 text-xs font-bold cursor-pointer" aria-label="Tutup">✕</button>
        </div>
    @endif
    @if($errors->any())
        <div class="p-4 bg-rose-50 text-rose-800 border border-rose-200 rounded-2xl text-xs font-semibold animate-rise">
            <p class="font-extrabold mb-1">Aktivitas belum tersimpan, periksa kembali:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Toolbar -->
    <div class="flex flex-col gap-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <h2 class="font-condensed font-black text-2xl sm:text-3xl text-[#4a1f10] leading-none truncate">Daftar Paket Aktivitas</h2>
                <span class="shrink-0 min-w-[1.75rem] h-7 px-2 rounded-full bg-[#4a1f10] text-[#e8a35f] text-xs font-extrabold flex items-center justify-center">{{ $daftar->count() }}</span>
            </div>
            <div class="relative w-full sm:w-72">
                <input type="text" x-model="search" placeholder="Cari nama atau keterangan..." class="fld pl-11 rounded-full">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#8a5a44] pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <button type="button" x-show="search !== ''" x-cloak @click="search = ''" class="absolute right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#f1e3cc] text-[#4a1f10] text-xs font-bold cursor-pointer" aria-label="Hapus pencarian">✕</button>
            </div>
        </div>

        @if($daftarBadge->count())
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44] mr-1">Label</span>
            <button type="button" data-badge="" @click="filterBadge = ''"
                    class="px-3.5 py-1.5 rounded-full border text-[11px] font-bold transition cursor-pointer"
                    :class="filterBadge === '' ? 'bg-[#4a1f10] text-[#e8a35f] border-[#4a1f10]' : 'bg-[#fffdf8] text-[#4a1f10] border-[#e3cfae] hover:border-[#c97b3d]'">Semua</button>
            @foreach($daftarBadge as $b)
                <button type="button" data-badge="{{ \Illuminate\Support\Str::lower($b) }}" @click="filterBadge = $el.dataset.badge"
                        class="px-3.5 py-1.5 rounded-full border text-[11px] font-bold transition cursor-pointer"
                        :class="filterBadge === $el.dataset.badge ? 'bg-[#4a1f10] text-[#e8a35f] border-[#4a1f10]' : 'bg-[#fffdf8] text-[#4a1f10] border-[#e3cfae] hover:border-[#c97b3d]'">{{ $b }}</button>
            @endforeach
        </div>
        @endif
    </div>

    <!-- Daftar Paket (kartu) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
        @forelse($daftar as $item)
        @php
            $extra = $ambilMedia($item);
            $gallery = collect([$item->gambar])
                ->merge($extra)
                ->map(fn($f) => ['url' => asset('storage/' . $f), 'video' => $adalahVideo($f)])
                ->values();
        @endphp
        <article class="group relative p-1.5 rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 shadow-lg hover:-translate-y-1 hover:border-[#c97b3d] transition duration-300 animate-rise"
                 style="animation-delay: {{ ($loop->index % 6) * 70 }}ms;"
                 data-teks="{{ \Illuminate\Support\Str::lower($item->nama_aktivitas . ' ' . ($item->deskripsi ?? '')) }}"
                 data-badge="{{ \Illuminate\Support\Str::lower($item->badge ?? '') }}"
                 x-show="cocok($el.dataset.teks, $el.dataset.badge)"
                 x-transition.opacity>
            <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-20" aria-hidden="true"></span>
            <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-20" aria-hidden="true"></span>

            <div class="rounded-[1.6rem] overflow-hidden bg-[#fffdf8] flex flex-col h-full">
                {{-- Sampul. Klik untuk membuka galeri --}}
                <button type="button"
                        class="relative block w-full h-48 sm:h-52 bg-[#3a1509] overflow-hidden cursor-zoom-in text-left"
                        data-gallery="{{ $gallery->toJson() }}"
                        data-judul="{{ $item->nama_aktivitas }}"
                        @click="openViewer($el.dataset.gallery, $el.dataset.judul)"
                        aria-label="Lihat galeri {{ $item->nama_aktivitas }}">
                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_aktivitas }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                    <span class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/80 via-transparent to-transparent pointer-events-none"></span>

                    @if(!empty($item->badge))
                    <span class="absolute top-3 left-3 max-w-[70%] truncate bg-[#c97b3d] text-white px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow">{{ $item->badge }}</span>
                    @endif

                    <span class="absolute bottom-3 right-3 bg-black/45 backdrop-blur-md text-white px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $gallery->count() }} media
                    </span>
                </button>

                <div class="relative flex-1 p-4 sm:p-5 flex flex-col gap-3">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <div class="relative flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44]">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        Aktivitas #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 class="relative font-condensed font-black text-2xl leading-[0.95] text-[#4a1f10] line-clamp-2">{{ $item->nama_aktivitas }}</h3>
                    <p class="relative text-xs text-[#6b4a3a] font-medium leading-relaxed line-clamp-3">{{ !empty($item->deskripsi) ? $item->deskripsi : 'Belum ada keterangan untuk aktivitas ini.' }}</p>

                    @if(count($extra))
                    <div class="relative flex gap-1.5 flex-wrap">
                        @foreach(array_slice($extra, 0, 5) as $fm)
                            <div class="w-10 h-10 rounded-xl overflow-hidden border-2 border-[#e3cfae] bg-[#3a1509] flex items-center justify-center">
                                @if($adalahVideo($fm))
                                    <svg class="w-4 h-4 text-[#e8a35f]" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                @else
                                    <img src="{{ asset('storage/' . $fm) }}" class="w-full h-full object-cover" alt="Media" loading="lazy">
                                @endif
                            </div>
                        @endforeach
                        @if(count($extra) > 5)
                            <div class="w-10 h-10 rounded-xl bg-[#c97b3d]/20 border-2 border-[#c97b3d]/50 text-[11px] font-extrabold text-[#4a1f10] flex items-center justify-center">+{{ count($extra) - 5 }}</div>
                        @endif
                    </div>
                    @endif

                    <div class="tumpal-karamel relative mt-auto opacity-70" aria-hidden="true"></div>
                    <div class="relative flex items-center justify-between gap-2">
                        <button type="button" data-gallery="{{ $gallery->toJson() }}" data-judul="{{ $item->nama_aktivitas }}"
                                @click="openViewer($el.dataset.gallery, $el.dataset.judul)"
                                class="inline-flex items-center gap-1.5 text-[#4a1f10] hover:text-[#c97b3d] text-[11px] font-extrabold uppercase tracking-wider transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            Lihat media
                        </button>
                        <form id="hapus-{{ $item->id }}" action="{{ route('admin.web.paket.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" data-form="hapus-{{ $item->id }}" data-nama="{{ $item->nama_aktivitas }}"
                                    @click="askDelete($el.dataset.form, $el.dataset.nama)"
                                    class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white px-4 py-2 rounded-full text-[11px] font-extrabold uppercase tracking-wider transition cursor-pointer border border-rose-200 hover:border-rose-600">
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
            <p class="relative font-condensed font-black text-2xl text-[#4a1f10] mt-2">Belum ada paket aktivitas</p>
            <p class="relative text-xs font-semibold text-[#8a5a44] mt-1">Mulai tambahkan paket pertama lengkap dengan foto atau video.</p>
            <button type="button" @click="openAdd()" class="btn-karamel relative mt-5 px-6 py-3 rounded-full text-xs font-extrabold uppercase tracking-wider cursor-pointer">Tambah Aktivitas</button>
        </div>
        @endforelse
    </div>

    <div x-show="noResult" x-cloak class="text-center py-10 bg-[#fffaf0] rounded-[2rem] border border-dashed border-[#c97b3d]/50">
        <p class="font-condensed font-black text-xl text-[#4a1f10]">Aktivitas tidak ditemukan</p>
        <p class="text-xs text-[#8a5a44] font-semibold mt-1">Coba kata kunci atau label lain.</p>
        <button type="button" @click="search = ''; filterBadge = ''" class="btn-karamel mt-4 px-5 py-2.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider cursor-pointer">Reset pencarian</button>
    </div>
</main>

{{-- TOMBOL MENGAMBANG: TAMBAH AKTIVITAS --}}
<div x-show="!modal && !viewer.open && !del.open" x-cloak
     x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-50 translate-y-6" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-75"
     class="fixed z-40 right-5 bottom-5 sm:right-8 sm:bottom-8 flex justify-end"
     style="margin-bottom: env(safe-area-inset-bottom, 0px);">
    <span class="fab-pulse absolute right-0 bottom-0 w-[60px] h-[60px] rounded-full bg-[#c97b3d] pointer-events-none" aria-hidden="true"></span>
    <button type="button" @click="openAdd()" class="fab" aria-label="Tambah aktivitas baru" title="Tambah aktivitas baru">
        <span class="fab-shine" aria-hidden="true"></span>
        <span class="fab-label">Tambah Aktivitas</span>
        <span class="fab-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        </span>
    </button>
</div>

{{-- ==================== GALERI MEDIA ==================== --}}
<div x-show="viewer.open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-8"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    <div class="absolute inset-0 bg-[#1f0a03]/90 backdrop-blur-sm" @click="viewer.open = false"></div>

    <div class="relative w-full max-w-5xl max-h-full flex flex-col items-center gap-3">
        <div class="w-full flex items-center justify-between gap-3 text-[#f7ecd9]">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f] shrink-0"></span>
                <p class="font-condensed font-black text-xl sm:text-2xl leading-none truncate" x-text="viewer.title"></p>
                <span class="shrink-0 px-2.5 py-1 rounded-full bg-white/10 text-[10px] font-extrabold tracking-wider" x-text="(viewer.idx + 1) + ' / ' + viewer.items.length"></span>
            </div>
            <button type="button" @click="viewer.open = false" class="w-10 h-10 shrink-0 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 flex items-center justify-center font-bold transition cursor-pointer" aria-label="Tutup">✕</button>
        </div>

        <div class="relative w-full rounded-[1.4rem] overflow-hidden border border-[#c97b3d]/50 bg-black shadow-2xl flex items-center justify-center" style="height: min(70vh, 34rem);">
            <template x-for="m in (viewer.open ? [viewer.items[viewer.idx]] : [])" :key="m.url">
                <div class="w-full h-full flex items-center justify-center">
                    <template x-if="m.video">
                        <video :src="m.url" controls autoplay playsinline class="max-w-full max-h-full"></video>
                    </template>
                    <template x-if="!m.video">
                        <img :src="m.url" alt="" class="max-w-full max-h-full object-contain pop-in">
                    </template>
                </div>
            </template>

            <button type="button" x-show="viewer.items.length > 1" @click="geser(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-[#f7ecd9]/90 hover:bg-[#e8a35f] text-[#4a1f10] flex items-center justify-center shadow-lg transition cursor-pointer" aria-label="Sebelumnya">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" x-show="viewer.items.length > 1" @click="geser(1)" class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-[#f7ecd9]/90 hover:bg-[#e8a35f] text-[#4a1f10] flex items-center justify-center shadow-lg transition cursor-pointer" aria-label="Berikutnya">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        {{-- Strip thumbnail --}}
        <div x-show="viewer.items.length > 1" class="w-full flex gap-2 overflow-x-auto no-scrollbar justify-start sm:justify-center py-1">
            <template x-for="(m, i) in viewer.items" :key="m.url + i">
                <button type="button" @click="viewer.idx = i"
                        class="relative w-14 h-14 sm:w-16 sm:h-16 shrink-0 rounded-xl overflow-hidden border-2 bg-[#3a1509] transition cursor-pointer"
                        :class="viewer.idx === i ? 'border-[#e8a35f] scale-105' : 'border-transparent opacity-60 hover:opacity-100'">
                    <template x-if="!m.video"><img :src="m.url" class="w-full h-full object-cover" alt=""></template>
                    <template x-if="m.video">
                        <span class="w-full h-full flex items-center justify-center text-[#e8a35f]">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </template>
                </button>
            </template>
        </div>
    </div>
</div>

{{-- ==================== MODAL HAPUS ==================== --}}
<div x-show="del.open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-[#2a0e05]/75 backdrop-blur-sm" @click="del.open = false"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
    <div class="relative w-full max-w-sm rounded-[2rem] bg-[#fbf4e6] overflow-hidden shadow-2xl border border-[#c97b3d]/40" role="dialog" aria-modal="true"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        <div class="relative overflow-hidden bg-[#4a1f10] text-[#f7ecd9] px-6 py-4 flex items-center gap-3"
             style="background-image: radial-gradient(18rem 10rem at 90% 0%, rgba(201,123,61,.4), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="tumpal-karamel absolute bottom-0 left-0 right-0 pointer-events-none"></div>
            <span class="relative w-10 h-10 rounded-full bg-rose-500 text-white flex items-center justify-center font-black text-lg shrink-0">!</span>
            <h3 class="relative font-condensed font-black text-2xl leading-none">Hapus aktivitas?</h3>
        </div>
        <div class="relative p-6">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
            <p class="relative text-xs font-semibold leading-relaxed text-[#6b4a3a]">Aktivitas <b class="text-[#4a1f10]" x-text="del.nama"></b> beserta seluruh foto dan videonya akan dihapus dan tidak bisa dikembalikan.</p>
            <div class="relative flex justify-end gap-2.5 mt-6">
                <button type="button" @click="del.open = false" class="px-5 py-3 rounded-full border-[1.5px] border-[#e3cfae] hover:bg-[#f1e3cc] text-xs font-extrabold uppercase tracking-[0.14em] text-[#4a1f10] transition cursor-pointer">Batal</button>
                <button type="button" @click="doDelete()" class="px-5 py-3 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold uppercase tracking-[0.14em] transition cursor-pointer">Ya, hapus</button>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL TAMBAH AKTIVITAS ==================== --}}
<div x-show="modal" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">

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
                    <p class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#e8a35f]">Aktivitas Baru</p>
                    <h3 class="font-condensed font-black text-2xl sm:text-3xl leading-none truncate">Tambah Aktivitas Baru</h3>
                </div>
            </div>
            <button type="button" @click="modal = false" class="relative w-10 h-10 shrink-0 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 flex items-center justify-center text-[#f7ecd9] font-bold transition cursor-pointer" aria-label="Tutup">✕</button>
        </div>

        {{-- FORM --}}
        <form action="{{ route('admin.web.paket.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col">
            @csrf

            <div class="flex-1 min-h-0 grid lg:grid-cols-[1fr_19rem]">

                {{-- ===== KOLOM FORM ===== --}}
                <div class="overflow-y-auto custom-scrollbar p-5 sm:p-8 space-y-7 relative">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

                    {{-- 01 NAMA & LABEL --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">01</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Nama & Label</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Nama aktivitas dan label singkat</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        <div>
                            <label class="lbl" for="p_nama">Nama Aktivitas</label>
                            <input type="text" id="p_nama" name="nama_aktivitas" x-model="form.nama" required placeholder="Contoh: Petualangan Arung Jeram" class="fld">
                        </div>

                        <div>
                            <label class="lbl" for="p_badge">Badge / Label <span class="normal-case font-semibold text-[#8a5a44]">(opsional)</span></label>
                            <input type="text" id="p_badge" name="badge" x-model="form.badge" placeholder="Contoh: Populer" class="fld">
                            <div class="flex flex-wrap gap-2 mt-2.5">
                                <template x-for="b in badgeSaran" :key="b">
                                    <button type="button" @click="form.badge = b"
                                            class="px-3 py-1.5 rounded-full border text-[11px] font-bold transition cursor-pointer"
                                            :class="form.badge === b ? 'bg-[#4a1f10] text-[#e8a35f] border-[#4a1f10]' : 'bg-[#fffdf8] text-[#4a1f10] border-[#e3cfae] hover:border-[#c97b3d]'"
                                            x-text="b"></button>
                                </template>
                            </div>
                        </div>
                    </section>

                    {{-- 02 DESKRIPSI --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">02</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Keterangan</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional. Deskripsi singkat atau fasilitas yang didapat</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>
                        <textarea name="deskripsi" x-model="form.deskripsi" rows="4" placeholder="Keterangan singkat atau fasilitas yang didapat..." class="fld resize-y"></textarea>
                        <p class="text-[11px] font-semibold text-[#8a5a44]"><span x-text="form.deskripsi.length"></span> karakter</p>
                    </section>

                    {{-- 03 FOTO SAMPUL --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">03</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Foto Sampul Utama</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Wajib diisi. Foto utama yang tampil di kartu aktivitas</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        <label class="dropzone relative flex items-center gap-4 p-3 sm:p-4 rounded-2xl cursor-pointer"
                               :class="draggingCover ? 'aktif' : ''"
                               @dragover.prevent="draggingCover = true"
                               @dragleave.prevent="draggingCover = false"
                               @drop.prevent="draggingCover = false; dropCover($event.dataTransfer.files)">
                            <span class="w-24 h-20 sm:w-28 sm:h-24 rounded-xl bg-[#f1e3cc] border border-[#e3cfae] overflow-hidden flex items-center justify-center shrink-0 text-[#c97b3d]">
                                <img x-show="coverUrl" :src="coverUrl" class="w-full h-full object-cover" alt="Pratinjau sampul" x-cloak>
                                <svg x-show="!coverUrl" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-extrabold text-[#4a1f10] truncate" x-text="coverName || 'Tarik foto ke sini atau klik untuk memilih'"></span>
                                <span class="block text-[11px] font-bold text-[#8b2611] mt-0.5">Hanya foto: JPG, PNG, WEBP, GIF</span>
                            </span>
                            <input type="file" name="gambar" x-ref="cover" required accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif" @change="onCover($event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        </label>
                        <p x-show="coverError" x-cloak class="flex items-start gap-2 text-[11px] font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2" x-text="coverError"></p>
                    </section>

                    {{-- 04 FOTO & VIDEO TAMBAHAN --}}
                    <section class="relative space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">04</span>
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Foto & Video Tambahan</h4>
                                <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional. Bisa pilih banyak foto dan video sekaligus</p>
                            </div>
                            <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                        </div>

                        {{-- Input asli yang dikirim ke server (diisi lewat skrip, hanya foto & video) --}}
                        <input type="file" name="media[]" multiple x-ref="real" class="hidden" tabindex="-1" aria-hidden="true">

                        <label class="dropzone relative flex flex-col items-center justify-center text-center gap-2 px-4 py-7 rounded-2xl cursor-pointer"
                               :class="dragging ? 'aktif' : ''"
                               @dragover.prevent="dragging = true"
                               @dragleave.prevent="dragging = false"
                               @drop.prevent="dragging = false; addFiles($event.dataTransfer.files)">
                            <span class="w-14 h-14 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </span>
                            <span class="text-sm font-extrabold text-[#4a1f10]">Tarik file ke sini atau klik untuk memilih</span>
                            <span class="text-[11px] font-bold text-[#8b2611]">Hanya FOTO dan VIDEO · JPG, PNG, WEBP, GIF, MP4, WEBM, MOV</span>
                            <span class="text-[11px] font-medium text-[#8a5a44]">Dokumen (PDF, Word, Excel, ZIP, dll) tidak diperbolehkan</span>
                            <input type="file" multiple x-ref="picker" accept=".jpg,.jpeg,.png,.webp,.gif,.mp4,.webm,.mov,image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime"
                                   @change="addFiles($event.target.files); $event.target.value = ''" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        </label>

                        <div x-show="mediaError" x-cloak class="flex items-start gap-2 text-[11px] font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2.5">
                            <span class="w-4 h-4 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 text-[10px]">!</span>
                            <span x-text="mediaError"></span>
                        </div>

                        {{-- Daftar media terpilih --}}
                        <div x-show="items.length > 0" x-cloak class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[11px] font-bold text-[#8a5a44]">
                                    <span class="font-black text-[#4a1f10]" x-text="items.length"></span> file dipilih:
                                    <span x-text="photoCount"></span> foto, <span x-text="videoCount"></span> video
                                </p>
                                <button type="button" @click="clearItems()" class="px-3 py-1.5 rounded-full border border-[#e3cfae] hover:bg-[#f1e3cc] text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44] transition cursor-pointer">Hapus Semua</button>
                            </div>

                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5">
                                <template x-for="(it, idx) in items" :key="it.id">
                                    <div class="pop-in group relative aspect-square rounded-xl overflow-hidden border border-[#e3cfae] bg-[#3a1509]">
                                        <template x-if="it.kind === 'foto'">
                                            <img :src="it.url" class="w-full h-full object-cover" alt="">
                                        </template>
                                        <template x-if="it.kind === 'video'">
                                            <video :src="it.url + '#t=0.5'" class="w-full h-full object-cover" muted preload="metadata" playsinline></video>
                                        </template>

                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20 pointer-events-none"></div>

                                        <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider"
                                              :class="it.kind === 'video' ? 'bg-[#8b2611] text-white' : 'bg-[#f7ecd9] text-[#4a1f10]'"
                                              x-text="it.kind"></span>

                                        <span x-show="it.kind === 'video'" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                            <span class="w-9 h-9 rounded-full bg-white/85 text-[#4a1f10] flex items-center justify-center shadow-lg">
                                                <svg class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            </span>
                                        </span>

                                        <button type="button" @click="removeItem(idx)" class="absolute top-1.5 right-1.5 w-7 h-7 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center justify-center shadow cursor-pointer" aria-label="Hapus file">✕</button>

                                        <div class="absolute bottom-1.5 inset-x-1.5 pointer-events-none">
                                            <p class="text-[9px] font-bold text-white truncate" x-text="it.name"></p>
                                            <p class="text-[9px] text-white/70 font-semibold" x-text="fmtSize(it.size)"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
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
                                <svg x-show="!coverUrl" class="w-10 h-20" aria-hidden="true"><use href="#ranting"/></svg>
                                <img x-show="coverUrl" :src="coverUrl" class="absolute inset-0 w-full h-full object-cover" alt="Pratinjau" x-cloak>
                                <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/75 via-transparent to-transparent"></div>
                                <span x-show="form.badge" class="absolute top-3 left-3 max-w-[75%] truncate bg-[#c97b3d] text-white px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wider" x-text="form.badge" x-cloak></span>
                                <span x-show="items.length > 0" class="absolute bottom-2.5 right-2.5 bg-black/45 backdrop-blur-md text-white px-2 py-0.5 rounded-full text-[9px] font-bold" x-text="(items.length + 1) + ' media'" x-cloak></span>
                            </div>
                            <div class="p-4 space-y-1.5">
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44] flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Aktivitas baru</p>
                                <p class="font-condensed font-black text-xl leading-[0.95] line-clamp-2" x-text="form.nama || 'Nama Aktivitas'"></p>
                                <p class="text-[10px] text-[#6b4a3a] font-medium leading-snug line-clamp-3" x-text="form.deskripsi || 'Keterangan aktivitas akan tampil di sini.'"></p>
                            </div>
                        </div>
                    </div>

                    <ul class="relative space-y-2.5 text-[11px] text-[#f7ecd9]/75 font-medium leading-relaxed">
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Foto sampul tampil sebagai gambar utama aktivitas.</li>
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Tambahkan foto dan video lain untuk memperkaya galeri.</li>
                        <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Hanya foto dan video yang bisa diunggah. Dokumen otomatis ditolak.</li>
                    </ul>
                </aside>
            </div>

            {{-- Footer tombol --}}
            <div class="shrink-0 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 px-5 sm:px-8 py-4 bg-[#fbf4e6] border-t border-[#c97b3d]/30">
                <button type="button" @click="modal = false" class="px-6 py-3.5 rounded-full border-[1.5px] border-[#e3cfae] hover:bg-[#f1e3cc] text-xs font-extrabold uppercase tracking-[0.14em] text-[#4a1f10] transition cursor-pointer">Batal</button>
                <button type="submit" class="btn-simpan px-8 py-3.5 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] cursor-pointer flex items-center justify-center gap-2">
                    Simpan Aktivitas
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Hitung naik pada kartu ringkasan
    function hitungNaik(target) {
        return {
            n: 0,
            init() {
                if (target <= 0) return;
                const langkah = Math.max(1, Math.ceil(target / 25));
                const t = setInterval(() => {
                    this.n = Math.min(target, this.n + langkah);
                    if (this.n >= target) clearInterval(t);
                }, 30);
            }
        };
    }

    // Indeks pencarian dikirim dari Blade lewat atribut x-data di <body>,
    // jadi di dalam <script> ini murni JavaScript tanpa sintaks Blade.
    function paketApp(indeks = []) {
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
            filterBadge: '',
            indeks: indeks,

            form: { nama: '', badge: '', deskripsi: '' },
            badgeSaran: ['Populer', 'Favorit Keluarga', 'Baru', 'Seru Bareng'],

            coverUrl: null,
            coverName: '',
            coverError: '',
            draggingCover: false,

            items: [],
            mediaError: '',
            dragging: false,

            viewer: { open: false, items: [], idx: 0, title: '' },
            del: { open: false, form: '', nama: '' },

            // ===== Pencarian & filter label =====
            cocok(teks, badge) {
                const q = this.search.toLowerCase().trim();
                return teks.includes(q) && (this.filterBadge === '' || badge === this.filterBadge);
            },
            get noResult() {
                return this.indeks.length > 0 && !this.indeks.some(i => this.cocok(i.teks, i.badge));
            },
            get photoCount() { return this.items.filter(i => i.kind === 'foto').length; },
            get videoCount() { return this.items.filter(i => i.kind === 'video').length; },

            openAdd() {
                this.form = { nama: '', badge: '', deskripsi: '' };
                this.clearCover();
                this.clearItems();
                this.mediaError = '';
                this.modal = true;
            },

            // ===== Galeri =====
            openViewer(json, judul) {
                let data = [];
                try { data = JSON.parse(json) || []; } catch (e) { data = []; }
                if (!data.length) return;
                this.viewer = { open: true, items: data, idx: 0, title: judul };
            },
            geser(d) {
                const n = this.viewer.items.length;
                if (n < 2) return;
                this.viewer.idx = (this.viewer.idx + d + n) % n;
            },

            // ===== Hapus =====
            askDelete(formId, nama) {
                this.del = { open: true, form: formId, nama: nama };
            },
            doDelete() {
                const f = document.getElementById(this.del.form);
                if (f) f.submit();
            },

            // ===== Foto sampul (hanya foto) =====
            onCover(e) {
                const file = e.target.files && e.target.files[0];
                this.coverError = '';
                if (!file) { this.clearCover(); return; }
                this.terapkanCover(file);
            },
            dropCover(fileList) {
                const file = fileList && fileList[0];
                if (!file) return;
                this.coverError = '';
                if (!this.terapkanCover(file)) return;
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs.cover.files = dt.files;
            },
            terapkanCover(file) {
                if (jenisFile(file) !== 'foto') {
                    this.coverError = 'File "' + file.name + '" ditolak. Foto sampul hanya boleh berupa foto (JPG, PNG, WEBP, GIF).';
                    this.clearCover(true);
                    return false;
                }
                if (this.coverUrl) URL.revokeObjectURL(this.coverUrl);
                this.coverUrl = URL.createObjectURL(file);
                this.coverName = file.name;
                return true;
            },
            clearCover(keepError) {
                if (this.$refs.cover) this.$refs.cover.value = '';
                if (this.coverUrl) URL.revokeObjectURL(this.coverUrl);
                this.coverUrl = null;
                this.coverName = '';
                if (!keepError) this.coverError = '';
            },

            // ===== Foto & video tambahan =====
            addFiles(fileList) {
                const ditolak = [];
                Array.from(fileList || []).forEach(file => {
                    const kind = jenisFile(file);
                    if (!kind) { ditolak.push(file.name); return; }
                    const sama = this.items.some(i => i.name === file.name && i.size === file.size && i.file.lastModified === file.lastModified);
                    if (sama) return;
                    this.items.push({
                        id: Math.random().toString(36).slice(2),
                        file: file,
                        url: URL.createObjectURL(file),
                        kind: kind,
                        name: file.name,
                        size: file.size
                    });
                });
                this.mediaError = ditolak.length
                    ? ditolak.length + ' file ditolak (' + ditolak.slice(0, 3).join(', ') + (ditolak.length > 3 ? ', ...' : '') + '). Hanya foto dan video yang boleh diunggah, dokumen tidak diperbolehkan.'
                    : '';
                this.syncReal();
            },
            removeItem(idx) {
                const it = this.items[idx];
                if (it) URL.revokeObjectURL(it.url);
                this.items.splice(idx, 1);
                this.syncReal();
            },
            clearItems() {
                this.items.forEach(i => URL.revokeObjectURL(i.url));
                this.items = [];
                this.syncReal();
            },
            // Samakan input file asli (yang dikirim ke server) dengan daftar yang lolos penyaringan
            syncReal() {
                const dt = new DataTransfer();
                this.items.forEach(i => dt.items.add(i.file));
                if (this.$refs.real) this.$refs.real.files = dt.files;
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