<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Layanan & Kendala Tamu - Admin Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js --}}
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
        @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        @keyframes msgIn { from { opacity: 0; transform: translateY(10px) scale(.98); } to { opacity: 1; transform: none; } }
        @keyframes ping { 0% { transform: scale(1); opacity: .6; } 80%, 100% { transform: scale(2.2); opacity: 0; } }
        @keyframes shine { from { transform: translateX(-120%) skewX(-20deg); } to { transform: translateX(260%) skewX(-20deg); } }
        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-rise { animation: rise .8s cubic-bezier(.16,1,.3,1) both; }
        .msg-in { animation: msgIn .4s cubic-bezier(.16,1,.3,1) both; }
        .live-ping { animation: ping 2s ease-out infinite; }

        .fld {
            width: 100%;
            background: #fffdf8;
            border: 1.5px solid var(--border);
            border-radius: 9999px;
            padding: 12px 16px;
            font-size: 16px;
            font-weight: 500;
            color: var(--coklat-tua);
            outline: none;
            transition: border-color .25s ease, box-shadow .25s ease;
        }
        .fld::placeholder { color: #b39a82; }
        .fld:focus { border-color: var(--karamel); box-shadow: 0 0 0 4px rgba(201,123,61,.2); }
        @media (min-width: 640px) { .fld { font-size: 13px; } }

        .btn-kirim { position: relative; overflow: hidden; background: var(--coklat-tua); color: var(--karamel-muda); transition: background .25s ease, transform .15s ease; box-shadow: 0 10px 20px -8px rgba(74,31,16,.7); }
        .btn-kirim:hover { background: var(--coklat); transform: translateY(-1px); }
        .btn-kirim:active { transform: scale(.97); }
        .btn-kirim::after { content: ""; position: absolute; top: 0; bottom: 0; width: 40%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent); transform: translateX(-120%) skewX(-20deg); animation: shine 5s ease-in-out 1.5s infinite; }

        .chat-bg {
            background-color: #f7ecd9;
            background-image:
                radial-gradient(40rem 18rem at 100% 0%, rgba(201,123,61,.12), transparent 60%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.06' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: auto, 48px 48px;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-sway, .animate-bob, .animate-rise, .msg-in, .live-ping, .btn-kirim::after { animation: none !important; }
        }
    </style>
</head>
<body class="min-h-[100dvh] text-[#4a1f10] flex flex-col lg:flex-row gap-4 lg:gap-6 p-3 sm:p-4 relative overflow-x-hidden"
      x-data="serviceApp()">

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
<header class="lg:hidden relative overflow-hidden rounded-2xl p-3.5 flex justify-between items-center z-30 bg-[#4a1f10] text-[#f7ecd9] shadow-lg shrink-0">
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

{{-- Sidebar Admin --}}
@include('admin.sidebar')

{{-- Main Container --}}
<main class="relative z-10 flex-1 min-w-0 flex flex-col gap-4 w-full h-[calc(100dvh-6.5rem)] lg:h-[calc(100dvh-2rem)]">

    <!-- Layout Chat (Kiri: List Tamu, Kanan: Ruang Percakapan) -->
    <div class="relative flex-1 min-h-0 rounded-[1.6rem] sm:rounded-[2rem] bg-[#fffaf0] border border-[#c97b3d]/40 shadow-lg p-1.5 sm:p-2 overflow-hidden">
        <span class="absolute -top-1 -left-1 w-2.5 h-2.5 rotate-45 bg-[#c97b3d] z-40" aria-hidden="true"></span>
        <span class="absolute -bottom-1 -right-1 w-2.5 h-2.5 rotate-45 bg-[#4a1f10] z-40" aria-hidden="true"></span>

        <div class="h-full min-h-0 grid grid-cols-1 lg:grid-cols-12 gap-2 sm:gap-3">

            <!-- ===== Daftar Tamu (Kolom Kiri) ===== -->
            <aside class="lg:col-span-4 min-h-0 flex-col overflow-hidden rounded-[1.3rem] sm:rounded-[1.6rem] bg-[#fffdf8] border border-[#e3cfae]"
                   :class="activeUserId !== null ? 'hidden lg:flex' : 'flex'">

                <div class="relative shrink-0 px-4 pt-4 pb-3 border-b border-[#e3cfae] overflow-hidden">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none"></div>
                    <div class="relative flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        <h2 class="font-condensed font-black text-xl text-[#4a1f10] leading-none">Daftar Percakapan</h2>
                        <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/50 to-transparent"></span>
                    </div>
                    <p class="relative text-[11px] text-[#8a5a44] font-semibold mt-1" x-text="totalGuests + ' tamu aktif menghubungi'"></p>

                    <div class="relative mt-3">
                        <input type="text" x-model="search" placeholder="Cari nama atau pesan..." class="fld !py-2.5 pl-10">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#8a5a44] pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                    </div>
                </div>

                <div class="flex-1 min-h-0 overflow-y-auto custom-scrollbar p-2 space-y-1.5">
                    <template x-for="g in filteredGroups" :key="g.id">
                        <button type="button" @click="selectUser(g.id, g.last.guest_name || 'Tamu Resort', g.msgs)"
                                class="relative w-full text-left p-3 rounded-2xl transition flex items-center gap-3 border cursor-pointer"
                                :class="activeUserId == g.id ? 'bg-[#fdf0dc] border-[#c97b3d]/60 shadow-sm' : 'border-transparent hover:bg-[#f7ecd9]'">

                            <span x-show="activeUserId == g.id" class="absolute left-0 top-3 bottom-3 w-1 rounded-full bg-[#c97b3d]"></span>

                            <div class="relative w-11 h-11 shrink-0">
                                <div class="w-full h-full rounded-full bg-[#4a1f10] text-[#e8a35f] font-condensed font-black flex items-center justify-center text-sm overflow-hidden border-2 border-[#f7ecd9] shadow">
                                    <template x-if="g.last.guest_photo">
                                        <img :src="storageBase + g.last.guest_photo" class="w-full h-full object-cover" alt="">
                                    </template>
                                    <template x-if="!g.last.guest_photo">
                                        <span x-text="initials(g.last.guest_name)"></span>
                                    </template>
                                </div>
                                <span x-show="g.pending > 0" class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-[#c97b3d] border-2 border-[#fffdf8]"></span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="font-extrabold text-[13px] text-[#4a1f10] truncate" x-text="g.last.guest_name || 'Tamu Resort'"></h4>
                                    <span class="text-[10px] text-[#8a5a44] font-semibold shrink-0" x-text="fmtTime(g.last.created_at)"></span>
                                </div>
                                <div class="flex items-center justify-between gap-2 mt-0.5">
                                    <p class="text-[11px] text-[#6b4a3a] truncate" x-text="g.last.message"></p>
                                    <span x-show="g.pending > 0" class="shrink-0 min-w-[1.25rem] h-5 px-1.5 rounded-full bg-[#c97b3d] text-white text-[10px] font-extrabold flex items-center justify-center" x-text="g.pending"></span>
                                </div>
                            </div>
                        </button>
                    </template>

                    <template x-if="totalGuests === 0">
                        <div class="relative text-center py-12 px-4">
                            <svg class="animate-sway mx-auto w-10 h-20 text-[#c97b3d]/50" aria-hidden="true"><use href="#ranting"/></svg>
                            <p class="font-condensed font-black text-xl text-[#4a1f10] mt-2">Belum ada pesan</p>
                            <p class="text-[11px] text-[#8a5a44] font-semibold mt-1">Belum ada pesan kendala dari tamu.</p>
                        </div>
                    </template>

                    <template x-if="totalGuests > 0 && filteredGroups.length === 0">
                        <div class="text-center py-10 text-[#8a5a44] text-xs font-semibold">Tidak ada percakapan yang cocok.</div>
                    </template>
                </div>
            </aside>

            <!-- ===== Ruang Obrolan Aktif (Kolom Kanan) ===== -->
            <section class="lg:col-span-8 min-h-0 flex-col overflow-hidden rounded-[1.3rem] sm:rounded-[1.6rem] border border-[#e3cfae] chat-bg relative"
                     :class="activeUserId === null ? 'hidden lg:flex' : 'flex'">

                {{-- Keadaan kosong --}}
                <template x-if="activeUserId === null">
                    <div class="relative flex-1 flex flex-col items-center justify-center text-center p-6 overflow-hidden">
                        <div class="absolute -bottom-24 -right-16 w-72 h-72 rounded-full border-[3px] border-[#c97b3d]/20 pointer-events-none"></div>
                        <div class="relative w-24 h-24 mb-4">
                            <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="absolute inset-3 rounded-full bg-[#4a1f10] text-[#e8a35f] flex items-center justify-center shadow-xl">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            </span>
                        </div>
                        <div class="flex items-center gap-2 mb-2" aria-hidden="true">
                            <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                            <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
                        </div>
                        <h3 class="font-condensed font-black text-3xl text-[#4a1f10] leading-none">Pilih Percakapan Tamu</h3>
                        <p class="font-script text-[#8b2611] text-lg mt-1">siap membantu para tamu</p>
                        <p class="text-xs text-[#6b4a3a] font-medium max-w-xs mt-3 leading-relaxed">Silakan pilih salah satu daftar nama tamu di sebelah kiri untuk mulai membaca dan membalas kendala.</p>
                    </div>
                </template>

                {{-- Percakapan aktif --}}
                <template x-if="activeUserId !== null">
                    <div class="flex flex-col h-full min-h-0">

                        <!-- Chat Header -->
                        <div class="relative shrink-0 bg-[#4a1f10] text-[#f7ecd9] px-3 sm:px-5 py-3 flex items-center gap-3 overflow-hidden">
                            <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
                            <div class="tumpal-karamel absolute bottom-0 left-0 right-0 pointer-events-none"></div>

                            <button type="button" @click="activeUserId = null" class="relative lg:hidden w-9 h-9 shrink-0 rounded-full border border-[#f7ecd9]/40 hover:bg-white/15 flex items-center justify-center transition cursor-pointer" aria-label="Kembali ke daftar">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            </button>

                            <div class="relative w-10 h-10 shrink-0">
                                <span class="absolute -inset-1 rounded-full border border-dashed border-[#e8a35f]/70 animate-spin-slow"></span>
                                <div class="relative w-full h-full rounded-full bg-[#c97b3d] text-[#3a1509] font-condensed font-black text-sm flex items-center justify-center" x-text="initials(activeUserName)"></div>
                            </div>
                            <div class="relative min-w-0">
                                <h3 class="font-extrabold text-sm truncate" x-text="activeUserName"></h3>
                                <p class="text-[10px] text-[#e8a35f] font-semibold flex items-center gap-1.5 truncate">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                                    Terhubung dengan Pusat Layanan Kampoeng Ulin
                                </p>
                            </div>
                        </div>

                        <!-- Chat Messages Scroll Area -->
                        <div x-ref="chatScrollBox" class="flex-1 min-h-0 p-3 sm:p-5 overflow-y-auto custom-scrollbar space-y-4 text-xs">
                            <template x-for="(m, i) in activeUserMessages" :key="m.id">
                                <div class="space-y-3">

                                    <!-- Pemisah hari -->
                                    <template x-if="isNewDay(i)">
                                        <div class="flex items-center gap-3 py-1" aria-hidden="true">
                                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#c97b3d]/50"></span>
                                            <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fffdf8] border border-[#e3cfae] text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">
                                                <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                                <span x-text="dayLabel(m.created_at)"></span>
                                            </span>
                                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#c97b3d]/50"></span>
                                        </div>
                                    </template>

                                    <!-- Pesan dari Tamu -->
                                    <div class="msg-in flex flex-col items-start">
                                        <div class="bg-[#fffdf8] text-[#4a1f10] px-4 py-3 rounded-2xl rounded-tl-md max-w-[88%] sm:max-w-[75%] shadow-sm space-y-2 border border-[#e3cfae] border-l-4 border-l-[#c97b3d]">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#8b2611] block">Tamu</span>
                                            <template x-if="m.photo">
                                                <a :href="storageBase + m.photo" target="_blank" class="block">
                                                    <img :src="storageBase + m.photo" class="rounded-xl max-h-52 object-cover w-full border border-[#e3cfae]" alt="Foto kendala">
                                                </a>
                                            </template>
                                            <p class="text-[13px] leading-relaxed break-words" x-text="m.message"></p>
                                            <span class="text-[10px] text-[#8a5a44] block text-right font-semibold" x-text="fmtTime(m.created_at)"></span>
                                        </div>
                                    </div>

                                    <!-- Balasan dari Admin -->
                                    <template x-if="m.admin_reply">
                                        <div class="msg-in flex flex-col items-end">
                                            <div class="relative overflow-hidden bg-[#4a1f10] text-[#f7ecd9] px-4 py-3 rounded-2xl rounded-tr-md max-w-[88%] sm:max-w-[75%] shadow-md space-y-1.5">
                                                <div class="pola-kawung absolute inset-0 pointer-events-none"></div>
                                                <div class="relative flex justify-between items-center gap-4 border-b border-white/10 pb-1.5">
                                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#e8a35f]">Admin Pusat</span>
                                                    <button type="button" @click="deleteReply(m)"
                                                            class="text-[9px] font-extrabold uppercase tracking-wider bg-rose-600/80 hover:bg-rose-600 text-white px-2 py-1 rounded-full transition cursor-pointer">
                                                        Hapus ✕
                                                    </button>
                                                </div>
                                                <p class="relative text-[13px] leading-relaxed break-words" x-text="m.admin_reply"></p>
                                                <span class="relative text-[10px] text-[#f7ecd9]/60 block text-right font-semibold" x-text="fmtTime(m.updated_at)"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Input Balasan Admin -->
                        <div class="shrink-0 bg-[#fffdf8] p-3 sm:p-4 border-t border-[#e3cfae]">
                            {{-- Balasan cepat --}}
                            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-2.5">
                                <template x-for="q in quickReplies" :key="q">
                                    <button type="button" @click="replyText = q"
                                            class="shrink-0 px-3 py-1.5 rounded-full bg-[#f7ecd9] hover:bg-[#c97b3d] hover:text-white border border-[#e3cfae] text-[11px] font-bold text-[#4a1f10] transition cursor-pointer" x-text="q"></button>
                                </template>
                            </div>

                            <template x-for="m in activeUserMessages.slice(-1)" :key="'reply-form-' + m.id">
                                <form :action="replyBase + m.id" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="admin_reply" x-model="replyText" autocomplete="off" placeholder="Ketik balasan untuk tamu..." class="fld flex-1 min-w-0" required>
                                    <button type="submit" class="btn-kirim shrink-0 h-11 sm:h-auto sm:px-6 sm:py-3 w-11 sm:w-auto rounded-full text-xs font-extrabold uppercase tracking-wider cursor-pointer flex items-center justify-center gap-2" aria-label="Kirim Balasan">
                                        <span class="hidden sm:inline">Kirim Balasan</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    </button>
                                </form>
                            </template>
                        </div>
                    </div>
                </template>
            </section>
        </div>
    </div>
</main>

<script>
    function serviceApp() {
        return {
            sidebarOpen: false,
            // Gunakan pengaman array/objek kosong agar tidak error jika data kosong
            guestGroups: JSON.parse('{!! addslashes(json_encode($guestServicesGrouped ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)) !!}'),
            activeUserId: null,
            activeUserName: '',
            activeUserMessages: [],
            replyText: '',
            search: '',
            pollInterval: null,

            fetchUrl: "{{ route('admin.villa.service.fetch') }}",
            storageBase: "{{ asset('storage') }}/",
            deleteBase: "{{ url('admin/villa/service/delete-reply') }}/",
            replyBase: "{{ url('admin/villa/service/reply') }}/",
            csrf: "{{ csrf_token() }}",

            quickReplies: [
                'Baik, segera kami tindak lanjuti.',
                'Mohon ditunggu sebentar ya.',
                'Terima kasih atas laporannya.',
                'Petugas kami menuju ke lokasi.'
            ],

            init() {
                // Auto-polling setiap 3 detik untuk sinkronisasi pesan baru dari tamu
                this.pollInterval = setInterval(() => { this.fetchLiveChats(); }, 3000);
            },

            destroy() {
                if (this.pollInterval) clearInterval(this.pollInterval);
            },

            // ===== Data turunan =====
            get groups() {
                return Object.keys(this.guestGroups || {}).map(id => {
                    const msgs = this.guestGroups[id] || [];
                    const last = msgs[msgs.length - 1] || {};
                    return { id: id, msgs: msgs, last: last, pending: msgs.filter(m => !m.admin_reply).length };
                }).sort((a, b) => new Date(b.last.created_at) - new Date(a.last.created_at));
            },
            
            get filteredGroups() {
                const q = this.search.toLowerCase().trim();
                if (!q) return this.groups;
                return this.groups.filter(g => ((g.last.guest_name || '') + ' ' + (g.last.message || '')).toLowerCase().includes(q));
            },
            
            get totalGuests() { return this.groups.length; },
            get unreplied() { return this.groups.reduce((n, g) => n + g.pending, 0); },

            // ===== Pembantu tampilan =====
            initials(name) { return (name || 'Tamu').substring(0, 2).toUpperCase(); },
            fmtTime(d) { return d ? new Date(d).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : ''; },
            dayKey(d) { return d ? new Date(d).toDateString() : ''; },
            
            isNewDay(i) {
                const cur = this.activeUserMessages[i];
                const prev = this.activeUserMessages[i - 1];
                return !prev || this.dayKey(cur.created_at) !== this.dayKey(prev.created_at);
            },
            
            dayLabel(d) {
                return new Date(d).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
            },

            // ===== Aksi =====
            fetchLiveChats() {
                fetch(this.fetchUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(data => {
                    if (JSON.stringify(this.guestGroups) !== JSON.stringify(data.grouped)) {
                        const box = this.$refs.chatScrollBox;
                        let nearBottom = false;
                        if (box) {
                            nearBottom = (box.scrollHeight - box.scrollTop - box.clientHeight < 120);
                        }

                        this.guestGroups = data.grouped || {};
                        if (this.activeUserId !== null && this.guestGroups[this.activeUserId]) {
                            this.activeUserMessages = this.guestGroups[this.activeUserId];
                            if (nearBottom) { 
                                this.$nextTick(() => { this.scrollToBottom(); }); 
                            }
                        }
                    }
                })
                .catch(err => console.error('Polling error:', err));
            },

            selectUser(userId, name, messages) {
                this.activeUserId = userId;
                this.activeUserName = name;
                this.activeUserMessages = messages || [];
                this.replyText = '';
                this.$nextTick(() => { this.scrollToBottom(); });
            },

            scrollToBottom() {
                const box = this.$refs.chatScrollBox;
                if (box) box.scrollTop = box.scrollHeight;
            },

            // Fungsi untuk mengirim balasan admin ke server
            sendReply() {
                if (!this.replyText.trim() || !this.activeUserId) return;

                const textToSend = this.replyText;
                this.replyText = ''; // Kosongkan input seketika untuk UX yang responsif

                fetch(this.replyBase + this.activeUserId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ reply: textToSend })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success || data.message) {
                        // Refresh data chat secara langsung setelah sukses kirim
                        this.fetchLiveChats();
                        this.$nextTick(() => { this.scrollToBottom(); });
                    } else {
                        alert('Gagal mengirim balasan.');
                        this.replyText = textToSend; // Kembalikan teks jika gagal
                    }
                })
                .catch(err => {
                    console.error('Send error:', err);
                    alert('Terjadi kesalahan jaringan.');
                    this.replyText = textToSend;
                });
            },

            deleteReply(m) {
                if (!confirm('Hapus balasan ini?')) return;
                fetch(this.deleteBase + m.id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': this.csrf, 'Content-Type': 'application/json' }
                })
                .then(res => {
                    if (res.ok) {
                        m.admin_reply = null;
                        this.fetchLiveChats();
                    } else {
                        alert('Gagal menghapus balasan.');
                    }
                })
                .catch(err => console.error('Delete error:', err));
            }
        };
    }
</script>
</body>
</html>