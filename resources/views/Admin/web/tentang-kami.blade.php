@php
    // Data awal disiapkan di paling atas supaya bisa dipakai di <body> (x-data) maupun di <main>
    $awal = [
        'judul'       => $tentang->judul ?? '',
        'deskripsi'   => $tentang->deskripsi ?? '',
        'poin1_judul' => $tentang->poin1_judul ?? '',
        'poin1_desc'  => $tentang->poin1_desc ?? '',
        'poin2_judul' => $tentang->poin2_judul ?? '',
        'poin2_desc'  => $tentang->poin2_desc ?? '',
    ];

    // Slot gambar: kolom => [judul, keterangan]
    $slotGambar = [
        'gambar_utama'     => ['Gambar Utama', 'Foto utama profil Kampoeng Ulin'],
        'gambar_suasana'   => ['Gambar Suasana', 'Foto suasana dan keseharian'],
        'gambar_fasilitas' => ['Gambar Fasilitas', 'Foto fasilitas pendukung'],
    ];

    // URL gambar yang sedang aktif di server (null bila belum ada)
    $lama = collect($slotGambar)->mapWithKeys(fn($v, $k) => [
        $k => !empty($tentang->$k) ? asset('storage/' . $tentang->$k) : null,
    ]);

    $gambarTerisi = $lama->filter()->count();
    $poinTerisi = (!empty($tentang->poin1_judul) ? 1 : 0) + (!empty($tentang->poin2_judul) ? 1 : 0);
