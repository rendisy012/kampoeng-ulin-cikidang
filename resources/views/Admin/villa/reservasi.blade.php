<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Reservasi - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <noscript><style>.hero-in { opacity: 1 !important; animation: none !important; }</style></noscript>

    <style>
        :root {
            --coklat-tua: #130602;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
            --emas: #e9a867;
        }

        html { -webkit-text-size-adjust: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fbf4e6;
            color: #3a1a0e;
        }
        .font-ticket { font-family: 'Barlow Condensed', sans-serif; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; text-transform: none; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .custom-scrollbar::-webkit-scrollbar { width: 7px; height: 7px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(74, 31, 16, 0.05); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(201, 123, 61, 0.55); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(139, 38, 17, 0.7); }

        [x-cloak] { display: none !important; }

        /* ========== KOMPONEN ========== */
        .card-clean {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            border: 1px solid rgba(201, 123, 61, 0.5);
            box-shadow: 0 18px 40px -22px rgba(74, 31, 16, 0.45);
        }
        .chip-filter {
            display: inline-flex; align-items: center; gap: .45rem;
            padding: .5rem .9rem; border-radius: 9999px; font-size: .72rem; font-weight: 800; white-space: nowrap;
            border: 1px solid rgba(74, 31, 16, .25); color: #4a1f10; background: rgba(251, 244, 230, .9);
            transition: all .25s cubic-bezier(.22, 1, .36, 1); cursor: pointer;
        }
        .chip-filter:hover { border-color: #c97b3d; transform: translateY(-2px); }
        .chip-filter.on { background: #4a1f10; color: #f7ecd9; border-color: #c97b3d; box-shadow: 0 10px 18px -10px rgba(74, 31, 16, .7); }
        .chip-filter .n { font-size: .65rem; padding: .05rem .45rem; border-radius: 9999px; background: rgba(74, 31, 16, .12); }
        .chip-filter.on .n { background: rgba(247, 236, 217, .2); }

        .stat-card { transition: transform .3s cubic-bezier(.22, 1, .36, 1), box-shadow .3s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 22px 34px -18px rgba(74, 31, 16, .55); }

        .row-accent { position: relative; }
        .row-accent::before {
            content: ''; position: absolute; left: 0; top: 10%; bottom: 10%; width: 4px; border-radius: 0 4px 4px 0;
            background: var(--accent, #c97b3d); transition: top .25s, bottom .25s;
        }
        tr:hover > .row-accent::before { top: 0; bottom: 0; }

        .btn-bata { background: #8b2611; color: #fff; transition: background .2s, transform .2s, box-shadow .2s; }
        .btn-bata:hover { background: #6d1c0b; transform: translateY(-2px); }

        /* ========== ORNAMEN ========== */
        .pola-kawung {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23f7ecd9' stroke-opacity='.13' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23f7ecd9' fill-opacity='.2'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .pola-kawung-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%234a1f10' stroke-opacity='.09' stroke-width='1.2'%3E%3Cpath d='M24 4l20 20-20 20L4 24z'/%3E%3Ccircle cx='24' cy='24' r='7'/%3E%3C/g%3E%3Ccircle cx='24' cy='24' r='2' fill='%23c97b3d' fill-opacity='.25'/%3E%3C/svg%3E");
            background-size: 48px 48px;
        }
        .tumpal-bawah {
            height: 16px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 0h32L16 16z' fill='%234a1f10'/%3E%3C/svg%3E") repeat-x 0 0 / 32px 16px;
        }
        .tumpal-krem {
            height: 14px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='16'%3E%3Cpath d='M0 16h32L16 0z' fill='%23f7ecd9'/%3E%3C/svg%3E") repeat-x 0 0 / 28px 14px;
        }
        .orn-dots {
            background-image: radial-gradient(rgba(74, 31, 16, 0.55) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }
        .gold-line {
            height: 3px;
            background: linear-gradient(90deg, transparent, #c97b3d, #e9a867, #c97b3d, transparent);
            background-size: 200% 100%;
            animation: shimmer 4s linear infinite;
        }

        @keyframes spinSlow { to { transform: rotate(360deg); } }
        @keyframes bob {
            0%, 100% { transform: translateY(0) rotate(45deg); }
            50% { transform: translateY(-10px) rotate(45deg); }
        }
        @keyframes sway {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }
        @keyframes heroIn {
            0% { opacity: 0; transform: translateY(22px); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        @keyframes pulseDiamond {
            0%, 100% { transform: rotate(45deg) scale(1); opacity: 1; }
            50% { transform: rotate(45deg) scale(1.5); opacity: .6; }
        }

        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-spin-mid { animation: spinSlow 18s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .pulse-diamond { animation: pulseDiamond 1.8s ease-in-out infinite; }
        .hero-in { opacity: 0; animation: heroIn .8s cubic-bezier(.22, 1, .36, 1) forwards; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-spin-mid, .animate-bob, .animate-sway, .pulse-diamond, .gold-line { animation: none !important; }
            .hero-in { opacity: 1; transform: none; animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="min-h-screen text-stone-800 relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" 
    x-data="{ sidebarOpen: false, activeModal: null }">

    @php
        // Status yang dianggap "sudah bayar tapi belum check-in" (disamakan dengan halaman profil pelanggan)
        $statusBelumCheckin = ['confirmed', 'paid', 'success', 'settlement', 'approved'];

        // Memasukkan semua status yang relevan: belum check-in, checked_in, completed, cancelled, serta expired
        $successfulReservations = collect($reservations ?? [])->filter(function($res) use ($statusBelumCheckin) {
            $s = strtolower($res->status);
            return in_array($s, array_merge($statusBelumCheckin, ['checked_in', 'completed', 'cancelled', 'expired']));
        });

        $hariIni = \Carbon\Carbon::now()->startOfDay();

        // Data turunan per baris (dipakai tampilan tabel desktop & kartu mobile)
        $rows = $successfulReservations->map(function($res) use ($statusBelumCheckin, $hariIni) {
            $rawCode = $res->booking_code ?? $res->code ?? ('RES-' . str_pad($res->id, 5, '0', STR_PAD_LEFT));
            $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');

            // Normalisasi status: semua status "sudah bayar, belum check-in" dianggap 'confirmed'
            $statusAsli = strtolower($res->status);
            $statusNorm = in_array($statusAsli, $statusBelumCheckin) ? 'confirmed' : $statusAsli;

            // KADALUARSA: tamu belum check-in dan tanggal check-in sudah terlewat
            // (hari check-in itu sendiri belum kadaluarsa, mulai besoknya baru kadaluarsa)
            $isExpired = false;
            if ($statusNorm === 'expired') {
                $isExpired = true;
            } elseif ($statusNorm === 'confirmed' && \Carbon\Carbon::parse($res->check_in)->startOfDay()->lt($hariIni)) {
                $isExpired = true;
            }

            if ($statusNorm == 'cancelled') {
                $pay = ['REFUND DANA', 'bg-rose-50 text-rose-700 border-rose-200'];
            } elseif ($isExpired) {
                $pay = ['KADALUARSA', 'bg-stone-200 text-stone-600 border-stone-300'];
            } else {
                $pay = ['LUNAS (PAID)', 'bg-emerald-100 text-emerald-800 border-emerald-300'];
            }

            if ($isExpired) {
                $guest = ['EXPIRED / KADALUARSA', 'bg-stone-200 text-stone-700 border-stone-300'];
            } elseif ($statusNorm == 'confirmed') {
                $guest = ['TERKONFIRMASI', 'bg-[#f7ecd9] text-[#8b2611] border-[#c97b3d]/60'];
            } elseif ($statusNorm == 'checked_in') {
                $guest = ['SEDANG MENGINAP', 'bg-emerald-100 text-emerald-800 border-emerald-300'];
            } elseif ($statusNorm == 'completed') {
                $guest = ['SELESAI', 'bg-stone-100 text-stone-700 border-stone-200'];
            } elseif ($statusNorm == 'cancelled') {
                $guest = ['DIBATALKAN', 'bg-rose-100 text-rose-800 border-rose-300'];
            } else {
                $guest = ['MENUNGGU', 'bg-amber-100 text-amber-800 border-amber-200'];
            }

            $key = $isExpired ? 'expired' : $statusNorm;
            $accent = [
                'confirmed' => '#c97b3d', 'checked_in' => '#059669', 'completed' => '#a8a29e',
                'cancelled' => '#e11d48', 'expired' => '#78716c',
            ][$key] ?? '#c97b3d';

            return [
                'res' => $res,
                'kode' => $kodeBooking,
                'key' => $key,
                'isExpired' => $isExpired,
                'payLabel' => $pay[0], 'payClass' => $pay[1],
                'guestLabel' => $guest[0], 'guestClass' => $guest[1],
                'accent' => $accent,
                'search' => strtolower(implode(' ', [
                    $kodeBooking, $res->user->name ?? '', $res->user->email ?? '', $res->user->phone_number ?? '',
                    $res->villa->name ?? '', $guest[0], $pay[0],
                ])),
            ];
        })->values();

        $countBy = fn($k) => $rows->where('key', $k)->count();
        $stats = [
            'total'      => $rows->count(),
            'confirmed'  => $countBy('confirmed'),
            'checked_in' => $countBy('checked_in'),
            'completed'  => $countBy('completed'),
            'cancelled'  => $countBy('cancelled'),
            'expired'    => $countBy('expired'),
        ];

        $filterItems = $rows->map(fn($r) => ['k' => $r['key'], 't' => $r['search']])->values();
    @endphp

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
        </defs>
    </svg>

    {{-- ORNAMEN LATAR HALAMAN --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10" aria-hidden="true">
        <div class="absolute -top-28 -left-28 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full border-[3px] border-[#c97b3d]/20"></div>
        <div class="absolute -top-12 -left-12 w-44 h-44 sm:w-64 sm:h-64 rounded-full border-2 border-[#c97b3d]/15"></div>
        <div class="absolute top-[40%] -right-32 w-72 h-72 sm:w-[26rem] sm:h-[26rem] rounded-full" style="background: rgba(201,123,61,0.09);"></div>
        <div class="absolute top-[44%] -right-16 w-48 h-48 sm:w-72 sm:h-72 rounded-full border-2 border-[#4a1f10]/10"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 sm:w-[28rem] sm:h-[28rem] rounded-full" style="background: rgba(74,31,16,0.05);"></div>
        <div class="orn-dots absolute top-24 right-2 sm:right-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at top right, #000, transparent 70%); mask-image: radial-gradient(circle at top right, #000, transparent 70%);"></div>
        <div class="orn-dots absolute bottom-24 left-2 sm:left-14 w-32 h-32 sm:w-52 sm:h-52 opacity-20"
             style="-webkit-mask-image: radial-gradient(circle at bottom left, #000, transparent 70%); mask-image: radial-gradient(circle at bottom left, #000, transparent 70%);"></div>
        <span class="animate-bob absolute top-[20%] left-[40%] w-3 h-3 bg-[#c97b3d]/40"></span>
        <span class="animate-bob absolute top-[62%] right-[30%] w-2.5 h-2.5 border-2 border-[#4a1f10]/25" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[85%] left-[55%] w-3 h-3 bg-[#4a1f10]/20" style="animation-delay:2s;"></span>
    </div>

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-6 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden relative overflow-hidden rounded-2xl p-3.5 flex justify-between items-center shadow-lg z-30 bg-[#4a1f10] text-[#f7ecd9]">
            <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
            <div class="relative flex items-center gap-2.5">
                <span class="relative w-9 h-9 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                </span>
                <span class="font-condensed font-black text-xl leading-[0.9]">Admin <span class="text-[#e9a867]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="relative px-3.5 py-2 min-h-[44px] rounded-full border border-[#c97b3d]/70 text-[#f7ecd9] hover:bg-[#f7ecd9] hover:text-[#4a1f10] transition cursor-pointer flex items-center gap-1.5 text-xs font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup' : 'Menu'"></span>
            </button>
        </header>

        {{-- 📑 SIDEBAR UTAMA ADMIN --}}
        @include('admin.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 min-w-0 flex flex-col gap-5 sm:gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-1"
              x-data="{
                  now: new Date(),
                  filter: 'semua',
                  q: '',
                  items: {{ json_encode($filterItems) }},
                  show(k, t) { return (this.filter === 'semua' || this.filter === k) && (this.q.trim() === '' || t.includes(this.q.toLowerCase().trim())); },
                  get visible() { return this.items.filter(i => this.show(i.k, i.t)).length; },
                  init() { setInterval(() => { this.now = new Date(); }, 1000); }
              }">

            {{-- 🌟 HEADER SECTION KELOLA RESERVASI --}}
            <div class="hero-in relative overflow-hidden rounded-[1.75rem] sm:rounded-[2.25rem] bg-[#4a1f10] text-[#f7ecd9] shadow-xl w-full">
                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full border border-dashed border-[#f7ecd9]/25 animate-spin-slow pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-12 -right-12 w-44 h-44 rounded-full border border-[#c97b3d]/40 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-24 -left-20 w-64 h-64 rounded-full pointer-events-none" style="background: rgba(201,123,61,.12);" aria-hidden="true"></div>
                <svg class="animate-sway hidden md:block absolute right-10 bottom-4 w-12 h-24 text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <span class="absolute top-4 left-4 w-6 h-6 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-xl" aria-hidden="true"></span>
                <span class="absolute top-4 right-4 w-6 h-6 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-xl" aria-hidden="true"></span>
                <div class="gold-line absolute top-0 inset-x-0" aria-hidden="true"></div>

                <div class="relative px-6 sm:px-10 py-8 sm:py-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex flex-col gap-2.5 min-w-0">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                            <span class="bg-[#c97b3d] text-[#2a0f07] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-[0.2em]">Layanan Tamu</span>
                            <span class="h-px w-12 bg-gradient-to-r from-[#c97b3d] to-transparent hidden sm:block"></span>
                        </div>
                        <h1 class="font-condensed font-black leading-[0.92] text-[#f7ecd9]" style="font-size: clamp(2rem, 5.5vw, 3.6rem);">
                            Kelola Riwayat
                            <span class="block font-script font-medium text-[#e9a867] normal-case" style="font-size:.8em;">Reservasi Villa</span>
                        </h1>
                        <p class="text-xs sm:text-sm font-medium text-[#f7ecd9]/75 max-w-2xl leading-relaxed">
                            Daftar seluruh transaksi pemesanan villa tamu yang telah terverifikasi, aktif, kadaluarsa (tidak check-in sampai tanggal check-in terlewat), maupun pengajuan pembatalan
                        </p>
                    </div>

                    <div class="flex flex-row lg:flex-col items-stretch gap-3 shrink-0">
                        <div class="flex-1 flex items-center gap-2.5 text-xs font-bold bg-[#f7ecd9]/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-[#c97b3d]/50 text-[#f7ecd9]">
                            <span class="w-2.5 h-2.5 bg-[#c97b3d] pulse-diamond shrink-0"></span>
                            <span>Sistem Reservasi</span>
                        </div>
                        <div class="flex-1 text-right bg-[#f7ecd9]/10 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-[#c97b3d]/50">
                            <span class="block font-ticket font-black text-2xl leading-none text-[#e9a867]" x-text="now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })">--:--:--</span>
                            <span class="block text-[10px] font-semibold text-[#f7ecd9]/70 mt-1" x-text="now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })"></span>
                        </div>
                    </div>
                </div>
                <div class="tumpal-krem opacity-25" aria-hidden="true"></div>
            </div>

            @if(session('success'))
                <div class="hero-in p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- 📊 KARTU STATISTIK --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4">
                @foreach ([
                    ['Total Reservasi', $stats['total'], 'confirmation_number', 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z', '#4a1f10', true],
                    ['Terkonfirmasi', $stats['confirmed'], '', 'M5 13l4 4L19 7', '#c97b3d', false],
                    ['Sedang Menginap', $stats['checked_in'], '', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', '#059669', false],
                    ['Selesai', $stats['completed'], '', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', '#78716c', false],
                    ['Dibatalkan', $stats['cancelled'], '', 'M6 18L18 6M6 6l12 12', '#e11d48', false],
                    ['Kadaluarsa', $stats['expired'], '', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', '#57534e', false],
                ] as $i => [$label, $num, $unused, $path, $color, $dark])
                    <div class="stat-card hero-in relative overflow-hidden rounded-[1.5rem] p-4 sm:p-5 {{ $dark ? 'bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d]/60' : 'card-clean' }} {{ $i === 0 ? 'col-span-2 sm:col-span-1' : '' }}" style="animation-delay: {{ number_format(0.1 + $i * 0.08, 2, '.', '') }}s;">
                        <div class="{{ $dark ? 'pola-kawung' : 'pola-kawung-gelap' }} absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <div class="relative flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="block font-ticket font-black text-4xl sm:text-5xl leading-none {{ $dark ? 'text-[#e9a867]' : 'text-[#4a1f10]' }}"><span data-count="{{ $num }}">{{ $num }}</span></span>
                                <span class="block text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider mt-1.5 {{ $dark ? 'text-[#f7ecd9]/75' : 'text-[#8a5a44]' }}">{{ $label }}</span>
                            </div>
                            <span class="relative w-12 h-12 shrink-0 flex items-center justify-center">
                                <span class="absolute inset-0 rounded-full border border-dashed animate-spin-slow" style="border-color: {{ $color }};"></span>
                                <span class="w-9 h-9 rounded-full flex items-center justify-center text-white" style="background-color: {{ $color }};">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/></svg>
                                </span>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- 🔎 PENCARIAN & FILTER STATUS --}}
            <div class="hero-in card-clean relative rounded-[1.5rem] sm:rounded-[2rem] p-4 sm:p-5 space-y-3.5" style="animation-delay:.4s;">
                <div class="pola-kawung-gelap absolute inset-0 rounded-[inherit] pointer-events-none" aria-hidden="true"></div>
                <div class="relative flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative flex-1">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center gap-1 pointer-events-none" aria-hidden="true">
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                        </span>
                        <input type="text" x-model="q" placeholder="Cari kode booking, nama tamu, email, villa..." autocomplete="off"
                               class="w-full h-12 rounded-full pl-9 pr-12 text-sm font-medium text-[#f7ecd9] placeholder-[#f7ecd9]/55 border border-[#c97b3d]/60 focus:outline-none focus:ring-2 focus:ring-[#c97b3d]"
                               style="background:#4a1f10;">
                        <button type="button" x-show="q !== ''" x-cloak @click="q = ''" aria-label="Hapus pencarian"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-[#f7ecd9]/80 hover:text-white cursor-pointer">✕</button>
                        <span x-show="q === ''" class="absolute right-4 top-1/2 -translate-y-1/2 text-[#f7ecd9]/70 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] font-bold text-[#8a5a44] shrink-0">
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        Menampilkan <span class="text-[#4a1f10] font-ticket text-lg leading-none" x-text="visible"></span> dari {{ $stats['total'] }} data
                    </div>
                </div>

                <div class="relative flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                    <button type="button" class="chip-filter" :class="filter === 'semua' ? 'on' : ''" @click="filter = 'semua'">Semua <span class="n">{{ $stats['total'] }}</span></button>
                    <button type="button" class="chip-filter" :class="filter === 'confirmed' ? 'on' : ''" @click="filter = 'confirmed'">Terkonfirmasi <span class="n">{{ $stats['confirmed'] }}</span></button>
                    <button type="button" class="chip-filter" :class="filter === 'checked_in' ? 'on' : ''" @click="filter = 'checked_in'">Sedang Menginap <span class="n">{{ $stats['checked_in'] }}</span></button>
                    <button type="button" class="chip-filter" :class="filter === 'completed' ? 'on' : ''" @click="filter = 'completed'">Selesai <span class="n">{{ $stats['completed'] }}</span></button>
                    <button type="button" class="chip-filter" :class="filter === 'cancelled' ? 'on' : ''" @click="filter = 'cancelled'">Dibatalkan <span class="n">{{ $stats['cancelled'] }}</span></button>
                    <button type="button" class="chip-filter" :class="filter === 'expired' ? 'on' : ''" @click="filter = 'expired'">Kadaluarsa <span class="n">{{ $stats['expired'] }}</span></button>
                </div>
            </div>

            <!-- DAFTAR RESERVASI -->
            <div class="hero-in card-clean relative rounded-[1.75rem] sm:rounded-[2.25rem] shadow-sm flex-1 flex flex-col overflow-hidden" style="animation-delay:.5s;">
                <div class="gold-line" aria-hidden="true"></div>
                <span class="absolute top-4 left-4 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg pointer-events-none z-10" aria-hidden="true"></span>
                <span class="absolute top-4 right-4 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg pointer-events-none z-10" aria-hidden="true"></span>

                {{-- TABEL (desktop) --}}
                <div class="hidden lg:block overflow-x-auto custom-scrollbar flex-1 p-4 sm:p-6 pt-8">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[1000px]">
                        <thead class="sticky top-0 z-10">
                            <tr class="bg-[#4a1f10] text-[#f7ecd9] text-xs font-black uppercase tracking-wider font-ticket">
                                <th class="py-4 px-4 rounded-l-2xl">Kode Booking</th>
                                <th class="py-4 px-4">Tamu Pelanggan</th>
                                <th class="py-4 px-3 text-center">KTP</th>
                                <th class="py-4 px-4">Unit Villa</th>
                                <th class="py-4 px-4">Jadwal Menginap</th>
                                <th class="py-4 px-4 text-center">Status Pembayaran</th>
                                <th class="py-4 px-4 text-center">Status Tamu</th>
                                <th class="py-4 px-4 text-center rounded-r-2xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#4a1f10]/10 font-medium text-stone-700">
                            @forelse($rows as $r)
                                @php $res = $r['res']; @endphp
                                <tr class="hover:bg-[#f7ecd9]/70 transition"
                                    data-search="{{ e($r['search']) }}"
                                    x-show="show('{{ $r['key'] }}', $el.dataset.search)"
                                    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                                    <!-- Kode Booking Sinkron dengan Profil & Nota -->
                                    <td class="py-4 px-4 align-middle row-accent" style="--accent: {{ $r['accent'] }};">
                                        <span class="font-mono font-bold text-[#8b2611] px-2.5 py-1 rounded-xl text-xs whitespace-nowrap inline-block bg-[#f7ecd9] border border-[#c97b3d]/50">
                                            {{ $r['kode'] }}
                                        </span>
                                    </td>

                                    <!-- Informasi Tamu -->
                                    <td class="py-4 px-4 align-middle">
                                        <div class="font-extrabold text-[#4a1f10] text-xs sm:text-sm">{{ $res->user->name ?? 'Tamu Tidak Dikenal' }}</div>
                                        <div class="text-[11px] text-[#8a5a44] font-medium">✉️ {{ $res->user->email ?? '-' }}</div>
                                        <div class="text-[11px] text-[#8a5a44] font-medium">📞 {{ $res->user->phone_number ?? '-' }}</div>
                                    </td>

                                    <!-- Foto KTP -->
                                    <td class="py-4 px-3 align-middle text-center">
                                        @if($res->ktp_image)
                                            <a href="{{ asset('storage/' . $res->ktp_image) }}" target="_blank" title="Klik untuk memperbesar KTP">
                                                <img src="{{ asset('storage/' . $res->ktp_image) }}" alt="KTP Tamu" class="w-14 h-10 sm:w-16 sm:h-11 object-cover rounded-xl border-2 border-[#c97b3d]/50 shadow-sm hover:scale-110 hover:-rotate-2 transition mx-auto">
                                            </a>
                                        @else
                                            <span class="text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-1 rounded-md border border-rose-200">Tidak Ada</span>
                                        @endif
                                    </td>

                                    <!-- Villa Dipesan -->
                                    <td class="py-4 px-4 align-middle font-bold text-[#4a1f10] text-xs sm:text-sm">
                                        {{ $res->villa->name ?? 'Unit Villa' }}
                                    </td>

                                    <!-- Check-In / Out -->
                                    <td class="py-4 px-4 align-middle text-xs font-medium text-stone-800 whitespace-nowrap">
                                        <div class="flex items-center gap-1.5 text-emerald-800 font-bold">
                                            <span class="text-[10px] bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded">In</span> 
                                            {{ \Carbon\Carbon::parse($res->check_in)->translatedFormat('d M Y') }}
                                        </div>
                                        <div class="flex items-center gap-1.5 text-rose-700 font-bold mt-1">
                                            <span class="text-[10px] bg-rose-100 text-rose-800 px-1.5 py-0.5 rounded">Out</span> 
                                            {{ \Carbon\Carbon::parse($res->check_out)->translatedFormat('d M Y') }}
                                        </div>
                                    </td>

                                    <!-- Status Pembayaran -->
                                    <td class="py-4 px-4 align-middle text-center">
                                        <span class="{{ $r['payClass'] }} text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border">{{ $r['payLabel'] }}</span>
                                    </td>

                                    <!-- Status Tamu & Tombol Cek Refund -->
                                    <td class="py-4 px-4 align-middle text-center">
                                        <div class="flex flex-col items-center gap-1">
                                            <span class="{{ $r['guestClass'] }} text-[10px] font-black px-3 py-1 rounded-full whitespace-nowrap border">{{ $r['guestLabel'] }}</span>
                                            @if($r['key'] == 'cancelled' && !empty($res->pembatalan))
                                                <button type="button" 
                                                        @click="activeModal = 'refundModal-{{ $res->id }}'" 
                                                        class="text-[10px] text-[#8b2611] hover:text-[#6d1c0b] font-bold underline cursor-pointer">
                                                    Cek Data Refund
                                                </button>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Aksi Hapus -->
                                    <td class="py-4 px-4 align-middle text-center">
                                        <form action="{{ route('admin.villa.reservations.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data riwayat reservasi ini?');" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-3.5 py-2 min-h-[36px] bg-rose-600 hover:bg-rose-700 text-white rounded-full text-xs font-bold shadow-sm transition hover:-translate-y-0.5 flex items-center gap-1 mx-auto cursor-pointer" title="Hapus Reservasi">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-14 text-[#8a5a44] font-medium text-xs sm:text-sm italic">
                                        Belum ada data riwayat reservasi yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- KARTU (mobile & tablet) --}}
                <div class="lg:hidden p-3 sm:p-5 pt-8 space-y-3.5">
                    @foreach($rows as $r)
                        @php $res = $r['res']; @endphp
                        <div class="relative overflow-hidden rounded-[1.5rem] border border-[#c97b3d]/40 bg-[#fbf4e6] shadow-sm"
                             data-search="{{ e($r['search']) }}"
                             x-show="show('{{ $r['key'] }}', $el.dataset.search)"
                             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                            <span class="absolute left-0 top-0 bottom-0 w-1.5" style="background-color: {{ $r['accent'] }};" aria-hidden="true"></span>
                            <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>

                            <div class="relative p-4 pl-5 space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-mono font-bold text-[#8b2611] px-2.5 py-1 rounded-xl text-xs whitespace-nowrap inline-block bg-[#f7ecd9] border border-[#c97b3d]/50">{{ $r['kode'] }}</span>
                                    <span class="{{ $r['guestClass'] }} text-[10px] font-black px-2.5 py-1 rounded-full border text-center">{{ $r['guestLabel'] }}</span>
                                </div>

                                <div class="flex items-center gap-3">
                                    @if($res->ktp_image)
                                        <a href="{{ asset('storage/' . $res->ktp_image) }}" target="_blank" class="shrink-0" title="Lihat KTP">
                                            <img src="{{ asset('storage/' . $res->ktp_image) }}" alt="KTP Tamu" class="w-16 h-12 object-cover rounded-xl border-2 border-[#c97b3d]/50 shadow-sm">
                                        </a>
                                    @else
                                        <span class="shrink-0 text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-1 rounded-md border border-rose-200">KTP Tidak Ada</span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-extrabold text-[#4a1f10] text-sm truncate">{{ $res->user->name ?? 'Tamu Tidak Dikenal' }}</div>
                                        <div class="text-[11px] text-[#8a5a44] truncate">✉️ {{ $res->user->email ?? '-' }}</div>
                                        <div class="text-[11px] text-[#8a5a44]">📞 {{ $res->user->phone_number ?? '-' }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 pt-1" aria-hidden="true">
                                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                                    <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-l from-[#c97b3d]/60 to-transparent"></span>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Unit Villa</span>
                                        <span class="block font-bold text-[#4a1f10] mt-0.5">{{ $res->villa->name ?? 'Unit Villa' }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Pembayaran</span>
                                        <span class="{{ $r['payClass'] }} text-[10px] font-black px-2.5 py-0.5 rounded-full border inline-block mt-0.5">{{ $r['payLabel'] }}</span>
                                    </div>
                                    <div class="col-span-2 flex flex-wrap items-center gap-x-4 gap-y-1 font-bold">
                                        <span class="flex items-center gap-1.5 text-emerald-800"><span class="text-[10px] bg-emerald-100 px-1.5 py-0.5 rounded">In</span>{{ \Carbon\Carbon::parse($res->check_in)->translatedFormat('d M Y') }}</span>
                                        <span class="flex items-center gap-1.5 text-rose-700"><span class="text-[10px] bg-rose-100 px-1.5 py-0.5 rounded">Out</span>{{ \Carbon\Carbon::parse($res->check_out)->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1">
                                    @if($r['key'] == 'cancelled' && !empty($res->pembatalan))
                                        <button type="button" @click="activeModal = 'refundModal-{{ $res->id }}'" class="text-[11px] text-[#8b2611] font-bold underline cursor-pointer min-h-[36px]">Cek Data Refund</button>
                                    @else
                                        <span></span>
                                    @endif
                                    <form action="{{ route('admin.villa.reservations.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data riwayat reservasi ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 min-h-[40px] bg-rose-600 hover:bg-rose-700 text-white rounded-full text-xs font-bold shadow-sm transition flex items-center gap-1.5 cursor-pointer" title="Hapus Reservasi">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($rows->isEmpty())
                        <p class="text-center py-12 text-[#8a5a44] font-medium text-xs italic">Belum ada data riwayat reservasi yang tercatat.</p>
                    @endif
                </div>

                {{-- Kosong setelah filter / pencarian --}}
                @if($rows->isNotEmpty())
                <div x-show="visible === 0" x-cloak class="text-center py-12 px-4 space-y-3">
                    <div class="relative w-20 h-20 mx-auto flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d] animate-spin-mid" aria-hidden="true"></span>
                        <span class="w-12 h-12 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                    </div>
                    <p class="font-condensed font-black text-2xl text-[#4a1f10] leading-none">Data tidak ditemukan</p>
                    <p class="text-xs text-[#8a5a44]">Coba ubah kata kunci pencarian atau pilih filter status lain.</p>
                    <button type="button" @click="q = ''; filter = 'semua'" class="btn-bata inline-flex items-center gap-2 px-6 py-2.5 min-h-[44px] rounded-full text-xs font-bold uppercase tracking-wider cursor-pointer">Atur Ulang Filter</button>
                </div>
                @endif

                <div class="tumpal-bawah mt-auto" aria-hidden="true"></div>
            </div>
        </main>
    </div>

    <!-- MODAL DETAIL REFUND UNTUK SETIAP RESERVASI YANG DIBATALKAN -->
    @foreach($successfulReservations as $res)
        @if(strtolower($res->status) == 'cancelled' && !empty($res->pembatalan))
            @php
                $infoBatal = is_array($res->pembatalan) ? $res->pembatalan : json_decode($res->pembatalan, true);
                $totalHargaRefund = $res->total_harga ?? $res->total_price ?? 0;
            @endphp
            <div x-show="activeModal === 'refundModal-{{ $res->id }}'" x-cloak
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
                <div @click.outside="activeModal = null" class="relative w-full max-w-md rounded-[2rem] p-5 sm:p-6 space-y-4 my-auto border border-[#c97b3d]/60 shadow-2xl overflow-hidden"
                     style="background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

                    <div class="relative flex items-center justify-between border-b border-[#4a1f10]/15 pb-3 pt-2">
                        <div>
                            <h3 class="font-condensed font-black text-2xl text-[#4a1f10] leading-none">Rincian Pengembalian Dana (Refund)</h3>
                            <span class="text-[10px] font-mono text-[#8a5a44]">ID: #{{ $res->id }}</span>
                        </div>
                        <button @click="activeModal = null" aria-label="Tutup" class="w-9 h-9 shrink-0 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] font-bold cursor-pointer transition">✕</button>
                    </div>

                    <!-- Nominal Refund Penuh 100% -->
                    <div class="relative overflow-hidden p-4 rounded-2xl bg-[#4a1f10] text-center space-y-0.5">
                        <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <span class="relative text-[10px] uppercase font-bold text-[#e9a867] tracking-wider block">Total Refund 100% Wajib Ditransfer:</span>
                        <p class="relative text-3xl font-black font-ticket text-[#f7ecd9] leading-tight">Rp {{ number_format($totalHargaRefund, 0, ',', '.') }}</p>
                    </div>

                    <!-- Box Detail Rekening Tamu -->
                    <div class="relative space-y-2.5 text-xs bg-[#f7ecd9]/80 p-4 rounded-2xl border border-[#c97b3d]/40">
                        <div class="flex justify-between gap-3 border-b border-[#4a1f10]/10 pb-1.5">
                            <span class="text-[#8a5a44] font-medium">Bank / E-Wallet:</span>
                            <span class="font-bold text-[#4a1f10] text-right">{{ $infoBatal['bank'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-3 border-b border-[#4a1f10]/10 pb-1.5">
                            <span class="text-[#8a5a44] font-medium">Nomor Rekening:</span>
                            <span class="font-mono font-bold text-[#8b2611] text-sm select-all text-right break-all">{{ $infoBatal['no_rekening'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-3 border-b border-[#4a1f10]/10 pb-1.5">
                            <span class="text-[#8a5a44] font-medium">Atas Nama:</span>
                            <span class="font-bold text-[#4a1f10] text-right">{{ $infoBatal['atas_nama'] ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between gap-3 border-b border-[#4a1f10]/10 pb-1.5">
                            <span class="text-[#8a5a44] font-medium">Waktu Pengajuan:</span>
                            <span class="font-medium text-[#4a1f10] text-right">{{ $infoBatal['tanggal_batal'] ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[#8a5a44] font-medium block mb-1">Alasan Pembatalan:</span>
                            <p class="italic text-[#6b4a3a] bg-white p-2.5 rounded-xl border border-[#4a1f10]/10 leading-relaxed">{{ $infoBatal['alasan'] ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="relative p-2.5 bg-[#f1e3cc] rounded-xl text-[10px] text-[#6b4a3a] leading-relaxed text-center border border-[#c97b3d]/30">
                        ⏳ Batas waktu pemrosesan transfer pengembalian dana adalah <strong>14 hari kerja</strong> sejak diajukan.
                    </div>

                    <div class="relative flex justify-end pt-1">
                        <button type="button" @click="activeModal = null" class="w-full py-3 min-h-[44px] rounded-full text-xs font-bold text-[#f7ecd9] cursor-pointer shadow-sm bg-[#4a1f10] hover:bg-[#6b2a14] transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <script>
        // Angka statistik menghitung naik saat halaman dibuka
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce) return;
            document.querySelectorAll('[data-count]').forEach(function (el) {
                var target = parseInt(el.dataset.count, 10) || 0;
                if (target <= 0) return;
                el.textContent = '0';
                var dur = 1100, start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / dur, 1);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                setTimeout(function () { requestAnimationFrame(step); }, 400);
            });
        })();
    </script>
</body>
</html>