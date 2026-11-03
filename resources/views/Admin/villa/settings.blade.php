@php
    // Data awal disiapkan di paling atas supaya bisa dipakai di <body> (x-data) maupun di <main>
    $emailAwal = old('email', auth()->user()->email ?? '');

    // Kolom kata sandi: nama field, label, kunci tampil/sembunyi, autocomplete, placeholder, punya tombol mata
    $kolomSandi = [
        ['name' => 'old_password', 'label' => 'Kata Sandi Lama', 'show' => 'old', 'auto' => 'current-password', 'ph' => 'Kosongkan jika tidak ingin mengubah sandi', 'toggle' => true],
        ['name' => 'new_password', 'label' => 'Kata Sandi Baru', 'show' => 'new', 'auto' => 'new-password', 'ph' => 'Minimal 8 karakter', 'toggle' => true],
        ['name' => 'new_password_confirmation', 'label' => 'Konfirmasi Kata Sandi Baru', 'show' => 'new', 'auto' => 'new-password', 'ph' => 'Ulangi kata sandi baru', 'toggle' => false],
    ];
@endphp
<!DOCTYPE html>
<html class="scroll-smooth" lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - Admin Kampoeng Ulin</title>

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
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes sway { 0%, 100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
        @keyframes bob { 0%, 100% { transform: translateY(0) rotate(45deg); } 50% { transform: translateY(-10px) rotate(45deg); } }
        @keyframes rise { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: none; } }
        @keyframes shine { from { transform: translateX(-120%) skewX(-20deg); } to { transform: translateX(260%) skewX(-20deg); } }
        @keyframes popIn { 0% { opacity: 0; transform: scale(.85); } 100% { opacity: 1; transform: scale(1); } }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-spin-fast { animation: spin .8s linear infinite; }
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
      x-data="akunApp(@js($emailAwal))">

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
                <h1 class="font-condensed font-black leading-[0.92]" style="font-size: clamp(1.9rem, 5.5vw, 3.2rem);">Pengaturan Akun</h1>
                <p class="font-script text-[#e8a35f] text-lg sm:text-2xl mt-1">jaga kunci rumah Kampoeng Ulin</p>
                <p class="text-xs sm:text-sm text-[#f7ecd9]/75 mt-2 max-w-xl font-medium leading-relaxed">Perbarui alamat email untuk login atau ganti kata sandi demi menjaga keamanan akun admin Anda.</p>
            </div>

            <div class="flex items-stretch gap-2.5 shrink-0">
                <div class="px-4 py-3 rounded-2xl bg-white/10 border border-[#e8a35f]/30 backdrop-blur-sm flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <div>
                        <p class="font-condensed font-black text-xl leading-none text-[#e8a35f]">Sistem Aktif</p>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.2em] text-[#f7ecd9]/70 mt-1">Status</p>
                    </div>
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

    <!-- Form Ubah Akun -->
    <form action="{{ route('admin.villa.settings.update') }}" method="POST" @submit="kirim($event)" class="grid xl:grid-cols-[1fr_22rem] gap-5 sm:gap-6 items-start" novalidate>
        @csrf
        @method('PUT')

        {{-- ===== KOLOM FORM ===== --}}
        <div class="relative rounded-[1.6rem] sm:rounded-[2rem] bg-[#fbf4e6] border border-[#c97b3d]/40 shadow-xl overflow-hidden animate-rise">
            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>

            <div class="relative p-5 sm:p-8 space-y-9">

                {{-- 01 EMAIL --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">01</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Alamat Email</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Email yang dipakai untuk masuk ke panel admin</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div>
                        <label class="lbl" for="a_email">Email Baru</label>
                        <div class="relative">
                            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#c97b3d] pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <input type="email" id="a_email" name="email" x-model="form.email" required autocomplete="email" placeholder="nama@domain.com" class="fld pl-11">
                        </div>
                        <p class="text-[11px] font-semibold mt-1.5 flex items-center gap-1.5" :class="emailBerubah ? 'text-[#8b2611]' : 'text-[#8a5a44]'">
                            <span class="w-1.5 h-1.5 rotate-45" :class="emailBerubah ? 'bg-[#c97b3d]' : 'bg-[#c97b3d]/40'"></span>
                            <span x-text="emailBerubah ? 'Email akan diganti setelah kamu menyimpan perubahan.' : 'Ini adalah email yang sedang aktif.'"></span>
                        </p>
                    </div>
                </section>

                {{-- 02 KATA SANDI --}}
                <section class="space-y-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-base shrink-0">02</span>
                        <div class="min-w-0">
                            <h4 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Kata Sandi</h4>
                            <p class="text-[11px] text-[#8a5a44] font-medium mt-0.5">Opsional. Kosongkan semua kolom bila tidak ingin mengganti sandi</p>
                        </div>
                        <span class="flex-1 h-px bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>

                    <div class="relative rounded-2xl border border-[#c97b3d]/30 bg-[#fffaf0] p-4 sm:p-5 space-y-5">
                        <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10]" aria-hidden="true"></span>

                        @foreach($kolomSandi as $k)
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <label class="lbl !mb-0" for="a_{{ $k['name'] }}">{{ $k['label'] }}</label>
                                @if($k['name'] === 'new_password')
                                <button type="button" @click="buatSandi()" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#c97b3d]/15 hover:bg-[#c97b3d] text-[#8b2611] hover:text-white text-[10px] font-extrabold uppercase tracking-wider transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/></svg>
                                    Buat sandi kuat
                                </button>
                                @endif
                            </div>
                            <div class="relative">
                                <input :type="show['{{ $k['show'] }}'] ? 'text' : 'password'" id="a_{{ $k['name'] }}" name="{{ $k['name'] }}"
                                       x-model="form.{{ $k['name'] }}" autocomplete="{{ $k['auto'] }}" placeholder="{{ $k['ph'] }}"
                                       @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')"
                                       @blur="caps = false"
                                       class="fld pr-12">
                                @if($k['toggle'])
                                <button type="button" @click="show['{{ $k['show'] }}'] = !show['{{ $k['show'] }}']" class="absolute inset-y-0 right-0 pr-4 flex items-center text-[#8a5a44] hover:text-[#4a1f10] transition cursor-pointer" :aria-label="show['{{ $k['show'] }}'] ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                    <svg x-show="!show['{{ $k['show'] }}']" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <svg x-show="show['{{ $k['show'] }}']" x-cloak class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                                </button>
                                @else
                                <span x-show="form.new_password_confirmation !== ''" x-cloak class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-white text-[11px] font-black" :class="cocok ? 'bg-emerald-500' : 'bg-rose-500'" x-text="cocok ? '✓' : '!'"></span>
                                </span>
                                @endif
                            </div>
                            @if($k['name'] === 'new_password')
                            <p x-show="caps" x-cloak class="mt-1.5 text-[11px] font-bold text-[#8b2611] flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#8b2611]"></span>Caps Lock sedang aktif</p>
                            @endif
                            @if($k['name'] === 'new_password_confirmation')
                            <p x-show="form.new_password_confirmation !== '' && !cocok" x-cloak class="mt-1.5 text-[11px] font-bold text-rose-700">Konfirmasi belum sama dengan kata sandi baru.</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Pesan validasi lokal --}}
            <div x-show="dicoba && masalah.length" x-cloak class="relative mx-5 sm:mx-8 mb-4 p-4 bg-rose-50 text-rose-800 border border-rose-200 rounded-2xl text-xs font-semibold pop-in">
                <p class="font-extrabold mb-1">Periksa kembali sebelum menyimpan:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    <template x-for="m in masalah" :key="m"><li x-text="m"></li></template>
                </ul>
            </div>

            {{-- Bar aksi --}}
            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 sm:px-8 py-4 bg-[#fbf4e6] border-t border-[#c97b3d]/30">
                <p class="text-[11px] font-bold flex items-center gap-2 min-h-[1.5rem]">
                    <template x-if="dirty">
                        <span class="flex items-center gap-2 text-[#8b2611]"><span class="w-2 h-2 rounded-full bg-[#c97b3d] animate-pulse"></span>Ada perubahan yang belum disimpan</span>
                    </template>
                    <template x-if="!dirty">
                        <span class="flex items-center gap-2 text-[#8a5a44]"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Belum ada perubahan</span>
                    </template>
                </p>
                <div class="flex flex-col-reverse sm:flex-row gap-2.5">
                    <button type="button" @click="reset()" :disabled="!dirty || submitting" :class="(dirty && !submitting) ? 'cursor-pointer hover:bg-[#f1e3cc]' : 'opacity-40 cursor-not-allowed'"
                            class="px-6 py-3.5 rounded-full border-[1.5px] border-[#e3cfae] text-xs font-extrabold uppercase tracking-[0.14em] text-[#4a1f10] transition">Kembalikan</button>
                    <button type="submit" :disabled="submitting" class="btn-simpan px-8 py-3.5 rounded-full text-xs font-extrabold uppercase tracking-[0.14em] cursor-pointer flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-wait">
                        <svg x-show="submitting" x-cloak class="w-4 h-4 animate-spin-fast" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan Akun'"></span>
                        <svg x-show="!submitting" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- ===== PANEL KEAMANAN ===== --}}
        <aside class="relative overflow-hidden rounded-[1.6rem] sm:rounded-[2rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl p-5 sm:p-6 xl:sticky xl:top-4 animate-rise"
               style="background-image: radial-gradient(20rem 14rem at 90% 0%, rgba(201,123,61,.38), transparent 60%), linear-gradient(135deg, #4a1f10, #3a1509);">
            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
            <div class="absolute -bottom-20 -left-16 w-56 h-56 rounded-full border-[3px] border-[#c97b3d]/25 pointer-events-none"></div>
            <svg class="animate-sway absolute bottom-2 right-3 w-10 h-20 text-[#f7ecd9]/10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

            {{-- Kartu profil --}}
            <div class="relative flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Profil Admin</p>
                <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
            </div>

            <div class="relative p-1.5 rounded-[1.6rem] bg-[#fffaf0]/10 border border-[#c97b3d]/50">
                <div class="relative rounded-[1.3rem] overflow-hidden bg-[#fffdf8] text-[#4a1f10] p-5 text-center">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <div class="relative mx-auto w-20 h-20 flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-14 h-14 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center font-condensed font-black text-3xl leading-none shadow-lg" x-text="inisial"></span>
                    </div>
                    <p class="relative font-condensed font-black text-2xl leading-none mt-3 truncate" x-text="namaTampil"></p>
                    <p class="relative text-[11px] font-semibold text-[#6b4a3a] mt-1 truncate" x-text="form.email || 'email@domain.com'"></p>
                    <span class="relative inline-flex items-center gap-1.5 mt-3 bg-[#c97b3d] text-white px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rotate-45 bg-white"></span>Administrator
                    </span>
                    <div class="tumpal-karamel relative mt-4 opacity-70" aria-hidden="true"></div>
                </div>
            </div>

            {{-- Kekuatan sandi --}}
            <div class="relative mt-6">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 rotate-45 bg-[#e8a35f]"></span>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.28em] text-[#e8a35f]">Kekuatan Sandi</p>
                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d] to-transparent"></span>
                </div>

                <div class="flex gap-1.5">
                    <template x-for="i in 4" :key="i">
                        <span class="h-2 flex-1 rounded-full transition-all duration-500" :class="skor >= i ? warnaBar : 'bg-white/15'"></span>
                    </template>
                </div>
                <p class="mt-2 text-[11px] font-bold flex items-center justify-between">
                    <span class="text-[#f7ecd9]/70" x-text="form.new_password ? 'Sandi baru kamu' : 'Belum mengisi sandi baru'"></span>
                    <span x-show="form.new_password" x-cloak class="font-condensed font-black text-lg tracking-wider text-[#e8a35f]" x-text="labelSkor"></span>
                </p>

                <ul class="mt-3 space-y-2">
                    <template x-for="s in syarat" :key="s.teks">
                        <li class="flex items-center gap-2.5 text-[11px] font-semibold transition-colors" :class="s.ok ? 'text-[#f7ecd9]' : 'text-[#f7ecd9]/55'">
                            <span class="w-4 h-4 rounded-full flex items-center justify-center text-[9px] font-black shrink-0 transition-all"
                                  :class="s.ok ? 'bg-emerald-400 text-[#2a0e05]' : 'bg-white/15 text-transparent'">✓</span>
                            <span x-text="s.teks"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <ul class="relative mt-6 space-y-2.5 text-[11px] text-[#f7ecd9]/75 font-medium leading-relaxed">
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Jangan bagikan kata sandi admin kepada siapa pun.</li>
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Gunakan kata sandi yang berbeda dari akun lain.</li>
                <li class="flex gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d] mt-1.5 shrink-0"></span>Untuk hanya mengganti email, kosongkan semua kolom kata sandi.</li>
            </ul>
        </aside>
    </form>
