<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas & Pilihan Villa - Kampoeng Ulin Cikidang</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --ink: #1f2a22;
            --muted: #6b7280;
            --bg: #faf9f5;
            --gold: #c9974c;
            --gold-dark: #a97c3c;
            --green-deep: #1f3328;
            --green-mid: #2c4536;
            --border: #ece7dc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            color: var(--ink);
        }

        .font-display { font-family: 'Playfair Display', serif; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        [x-cloak] { display: none !important; }

        .hero-bg {
            background-color: var(--green-deep);
            background-size: cover;
            background-position: center;
        }

        .btn-gold {
            background: var(--gold);
            color: #ffffff;
            transition: background 0.15s ease, transform 0.1s ease;
        }
        .btn-gold:hover { background: var(--gold-dark); }
        .btn-gold:active { transform: scale(0.97); }

        .btn-outline-light {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.35);
            color: #fff;
            backdrop-filter: blur(6px);
        }
        .btn-outline-light:hover { background: rgba(255,255,255,0.16); }

        .card {
            background: #ffffff;
            border: 1px solid var(--border);
        }
        .card-hover:hover {
            box-shadow: 0 20px 40px -14px rgba(31, 42, 34, 0.28);
            transform: translateY(-3px);
        }
        .card-hover { transition: box-shadow 0.3s ease, transform 0.3s ease; }

        .search-bar {
            background: #ffffff;
            box-shadow: 0 15px 35px -10px rgba(31, 42, 34, 0.3);
        }

        .badge-dark {
            background: rgba(31, 42, 34, 0.85);
            backdrop-filter: blur(6px);
            color: #ffffff;
        }

        .icon-chip {
            background: #f1ece0;
            color: var(--gold-dark);
        }

        /* ===== Media card (fasilitas & villa) ===== */
        .media-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 40px;
        }
        .media-card .media-frame {
            position: relative;
            overflow: hidden;
            border-radius: 40px;
        }
        .media-card img {
            transition: transform 0.7s cubic-bezier(.16,1,.3,1);
        }
        .media-card:hover img {
            transform: scale(1.06);
        }
        .media-overlay {
            background: linear-gradient(180deg, rgba(20,29,23,0) 0%, rgba(20,29,23,0.15) 45%, rgba(20,29,23,0.92) 100%);
        }
        .price-pill {
            background: rgba(255,255,255,0.95);
            color: var(--green-deep);
            backdrop-filter: blur(6px);
        }

        /* ===== Villa card ===== */
        .villa-card {
            position: relative;
            border-radius: 40px;
            overflow: hidden;
        }
        .villa-card img {
            transition: transform 0.7s cubic-bezier(.16,1,.3,1);
        }
        .villa-card:hover img {
            transform: scale(1.06);
        }
        .villa-overlay {
            background: linear-gradient(180deg, rgba(20,29,23,0) 0%, rgba(20,29,23,0.05) 35%, rgba(20,29,23,0.55) 62%, rgba(20,29,23,0.95) 100%);
        }
        .pick-badge {
            background: rgba(255,255,255,0.96);
            color: var(--ink);
            backdrop-filter: blur(6px);
        }
        .btn-booking {
            background: var(--gold);
            color: #ffffff;
            transition: background 0.15s ease, transform 0.1s ease;
        }
        .btn-booking:hover { background: var(--gold-dark); }
        .btn-booking:active { transform: scale(0.96); }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden pt-2 sm:pt-5" x-data="{ mobileMenu: false }">

    <!-- ============ HERO WRAPPER ============ -->
    <div class="max-w-7xl mx-auto px-2 sm:px-6 md:px-8">
        @php
            $heroFacility = collect($facilities ?? [])->first();
            $heroVilla = collect($villas ?? [])->first();
            $heroImageUrl = null;
            if ($heroFacility) {
                $heroImageUrl = asset('storage/' . $heroFacility->image);
            } elseif ($heroVilla) {
                $heroImageUrl = Str::startsWith($heroVilla->image, 'http') ? $heroVilla->image : asset('storage/' . $heroVilla->image);
            }
        @endphp
        
        <!-- HERO CONTAINER -->
        <div id="beranda" class="hero-bg relative min-h-[340px] sm:min-h-[500px] md:min-h-[600px] flex items-end justify-start rounded-[28px] sm:rounded-[40px] overflow-hidden shadow-2xl">
            @if($heroImageUrl)
            <img src="{{ $heroImageUrl }}" alt="Kampoeng Ulin Cikidang" class="absolute inset-0 w-full h-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-[#141d17] via-[#1f2a22]/70 to-[#1f2a22]/30"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#141d17]/80 sm:from-[#141d17] via-[#141d17]/40 to-transparent"></div>

            <div class="absolute top-4 left-4 sm:top-6 sm:left-6 z-20">
                <a href="{{ url('/') }}" class="btn-outline-light px-3.5 py-2 sm:px-4 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-bold flex items-center gap-1.5 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="relative w-full px-5 sm:px-12 md:px-16 lg:px-20 pb-8 sm:pb-20 md:pb-28 pt-12 sm:pt-16 text-left">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-1.5 sm:gap-2 text-[color:var(--gold)] text-[10px] sm:text-sm font-bold tracking-widest uppercase mb-1.5 sm:mb-4">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l7-7 3 3-7 7-3-3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/></svg>
                        Wisata Alam Cikidang
                    </div>
                    
                    <h1 class="font-display text-3xl sm:text-5xl md:text-7xl font-bold text-white leading-tight sm:leading-[1.05]">
                        Liburan yang<br><span class="text-[color:var(--gold)]">Membekas di Hati</span>
                    </h1>

                    <p class="text-white/80 text-[11px] sm:text-base md:text-lg mt-2 sm:mt-6 max-w-xl leading-relaxed">
                        Villa asri di tengah rindangnya Cikidang. Fasilitas lengkap, suasana tenang, pengalaman menginap yang tak terlupakan.
                    </p>

                    <div class="flex items-center gap-2.5 sm:gap-4 mt-4 sm:mt-8">
                        <a href="#villa" class="btn-gold px-5 sm:px-7 py-2.5 sm:py-4 rounded-full text-xs sm:text-sm font-bold shadow-xl flex items-center gap-1.5 sm:gap-2">
                            Lihat Villa
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="#fasilitas" class="btn-outline-light px-5 sm:px-7 py-2.5 sm:py-4 rounded-full text-xs sm:text-sm font-bold flex items-center gap-1.5 sm:gap-2">
                            Fasilitas
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============ SEARCH BAR ============ -->
        <div id="cari-tanggal" class="relative z-20 max-w-5xl mx-auto px-1 sm:px-6 -mt-6 sm:-mt-12">
            <div class="search-bar rounded-[24px] sm:rounded-[40px] p-2 sm:p-4">
                <form action="{{ route('villas.index') }}" method="GET" class="flex items-center divide-x divide-stone-200">
                    <div class="flex items-center gap-1 sm:gap-3 px-1 sm:px-4 py-1 flex-1 min-w-0">
                        <div class="icon-chip w-6 h-6 sm:w-9 sm:h-9 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[8px] sm:text-[10px] font-bold text-[color:var(--muted)] uppercase tracking-wide">Lokasi</p>
                            <p class="text-[10px] sm:text-sm font-bold text-[color:var(--ink)] truncate">Cikidang</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1 sm:gap-3 px-1 sm:px-4 py-1 flex-1 min-w-0">
                        <div class="icon-chip w-6 h-6 sm:w-9 sm:h-9 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <label for="check_in" class="text-[8px] sm:text-[10px] font-bold text-[color:var(--muted)] uppercase tracking-wide block truncate">In</label>
                            <input type="date" id="check_in" name="check_in" value="{{ $checkIn ?? request('check_in') }}" min="{{ date('Y-m-d') }}"
                                onchange="updateCheckOutMin()"
                                class="w-full text-[10px] sm:text-sm font-bold text-[color:var(--ink)] focus:outline-none bg-transparent cursor-pointer p-0">
                        </div>
                    </div>

                    <div class="flex items-center gap-1 sm:gap-3 px-1 sm:px-4 py-1 flex-1 min-w-0">
                        <div class="icon-chip w-6 h-6 sm:w-9 sm:h-9 rounded-xl flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <label for="check_out" class="text-[8px] sm:text-[10px] font-bold text-[color:var(--muted)] uppercase tracking-wide block truncate">Out</label>
                            <input type="date" id="check_out" name="check_out" value="{{ $checkOut ?? request('check_out') }}"
                                class="w-full text-[10px] sm:text-sm font-bold text-[color:var(--ink)] focus:outline-none bg-transparent cursor-pointer p-0">
                        </div>
                    </div>

                    <div class="pl-1 sm:pl-3 py-1 flex items-center">
                        <button type="submit" class="btn-gold px-3 sm:px-8 py-2 sm:py-3.5 rounded-full text-xs sm:text-sm font-bold shadow-md flex items-center justify-center gap-1">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                            <span class="hidden sm:inline">Cari</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT TANGGAL -->
    <script>
        function updateCheckOutMin() {
            const checkIn = document.getElementById('check_in').value;
            const checkOut = document.getElementById('check_out');

            if (checkIn) {
                checkOut.min = checkIn;
            }
        }
        window.onload = updateCheckOutMin;
    </script>

    <div class="max-w-7xl mx-auto px-3 sm:px-6 md:px-8 lg:px-10">

        @if(request('check_in') && request('check_out'))
        <div class="card mt-4 sm:mt-8 px-4 sm:px-6 py-2.5 sm:py-3 rounded-full text-[10px] sm:text-xs font-semibold flex flex-wrap justify-between items-center gap-2">
            <span class="flex items-center gap-1.5 text-[color:var(--green-deep)]">
                <span class="inline-block w-2 h-2 rounded-full bg-[color:var(--gold)] animate-pulse"></span>
                Villa tersedia: <b>{{ request('check_in') }}</b> s/d <b>{{ request('check_out') }}</b>
            </span>
            <a href="{{ route('villas.index') }}" class="text-[color:var(--muted)] hover:text-[color:var(--ink)] underline text-[10px] sm:text-[11px] shrink-0 font-bold">Reset</a>
        </div>
        @endif

        <!-- ============ FEATURE ICONS ROW ============ -->
        <div class="mt-8 sm:mt-14">
            <div class="flex sm:grid sm:grid-cols-3 gap-3 sm:gap-6 overflow-x-auto no-scrollbar pb-2 sm:pb-0 snap-x">
                <div class="flex items-start gap-2.5 shrink-0 min-w-[200px] sm:min-w-0 snap-start">
                    <div class="icon-chip w-9 h-9 sm:w-11 sm:h-11 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-[color:var(--ink)]">Villa Pilihan</p>
                        <p class="text-[10px] sm:text-[11px] text-[color:var(--muted)] mt-0.5 leading-relaxed">Unit terbaik untuk kamu.</p>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 shrink-0 min-w-[200px] sm:min-w-0 snap-start">
                    <div class="icon-chip w-9 h-9 sm:w-11 sm:h-11 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m0-8c-1.11 0-2.08.402-2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-[color:var(--ink)]">Harga Terbaik</p>
                        <p class="text-[10px] sm:text-[11px] text-[color:var(--muted)] mt-0.5 leading-relaxed">Tanpa biaya tersembunyi.</p>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 shrink-0 min-w-[200px] sm:min-w-0 snap-start">
                    <div class="icon-chip w-9 h-9 sm:w-11 sm:h-11 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-[color:var(--ink)]">Booking Aman</p>
                        <p class="text-[10px] sm:text-[11px] text-[color:var(--muted)] mt-0.5 leading-relaxed">Pesan dengan terpercaya.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============ FASILITAS UNGGULAN ============ -->
        <div id="fasilitas" class="mt-10 sm:mt-16 scroll-mt-24">
            <div class="flex items-end justify-between mb-4 sm:mb-6">
                <div>
                    <h3 class="font-display text-xl sm:text-3xl font-bold text-[color:var(--ink)] tracking-tight">Fasilitas Unggulan</h3>
                    <p class="text-[11px] sm:text-sm text-[color:var(--muted)] mt-0.5">Yang paling disukai tamu Kampoeng Ulin</p>
                </div>
            </div>

            <div class="flex sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-4 overflow-x-auto sm:overflow-x-visible no-scrollbar pb-2 sm:pb-0 snap-x sm:snap-none">
                @forelse($facilities ?? [] as $facility)
                <div class="media-card card-hover min-w-[80%] sm:min-w-0 w-[80%] sm:w-full shadow-sm overflow-hidden shrink-0 snap-start group rounded-[28px] sm:rounded-[40px]">
                    <div class="media-frame h-64 sm:h-80">
                        <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="media-overlay absolute inset-0"></div>

                        <button type="button" class="absolute top-3 right-3 sm:top-4 sm:right-4 w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white/90 backdrop-blur flex items-center justify-center shadow z-10">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-[color:var(--ink)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </button>

                        <div class="badge-dark absolute top-3 left-3 sm:top-4 sm:left-4 px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold z-10">
                            ✨ {{ $facility->badge }}
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-4 sm:p-6 z-10">
                            <div class="flex items-start justify-between gap-2">
                                <h4 class="font-display text-base sm:text-xl font-bold text-white leading-snug">{{ $facility->name }}</h4>
                                <span class="price-pill px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full text-[9px] sm:text-[11px] font-black shrink-0">Tersedia</span>
                            </div>
                            <p class="text-white/75 text-[11px] sm:text-xs mt-1 sm:mt-2 leading-relaxed line-clamp-2">{{ $facility->description }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-8 text-center card rounded-[28px] sm:rounded-[40px] w-full">
                    <p class="text-[color:var(--muted)] font-semibold text-xs sm:text-sm">Belum ada fasilitas unggulan.</p>
                </div>
                @endforelse
            </div>

            <!-- CATATAN PERLENGKAPAN TAMU -->
            <div class="mt-4 p-4 rounded-[20px] bg-white border border-[#ece7dc] shadow-sm">
                <p class="text-xs font-bold text-[#1f2a22] mb-2.5 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#c9974c]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Catatan Perlengkapan Tamu
                </p>

                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-stone-100 text-stone-600 border border-stone-200 text-[11px] font-medium">
                        <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tanpa Toiletries (Bawa Sendiri)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-stone-100 text-stone-600 border border-stone-200 text-[11px] font-medium">
                        <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Tanpa Slipper / Sandal
                    </span>
                </div>
            </div>
        </div>
        <!-- ============ SECTION DINAMIS: AKTIVITAS & PAKET BUNDLING ============ -->
        <div class="mt-12 sm:mt-16">
            <div class="mb-4 sm:mb-6 px-1">
                <h3 class="font-display text-xl sm:text-3xl font-bold text-[color:var(--ink)] tracking-tight">Aktivitas & Paket Bundling</h3>
                <p class="text-[11px] sm:text-sm text-[color:var(--muted)] mt-0.5">Pilih paket bundling menginap dan aktivitas seru di Cikidang</p>
            </div>

            <div class="flex md:grid md:grid-cols-4 gap-4 sm:gap-6 overflow-x-auto no-scrollbar pb-3 md:pb-0 snap-x snap-mandatory">
                @forelse($addons ?? [] as $addon)
                    {{-- HANYA TAMPILKAN JIKA BUKAN ADD-ON SATUAN (PILIH PAKET BUNDLING SAJA) --}}
                    @if(!in_array($addon->slug, ['orgen_tunggal', 'memancing', 'api_unggun', 'off_road', 'paintball', 'fun_game', 'joging_track']))
                        <div class="min-w-[85%] sm:min-w-[65%] md:min-w-0 snap-start rounded-[32px] sm:rounded-[40px] p-6 text-white relative overflow-hidden shadow-xl flex flex-col justify-between bg-sky-700">
                            <!-- Elemen Motif Bulat & Dekorasi -->
                            <div class="absolute -right-12 -bottom-12 w-40 h-40 rounded-full bg-white/15 blur-lg pointer-events-none"></div>
                            
                            <div class="relative z-10">
                                @if(!empty($addon->badge))
                                <span class="inline-block px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-[9px] font-bold uppercase tracking-wider mb-3 border border-white/25">
                                    {{ $addon->badge }}
                                </span>
                                @endif
                                <h4 class="font-display text-xl font-bold text-white leading-snug">{{ $addon->name }}</h4>

                                @if(!empty($addon->description))
                                <div class="mt-4 space-y-1.5 text-xs text-white/90 bg-black/15 backdrop-blur-sm p-3.5 rounded-2xl border border-white/10 font-medium">
                                    @foreach(explode("\n", $addon->description) as $line)
                                        @if(trim($line) !== '') <div>✓ {{ trim($line) }}</div> @endif
                                    @endforeach
                                </div>
                                @endif
                            </div>

                            <div class="relative z-10 mt-5 pt-3 border-t border-white/20 flex items-center justify-between">
                                <span class="text-[11px] font-bold text-white/80">Tarif {{ $addon->unit ?? '/Paket' }}</span>
                                <span class="text-sm font-extrabold text-white bg-white/20 px-2.5 py-1 rounded-xl">Rp {{ number_format($addon->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-span-full py-8 text-center text-stone-500 text-xs italic">
                        Belum ada paket bundling tersedia.
                    </div>
                @endforelse
            </div>
        </div>
        <!-- ============ PROMO BANNER ============ -->
        <div class="mt-10 sm:mt-16 rounded-[28px] sm:rounded-[40px] overflow-hidden relative" style="background: var(--green-deep);">
            <div class="flex items-stretch min-h-[160px] sm:min-h-[220px]">
                <div class="px-5 py-5 sm:p-10 md:p-12 w-3/5 sm:w-1/2 flex flex-col justify-center relative z-10">
                    <span class="inline-block text-[8px] sm:text-[10px] font-bold tracking-widest uppercase text-[color:var(--gold)] mb-1 sm:mb-2">Promo Terbatas</span>
                    <h3 class="font-display text-sm sm:text-2xl md:text-3xl font-bold text-white leading-tight">Nginap Lama,<br>Lebih Hemat</h3>
                    <p class="text-white/70 text-[9px] sm:text-xs md:text-sm mt-1 sm:mt-3 line-clamp-2 leading-relaxed">
                        Booking akhir pekan dan nikmati suasana Cikidang.
                    </p>
                    <div class="mt-2.5 sm:mt-6">
                        <a href="#villa" class="inline-flex items-center gap-1 sm:gap-2 bg-white text-[color:var(--ink)] px-3.5 sm:px-6 py-1.5 sm:py-3.5 rounded-full text-[10px] sm:text-xs font-bold hover:bg-white/90 transition shadow-sm">
                            Lihat Villa
                        </a>
                    </div>
                </div>

                <div class="w-2/5 sm:w-1/2 relative overflow-hidden">
                    @if($heroImageUrl)
                    <img src="{{ $heroImageUrl }}" alt="Promo Kampoeng Ulin" class="absolute inset-0 w-full h-full object-cover object-center">
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-r from-[color:var(--green-deep)] via-[color:var(--green-deep)]/60 to-transparent"></div>
                </div>
            </div>
        </div>

        <!-- ============ SEMUA PILIHAN VILLA ============ -->
        <div id="villa" class="mt-10 sm:mt-16 pb-12 sm:pb-16 scroll-mt-24">
            <div class="flex items-end justify-between mb-4 sm:mb-6">
                <div>
                    <h3 class="font-display text-xl sm:text-3xl font-bold text-[color:var(--ink)] tracking-tight">Semua Pilihan Villa</h3>
                    <p class="text-[11px] sm:text-sm text-[color:var(--muted)] mt-0.5">Temukan unit yang pas untuk rombonganmu</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @forelse($villas ?? [] as $villa)
                @php
                    $todayName = now()->format('D'); 
                    $isTodayWeekend = in_array($todayName, ['Fri', 'Sat']);
                    $activePrice = $isTodayWeekend ? ($villa->weekend_price ?? $villa->weekday_price) : $villa->weekday_price;
                @endphp

                <a href="{{ route('villas.show', $villa->id) }}" class="villa-card card-hover shadow-md block h-[360px] sm:h-[440px] group rounded-[28px] sm:rounded-[40px]">
                    <img src="{{ Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image) }}" alt="{{ $villa->name }}" class="absolute inset-0 w-full h-full object-cover">
                    <div class="villa-overlay absolute inset-0"></div>

                    <div class="pick-badge absolute top-3 left-3 sm:top-4 sm:left-4 px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold flex items-center gap-1 z-10">
                        <svg class="w-3 h-3 text-[color:var(--gold-dark)]" fill="currentColor" viewBox="0 0 20 20"><path d="M10 1.5l2.472 5.01 5.528.803-4 3.9.944 5.507L10 14.14l-4.944 2.6.944-5.507-4-3.9 5.528-.803L10 1.5z"/></svg>
                        Pilihan
                    </div>

                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 z-10">
                        <p class="text-[color:var(--gold)] text-[10px] sm:text-[11px] font-bold uppercase tracking-wide">
                            {{ $isTodayWeekend ? 'Weekend' : 'Weekday' }} / malam
                        </p>
                        <p class="font-display text-white text-xl sm:text-3xl font-black leading-tight mt-0.5 sm:mt-1">
                            Rp {{ number_format($activePrice, 0, ',', '.') }}
                        </p>
                        <p class="text-white/80 text-xs sm:text-sm font-semibold mt-1 truncate">{{ $villa->name }}</p>

                        <div class="flex items-center gap-3 mt-2 sm:mt-3 text-white/85 text-[11px] sm:text-xs font-semibold">
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                {{ $villa->capacity }} Orang
                            </span>
                        </div>

                        <div class="flex items-center justify-between border-t border-white/15 mt-3 sm:mt-4 pt-3">
                            <span class="text-white/70 text-[10px] sm:text-[11px] font-semibold">Detail villa</span>
                            <span class="btn-booking flex items-center gap-1 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full text-[11px] sm:text-xs font-bold shrink-0">
                                Booking
                            </span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-full py-8 text-center card rounded-[28px] sm:rounded-[40px]">
                    <p class="text-[color:var(--muted)] font-semibold text-xs sm:text-sm">Belum ada unit villa yang tersedia.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

</body>
</html>