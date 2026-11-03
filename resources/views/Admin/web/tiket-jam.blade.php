@php
    // Data awal disiapkan di paling atas supaya bisa dipakai di <body> (x-data) maupun di <main>
    $awal = [
        'judul_tiket'     => $tiket->judul_tiket ?? '',
        'sub_judul'       => $tiket->sub_judul ?? '',
        'harga_tiket'     => isset($tiket->harga_tiket) ? (int) $tiket->harga_tiket : '',
        'label_gratis'    => $tiket->label_gratis ?? '',
        'jam_buka'        => $tiket->jam_buka ?? '',
        'jam_tutup'       => $tiket->jam_tutup ?? '',
        'keterangan_hari' => $tiket->keterangan_hari ?? '',
    ];
@endphp
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tiket & Jam Operasional - Admin Kampoeng Ulin</title>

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
      x-data="tiketApp(@js($awal))">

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
                <h1 class="font-condensed font-black leading-[0.92]" style="font-size: clamp(1.9rem, 5.5vw, 3.2rem);">Tiket & Jam Operasional</h1>
                <p class="font-script text-[#e8a35f] text-lg sm:text-2xl mt-1">pintu masuk menuju Kampoeng Ulin</p>
                <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-2 max-w-xl font-medium leading-relaxed">Kelola informasi harga tiket, penawaran khusus, serta jadwal operasional harian yang tampil di website.</p>
            </div>

            <div class="flex items-stretch gap-2.5 shrink-0">
                <div class="min-w-[6.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-2xl sm:text-3xl leading-none text-[#e8a35f]">Rp <span x-text="hargaFmt"></span></p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Harga</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-2xl sm:text-3xl leading-none text-[#e8a35f]" x-text="form.jam_buka || '-'"></p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Buka</p>
                </div>
                <div class="min-w-[5.5rem] px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm text-center">
                    <p class="font-condensed font-black text-2xl sm:text-3xl leading-none text-[#e8a35f]" x-text="form.jam_tutup || '-'"></p>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Tutup</p>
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

    <!-- Form Edit Tiket & Jam Operasional -->
    <form action="{{ route('admin.web.tiket.update') }}" method="POST" @submit="submitting = true" class="grid xl:grid-cols-[1fr_22rem] gap-5 sm:gap-6 items-start">
        @csrf
        @method('PUT')

        {{-- ===== KOLOM FORM ===== --}}
        <div class="relative rounded-[1.6rem] sm:rounded-[2rem] bg-[#fbf4e6] border border-[#c97b3d]/40 shadow-xl overflow-hidden animate-rise">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

            <div class="relative p-5 sm:p-8 space-y-8">

                {{-- 01 DETAIL TIKET --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">01</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Detail Tiket Masuk</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Judul, slogan, tarif, dan penawaran khusus</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="lbl" for="t_judul">Judul Tiket</label>
                            <input type="text" id="t_judul" name="judul_tiket" x-model="form.judul_tiket" required placeholder="Contoh: Tiket Masuk Reguler" class="fld">
                        </div>
                        <div>
                            <label class="lbl" for="t_sub">Sub Judul / Slogan</label>
                            <input type="text" id="t_sub" name="sub_judul" x-model="form.sub_judul" required placeholder="Contoh: Akses Penuh Seluruh Area" class="fld">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="lbl" for="t_harga">Harga Tiket <span class="normal-case font-semibold text-[#8a5a44]">(angka saja)</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-extrabold text-[#c97b3d] pointer-events-none">Rp</span>
                                <input type="number" id="t_harga" name="harga_tiket" x-model="form.harga_tiket" min="0" required placeholder="50000" class="fld pl-11">
                            </div>
                            <p class="text-[11px] font-semibold text-[#8a5a44] mt-1.5">Tampil di website sebagai <span class="font-extrabold text-[#4a1f10]">Rp <span x-text="hargaFmt"></span></span></p>
                        </div>
                        <div>
                            <label class="lbl" for="t_gratis">Label Info Tamu Villa</label>
                            <input type="text" id="t_gratis" name="label_gratis" x-model="form.label_gratis" required placeholder="Contoh: Gratis untuk Tamu Menginap" class="fld">
                        </div>
                    </div>
                </section>

                {{-- 02 JAM OPERASIONAL --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">02</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Jam Operasional</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Jadwal waktu buka dan tutup lokasi wisata</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div class="relative rounded-2xl border border-[#c97b3d]/30 bg-[#fffaf0] p-4 sm:p-5 space-y-5">
                        <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10]" aria-hidden="true"></span>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="lbl" for="t_buka">Jam Buka</label>
                                <input type="text" id="t_buka" name="jam_buka" x-model="form.jam_buka" required placeholder="08:00 WIB" class="fld">
                            </div>
                            <div>
                                <label class="lbl" for="t_tutup">Jam Tutup</label>
                                <input type="text" id="t_tutup" name="jam_tutup" x-model="form.jam_tutup" required placeholder="17:00 WIB" class="fld">
                            </div>
                        </div>

                        <div>
                            <label class="lbl" for="t_hari">Keterangan Hari</label>
                            <input type="text" id="t_hari" name="keterangan_hari" x-model="form.keterangan_hari" required placeholder="Setiap Hari (Senin - Minggu)" class="fld">
                            <div class="flex flex-wrap gap-2 mt-2.5">
                                <template x-for="h in hariSaran" :key="h">
                                    <button type="button" @click="form.keterangan_hari = h"
                                            class="px-3 py-1.5 rounded-full border text-[11px] font-bold transition cursor-pointer"
                                            :class="form.keterangan_hari === h ? 'bg-[#4a1f10] text-[#e8a35f] border-[#4a1f10]' : 'bg-[#fffdf8] text-[#4a1f10] border-[#e3cfae] hover:border-[#c97b3d]'"
                                            x-text="h"></button>
                                </template>
                            </div>
                        </div>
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

        {{-- ===== PRATINJAU TIKET ===== --}}
        <aside class="relative overflow-hidden rounded-[1.6rem] sm:rounded-[2rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl p-5 sm:p-6 xl:sticky xl:top-4 animate-rise"
               style="background-image: radial-gradient(20rem 14rem at 90% 0%, rgba(201,123,61,.38), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="absolute -bottom-20 -left-16 w-56 h-56 rounded-full border-[3px] border-[#c97b3d]/25 pointer-events-none"></div>
            <svg class="animate-sway absolute bottom-2 right-3 w-10 h-20 text-[#f7ecd9]/10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            <div class="relative flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Pratinjau Tiket</p>
                <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
            </div>

            {{-- Kartu tiket --}}
            <div class="relative text-[#4a1f10] max-w-sm mx-auto">
                <div class="relative bg-[#fffaf0] rounded-t-[1.4rem] px-5 pt-5 pb-6 overflow-hidden">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <div class="relative flex items-center gap-2 text-[9px] font-extrabold uppercase tracking-[0.22em] text-[#8a5a44]">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Kampoeng Ulin
                    </div>
                    <p class="relative font-condensed font-black text-3xl leading-[0.95] mt-2 break-words" x-text="form.judul_tiket || 'Judul Tiket'"></p>
                    <p class="relative font-script text-[#8b2611] text-base mt-1" x-text="form.sub_judul || 'Sub judul / slogan'"></p>

                    <div class="relative mt-4 flex items-end gap-1.5">
                        <span class="font-condensed font-black text-lg text-[#c97b3d] leading-none pb-1.5">Rp</span>
                        <span class="font-condensed font-black text-5xl leading-none tracking-tight" x-text="hargaFmt"></span>
                    </div>

                    <span class="relative inline-flex items-center gap-1.5 mt-3 bg-[#c97b3d] text-white px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider max-w-full">
                        <span class="w-1.5 h-1.5 rotate-45 bg-white shrink-0"></span>
                        <span class="truncate" x-text="form.label_gratis || 'Label info tamu villa'"></span>
                    </span>
                </div>

                {{-- Garis sobekan --}}
                <div class="relative h-0 border-t-2 border-dashed border-[#c97b3d]/60 bg-[#fffaf0]">
                    <span class="absolute -left-3.5 -top-3.5 w-7 h-7 rounded-full bg-[#4a1f10]"></span>
                    <span class="absolute -right-3.5 -top-3.5 w-7 h-7 rounded-full bg-[#4a1f10]"></span>
                </div>

                <div class="relative bg-[#fffaf0] rounded-b-[1.4rem] px-5 pt-5 pb-5 overflow-hidden">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <div class="relative grid grid-cols-[1fr_auto_1fr] items-center gap-2 text-center">
                        <div>
                            <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Buka</p>
                            <p class="font-condensed font-black text-2xl leading-none mt-1" x-text="form.jam_buka || '--:--'"></p>
                        </div>
                        <span class="w-8 h-px bg-[#c97b3d]/60 relative"><span class="absolute -top-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span></span>
                        <div>
                            <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#8a5a44]">Tutup</p>
                            <p class="font-condensed font-black text-2xl leading-none mt-1" x-text="form.jam_tutup || '--:--'"></p>
                        </div>
                    </div>
                    <p class="relative text-center text-[11px] font-bold text-[#6b4a3a] mt-3" x-text="form.keterangan_hari || 'Keterangan hari'"></p>
                    <div class="tumpal-karamel relative mt-4 opacity-70" aria-hidden="true"></div>
                </div>
            </div>

            <ul class="relative mt-5 space-y-2.5 text-[11px] text-[#f7ecd9]/75 font-medium leading-relaxed">
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Pratinjau berubah langsung saat kamu mengetik.</li>
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Perubahan baru tampil di website setelah tombol Simpan ditekan.</li>
            </ul>
        </aside>
    </form>
</main>

<script>
    // Nilai awal formulir dikirim dari Blade lewat atribut x-data di <body>,
    // jadi di dalam <script> ini murni JavaScript tanpa sintaks Blade.
    function tiketApp(awal = {}) {
        return {
            sidebarOpen: false,
            form: Object.assign({}, awal),
            awal: Object.assign({}, awal),
            submitting: false,
            hariSaran: ['Setiap Hari (Senin - Minggu)', 'Senin - Jumat', 'Sabtu - Minggu', 'Senin - Sabtu'],

            get dirty() {
                return JSON.stringify(this.form) !== JSON.stringify(this.awal);
            },
            get hargaFmt() {
                const n = parseInt(this.form.harga_tiket, 10);
                return isNaN(n) ? '0' : new Intl.NumberFormat('id-ID').format(n);
            },
            reset() {
                this.form = Object.assign({}, this.awal);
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