</main>

<script>
    // Email awal dikirim dari Blade lewat atribut x-data di <body>,
    // jadi di dalam <script> ini murni JavaScript tanpa sintaks Blade.
    function akunApp(emailAwal = '') {
        const kosong = () => ({ email: emailAwal, old_password: '', new_password: '', new_password_confirmation: '' });

        return {
            sidebarOpen: false,
            form: kosong(),
            show: { old: false, new: false },
            caps: false,
            submitting: false,
            dicoba: false,

            get emailBerubah() { return this.form.email.trim() !== emailAwal; },
            get adaSandi() {
                return this.form.old_password !== '' || this.form.new_password !== '' || this.form.new_password_confirmation !== '';
            },
            get dirty() { return this.emailBerubah || this.adaSandi; },
            get cocok() { return this.form.new_password !== '' && this.form.new_password === this.form.new_password_confirmation; },

            // ===== Profil =====
            get namaTampil() {
                const bagian = (this.form.email || '').split('@')[0];
                return bagian || 'Admin';
            },
            get inisial() { return (this.namaTampil.charAt(0) || 'A').toUpperCase(); },

            // ===== Kekuatan sandi =====
            get syarat() {
                const p = this.form.new_password;
                return [
                    { teks: 'Minimal 8 karakter', ok: p.length >= 8 },
                    { teks: 'Huruf besar dan huruf kecil', ok: /[a-z]/.test(p) && /[A-Z]/.test(p) },
                    { teks: 'Mengandung angka', ok: /\d/.test(p) },
                    { teks: 'Mengandung simbol (!@#$...)', ok: /[^A-Za-z0-9]/.test(p) },
                ];
            },
            get skor() {
                const p = this.form.new_password;
                if (!p) return 0;
                let s = this.syarat.filter(x => x.ok).length;
                if (p.length < 8) s = Math.min(s, 1);
                return Math.max(1, Math.min(4, s));
            },
            get labelSkor() { return ['', 'Lemah', 'Cukup', 'Baik', 'Kuat'][this.skor]; },
            get warnaBar() { return ['', 'bg-rose-500', 'bg-[#c97b3d]', 'bg-amber-400', 'bg-emerald-400'][this.skor]; },

            // ===== Validasi lokal (pelengkap, validasi utama tetap di server) =====
            get masalah() {
                const m = [];
                if (!this.form.email.trim()) m.push('Email tidak boleh kosong.');
                if (this.adaSandi) {
                    if (!this.form.old_password) m.push('Isi kata sandi lama untuk mengganti kata sandi.');
                    if (this.form.new_password.length < 8) m.push('Kata sandi baru minimal 8 karakter.');
                    if (this.form.new_password !== this.form.new_password_confirmation) m.push('Konfirmasi kata sandi baru belum sama.');
                }
                return m;
            },

            // ===== Aksi =====
            buatSandi() {
                const huruf = 'abcdefghijkmnopqrstuvwxyz', besar = 'ABCDEFGHJKLMNPQRSTUVWXYZ', angka = '23456789', simbol = '!@#$%^&*?-_';
                const semua = huruf + besar + angka + simbol;
                const acak = (set) => set[this.acakAngka(set.length)];
                const hasil = [acak(huruf), acak(besar), acak(angka), acak(simbol)];
                while (hasil.length < 14) hasil.push(acak(semua));
                // Acak urutan
                for (let i = hasil.length - 1; i > 0; i--) {
                    const j = this.acakAngka(i + 1);
                    [hasil[i], hasil[j]] = [hasil[j], hasil[i]];
                }
                const sandi = hasil.join('');
                this.form.new_password = sandi;
                this.form.new_password_confirmation = sandi;
                this.show.new = true;
            },
            acakAngka(maks) {
                const arr = new Uint32Array(1);
                window.crypto.getRandomValues(arr);
                return arr[0] % maks;
            },
            kirim(e) {
                this.dicoba = true;
                if (this.masalah.length) { e.preventDefault(); return; }
                this.submitting = true;
            },
            reset() {
                this.form = kosong();
                this.show = { old: false, new: false };
                this.dicoba = false;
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