<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar - Kampoeng Ulin Cikidang</title>

    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts (sama dengan halaman lain) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        html { -webkit-text-size-adjust: 100%; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            position: relative;
            background-color: #3a1509;
            color: #4a1f10;
        }

        /* Latar KUC.jpeg (buram) + selubung coklat */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: var(--bg-kuc);
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            filter: blur(3px);
            transform: scale(1.04);
            z-index: -2;
        }
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            background: linear-gradient(160deg, rgba(58,21,9,.62) 0%, rgba(74,31,16,.46) 50%, rgba(107,42,20,.38) 100%);
            z-index: -1;
        }

        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; }

        /* ===== ORNAMEN ===== */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.07' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.12'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.07' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.22'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .overlay-res {
            background-color: #4a1f10;
            background-image:
                linear-gradient(160deg, rgba(58,21,9,.46) 0%, rgba(74,31,16,.28) 55%, rgba(139,38,17,.18) 100%),
                var(--bg-res);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes sway { 0%, 100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
        @keyframes bob { 0%, 100% { transform: translateY(0) rotate(45deg); } 50% { transform: translateY(-10px) rotate(45deg); } }
        @keyframes twinkle {
            0%, 100% { opacity: .1; transform: translate(0, 0) scale(.8); }
            50% { opacity: .95; transform: translate(6px, -16px) scale(1.2); }
        }
        @keyframes formIn { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes cardIn { from { opacity: 0; transform: translateY(26px) scale(.98); } to { opacity: 1; transform: none; } }
        @keyframes shine { from { transform: translateX(-120%) skewX(-20deg); } to { transform: translateX(260%) skewX(-20deg); } }

        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-twinkle { animation: twinkle 5s ease-in-out infinite; }
        .form-in { animation: formIn .6s cubic-bezier(.16,1,.3,1) both; }
        .card-in { animation: cardIn .9s cubic-bezier(.16,1,.3,1) both; }

        /* Panel geser (desktop) */
        .panel {
            transition: transform .85s cubic-bezier(.65,0,.35,1), border-radius .85s cubic-bezier(.65,0,.35,1);
        }
        .panel-kiri  { border-radius: 0 150px 150px 0; }
        .panel-kanan { border-radius: 150px 0 0 150px; }

        /* Kolom isian */
        .field { position: relative; }
        .input-box {
            background-color: #fffdf8;
            border: 1.5px solid #e3cfae;
            outline: none;
            border-radius: 14px;
            padding: 12px 14px 12px 50px;
            font-size: 16px;
            width: 100%;
            color: #4a1f10;
            font-weight: 500;
            box-shadow: 0 2px 6px rgba(74, 31, 16, 0.06);
            transition: border-color .25s ease, box-shadow .25s ease, background-color .25s ease;
        }
        .input-box::placeholder { color: #b39a82; font-weight: 400; }
        .input-box:focus {
            border-color: #c97b3d;
            box-shadow: 0 0 0 4px rgba(201, 123, 61, 0.2);
        }
        @media (min-width: 768px) { .input-box { font-size: 13.5px; } }

        .chip {
            position: absolute; left: 7px; top: 50%; transform: translateY(-50%);
            width: 34px; height: 34px; border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            background: #f1e3cc; color: #4a1f10; font-size: 13px;
            transition: background .25s ease, color .25s ease, transform .35s cubic-bezier(.34,1.56,.64,1);
            pointer-events: none;
        }
        .field:focus-within .chip { background: #4a1f10; color: #e8a35f; transform: translateY(-50%) scale(1.12) rotate(-8deg); }

        .err { color: #b42318; font-size: 11px; font-weight: 600; display: block; text-align: left; padding-left: 6px; margin-top: 5px; line-height: 1.35; }

        .btn-submit {
            position: relative; overflow: hidden;
            background: #4a1f10; color: #e8a35f;
            transition: background .25s ease, transform .15s ease, box-shadow .25s ease;
            box-shadow: 0 12px 24px -10px rgba(74,31,16,.7);
        }
        .btn-submit:hover { background: #6b2a14; transform: translateY(-1px); }
        .btn-submit:active { transform: scale(.98); }
        .btn-submit::after {
            content: ""; position: absolute; top: 0; bottom: 0; width: 40%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
            transform: translateX(-120%) skewX(-20deg);
            animation: shine 5s ease-in-out 1.6s infinite;
        }
        .btn-submit:hover::after { animation: shine .9s ease; }

        .btn-karamel {
            background: #c97b3d; color: #fff;
            transition: background .2s ease, transform .15s ease;
        }
        .btn-karamel:hover { background: #b8692c; transform: translateY(-1px); }

        .scroll-halus::-webkit-scrollbar { width: 6px; }
        .scroll-halus::-webkit-scrollbar-thumb { background: rgba(201,123,61,.45); border-radius: 9999px; }


        /* ===== ANIMASI BERTEMA ALAM CIKIDANG ===== */
        @keyframes leafFall {
            0%   { transform: translate3d(0, -12vh, 0) rotate(0deg); opacity: 0; }
            10%  { opacity: .85; }
            50%  { transform: translate3d(46px, 52vh, 0) rotate(190deg); }
            90%  { opacity: .7; }
            100% { transform: translate3d(-34px, 112vh, 0) rotate(380deg); opacity: 0; }
        }
        @keyframes kabut { from { transform: translateX(-75vw); } to { transform: translateX(115vw); } }
        @keyframes fajar {
            0%, 100% { opacity: .55; transform: translateX(-50%) scale(1); }
            50% { opacity: 1; transform: translateX(-50%) scale(1.08); }
        }
        @keyframes pingSlow {
            0% { transform: scale(.92); opacity: .55; }
            80%, 100% { transform: scale(1.55); opacity: 0; }
        }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-16px); } to { opacity: 1; transform: none; } }

        .daun-jatuh { position: absolute; top: 0; animation: leafFall linear infinite; will-change: transform; }
        .kabut {
            position: absolute; width: 70vw; height: 150px; border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(247,236,217,.18), transparent 70%);
            filter: blur(14px); animation: kabut linear infinite;
        }
        .fajar {
            position: absolute; left: 50%; bottom: -34vh; width: 100vw; max-width: 1000px; aspect-ratio: 1;
            transform: translateX(-50%); border-radius: 50%;
            background: radial-gradient(circle, rgba(232,163,95,.38), rgba(201,123,61,.12) 45%, transparent 68%);
            animation: fajar 8s ease-in-out infinite;
        }
        .animate-ping-slow { animation: pingSlow 3.4s ease-out infinite; }
        .topbar { animation: slideDown .8s cubic-bezier(.16,1,.3,1) both; }
        .ts-soft { text-shadow: 0 2px 14px rgba(0, 0, 0, .6); }

        /* Isi form muncul berurutan setiap kali form aktif */
        .pane.is-active .stagger > :not(form),
        .pane.is-active .stagger2 > * {
            animation: formIn .75s cubic-bezier(.16,1,.3,1) both;
            animation-delay: calc(var(--i, 1) * .075s);
        }
        .pane.is-active .stagger2 > * { animation-delay: calc(var(--i, 1) * .075s + .3s); }
        .stagger > :nth-child(1), .stagger2 > :nth-child(1) { --i: 1; }
        .stagger > :nth-child(2), .stagger2 > :nth-child(2) { --i: 2; }
        .stagger > :nth-child(3), .stagger2 > :nth-child(3) { --i: 3; }
        .stagger > :nth-child(4), .stagger2 > :nth-child(4) { --i: 4; }
        .stagger > :nth-child(5), .stagger2 > :nth-child(5) { --i: 5; }
        .stagger > :nth-child(6), .stagger2 > :nth-child(6) { --i: 6; }
        .stagger > :nth-child(7), .stagger2 > :nth-child(7) { --i: 7; }
        .stagger > :nth-child(8), .stagger2 > :nth-child(8) { --i: 8; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-twinkle, .form-in, .card-in, .daun-jatuh, .kabut, .fajar, .animate-ping-slow, .topbar,
            .pane.is-active .stagger > :not(form), .pane.is-active .stagger2 > * { animation: none !important; }
            .panel { transition: none; }
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-3 sm:p-6 overflow-y-auto"
      style="--bg-kuc: url('{{ asset('images/KUC.jpeg') }}'); --bg-res: url('{{ asset('images/RES.jpeg') }}');"
      x-data="{ isRegister: {{ $errors->hasAny(['name', 'phone_number']) || ($errors->has('email') && old('name')) ? 'true' : 'false' }} }">

{{-- SPRITE ORNAMEN: ranting daun --}}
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
        <symbol id="daun" viewBox="0 0 24 24">
            <path d="M3 21C3 11 10 3 21 3c0 11-7 18-18 18z" fill="currentColor"/>
            <path d="M3 21L15 9" stroke="#3a1509" stroke-opacity=".45" stroke-width="1" fill="none" stroke-linecap="round"/>
        </symbol>
    </defs>
</svg>

{{-- ORNAMEN LATAR HALAMAN --}}
<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -top-28 -left-28 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full border-[3px] border-[#c97b3d]/25"></div>
    <div class="absolute -top-14 -left-14 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#e8a35f]/20"></div>
    <div class="absolute top-[40%] -right-32 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full" style="background: rgba(201,123,61,0.10);"></div>
    <div class="absolute top-[44%] -right-16 w-48 h-48 sm:w-72 sm:h-72 rounded-full border-2 border-[#f7ecd9]/10"></div>

    {{-- Cahaya fajar, kabut, dan daun berguguran --}}
    <div class="fajar"></div>
    <div class="kabut" style="bottom: 9%; animation-duration: 42s;"></div>
    <div class="kabut" style="bottom: 20%; animation-duration: 58s; animation-delay: -20s; opacity: .7;"></div>
    <svg class="daun-jatuh" style="left:6%; width:18px; height:18px; color:#c97b3d; animation-duration:16s; animation-delay:-0s;" aria-hidden="true"><use href="#daun"/></svg>
    <svg class="daun-jatuh" style="left:17%; width:14px; height:14px; color:#e8a35f; animation-duration:22s; animation-delay:-3s;" aria-hidden="true"><use href="#daun"/></svg>
    <svg class="daun-jatuh" style="left:31%; width:20px; height:20px; color:#8b2611; animation-duration:19s; animation-delay:-6s;" aria-hidden="true"><use href="#daun"/></svg>
    <svg class="daun-jatuh" style="left:46%; width:13px; height:13px; color:#c97b3d; animation-duration:25s; animation-delay:-9s;" aria-hidden="true"><use href="#daun"/></svg>
    <svg class="daun-jatuh" style="left:61%; width:17px; height:17px; color:#e8a35f; animation-duration:17s; animation-delay:-12s;" aria-hidden="true"><use href="#daun"/></svg>
    <svg class="daun-jatuh" style="left:74%; width:15px; height:15px; color:#8b2611; animation-duration:23s; animation-delay:-15s;" aria-hidden="true"><use href="#daun"/></svg>
    <svg class="daun-jatuh" style="left:88%; width:19px; height:19px; color:#c97b3d; animation-duration:20s; animation-delay:-18s;" aria-hidden="true"><use href="#daun"/></svg>

    {{-- Kunang-kunang --}}
    <span class="animate-twinkle absolute top-[14%] left-[10%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]"></span>
    <span class="animate-twinkle absolute top-[30%] left-[78%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.3s;"></span>
    <span class="animate-twinkle absolute top-[62%] left-[6%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" style="animation-delay:2.1s;"></span>
    <span class="animate-twinkle absolute top-[20%] left-[48%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:.7s;"></span>
    <span class="animate-twinkle absolute top-[72%] left-[88%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" style="animation-delay:3s;"></span>
    <span class="animate-twinkle absolute top-[50%] left-[94%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.8s;"></span>

    {{-- Belah ketupat melayang --}}
    <span class="animate-bob absolute top-[24%] left-[4%] w-3 h-3 bg-[#c97b3d]/50"></span>
    <span class="animate-bob absolute top-[68%] right-[5%] w-2.5 h-2.5 border-2 border-[#e8a35f]/50" style="animation-delay:1.2s;"></span>

    {{-- Ranting siluet --}}
    <svg class="animate-sway absolute bottom-0 left-2 w-14 h-28 sm:w-24 sm:h-48 text-[#2a0e05]/70" aria-hidden="true"><use href="#ranting"/></svg>
    <svg class="animate-sway absolute bottom-0 right-2 w-14 h-28 sm:w-24 sm:h-48 text-[#2a0e05]/70 -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

    {{-- Perbukitan --}}
    <svg class="absolute bottom-0 left-0 w-full h-24 sm:h-40" viewBox="0 0 1440 220" preserveAspectRatio="none">
        <path fill="#6b2a14" fill-opacity="0.4" d="M0,160C180,100 320,90 480,130C640,170 760,80 940,95C1120,110 1260,150 1440,110L1440,220L0,220Z"/>
        <path fill="#c97b3d" fill-opacity="0.22" d="M0,185C200,140 360,150 520,175C700,205 820,130 1000,140C1180,150 1300,190 1440,165L1440,220L0,220Z"/>
        <path fill="#2a0e05" fill-opacity="0.6" d="M0,205C240,170 420,195 640,205C860,215 1040,180 1240,195C1340,203 1400,200 1440,196L1440,220L0,220Z"/>
    </svg>
</div>

{{-- ==================== KONTAINER UTAMA CARD ==================== --}}
<div class="relative z-10 w-full max-w-[940px] my-auto">

    {{-- Bilah atas: tombol Beranda (di luar card, tidak menimpa komponen lain) --}}
    <div class="topbar flex items-center justify-between gap-3 mb-3 sm:mb-4 px-1">
        <a href="{{ url('/') }}" class="group inline-flex items-center gap-2.5 pl-1.5 pr-4 sm:pr-5 py-1.5 rounded-full border border-[#e8a35f]/60 bg-[#fbf4e6]/10 backdrop-blur-md text-[#f7ecd9] text-[11px] font-extrabold uppercase tracking-[0.14em] hover:bg-[#fbf4e6]/20 hover:border-[#e8a35f] transition shadow-lg">
            <span class="w-8 h-8 rounded-full bg-[#c97b3d] text-white flex items-center justify-center transition-transform duration-300 group-hover:-translate-x-0.5">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
            </span>
            Beranda
        </a>
        <div class="hidden min-[380px]:flex items-center gap-2 text-[#f7ecd9]/85" aria-hidden="true">
            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
            <span class="font-condensed font-bold tracking-wide text-sm sm:text-base">Kampoeng Ulin Cikidang</span>
            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
        </div>
    </div>

<div class="card-in relative w-full md:h-[690px] bg-[#fbf4e6]/95 backdrop-blur-md rounded-[1.8rem] md:rounded-[2.2rem] shadow-[0_40px_80px_-20px_rgba(0,0,0,0.65)] overflow-hidden flex flex-col md:block border border-[#c97b3d]/50 my-auto">

    {{-- Bingkai ornamen tipis + belah ketupat di sudut (di atas semua) --}}
    <div class="absolute inset-2 rounded-[1.4rem] md:rounded-[1.8rem] border border-[#c97b3d]/35 pointer-events-none z-40" aria-hidden="true"></div>
    <span class="absolute top-[0.3rem] left-[0.3rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-40" aria-hidden="true"></span>
    <span class="absolute top-[0.3rem] right-[0.3rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-40" aria-hidden="true"></span>
    <span class="absolute bottom-[0.3rem] left-[0.3rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-40" aria-hidden="true"></span>
    <span class="absolute bottom-[0.3rem] right-[0.3rem] w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-40" aria-hidden="true"></span>

    {{-- ===== BANNER (MOBILE) ===== --}}
    <div class="md:hidden relative overflow-hidden overlay-res text-[#f7ecd9] text-center px-6 pt-6 pb-12 rounded-b-[2.4rem] z-10">
        <div class="pola-kawung absolute inset-0 opacity-50 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/60 via-transparent to-transparent pointer-events-none" aria-hidden="true"></div>
        <div class="absolute -top-16 -right-16 w-44 h-44 rounded-full border-[3px] border-[#c97b3d]/35 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full border-2 border-[#f7ecd9]/20 pointer-events-none" aria-hidden="true"></div>
        <svg class="animate-sway absolute bottom-2 left-3 w-8 h-16 text-[#f7ecd9]/20 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway absolute bottom-2 right-3 w-8 h-16 text-[#f7ecd9]/20 pointer-events-none -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>


        <div class="relative z-10 pt-5">
            <div class="relative w-16 h-16 mx-auto mb-3">
                <span class="absolute inset-0 rounded-full bg-[#c97b3d]/30 animate-ping-slow"></span>
                <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#e8a35f] animate-spin-slow"></span>
                <span class="absolute inset-[7px] rounded-full bg-[#c97b3d] flex items-center justify-center shadow-xl">
                    <svg class="w-5 h-10 text-[#3a1509]" aria-hidden="true"><use href="#ranting"/></svg>
                </span>
            </div>
            <p class="font-condensed font-extrabold text-lg leading-none tracking-wide">Kampoeng Ulin</p>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.4em] text-[#e8a35f] mt-1">Cikidang</p>
            <h2 class="font-script text-2xl text-[#e8a35f] mt-3 leading-tight" x-text="isRegister ? 'Bergabung bersama kami' : 'Selamat datang kembali'"></h2>
        </div>
    </div>

    {{-- ===== TAB (MOBILE) ===== --}}
    <div class="md:hidden relative z-20 -mt-5 px-6">
        <div class="relative flex p-1 rounded-full bg-[#fffdf8] border border-[#c97b3d]/40 shadow-lg">
            <span class="absolute top-1 bottom-1 left-1 rounded-full bg-[#4a1f10] transition-transform duration-500 ease-out"
                  style="width: calc(50% - 4px);"
                  :class="isRegister ? 'translate-x-full' : 'translate-x-0'"></span>
            <button type="button" @click="isRegister = false"
                    class="relative z-10 flex-1 py-2.5 text-xs font-extrabold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                    :class="!isRegister ? 'text-[#e8a35f]' : 'text-[#4a1f10]'">Login</button>
            <button type="button" @click="isRegister = true"
                    class="relative z-10 flex-1 py-2.5 text-xs font-extrabold uppercase tracking-wider transition-colors duration-300 cursor-pointer"
                    :class="isRegister ? 'text-[#e8a35f]' : 'text-[#4a1f10]'">Register</button>
        </div>
    </div>

    {{-- ==================== FORM LOGIN ==================== --}}
    <div class="pane relative md:absolute md:left-0 md:top-0 md:w-1/2 md:h-full z-10 px-5 sm:px-10 py-7 md:py-8 flex-col justify-center items-center text-center overflow-y-auto scroll-halus transition-all duration-700 ease-in-out"
         :class="isRegister ? 'hidden md:flex md:opacity-0 md:pointer-events-none md:-translate-x-6' : 'is-active flex md:opacity-100 md:translate-x-0'">

        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <svg class="animate-sway absolute bottom-3 left-4 w-8 h-16 text-[#4a1f10]/10 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative w-full max-w-sm my-auto stagger">
            <div class="flex items-center justify-center gap-2 mb-1.5" aria-hidden="true">
                <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Kampoeng Ulin</span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
            </div>
            <h1 class="font-condensed font-black text-4xl sm:text-5xl text-[#4a1f10] leading-none">Login</h1>
            <p class="text-xs text-[#8a5a44] mt-2 mb-5 font-medium">Masuk untuk melanjutkan liburanmu di Cikidang.</p>

            {{-- Notifikasi sukses registrasi --}}
            @if(session('success'))
                <div class="mb-4 w-full p-3 bg-emerald-50 text-emerald-800 text-[11px] font-semibold rounded-xl border border-emerald-200 text-left flex items-start gap-2">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="w-full space-y-3.5 stagger2"
                  onsubmit="if (this.dataset.sent) { return false; } this.dataset.sent = '1';"
                  x-data="{ 
                      email: '{{ addslashes(old('email')) }}', 
                      password: '', 
                      showPassword: false 
                  }">
                @csrf

                {{-- Email --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-user"></i></span>
                        <input type="email" name="email" x-model="email" placeholder="Email (contoh: rendis012@gmail.com)" required autocomplete="email" class="input-box">
                    </div>
                    <span class="err" x-show="email.length > 0 && !/^[a-z0-9._%+-]+@gmail\.com$/.test(email)" x-cloak>
                        Format email wajib huruf kecil dan berakhiran @gmail.com.
                    </span>
                    @error('email')
                        @if(!old('name'))
                            <span class="err">{{ $message }}</span>
                        @endif
                    @enderror
                </div>

                {{-- Password --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-lock"></i></span>
                        <input :type="showPassword ? 'text' : 'password'" name="password" x-model="password" placeholder="Password" required autocomplete="current-password" class="input-box" style="padding-right: 46px;">
                        <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 flex items-center justify-center text-[#8a5a44] hover:text-[#4a1f10] text-xs cursor-pointer">
                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <span class="err" x-show="password.length > 0 && password.length < 8" x-cloak>
                        Password minimal harus terdiri dari 8 karakter.
                    </span>
                    @error('password') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="text-right w-full">
                    <a href="{{ route('password.request') }}" class="text-[11px] text-[#8a5a44] hover:text-[#8b2611] hover:underline font-semibold">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn-submit w-full text-xs font-extrabold py-3.5 rounded-xl tracking-[0.18em] uppercase cursor-pointer flex items-center justify-center gap-2">
                    Login
                    <i class="fa-solid fa-arrow-right-long text-[11px]"></i>
                </button>
            </form>

        </div>
    </div>

    {{-- ==================== FORM REGISTER ==================== --}}
    <div class="pane relative md:absolute md:right-0 md:top-0 md:w-1/2 md:h-full z-10 px-5 sm:px-10 py-7 md:py-8 flex-col justify-center items-center text-center overflow-y-auto scroll-halus transition-all duration-700 ease-in-out"
         :class="!isRegister ? 'hidden md:flex md:opacity-0 md:pointer-events-none md:translate-x-6' : 'is-active flex md:opacity-100 md:translate-x-0'">

        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <svg class="animate-sway absolute bottom-3 right-4 w-8 h-16 text-[#4a1f10]/10 pointer-events-none -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>

        <div class="relative w-full max-w-sm my-auto stagger">
            <div class="flex items-center justify-center gap-2 mb-1.5" aria-hidden="true">
                <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#8b2611]">Akun Baru</span>
                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
            </div>
            <h1 class="font-condensed font-black text-4xl sm:text-5xl text-[#4a1f10] leading-none">Registration</h1>
            <p class="text-xs text-[#8a5a44] mt-2 mb-4 font-medium">Daftar dan nikmati kemudahan reservasi villa.</p>

            <form action="{{ route('register') }}" method="POST" class="w-full space-y-3 stagger2"
                  x-data="{ 
                      name: '{{ addslashes(old('name')) }}', 
                      email: '{{ addslashes(old('email')) }}', 
                      phone: '{{ addslashes(old('phone_number')) }}', 
                      password: '', 
                      confirmPassword: '', 
                      showPassword: false, 
                      showConfirm: false 
                  }">
                @csrf

                {{-- Username (Min 5, Maks 10, boleh spasi) --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-user"></i></span>
                        <input type="text" name="name" x-model="name" placeholder="Username (5-10 karakter)" required minlength="5" maxlength="10" autocomplete="username" class="input-box">
                    </div>
                    <span class="err" x-show="name.length > 0 && (!/^[a-zA-Z\s]+$/.test(name) || name.length < 5 || name.length > 10)" x-cloak>
                        Username harus berupa huruf dan spasi, dengan panjang 5 hingga 10 karakter.
                    </span>
                    @error('name') <span class="err">{{ $message }}</span> @enderror
                </div>

                {{-- Email --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" x-model="email" placeholder="Email (contoh: rendis012@gmail.com)" required autocomplete="email" class="input-box">
                    </div>
                    <span class="err" x-show="email.length > 0 && !/^[a-z0-9._%+-]+@gmail\.com$/.test(email)" x-cloak>
                        Format email wajib huruf kecil dan berakhiran @gmail.com.
                    </span>
                    @error('email')
                        @if(old('name') || $errors->has('email'))
                            <span class="err">{{ $message }}</span>
                        @endif
                    @enderror
                </div>

                {{-- Nomor HP --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-phone"></i></span>
                        <input type="text" name="phone_number" x-model="phone" placeholder="Nomor HP/WA (11-12 digit)" required inputmode="numeric" autocomplete="tel" class="input-box">
                    </div>
                    <span class="err" x-show="phone.length > 0 && !/^[0-9]{11,12}$/.test(phone)" x-cloak>
                        Nomor HP harus berupa angka dengan panjang 11 hingga 12 digit.
                    </span>
                    @error('phone_number') <span class="err">{{ $message }}</span> @enderror
                </div>

                {{-- Password --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-lock"></i></span>
                        <input :type="showPassword ? 'text' : 'password'" name="password" x-model="password" placeholder="Password (Min. 8 karakter)" required autocomplete="new-password" class="input-box" style="padding-right: 46px;">
                        <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 flex items-center justify-center text-[#8a5a44] hover:text-[#4a1f10] text-xs cursor-pointer">
                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <span class="err" x-show="password.length > 0 && password.length < 8" x-cloak>
                        Password minimal harus terdiri dari 8 karakter.
                    </span>
                    @error('password') <span class="err">{{ $message }}</span> @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="text-left">
                    <div class="field">
                        <span class="chip"><i class="fa-solid fa-shield-halved"></i></span>
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" x-model="confirmPassword" placeholder="Konfirmasi Password" required autocomplete="new-password" class="input-box" style="padding-right: 46px;">
                        <button type="button" @click="showConfirm = !showConfirm" aria-label="Tampilkan konfirmasi password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 flex items-center justify-center text-[#8a5a44] hover:text-[#4a1f10] text-xs cursor-pointer">
                            <i class="fa-solid" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                    <span class="err" x-show="confirmPassword.length > 0 && password !== confirmPassword" x-cloak>
                        Konfirmasi password tidak cocok.
                    </span>
                </div>

                <button type="submit" class="btn-submit w-full text-xs font-extrabold py-3.5 rounded-xl tracking-[0.18em] uppercase cursor-pointer flex items-center justify-center gap-2 mt-1">
                    Register
                    <i class="fa-solid fa-arrow-right-long text-[11px]"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- ==================== PANEL GESER (DESKTOP) ==================== --}}
    <div class="panel hidden md:flex absolute top-0 left-0 w-1/2 h-full z-20 overflow-hidden overlay-res text-[#f7ecd9] items-center justify-center text-center shadow-2xl"
         :class="isRegister ? 'translate-x-0 panel-kiri' : 'translate-x-full panel-kanan'">

        <div class="pola-kawung absolute inset-0 opacity-50 pointer-events-none" aria-hidden="true"></div>

        <div class="absolute inset-0 bg-gradient-to-t from-[#3a1509]/65 via-[#3a1509]/10 to-transparent pointer-events-none" aria-hidden="true"></div>

        {{-- Lingkaran ornamen --}}
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full border-[3px] border-[#c97b3d]/30 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute -top-12 -right-12 w-52 h-52 rounded-full border-2 border-[#f7ecd9]/20 pointer-events-none" aria-hidden="true"></div>
        <div class="absolute -bottom-28 -left-24 w-72 h-72 rounded-full pointer-events-none" style="background: rgba(201,123,61,0.14);" aria-hidden="true"></div>

        {{-- Kunang-kunang --}}
        <span class="animate-twinkle absolute top-[16%] left-[14%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" aria-hidden="true"></span>
        <span class="animate-twinkle absolute top-[38%] right-[12%] w-1 h-1 rounded-full bg-[#f7ecd9]" style="animation-delay:1.4s;" aria-hidden="true"></span>
        <span class="animate-twinkle absolute top-[62%] left-[10%] w-1.5 h-1.5 rounded-full bg-[#e8a35f]" style="animation-delay:2.2s;" aria-hidden="true"></span>

        {{-- Perbukitan --}}
        <svg class="absolute bottom-0 left-0 w-full h-28 pointer-events-none" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#6b2a14" fill-opacity="0.45" d="M0,160C180,100 320,90 480,130C640,170 760,80 940,95C1120,110 1260,150 1440,110L1440,220L0,220Z"/>
            <path fill="#c97b3d" fill-opacity="0.25" d="M0,185C200,140 360,150 520,175C700,205 820,130 1000,140C1180,150 1300,190 1440,165L1440,220L0,220Z"/>
            <path fill="#2a0e05" fill-opacity="0.55" d="M0,205C240,170 420,195 640,205C860,215 1040,180 1240,195C1340,203 1400,200 1440,196L1440,220L0,220Z"/>
        </svg>
        <svg class="animate-sway absolute bottom-6 left-6 w-12 h-24 text-[#f7ecd9]/20 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
        <svg class="animate-sway absolute bottom-6 right-6 w-12 h-24 text-[#f7ecd9]/20 pointer-events-none -scale-x-100" aria-hidden="true"><use href="#ranting"/></svg>


        {{-- Teks saat Register aktif --}}
        <div x-show="isRegister"
             x-transition:enter="transition ease-out duration-500 delay-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="relative z-10 px-10 max-w-sm ts-soft" x-cloak>
            <div class="relative w-24 h-24 mx-auto mb-4">
                <span class="absolute inset-0 rounded-full bg-[#c97b3d]/30 animate-ping-slow"></span>
                <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#e8a35f] animate-spin-slow"></span>
                <span class="absolute inset-2.5 rounded-full bg-[#c97b3d] flex items-center justify-center shadow-xl">
                    <svg class="w-6 h-12 text-[#3a1509]" aria-hidden="true"><use href="#ranting"/></svg>
                </span>
            </div>
            <p class="font-condensed font-extrabold text-xl leading-none tracking-wide">Kampoeng Ulin</p>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.4em] text-[#e8a35f] mt-1.5">Cikidang</p>
            <div class="flex items-center justify-center gap-2 my-4" aria-hidden="true">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
            </div>
            <h2 class="font-script text-4xl text-[#e8a35f] leading-tight">Selamat Datang Kembali!</h2>
            <p class="text-xs text-[#f7ecd9]/85 leading-relaxed mt-3 font-medium">
                Sudah terdaftar di Kampoeng Ulin Cikidang? Mari masuk untuk melanjutkan liburan Anda.
            </p>
            <button type="button" @click="isRegister = false"
                    class="btn-karamel mt-6 px-9 py-3 rounded-full text-xs font-extrabold uppercase tracking-[0.18em] shadow-xl cursor-pointer">
                Login
            </button>
        </div>

        {{-- Teks saat Login aktif --}}
        <div x-show="!isRegister"
             x-transition:enter="transition ease-out duration-500 delay-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="relative z-10 px-10 max-w-sm ts-soft" x-cloak>
            <div class="relative w-24 h-24 mx-auto mb-4">
                <span class="absolute inset-0 rounded-full bg-[#c97b3d]/30 animate-ping-slow"></span>
                <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#e8a35f] animate-spin-slow"></span>
                <span class="absolute inset-2.5 rounded-full bg-[#c97b3d] flex items-center justify-center shadow-xl">
                    <svg class="w-6 h-12 text-[#3a1509]" aria-hidden="true"><use href="#ranting"/></svg>
                </span>
            </div>
            <p class="font-condensed font-extrabold text-xl leading-none tracking-wide">Kampoeng Ulin</p>
            <p class="text-[10px] font-extrabold uppercase tracking-[0.4em] text-[#e8a35f] mt-1.5">Cikidang</p>
            <div class="flex items-center justify-center gap-2 my-4" aria-hidden="true">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
            </div>
            <h2 class="font-script text-4xl text-[#e8a35f] leading-tight">Eksplorasi Keindahan Cikidang</h2>
            <p class="text-xs text-[#f7ecd9]/85 leading-relaxed mt-3 font-medium">
                Belum punya akun? Daftar sekarang dan nikmati kemudahan reservasi villa impian Anda.
            </p>
            <button type="button" @click="isRegister = true"
                    class="btn-karamel mt-6 px-9 py-3 rounded-full text-xs font-extrabold uppercase tracking-[0.18em] shadow-xl cursor-pointer">
                Register
            </button>
        </div>
    </div>

</div>
</div>

<script>
    // Halaman yang dipulihkan dari cache tombol Back membawa token CSRF lama (penyebab 419).
    // Muat ulang agar token baru dan form login tidak terkunci.
    window.addEventListener('pageshow', function (e) { if (e.persisted) { location.reload(); } });
</script>
</body>
</html>