@endphp
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tentang Kami - Admin Kampoeng Ulin</title>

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

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-rise, .pop-in, .btn-simpan::after { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-screen text-[#4a1f10] relative overflow-x-hidden flex flex-col lg:flex-row gap-5 lg:gap-6 p-3 sm:p-4"
      x-data="tentangApp(@js($awal), @js($lama))">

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

<main class="relative z-10 flex-1 min-w-0 flex flex-col gap-5 sm:gap-6 w-full py-1">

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
                <h1 class="font-condensed font-black leading-[0.92]" style="font-size: clamp(1.9rem, 5.5vw, 3.2rem);">Kelola Tentang Kami</h1>
                <p class="font-script text-[#e8a35f] text-lg sm:text-2xl mt-1">kisah dan jati diri Kampoeng Ulin</p>
                <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-2 max-w-xl font-medium leading-relaxed">Kelola profil utama, deskripsi, gambar pendukung, dan poin keunggulan yang tampil di website.</p>
            </div>

            <div class="flex items-stretch gap-2.5 shrink-0">
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ $gambarTerisi }}<span class="text-lg text-[#f7ecd9]/50">/3</span></p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Gambar</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-3xl leading-none text-[#e8a35f]">{{ $poinTerisi }}<span class="text-lg text-[#f7ecd9]/50">/2</span></p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Poin</p>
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
            <p class="font-extrabold mb-1">Perubahan belum tersimpan, periksa kembali:</p>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Edit Tentang Kami -->
    <form action="{{ route('admin.web.tentang.update') }}" method="POST" enctype="multipart/form-data" @submit="submitting = true" class="grid xl:grid-cols-[1fr_22rem] gap-5 sm:gap-6 items-start">
        @csrf
        @method('PUT')

        {{-- ===== KOLOM FORM ===== --}}
        <div class="relative rounded-[1.6rem] sm:rounded-[2rem] bg-[#fbf4e6] border border-[#c97b3d]/40 shadow-xl overflow-hidden animate-rise">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

            <div class="relative p-5 sm:p-8 space-y-9">

                {{-- 01 INFORMASI UTAMA --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">01</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Informasi Utama</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Judul dan narasi penjelasan tentang profil lokasi</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div>
                        <label class="lbl" for="tt_judul">Judul Utama</label>
                        <input type="text" id="tt_judul" name="judul" x-model="form.judul" required placeholder="Masukkan judul utama..." class="fld">
                    </div>

                    <div>
                        <label class="lbl" for="tt_desk">Deskripsi</label>
                        <textarea id="tt_desk" name="deskripsi" x-model="form.deskripsi" rows="5" required placeholder="Tuliskan deskripsi lengkap..." class="fld resize-y"></textarea>
                        <p class="text-[11px] font-semibold text-[#8a5a44] mt-1.5"><span x-text="form.deskripsi.length"></span> karakter</p>
                    </div>
                </section>

                {{-- 02 GAMBAR PENDUKUNG --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">02</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Gambar Pendukung</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional. Kosongkan bila tidak ingin mengganti gambar yang sudah ada</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($slotGambar as $key => [$judulSlot, $ketSlot])
                        <div class="relative rounded-2xl border border-[#c97b3d]/30 bg-[#fffaf0] p-3 flex flex-col gap-3">
                            <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-10" aria-hidden="true"></span>
                            <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-10" aria-hidden="true"></span>

                            <div>
                                <p class="font-condensed font-black text-lg leading-none">{{ $judulSlot }}</p>
                                <p class="text-[10px] font-semibold text-[#8a5a44] mt-1">{{ $ketSlot }}</p>
                            </div>

                            <label class="dropzone relative block aspect-[4/3] rounded-xl overflow-hidden cursor-pointer"
                                   :class="gambar['{{ $key }}'].drag ? 'aktif' : ''"
                                   @dragover.prevent="gambar['{{ $key }}'].drag = true"
                                   @dragleave.prevent="gambar['{{ $key }}'].drag = false"
                                   @drop.prevent="gambar['{{ $key }}'].drag = false; dropFile('{{ $key }}', $event.dataTransfer.files)">

                                <img x-show="gambar['{{ $key }}'].url" :src="gambar['{{ $key }}'].url" class="absolute inset-0 w-full h-full object-cover" alt="Gambar baru" x-cloak>
                                @if($lama[$key])
                                    <img x-show="!gambar['{{ $key }}'].url" src="{{ $lama[$key] }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $judulSlot }}" loading="lazy">
                                @endif

                                @if(!$lama[$key])
                                <span x-show="!gambar['{{ $key }}'].url" class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 text-[#c97b3d] text-center px-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-[10px] font-extrabold text-[#4a1f10]">Klik atau tarik foto ke sini</span>
                                </span>
                                @endif

                                <span class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/70 via-transparent to-transparent pointer-events-none"></span>

                                <span class="absolute top-2 left-2 px-2.5 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-wider shadow pointer-events-none"
                                      :class="gambar['{{ $key }}'].url ? 'bg-[#c97b3d] text-white' : 'bg-[#f7ecd9] text-[#4a1f10]'"
                                      x-show="gambar['{{ $key }}'].url || {{ $lama[$key] ? 'true' : 'false' }}"
                                      x-text="gambar['{{ $key }}'].url ? 'Baru' : 'Saat ini'"></span>

                                <span class="absolute bottom-2 right-2 inline-flex items-center gap-1.5 bg-black/45 backdrop-blur-md text-white px-2.5 py-1 rounded-full text-[9px] font-bold pointer-events-none">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    Ganti
                                </span>

                                <input type="file" name="{{ $key }}" x-ref="f_{{ $key }}"
                                       accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                                       @change="pick('{{ $key }}', $event)"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            </label>

                            <div class="min-h-[1.25rem] flex items-center justify-between gap-2">
                                <p class="text-[10px] font-bold text-[#8b2611] truncate" x-text="gambar['{{ $key }}'].name || 'JPG, PNG, WEBP, GIF'"></p>
                                <button type="button" x-show="gambar['{{ $key }}'].url" x-cloak @click="batal('{{ $key }}')"
                                        class="shrink-0 px-2.5 py-1 rounded-full border border-[#e3cfae] hover:bg-[#f1e3cc] text-[9px] font-extrabold uppercase tracking-wider text-[#8a5a44] transition cursor-pointer">Batal</button>
                            </div>

                            <p x-show="gambar['{{ $key }}'].error" x-cloak class="text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 rounded-xl px-2.5 py-2" x-text="gambar['{{ $key }}'].error"></p>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- 03 POIN KEUNGGULAN --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">03</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Poin Keunggulan</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional. Dua poin unggulan yang ingin ditonjolkan</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach([1, 2] as $n)
                        <div class="relative rounded-2xl border border-[#c97b3d]/30 bg-[#fffaf0] p-4 sm:p-5 space-y-3">
                            <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                            <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10]" aria-hidden="true"></span>
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rotate-45 rounded-md bg-[#c97b3d] flex items-center justify-center shrink-0"><span class="-rotate-45 font-condensed font-black text-sm text-white">{{ $n }}</span></span>
                                <p class="font-condensed font-black text-lg leading-none">Poin {{ $n }}</p>
                            </div>
                            <div>
                                <label class="lbl" for="tt_p{{ $n }}j">Judul Poin {{ $n }}</label>
                                <input type="text" id="tt_p{{ $n }}j" name="poin{{ $n }}_judul" x-model="form.poin{{ $n }}_judul" placeholder="Judul Poin {{ $n }}" class="fld">
                            </div>
                            <div>
                                <label class="lbl" for="tt_p{{ $n }}d">Penjelasan Poin {{ $n }}</label>
                                <textarea id="tt_p{{ $n }}d" name="poin{{ $n }}_desc" x-model="form.poin{{ $n }}_desc" rows="3" placeholder="Penjelasan Poin {{ $n }}" class="fld resize-y"></textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Bar aksi --}}
            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 sm:px-8 py-4 bg-[#fbf4e6] border-t border-[#c97b3d]/30">
                <p class="text-[11px] font-bold flex items-center gap-2 min-h-[1.5rem]">
                    <template x-if="dirty">
                        <span class="flex items-center gap-2 text-[#8b2611]"><span class="w-2 h-2 rounded-full bg-[#c97b3d] animate-pulse"></span>Ada perubahan yang belum disimpan</span>
                    </template>
                    <template x-if="!dirty">
                        <span class="flex items-center gap-2 text-[#8a5a44]"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Semua perubahan sudah tersimpan</span>
                    </template>
                </p>
                <div class="flex flex-col-reverse sm:flex-row gap-2.5">
                    <button type="button" @click="reset()" :disabled="!dirty" :class="dirty ? 'cursor-pointer hover:bg-[#f1e3cc]' : 'opacity-40 cursor-not-allowed'"
                            class="px-6 py-3.5 rounded-full border-[1.5px] border-[#e3cfae] text-xs font-extrabold uppercase tracking-[0.14em] text-[#4a1f10] transition">Kembalikan</button>
                    <button type="submit" class="btn-simpan px-8 py-3.5 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] cursor-pointer flex items-center justify-center gap-2">
                        Simpan Perubahan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- ===== PRATINJAU ===== --}}
        <aside class="relative overflow-hidden rounded-[1.6rem] sm:rounded-[2rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl p-5 sm:p-6 xl:sticky xl:top-4 animate-rise"
               style="background-image: radial-gradient(20rem 14rem at 90% 0%, rgba(201,123,61,.38), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="absolute -bottom-20 -left-16 w-56 h-56 rounded-full border-[3px] border-[#c97b3d]/25 pointer-events-none"></div>
            <svg class="animate-sway absolute bottom-2 right-3 w-10 h-20 text-[#f7ecd9]/10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            <div class="relative flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Pratinjau Halaman</p>
                <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
            </div>

            <div class="relative p-1.5 rounded-[1.6rem] bg-[#fffaf0]/10 border border-[#c97b3d]/50">
                <div class="rounded-[1.3rem] overflow-hidden bg-[#fffdf8] text-[#4a1f10]">
                    {{-- Gambar utama --}}
                    <div class="relative h-40 bg-[#3a1509] flex items-center justify-center text-[#c97b3d]/60">
                        <svg x-show="!fotoPratinjau('gambar_utama')" class="w-10 h-20" aria-hidden="true"><use href="#ranting"/></svg>
                        <img x-show="fotoPratinjau('gambar_utama')" :src="fotoPratinjau('gambar_utama')" class="absolute inset-0 w-full h-full object-cover" alt="Pratinjau gambar utama" x-cloak>
                        <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/75 via-transparent to-transparent"></div>
                    </div>

                    <div class="relative p-4 space-y-2.5">
                        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                        <p class="relative text-[9px] font-extrabold uppercase tracking-[0.18em] text-[#8a5a44] flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Tentang Kami</p>
                        <p class="relative font-condensed font-black text-2xl leading-[0.95] line-clamp-3" x-text="form.judul || 'Judul Utama'"></p>
                        <p class="relative text-[10px] text-[#6b4a3a] font-medium leading-snug line-clamp-5" x-text="form.deskripsi || 'Deskripsi tentang kami akan tampil di sini.'"></p>

                        {{-- Gambar suasana & fasilitas --}}
                        <div class="relative grid grid-cols-2 gap-2">
                            <div class="relative h-16 rounded-lg overflow-hidden bg-[#3a1509] flex items-center justify-center text-[#c97b3d]/50">
                                <svg x-show="!fotoPratinjau('gambar_suasana')" class="w-4 h-8" aria-hidden="true"><use href="#ranting"/></svg>
                                <img x-show="fotoPratinjau('gambar_suasana')" :src="fotoPratinjau('gambar_suasana')" class="absolute inset-0 w-full h-full object-cover" alt="" x-cloak>
                            </div>
                            <div class="relative h-16 rounded-lg overflow-hidden bg-[#3a1509] flex items-center justify-center text-[#c97b3d]/50">
                                <svg x-show="!fotoPratinjau('gambar_fasilitas')" class="w-4 h-8" aria-hidden="true"><use href="#ranting"/></svg>
                                <img x-show="fotoPratinjau('gambar_fasilitas')" :src="fotoPratinjau('gambar_fasilitas')" class="absolute inset-0 w-full h-full object-cover" alt="" x-cloak>
                            </div>
                        </div>

                        <div class="tumpal-karamel relative opacity-70" aria-hidden="true"></div>

                        {{-- Poin keunggulan --}}
                        <div class="relative space-y-2.5">
                            <div class="flex gap-2.5">
                                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>
                                <div class="min-w-0">
                                    <p class="font-condensed font-black text-base leading-none" x-text="form.poin1_judul || 'Poin 1'"></p>
                                    <p class="text-[10px] text-[#6b4a3a] font-medium leading-snug mt-1 line-clamp-3" x-text="form.poin1_desc || 'Penjelasan poin 1.'"></p>
                                </div>
                            </div>
                            <div class="flex gap-2.5">
                                <span class="w-2 h-2 rotate-45 bg-[#4a1f10] mt-1.5 shrink-0"></span>
                                <div class="min-w-0">
                                    <p class="font-condensed font-black text-base leading-none" x-text="form.poin2_judul || 'Poin 2'"></p>
                                    <p class="text-[10px] text-[#6b4a3a] font-medium leading-snug mt-1 line-clamp-3" x-text="form.poin2_desc || 'Penjelasan poin 2.'"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul class="relative mt-5 space-y-2.5 text-[11px] text-[#f7ecd9]/75 font-medium leading-relaxed">
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Pratinjau berubah langsung saat kamu mengetik atau memilih foto.</li>
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Gambar hanya boleh berupa foto. Format lain otomatis ditolak.</li>
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Perubahan baru tampil di website setelah tombol Simpan ditekan.</li>
            </ul>
        </aside>
    </form>
</main>

<script>
    // Nilai awal formulir dan URL gambar aktif dikirim dari Blade lewat atribut x-data di <body>,
    // jadi di dalam <script> ini murni JavaScript tanpa sintaks Blade.
    function tentangApp(awal = {}, lama = {}) {
        // Hanya foto. Dokumen apa pun (PDF, Word, Excel, ZIP, SVG, video, dll) ditolak.
        const FOTO = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        const EKS_FOTO = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        const ekstensi = (nama) => (nama.split('.').pop() || '').toLowerCase();
        const adalahFoto = (file) => FOTO.includes(file.type) && EKS_FOTO.includes(ekstensi(file.name));

        const slotKosong = () => ({ url: null, name: '', error: '', drag: false });

        return {
            sidebarOpen: false,
            form: Object.assign({}, awal),
            awal: Object.assign({}, awal),
            lama: lama,
            submitting: false,
            gambar: {
                gambar_utama: slotKosong(),
                gambar_suasana: slotKosong(),
                gambar_fasilitas: slotKosong()
            },

            get dirty() {
                return JSON.stringify(this.form) !== JSON.stringify(this.awal)
                    || Object.values(this.gambar).some(g => g.url);
            },

            // Foto yang tampil di pratinjau: pilihan baru, kalau tidak ada pakai gambar yang sedang aktif
            fotoPratinjau(key) {
                return this.gambar[key].url || this.lama[key] || null;
            },

            pick(key, e) {
                const file = e.target.files && e.target.files[0];
                this.gambar[key].error = '';
                if (!file) { this.batal(key); return; }
                this.terapkan(key, file);
            },
            dropFile(key, fileList) {
                const file = fileList && fileList[0];
                if (!file) return;
                this.gambar[key].error = '';
                if (!this.terapkan(key, file)) return;
                // Masukkan file yang di-drop ke input asli supaya ikut terkirim saat disimpan
                const dt = new DataTransfer();
                dt.items.add(file);
                this.$refs['f_' + key].files = dt.files;
            },
            terapkan(key, file) {
                if (!adalahFoto(file)) {
                    this.gambar[key].error = 'File "' + file.name + '" ditolak. Hanya foto (JPG, PNG, WEBP, GIF) yang boleh diunggah.';
                    this.hapusPilihan(key, true);
                    return false;
                }
                if (this.gambar[key].url) URL.revokeObjectURL(this.gambar[key].url);
                this.gambar[key].url = URL.createObjectURL(file);
                this.gambar[key].name = file.name;
                return true;
            },
            hapusPilihan(key, simpanError) {
                const ref = this.$refs['f_' + key];
                if (ref) ref.value = '';
                if (this.gambar[key].url) URL.revokeObjectURL(this.gambar[key].url);
                const err = simpanError ? this.gambar[key].error : '';
                this.gambar[key] = Object.assign(slotKosong(), { error: err });
            },
            batal(key) {
                this.hapusPilihan(key, false);
            },
            reset() {
                this.form = Object.assign({}, this.awal);
                Object.keys(this.gambar).forEach(k => this.hapusPilihan(k, false));
            },

            init() {
                // Peringatkan bila halaman ditutup saat masih ada perubahan yang belum disimpan
                window.addEventListener('beforeunload', (e) => {
                    if (this.dirty && !this.submitting) {
                        e.preventDefault();
                        e.returnValue = '';
                    }
                });
            }
        };
    }
</script>
</body>
</html>