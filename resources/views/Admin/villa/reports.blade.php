<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan & Pembatalan - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- CDN Chart.js (grafik) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    {{-- CDN html2pdf.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <noscript><style>.hero-in { opacity: 1 !important; animation: none !important; }</style></noscript>

    <style>
        :root {
            --coklat-tua: #4a1f10;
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
        .tabular { font-variant-numeric: tabular-nums; }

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
        .kpi { transition: transform .3s cubic-bezier(.22, 1, .36, 1), box-shadow .3s; }
        .kpi:hover { transform: translateY(-4px); box-shadow: 0 22px 34px -18px rgba(74, 31, 16, .55); }

        .chip-bulan {
            display: inline-flex; align-items: center; gap: .45rem;
            padding: .5rem .95rem; border-radius: 9999px; font-size: .72rem; font-weight: 800; white-space: nowrap;
            border: 1px solid rgba(74, 31, 16, .25); color: #4a1f10; background: rgba(251, 244, 230, .9);
            transition: all .25s cubic-bezier(.22, 1, .36, 1); cursor: pointer;
        }
        .chip-bulan:hover { border-color: #c97b3d; transform: translateY(-2px); }
        .chip-bulan.on { background: #4a1f10; color: #f7ecd9; border-color: #c97b3d; box-shadow: 0 10px 18px -10px rgba(74, 31, 16, .7); }

        .btn-karamel { background: #c97b3d; color: #2a0f07; transition: background .2s, transform .2s, box-shadow .2s; box-shadow: 0 12px 22px -10px rgba(0,0,0,.5); }
        .btn-karamel:hover { background: #f7ecd9; transform: translateY(-2px); }
        .btn-coklat { background: #4a1f10; color: #f7ecd9; transition: background .2s, transform .2s; }
        .btn-coklat:hover { background: #6b2a14; transform: translateY(-2px); }

        /* ===== TABEL LAPORAN PROFESIONAL ===== */
        .lap-table { width: 100%; border-collapse: collapse; font-size: .75rem; }
        .lap-table thead th {
            background: #4a1f10; color: #f7ecd9; font-family: 'Barlow Condensed', sans-serif; font-weight: 800;
            letter-spacing: .08em; text-transform: uppercase; font-size: .72rem; padding: .8rem .75rem; text-align: left;
            border-right: 1px solid rgba(247, 236, 217, .12);
        }
        .lap-table thead th:last-child { border-right: 0; }
        .lap-table tbody td { padding: .7rem .75rem; vertical-align: top; border-bottom: 1px solid rgba(74, 31, 16, .12); background: #fff; }
        .lap-table tbody tr:nth-child(even) td { background: #fcf7ec; }
        .lap-table tbody tr:hover td { background: #f7ecd9; }
        .lap-table tbody tr.row-batal td { background: #fff5f5; }
        .lap-table tbody tr.row-batal:hover td { background: #ffe9e9; }
        .lap-table tfoot td { padding: .65rem .75rem; font-weight: 700; background: #fbf4e6; border-bottom: 1px solid rgba(74, 31, 16, .12); }
        .lap-table tfoot tr.total td { background: #4a1f10; color: #f7ecd9; border-top: 3px double #c97b3d; font-size: .85rem; }

        /* KELAS KHUSUS RENDERING PDF AGAR MUAT PENUH & TIDAK KOSONG */
        .rendering-pdf {
            background: #ffffff !important;
            padding: 20px !important;
            box-shadow: none !important;
            border: none !important;
        }
        .rendering-pdf .no-export { display: none !important; }
        .rendering-pdf .pdf-header { display: block !important; }
        .rendering-pdf .overflow-x-auto { overflow: visible !important; }
        .rendering-pdf table { width: 100% !important; min-width: 0 !important; table-layout: fixed !important; }
        .rendering-pdf th, .rendering-pdf td { word-break: break-word !important; }
        .rendering-pdf .card-clean { background: #ffffff !important; box-shadow: none !important; }
        .rendering-pdf .lap-table thead th { background: #4a1f10 !important; color: #f7ecd9 !important; }
        .rendering-pdf .lap-table tfoot tr.total td { background: #4a1f10 !important; color: #f7ecd9 !important; }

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
        @keyframes growX { from { transform: scaleX(0); } to { transform: scaleX(1); } }

        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-spin-mid { animation: spinSlow 18s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .pulse-diamond { animation: pulseDiamond 1.8s ease-in-out infinite; }
        .hero-in { opacity: 0; animation: heroIn .8s cubic-bezier(.22, 1, .36, 1) forwards; }
        .bar-grow { transform-origin: left; animation: growX 1.2s cubic-bezier(.22, 1, .36, 1) both; }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-spin-mid, .animate-bob, .animate-sway, .pulse-diamond, .gold-line, .bar-grow { animation: none !important; }
            .hero-in { opacity: 1; transform: none; animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="min-h-screen text-stone-800 m-0 p-0 relative overflow-x-hidden" 
      x-data="{ 
          sidebarOpen: false, 
          isDownloading: false,
          month: 'all',
          downloadReportPdf(elementId, filename) {
              this.isDownloading = true;
              const element = document.getElementById(elementId);
              
              if (!element) {
                  alert('Konten laporan tidak ditemukan!');
                  this.isDownloading = false;
                  return;
              }

              // Saat unduh semua laporan, tampilkan semua bulan terlebih dahulu
              const prevMonth = this.month;
              if (elementId === 'laporan-semua-container') this.month = 'all';

              // Tambahkan class mode rendering PDF
              element.classList.add('rendering-pdf');

              const opt = {
                  margin:       [8, 8, 8, 8],
                  filename:     filename + '.pdf',
                  image:        { type: 'jpeg', quality: 0.98 },
                  html2canvas:  { 
                      scale: 2, 
                      useCORS: true, 
                      logging: false,
                      scrollX: 0,
                      scrollY: 0
                  },
                  jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' },
                  pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
              };

              setTimeout(() => {
                  html2pdf().set(opt).from(element).save().then(() => {
                      element.classList.remove('rendering-pdf');
                      this.month = prevMonth;
                      this.isDownloading = false;
                  }).catch((err) => {
                      console.error('Download PDF Error:', err);
                      element.classList.remove('rendering-pdf');
                      this.month = prevMonth;
                      this.isDownloading = false;
                      alert('Gagal mendownload PDF. Silakan coba kembali.');
                  });
              }, 400);
          }
      }">

    @php
        use Illuminate\Support\Facades\DB;
        use Carbon\Carbon;

        // Ambil data seluruh transaksi yang berstatus terkonfirmasi, check-in, selesai, dan dibatalkan
        $reservations = DB::table('villa_reservations')
            ->join('users', 'villa_reservations.user_id', '=', 'users.id')
            ->join('villas', 'villa_reservations.villa_id', '=', 'villas.id')
            ->select('villa_reservations.*', 'users.name as guest_name', 'villas.name as villa_name')
            ->whereIn('villa_reservations.status', ['confirmed', 'checked_in', 'completed', 'cancelled'])
            ->orderBy('villa_reservations.created_at', 'desc')
            ->get();

        // Metrik keuangan akumulatif
        $totalActiveRevenue = $reservations->whereIn('status', ['confirmed', 'checked_in', 'completed'])->sum('total_price');
        $totalRefunded = $reservations->where('status', 'cancelled')->sum('total_price');
        $totalSuccessCount = $reservations->whereIn('status', ['confirmed', 'checked_in', 'completed'])->count();
        $totalCancelledCount = $reservations->where('status', 'cancelled')->count();

        // Kelompokkan data murni PER BULAN
        $groupedData = $reservations->groupBy(function($item) {
            return Carbon::parse($item->created_at)->translatedFormat('F Y');
        });

        // ---- Turunan untuk KPI & grafik ----
        $totalAll = $reservations->count();
        $avgPerTx = $totalSuccessCount > 0 ? round($totalActiveRevenue / $totalSuccessCount) : 0;
        $cancelRate = $totalAll > 0 ? round(($totalCancelledCount / $totalAll) * 100, 1) : 0;

        $monthly = $reservations
            ->groupBy(fn($i) => Carbon::parse($i->created_at)->format('Y-m'))
            ->sortKeys();

        $activeStatuses = ['confirmed', 'checked_in', 'completed'];

        $topVillas = $reservations->whereIn('status', $activeStatuses)
            ->groupBy('villa_name')
            ->map(fn($g) => $g->sum('total_price'))
            ->sortDesc()
            ->take(5);

        $chartData = [
            'labels'    => $monthly->keys()->map(fn($k) => Carbon::createFromFormat('Y-m', $k)->translatedFormat('M Y'))->values(),
            'revenue'   => $monthly->map(fn($g) => (int) $g->whereIn('status', $activeStatuses)->sum('total_price'))->values(),
            'refund'    => $monthly->map(fn($g) => (int) $g->where('status', 'cancelled')->sum('total_price'))->values(),
            'success'   => $monthly->map(fn($g) => $g->whereIn('status', $activeStatuses)->count())->values(),
            'cancelled' => $monthly->map(fn($g) => $g->where('status', 'cancelled')->count())->values(),
            'status'    => [
                'labels' => ['Terkonfirmasi', 'Sedang Menginap', 'Selesai', 'Dibatalkan'],
                'data'   => [
                    $reservations->where('status', 'confirmed')->count(),
                    $reservations->where('status', 'checked_in')->count(),
                    $reservations->where('status', 'completed')->count(),
                    $totalCancelledCount,
                ],
            ],
            'villas'    => ['labels' => $topVillas->keys()->values(), 'data' => $topVillas->values()],
        ];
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
        <main class="flex-1 flex flex-col gap-5 sm:gap-6 w-full z-20 py-1 min-w-0 pr-0 lg:pr-2">

            {{-- 🌟 HEADER SECTION --}}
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
                            <span class="bg-[#c97b3d] text-[#2a0f07] text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-[0.2em]">Keuangan & Akuntansi</span>
                            <span class="h-px w-12 bg-gradient-to-r from-[#c97b3d] to-transparent hidden sm:block"></span>
                        </div>
                        <h1 class="font-condensed font-black leading-[0.92] text-[#f7ecd9]" style="font-size: clamp(2rem, 5.5vw, 3.6rem);">
                            Laporan Pendapatan
                            <span class="block font-script font-medium text-[#e9a867] normal-case" style="font-size:.8em;">& Pembatalan</span>
                        </h1>
                        <p class="text-xs sm:text-sm font-medium text-[#f7ecd9]/75 max-w-2xl leading-relaxed">
                            Rekapitulasi pendapatan sewa villa dan pencatatan pengembalian dana pembatalan (refund 100%) terpusat per bulan.
                        </p>
                    </div>

                    {{-- Tombol Download Semua Laporan Sekaligus --}}
                    <button @click="downloadReportPdf('laporan-semua-container', 'Laporan-Keuangan-Semua-Bulan-Kampoeng-Ulin')" 
                            :disabled="isDownloading"
                            class="btn-karamel w-full lg:w-auto px-6 py-3.5 min-h-[48px] rounded-full font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2.5 shrink-0 cursor-pointer disabled:opacity-60">
                        <svg class="w-4 h-4" :class="isDownloading ? 'animate-bounce' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span x-text="isDownloading ? 'Sedang Mengunduh...' : 'Download Semua Laporan (PDF)'"></span>
                    </button>
                </div>
                <div class="tumpal-krem opacity-25" aria-hidden="true"></div>
            </div>

            {{-- 📊 KARTU RINGKASAN (KPI) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
                <!-- Pendapatan Bersih -->
                <div class="kpi hero-in relative overflow-hidden rounded-[1.75rem] p-5 sm:p-6 bg-[#4a1f10] text-[#f7ecd9] border border-[#c97b3d]/60 flex flex-col justify-between sm:col-span-2 xl:col-span-1" style="animation-delay:.1s;">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#f7ecd9]/75">Pendapatan Bersih (Net)</p>
                        <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="w-8 h-8 rounded-full bg-[#c97b3d] text-[#2a0f07] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </span>
                    </div>
                    <p class="relative text-3xl sm:text-4xl font-black mt-3 font-ticket text-[#e9a867] leading-none tabular">Rp <span data-count="{{ $totalActiveRevenue }}" data-format="num">{{ number_format($totalActiveRevenue, 0, ',', '.') }}</span></p>
                    <span class="relative text-[11px] text-[#f7ecd9]/70 mt-2">Dari {{ $totalSuccessCount }} reservasi aktif sukses &bull; rata-rata Rp {{ number_format($avgPerTx, 0, ',', '.') }}</span>
                </div>

                <!-- Total Transaksi -->
                <div class="kpi hero-in card-clean relative overflow-hidden rounded-[1.75rem] p-5 sm:p-6 flex flex-col justify-between" style="animation-delay:.18s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Total Transaksi Masuk</p>
                        <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="w-8 h-8 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </span>
                    </div>
                    <p class="relative text-3xl sm:text-4xl font-black text-[#4a1f10] mt-3 font-ticket leading-none"><span data-count="{{ $totalAll }}" data-format="num">{{ $totalAll }}</span> <span class="text-xs text-[#8a5a44] font-sans font-semibold">Reservasi</span></p>
                    <span class="relative text-[11px] text-emerald-700 font-bold mt-2">{{ $totalSuccessCount }} Sukses &bull; {{ $totalCancelledCount }} Dibatalkan</span>
                </div>

                <!-- Dana Refund -->
                <div class="kpi hero-in card-clean relative overflow-hidden rounded-[1.75rem] p-5 sm:p-6 flex flex-col justify-between" style="animation-delay:.26s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-rose-500" aria-hidden="true"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600">Dana Dikembalikan (Refund)</p>
                        <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                            <span class="absolute inset-0 rounded-full border border-dashed border-rose-400 animate-spin-slow"></span>
                            <span class="w-8 h-8 rounded-full bg-rose-600 text-white flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H4m0 0l3-3m-3 3l3 3m5 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1"/></svg>
                            </span>
                        </span>
                    </div>
                    <p class="relative text-3xl sm:text-4xl font-black text-rose-700 mt-3 font-ticket leading-none tabular">Rp <span data-count="{{ $totalRefunded }}" data-format="num">{{ number_format($totalRefunded, 0, ',', '.') }}</span></p>
                    <span class="relative text-[11px] text-[#8a5a44] mt-2">{{ $totalCancelledCount }} Pengajuan pembatalan (100%)</span>
                </div>

                <!-- Tingkat Pembatalan -->
                <div class="kpi hero-in card-clean relative overflow-hidden rounded-[1.75rem] p-5 sm:p-6 flex flex-col justify-between" style="animation-delay:.34s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#4a1f10]" aria-hidden="true"></span>
                    <div class="relative flex items-center justify-between gap-3">
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Tingkat Pembatalan</p>
                        <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                            <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                            <span class="w-8 h-8 rounded-full bg-[#8b2611] text-[#f7ecd9] flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </span>
                        </span>
                    </div>
                    <p class="relative text-3xl sm:text-4xl font-black text-[#4a1f10] mt-3 font-ticket leading-none"><span data-count="{{ $cancelRate }}" data-decimals="1">{{ $cancelRate }}</span><span class="text-xl">%</span></p>
                    <div class="relative mt-3 h-2 rounded-full bg-[#4a1f10]/10 overflow-hidden">
                        <div class="bar-grow h-full rounded-full bg-gradient-to-r from-[#c97b3d] to-[#8b2611]" style="width: {{ min(100, $cancelRate) }}%;"></div>
                    </div>
                    <span class="relative text-[11px] text-[#8a5a44] mt-2">{{ $totalCancelledCount }} dari {{ $totalAll }} transaksi</span>
                </div>
            </div>

            {{-- 📈 GRAFIK --}}
            @if($totalAll > 0)
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-3 sm:gap-4">

                <div class="hero-in card-clean relative rounded-[1.75rem] p-4 sm:p-6 xl:col-span-2 overflow-hidden" style="animation-delay:.4s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
                    <span class="absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>
                    <div class="relative flex items-center gap-2.5 mb-4 pt-2">
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                        <div class="min-w-0">
                            <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Pendapatan vs Refund per Bulan</h3>
                            <p class="text-[11px] text-[#8a5a44] mt-1">Perbandingan penerimaan reservasi sukses dan dana yang dikembalikan.</p>
                        </div>
                    </div>
                    <div class="relative h-64 sm:h-72"><canvas id="chartMonthly" aria-label="Grafik pendapatan dan refund per bulan" role="img"></canvas></div>
                </div>

                <div class="hero-in card-clean relative rounded-[1.75rem] p-4 sm:p-6 overflow-hidden" style="animation-delay:.48s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
                    <span class="absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>
                    <div class="relative flex items-center gap-2.5 mb-4 pt-2">
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                        <div class="min-w-0">
                            <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Komposisi Status</h3>
                            <p class="text-[11px] text-[#8a5a44] mt-1">Sebaran seluruh transaksi.</p>
                        </div>
                    </div>
                    <div class="relative h-64 sm:h-72"><canvas id="chartStatus" aria-label="Grafik komposisi status transaksi" role="img"></canvas></div>
                </div>

                <div class="hero-in card-clean relative rounded-[1.75rem] p-4 sm:p-6 overflow-hidden" style="animation-delay:.56s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
                    <span class="absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>
                    <div class="relative flex items-center gap-2.5 mb-4 pt-2">
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                        <div class="min-w-0">
                            <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Villa Terlaris</h3>
                            <p class="text-[11px] text-[#8a5a44] mt-1">5 unit dengan pendapatan tertinggi.</p>
                        </div>
                    </div>
                    <div class="relative h-64 sm:h-72"><canvas id="chartVilla" aria-label="Grafik villa dengan pendapatan tertinggi" role="img"></canvas></div>
                </div>

                <div class="hero-in card-clean relative rounded-[1.75rem] p-4 sm:p-6 xl:col-span-2 overflow-hidden" style="animation-delay:.64s;">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <span class="absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
                    <span class="absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>
                    <div class="relative flex items-center gap-2.5 mb-4 pt-2">
                        <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                        <div class="min-w-0">
                            <h3 class="font-condensed font-black text-xl sm:text-2xl text-[#4a1f10] leading-none">Tren Jumlah Transaksi</h3>
                            <p class="text-[11px] text-[#8a5a44] mt-1">Reservasi sukses dibandingkan pembatalan setiap bulan.</p>
                        </div>
                    </div>
                    <div class="relative h-64 sm:h-72"><canvas id="chartCount" aria-label="Grafik tren jumlah transaksi" role="img"></canvas></div>
                </div>
            </div>
            @endif

            {{-- 🗓️ PILIH PERIODE --}}
            @if($groupedData->count() > 0)
            <div class="hero-in flex items-center gap-3" style="animation-delay:.7s;">
                <span class="hidden sm:flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#8b2611] shrink-0">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span> Periode
                </span>
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1">
                    <button type="button" class="chip-bulan" :class="month === 'all' ? 'on' : ''" @click="month = 'all'">Semua Bulan</button>
                    @foreach($groupedData as $monthYear => $itemsInMonth)
                        <button type="button" class="chip-bulan" :class="month === '{{ Str::slug($monthYear) }}' ? 'on' : ''" @click="month = '{{ Str::slug($monthYear) }}'">{{ $monthYear }}</button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- 📑 CONTAINER UNTUK SEMUA BULAN --}}
            <div id="laporan-semua-container" class="space-y-6">

                {{-- KOP SURAT FORMAL (MUNCUL OTOMATIS SAAT DOWLOAD SEMUA LAPORAN PDF) --}}
                <div class="pdf-header hidden border-b-2 border-stone-800 pb-4 mb-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('images/logoKUC.jpg') }}" crossorigin="anonymous" alt="Logo Kampoeng Ulin" class="w-16 h-16 object-cover rounded-xl border border-stone-300">
                            <div>
                                <h1 class="text-xl font-extrabold text-stone-900 uppercase tracking-wide">KAMPOENG ULIN CIKIDANG</h1>
                                <p class="text-xs text-stone-600 font-semibold">Resort Penginapan, Resto & Kawasan Wisata Alam Terpadu</p>
                                <p class="text-[10px] text-stone-500">Kec. Cikidang, Kabupaten Sukabumi, Jawa Barat | Layanan Reservasi Resort</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] uppercase font-bold text-stone-400 block">DOKUMEN RESMI</span>
                            <span class="text-sm font-black text-[#4a1f10]">LAPORAN KEUANGAN VILLA</span>
                            <p class="text-[10px] text-stone-500">Tgl Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                {{-- LOOPING PER BULAN (SATU TABEL PER BULAN PENUH) --}}
                @forelse($groupedData as $monthYear => $itemsInMonth)
                    @php
                        $monthlyNetRevenue = $itemsInMonth->whereIn('status', ['confirmed', 'checked_in', 'completed'])->sum('total_price');
                        $monthlyRefunded = $itemsInMonth->where('status', 'cancelled')->sum('total_price');
                        $monthIdTag = 'laporan-bulan-' . Str::slug($monthYear);
                        $monthSuccess = $itemsInMonth->whereIn('status', ['confirmed', 'checked_in', 'completed'])->count();
                        $monthCancelled = $itemsInMonth->where('status', 'cancelled')->count();
                    @endphp

                    <div id="{{ $monthIdTag }}"
                         x-show="month === 'all' || month === '{{ Str::slug($monthYear) }}'"
                         x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                         class="hero-in card-clean relative rounded-[1.75rem] sm:rounded-[2.25rem] shadow-sm overflow-hidden" style="animation-delay: {{ .75 + $loop->index * .08 }}s;">

                        <div class="no-export gold-line" aria-hidden="true"></div>
                        <div class="no-export pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <span class="no-export absolute top-4 left-4 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg pointer-events-none" aria-hidden="true"></span>
                        <span class="no-export absolute top-4 right-4 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg pointer-events-none" aria-hidden="true"></span>

                        <div class="relative p-4 sm:p-7 space-y-5">

                            {{-- KOP KHUSUS SAAT DOWNLOAD BULAN INI --}}
                            <div class="pdf-header hidden border-b-2 border-stone-800 pb-4 mb-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('images/logoKUC.jpg') }}" crossorigin="anonymous" alt="Logo Kampoeng Ulin" class="w-14 h-14 object-cover rounded-xl border border-stone-300">
                                        <div>
                                            <h2 class="text-base font-extrabold text-stone-900 uppercase">KAMPOENG ULIN CIKIDANG</h2>
                                            <p class="text-xs text-stone-600">Laporan Rekapitulasi Pendapatan & Pembatalan Bulanan</p>
                                            <p class="text-[10px] font-bold text-[#4a1f10]">Periode: {{ strtoupper($monthYear) }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[10px] font-bold text-stone-500 block">Penerimaan Bersih Bulan Ini:</span>
                                        <span class="text-base font-black text-emerald-700">Rp {{ number_format($monthlyNetRevenue, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Header Bulan + Tombol Download Bulanan --}}
                            <div class="flex flex-col lg:flex-row justify-between lg:items-center gap-4 pt-3">
                                <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                    <span class="no-export relative w-12 h-12 sm:w-14 sm:h-14 shrink-0 flex items-center justify-center" aria-hidden="true">
                                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                                        <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                                            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Rekapitulasi Bulanan</span>
                                        </div>
                                        <h2 class="font-condensed font-black text-3xl sm:text-4xl text-[#4a1f10] leading-none mt-1">Bulan: {{ $monthYear }}</h2>
                                    </div>
                                </div>

                                {{-- Tombol Download PDF Bulanan --}}
                                <button @click="downloadReportPdf('{{ $monthIdTag }}', 'Laporan-Bulan-{{ Str::slug($monthYear) }}')" 
                                        :disabled="isDownloading"
                                        class="no-export btn-coklat text-xs font-bold px-5 py-3 min-h-[44px] rounded-full shadow-sm flex items-center justify-center gap-2 cursor-pointer shrink-0 disabled:opacity-50">
                                    <svg class="w-4 h-4 text-[#e9a867]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span x-text="isDownloading ? 'Mengunduh...' : 'Download Bulan Ini (PDF)'"></span>
                                </button>
                            </div>

                            {{-- Ringkasan angka bulan ini --}}
                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
                                <div class="rounded-2xl border border-[#c97b3d]/40 bg-white/80 p-3.5">
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Jumlah Transaksi</span>
                                    <span class="block font-ticket font-black text-2xl text-[#4a1f10] mt-0.5">{{ $itemsInMonth->count() }}</span>
                                </div>
                                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-3.5">
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">Sukses / Lunas</span>
                                    <span class="block font-ticket font-black text-2xl text-emerald-700 mt-0.5">{{ $monthSuccess }}</span>
                                </div>
                                <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-3.5">
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-rose-600">Dibatalkan</span>
                                    <span class="block font-ticket font-black text-2xl text-rose-600 mt-0.5">{{ $monthCancelled }}</span>
                                </div>
                                <div class="col-span-2 lg:col-span-1 rounded-2xl bg-[#4a1f10] p-3.5 text-[#f7ecd9]">
                                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#e9a867]">Pendapatan Bersih</span>
                                    <span class="block font-ticket font-black text-2xl mt-0.5 tabular">Rp {{ number_format($monthlyNetRevenue, 0, ',', '.') }}</span>
                                    @if($monthlyRefunded > 0)
                                        <span class="block text-[10px] text-rose-200 font-medium">(Refund: -Rp {{ number_format($monthlyRefunded, 0, ',', '.') }})</span>
                                    @endif
                                </div>
                            </div>

                            {{-- TABEL SATU BULAN PENUH (SELURUH TRANSAKSI & PEMBATALAN) --}}
                            <div class="overflow-x-auto custom-scrollbar rounded-2xl border border-[#4a1f10]/25 bg-white">
                                <table class="lap-table min-w-[780px]">
                                    <colgroup>
                                        <col style="width: 5%;">
                                        <col style="width: 14%;">
                                        <col style="width: 14%;">
                                        <col style="width: 17%;">
                                        <col style="width: 16%;">
                                        <col style="width: 17%;">
                                        <col style="width: 17%;">
                                    </colgroup>
                                    <thead>
                                        <tr>
                                            <th class="text-center">No</th>
                                            <th>Tanggal</th>
                                            <th>Kode Booking</th>
                                            <th>Nama Tamu</th>
                                            <th>Unit Villa</th>
                                            <th class="text-center">Status Transaksi</th>
                                            <th class="text-right">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="font-medium text-stone-700">
                                        @foreach($itemsInMonth as $item)
                                            @php
                                                $rawCode = $item->booking_code ?? $item->code ?? ('RES-' . str_pad($item->id, 5, '0', STR_PAD_LEFT));
                                                $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                                                $isCancelled = ($item->status === 'cancelled');
                                                $infoBatal = $isCancelled && !empty($item->pembatalan) 
                                                    ? (is_array($item->pembatalan) ? $item->pembatalan : json_decode($item->pembatalan, true)) 
                                                    : null;
                                            @endphp
                                        <tr class="{{ $isCancelled ? 'row-batal' : '' }}">
                                            <!-- No -->
                                            <td class="text-center text-[#8a5a44] font-bold tabular">{{ $loop->iteration }}</td>

                                            <!-- Tanggal Transaksi -->
                                            <td class="text-[#6b4a3a] text-[11px] tabular">
                                                {{ Carbon::parse($item->created_at)->translatedFormat('d M Y') }}<br>
                                                <span class="text-[10px] text-[#8a5a44]">{{ Carbon::parse($item->created_at)->format('H:i') }} WIB</span>
                                            </td>

                                            <!-- Kode Booking -->
                                            <td>
                                                <span class="font-mono font-bold px-1.5 py-0.5 rounded text-[10px] inline-block {{ $isCancelled ? 'text-rose-700 bg-rose-100 border border-rose-200' : 'text-[#8b2611] bg-[#f7ecd9] border border-[#c97b3d]/50' }}">
                                                    {{ $kodeBooking }}
                                                </span>
                                            </td>

                                            <!-- Tamu -->
                                            <td class="font-bold text-[#4a1f10] text-[11px]" title="{{ $item->guest_name }}">
                                                {{ $item->guest_name }}
                                            </td>

                                            <!-- Unit Villa -->
                                            <td class="font-bold text-[#4a1f10] text-[11px]">
                                                {{ $item->villa_name }}
                                            </td>

                                            <!-- Status & Info Pembatalan Jika Ada -->
                                            <td class="text-center">
                                                @if($isCancelled)
                                                    <div class="flex flex-col items-center">
                                                        <span class="bg-rose-100 text-rose-800 text-[9px] font-black px-2 py-0.5 rounded border border-rose-200 uppercase inline-block">
                                                            Dibatalkan (Refund)
                                                        </span>
                                                        @if($infoBatal)
                                                            <div class="text-[8px] text-stone-500 mt-0.5 text-center leading-tight">
                                                                <span>{{ $infoBatal['bank'] ?? '-' }} {{ $infoBatal['no_rekening'] ?? '' }}</span><br>
                                                                <span>a.n {{ $infoBatal['atas_nama'] ?? '-' }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-2 py-0.5 rounded border border-emerald-300 uppercase inline-block">
                                                        Lunas (Paid)
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Nominal / Subtotal -->
                                            <td class="text-right font-ticket tabular">
                                                @if($isCancelled)
                                                    <span class="line-through text-stone-400 text-[10px] block">Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>
                                                    <span class="text-rose-600 font-extrabold text-[12px] block">-Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>
                                                @else
                                                    <span class="font-extrabold text-emerald-700 text-[12px]">
                                                        Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="6" class="text-right text-[11px] uppercase tracking-wide text-[#6b4a3a]">Subtotal Transaksi Sukses ({{ $monthSuccess }} reservasi)</td>
                                            <td class="text-right font-ticket tabular text-emerald-700 text-[13px]">Rp {{ number_format($monthlyNetRevenue, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" class="text-right text-[11px] uppercase tracking-wide text-[#6b4a3a]">Subtotal Transaksi Dibatalkan ({{ $monthCancelled }} reservasi, refund 100%)</td>
                                            <td class="text-right font-ticket tabular text-rose-600 text-[13px]">-Rp {{ number_format($monthlyRefunded, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr class="total">
                                            <td colspan="6" class="text-right uppercase tracking-widest font-ticket">Total Penerimaan Bersih Periode {{ $monthYear }}</td>
                                            <td class="text-right font-ticket tabular">Rp {{ number_format($monthlyNetRevenue, 0, ',', '.') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <p class="text-[10px] text-[#8a5a44] leading-relaxed">
                                * Transaksi yang dibatalkan telah dikembalikan 100% kepada tamu sehingga tidak dihitung sebagai pendapatan.
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="card-clean relative overflow-hidden rounded-[1.75rem] p-12 text-center text-[#8a5a44]">
                        <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                        <div class="relative space-y-3">
                            <div class="relative w-20 h-20 mx-auto flex items-center justify-center">
                                <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d] animate-spin-mid" aria-hidden="true"></span>
                                <span class="w-12 h-12 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </span>
                            </div>
                            <p class="text-sm italic">Belum ada data transaksi pendapatan ataupun pembatalan yang terekam di database.</p>
                        </div>
                    </div>
                @endforelse

                {{-- TANDA TANGAN & PENGESAHAN DOKUMEN --}}
                <div class="pdf-header hidden pt-8 pb-4 mt-6 border-t border-stone-200">
                    <div class="grid grid-cols-2 text-center text-xs text-stone-800">
                        <div>
                            <p class="font-medium text-stone-500 mb-16">Mengetahui,<br><strong class="text-stone-900">General Manager Kampoeng Ulin</strong></p>
                            <p class="font-bold border-b border-stone-800 inline-block px-8 pb-1">( __________________________ )</p>
                        </div>
                        <div>
                            <p class="font-medium text-stone-500 mb-16">Cikidang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br><strong class="text-stone-900">Finance & Accounting Staff</strong></p>
                            <p class="font-bold border-b border-stone-800 inline-block px-8 pb-1">( {{ auth()->user()->name ?? 'Administrator' }} )</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="tumpal-bawah mt-2 rounded-b-full opacity-90" aria-hidden="true"></div>
        </main>
    </div>

    <script>
        // ===== Angka KPI menghitung naik =====
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce) return;
            document.querySelectorAll('[data-count]').forEach(function (el) {
                var target = parseFloat(el.dataset.count) || 0;
                var dec = parseInt(el.dataset.decimals || '0', 10);
                var useFmt = el.dataset.format === 'num';
                if (target <= 0) return;
                function fmt(v) {
                    return useFmt ? Math.round(v).toLocaleString('id-ID') : v.toFixed(dec).replace('.', ',');
                }
                el.textContent = fmt(0);
                var dur = 1300, start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var p = Math.min((ts - start) / dur, 1);
                    el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                }
                setTimeout(function () { requestAnimationFrame(step); }, 450);
            });
        })();

        // ===== Grafik Chart.js bertema Kampoeng Ulin =====
        @if($totalAll > 0)
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            var D = {!! json_encode($chartData) !!};
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var C = { tua: '#4a1f10', coklat: '#6b2a14', karamel: '#c97b3d', emas: '#e9a867', bata: '#8b2611', rose: '#e11d48', hijau: '#059669', teks: '#6b4a3a', garis: 'rgba(74,31,16,0.10)' };
            var rp = function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); };
            var compact = function (v) { return new Intl.NumberFormat('id-ID', { notation: 'compact', maximumFractionDigits: 1 }).format(v); };

            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.font.size = 11;
            Chart.defaults.color = C.teks;
            Chart.defaults.animation = reduce ? false : { duration: 1300, easing: 'easeOutQuart' };
            Chart.defaults.plugins.tooltip.backgroundColor = C.tua;
            Chart.defaults.plugins.tooltip.titleColor = C.emas;
            Chart.defaults.plugins.tooltip.bodyColor = '#f7ecd9';
            Chart.defaults.plugins.tooltip.borderColor = C.karamel;
            Chart.defaults.plugins.tooltip.borderWidth = 1;
            Chart.defaults.plugins.tooltip.padding = 10;
            Chart.defaults.plugins.tooltip.cornerRadius = 12;

            function grad(ctx, a, b) {
                var g = ctx.createLinearGradient(0, 0, 0, 300);
                g.addColorStop(0, a); g.addColorStop(1, b);
                return g;
            }

            // 1. Pendapatan vs Refund per bulan
            var cm = document.getElementById('chartMonthly');
            if (cm) {
                var ctx1 = cm.getContext('2d');
                new Chart(cm, {
                    type: 'bar',
                    data: {
                        labels: D.labels,
                        datasets: [
                            { label: 'Pendapatan', data: D.revenue, backgroundColor: grad(ctx1, C.karamel, C.tua), borderRadius: 10, borderSkipped: false, maxBarThickness: 46 },
                            { label: 'Refund', data: D.refund, backgroundColor: grad(ctx1, '#fb7185', C.bata), borderRadius: 10, borderSkipped: false, maxBarThickness: 46 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'rectRounded', boxWidth: 10, padding: 16 } },
                            tooltip: { callbacks: { label: function (c) { return ' ' + c.dataset.label + ': ' + rp(c.parsed.y); } } }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, grid: { color: C.garis }, border: { display: false }, ticks: { callback: function (v) { return compact(v); } } }
                        }
                    }
                });
            }

            // 2. Komposisi status (donat) + total di tengah
            var cs = document.getElementById('chartStatus');
            if (cs) {
                var total = D.status.data.reduce(function (a, b) { return a + b; }, 0);
                var centerText = {
                    id: 'centerText',
                    afterDraw: function (chart) {
                        var c = chart.ctx, a = chart.chartArea;
                        var x = (a.left + a.right) / 2, y = (a.top + a.bottom) / 2;
                        c.save();
                        c.textAlign = 'center'; c.textBaseline = 'middle';
                        c.fillStyle = C.tua; c.font = "800 30px 'Barlow Condensed', sans-serif";
                        c.fillText(total, x, y - 6);
                        c.fillStyle = C.teks; c.font = "600 10px 'Plus Jakarta Sans', sans-serif";
                        c.fillText('TRANSAKSI', x, y + 16);
                        c.restore();
                    }
                };
                new Chart(cs, {
                    type: 'doughnut',
                    data: {
                        labels: D.status.labels,
                        datasets: [{ data: D.status.data, backgroundColor: [C.karamel, C.hijau, C.tua, C.rose], borderColor: '#fbf4e6', borderWidth: 4, hoverOffset: 10 }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false, cutout: '68%',
                        plugins: {
                            legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } },
                            tooltip: { callbacks: { label: function (c) { var p = total ? Math.round(c.parsed / total * 100) : 0; return ' ' + c.label + ': ' + c.parsed + ' (' + p + '%)'; } } }
                        }
                    },
                    plugins: [centerText]
                });
            }

            // 3. Villa terlaris (batang horizontal)
            var cv = document.getElementById('chartVilla');
            if (cv) {
                var ctx3 = cv.getContext('2d');
                var gH = ctx3.createLinearGradient(0, 0, 400, 0);
                gH.addColorStop(0, C.tua); gH.addColorStop(1, C.karamel);
                new Chart(cv, {
                    type: 'bar',
                    data: { labels: D.villas.labels, datasets: [{ label: 'Pendapatan', data: D.villas.data, backgroundColor: gH, borderRadius: 10, borderSkipped: false, maxBarThickness: 26 }] },
                    options: {
                        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return ' ' + rp(c.parsed.x); } } } },
                        scales: {
                            x: { beginAtZero: true, grid: { color: C.garis }, border: { display: false }, ticks: { callback: function (v) { return compact(v); } } },
                            y: { grid: { display: false } }
                        }
                    }
                });
            }

            // 4. Tren jumlah transaksi (garis)
            var cc = document.getElementById('chartCount');
            if (cc) {
                var ctx4 = cc.getContext('2d');
                var gA = ctx4.createLinearGradient(0, 0, 0, 280); gA.addColorStop(0, 'rgba(201,123,61,.45)'); gA.addColorStop(1, 'rgba(201,123,61,0)');
                var gB = ctx4.createLinearGradient(0, 0, 0, 280); gB.addColorStop(0, 'rgba(225,29,72,.30)'); gB.addColorStop(1, 'rgba(225,29,72,0)');
                new Chart(cc, {
                    type: 'line',
                    data: {
                        labels: D.labels,
                        datasets: [
                            { label: 'Sukses', data: D.success, borderColor: C.karamel, backgroundColor: gA, fill: true, tension: .4, borderWidth: 3, pointRadius: 5, pointHoverRadius: 7, pointBackgroundColor: '#fbf4e6', pointBorderColor: C.karamel, pointBorderWidth: 2 },
                            { label: 'Dibatalkan', data: D.cancelled, borderColor: C.rose, backgroundColor: gB, fill: true, tension: .4, borderWidth: 3, pointRadius: 5, pointHoverRadius: 7, pointBackgroundColor: '#fbf4e6', pointBorderColor: C.rose, pointBorderWidth: 2 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, grid: { color: C.garis }, border: { display: false }, ticks: { precision: 0 } }
                        }
                    }
                });
            }
        });
        @endif
    </script>
</body>
</html>