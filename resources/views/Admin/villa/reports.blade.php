<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendapatan & Pembatalan - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- CDN html2pdf.js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1f2937;
        }
        .font-ticket { font-family: 'Space Grotesk', sans-serif; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(15, 56, 67, 0.05);
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .header-card-custom {
            background: linear-gradient(135deg, #0F3843 0%, #18414D 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 25px -5px rgba(15, 56, 67, 0.2);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.15) 1.5px, transparent 1.5px);
            background-size: 16px 16px;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(15, 56, 67, 0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(15, 56, 67, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(15, 56, 67, 0.35); }

        [x-cloak] { display: none !important; }

        /* KELAS KHUSUS RENDERING PDF AGAR MUAT PENUH & TIDAK KOSONG */
        .rendering-pdf {
            background: #ffffff !important;
            padding: 20px !important;
            box-shadow: none !important;
            border: none !important;
        }
        .rendering-pdf .no-export {
            display: none !important;
        }
        .rendering-pdf .pdf-header {
            display: block !important;
        }
        .rendering-pdf .overflow-x-auto {
            overflow: visible !important;
        }
        .rendering-pdf table {
            width: 100% !important;
            table-layout: fixed !important;
        }
        .rendering-pdf th, 
        .rendering-pdf td {
            word-break: break-word !important;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-stone-800 m-0 p-0" 
      x-data="{ 
          sidebarOpen: false, 
          isDownloading: false,
          downloadReportPdf(elementId, filename) {
              this.isDownloading = true;
              const element = document.getElementById(elementId);
              
              if (!element) {
                  alert('Konten laporan tidak ditemukan!');
                  this.isDownloading = false;
                  return;
              }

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
                      this.isDownloading = false;
                  }).catch((err) => {
                      console.error('Download PDF Error:', err);
                      element.classList.remove('rendering-pdf');
                      this.isDownloading = false;
                      alert('Gagal mendownload PDF. Silakan coba kembali.');
                  });
              }, 300);
          }
      }">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-6 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-[#0F3843] font-ticket">Admin <span class="text-[#F09A37]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl text-white transition shadow-xs cursor-pointer flex items-center gap-1.5 text-xs font-bold" style="background-color: #0F3843;">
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
        <main class="flex-1 flex flex-col gap-6 w-full z-20 py-1 min-w-0 pr-0 lg:pr-2">
            
            {{-- 🌟 HEADER SECTION --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl pointer-events-none"></div>

                <div class="flex flex-col gap-1.5 relative z-10">
                    <div class="flex items-center gap-2">
                        <span class="bg-[#FFA842] text-stone-900 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Keuangan & Akuntansi</span>
                    </div>
                    <h1 class="text-xl sm:text-3xl font-extrabold text-white tracking-tight font-ticket">Laporan Pendapatan & Pembatalan</h1>
                    <p class="text-xs sm:text-sm font-medium text-slate-200">
                        Rekapitulasi pendapatan sewa villa dan pencatatan pengembalian dana pembatalan (refund 100%) terpusat per bulan.
                    </p>
                </div>

                {{-- Tombol Download Semua Laporan Sekaligus --}}
                <button @click="downloadReportPdf('laporan-semua-container', 'Laporan-Keuangan-Semua-Bulan-Kampoeng-Ulin')" 
                        :disabled="isDownloading"
                        class="w-full sm:w-auto hover:bg-amber-50 text-[#0F3843] px-5 py-3 rounded-2xl font-extrabold text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer font-ticket border border-amber-200 disabled:opacity-50" 
                        style="background-color: #FFA842;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span x-text="isDownloading ? 'Sedang Mengunduh...' : 'Download Semua Laporan (PDF)'"></span>
                </button>
            </div>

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
            @endphp

            {{-- Kartu Ringkasan Total Pendapatan & Pengembalian Dana --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Pendapatan Bersih -->
                <div class="card-clean p-6 text-white rounded-3xl flex flex-col justify-between shadow-xs border-0 relative overflow-hidden" style="background-color: #0F3843;">
                    <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/5 rounded-full blur-lg pointer-events-none"></div>
                    <div class="flex items-center justify-between relative z-10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-300">Pendapatan Bersih (Net)</p>
                        <span class="p-2 rounded-xl bg-white/10 text-[#FFA842]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold mt-3 font-ticket text-[#FFA842] relative z-10">Rp {{ number_format($totalActiveRevenue, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-slate-300 mt-1 relative z-10">Dari {{ $totalSuccessCount }} reservasi aktif sukses</span>
                </div>

                <!-- Total Reservasi Selesai -->
                <div class="card-clean p-6 bg-white rounded-3xl flex flex-col justify-between shadow-xs border border-stone-200">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Total Transaksi Masuk</p>
                        <span class="p-2 rounded-xl text-[#0F3843]" style="background-color: #FFF2E5;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#0F3843] mt-3 font-ticket">{{ $reservations->count() }} <span class="text-xs text-stone-500 font-sans font-medium">Reservasi</span></p>
                    <span class="text-[10px] text-emerald-600 font-bold mt-1">{{ $totalSuccessCount }} Sukses &bull; {{ $totalCancelledCount }} Dibatalkan</span>
                </div>

                <!-- Total Beban Refund (100%) -->
                <div class="card-clean p-6 bg-white rounded-3xl flex flex-col justify-between shadow-xs border border-rose-100">
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-rose-500">Dana Dikembalikan (Refund)</p>
                        <span class="p-2 rounded-xl bg-rose-50 text-rose-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H4m0 0l3-3m-3 3l3 3m5 4v1a3 3 0 003 3h6a3 3 0 003-3V7a3 3 0 00-3-3h-6a3 3 0 00-3 3v1"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-rose-700 mt-3 font-ticket">Rp {{ number_format($totalRefunded, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-stone-400 mt-1">{{ $totalCancelledCount }} Pengajuan pembatalan (100%)</span>
                </div>
            </div>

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
                            <span class="text-sm font-black text-[#0F3843]">LAPORAN KEUANGAN VILLA</span>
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
                    @endphp

                    <div id="{{ $monthIdTag }}" class="card-clean rounded-3xl shadow-xs p-5 sm:p-7 bg-white border border-stone-200 space-y-5">
                        
                        {{-- KOP KHUSUS SAAT DOWNLOAD BULAN INI --}}
                        <div class="pdf-header hidden border-b-2 border-stone-800 pb-4 mb-4">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('images/logoKUC.jpg') }}" crossorigin="anonymous" alt="Logo Kampoeng Ulin" class="w-14 h-14 object-cover rounded-xl border border-stone-300">
                                    <div>
                                        <h2 class="text-base font-extrabold text-stone-900 uppercase">KAMPOENG ULIN CIKIDANG</h2>
                                        <p class="text-xs text-stone-600">Laporan Rekapitulasi Pendapatan & Pembatalan Bulanan</p>
                                        <p class="text-[10px] font-bold text-[#0F3843]">Periode: {{ strtoupper($monthYear) }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] font-bold text-stone-500 block">Penerimaan Bersih Bulan Ini:</span>
                                    <span class="text-base font-black text-emerald-700">Rp {{ number_format($monthlyNetRevenue, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Header Bulan + Tombol Download Bulanan --}}
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-4 border-b border-stone-200 gap-3">
                            <div>
                                <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-lg uppercase tracking-wider" style="background-color: #FFF2E5; color: #0F3843; border: 1px solid rgba(240, 154, 55, 0.3);">Rekapitulasi Bulanan</span>
                                <h2 class="text-lg sm:text-xl font-extrabold text-[#0F3843] mt-1 font-ticket">Bulan: {{ $monthYear }}</h2>
                            </div>
                            <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                                <div class="text-right">
                                    <span class="text-[11px] text-stone-400 font-semibold block">Pendapatan Bersih:</span>
                                    <span class="text-base sm:text-lg font-black text-emerald-600 font-ticket">Rp {{ number_format($monthlyNetRevenue, 0, ',', '.') }}</span>
                                    @if($monthlyRefunded > 0)
                                        <span class="text-[10px] text-rose-600 block font-medium">(Refund: -Rp {{ number_format($monthlyRefunded, 0, ',', '.') }})</span>
                                    @endif
                                </div>
                                
                                {{-- Tombol Download PDF Bulanan --}}
                                <button @click="downloadReportPdf('{{ $monthIdTag }}', 'Laporan-Bulan-{{ Str::slug($monthYear) }}')" 
                                        :disabled="isDownloading"
                                        class="no-export text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer shrink-0 hover:opacity-90 disabled:opacity-50" 
                                        style="background-color: #0F3843;">
                                    <svg class="w-3.5 h-3.5 text-[#FFA842]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span x-text="isDownloading ? 'Mengunduh...' : 'Download Bulan Ini (PDF)'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- TABEL SATU BULAN PENUH (SELURUH TRANSAKSI & PEMBATALAN) --}}
                        <div class="overflow-x-auto custom-scrollbar rounded-2xl border border-stone-200 bg-white">
                            <table class="w-full text-left border-collapse text-xs">
                                <colgroup>
                                    <col style="width: 15%;">
                                    <col style="width: 14%;">
                                    <col style="width: 19%;">
                                    <col style="width: 18%;">
                                    <col style="width: 20%;">
                                    <col style="width: 14%;">
                                </colgroup>
                                <thead>
                                    <tr class="text-[#0F3843] font-bold uppercase text-[10px] tracking-wider border-b border-stone-200 font-ticket" style="background-color: #FFF2E5;">
                                        <th class="py-3 px-3">Tanggal</th>
                                        <th class="py-3 px-3">Kode Booking</th>
                                        <th class="py-3 px-3">Nama Tamu</th>
                                        <th class="py-3 px-3">Unit Villa</th>
                                        <th class="py-3 px-3 text-center">Status Transaksi</th>
                                        <th class="py-3 px-3 text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100 font-medium text-stone-700">
                                    @foreach($itemsInMonth as $item)
                                        @php
                                            $rawCode = $item->booking_code ?? $item->code ?? ('RES-' . str_pad($item->id, 5, '0', STR_PAD_LEFT));
                                            $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                                            $isCancelled = ($item->status === 'cancelled');
                                            $infoBatal = $isCancelled && !empty($item->pembatalan) 
                                                ? (is_array($item->pembatalan) ? $item->pembatalan : json_decode($item->pembatalan, true)) 
                                                : null;
                                        @endphp
                                    <tr class="hover:bg-stone-50/80 transition {{ $isCancelled ? 'bg-rose-50/30' : '' }}">
                                        <!-- Tanggal Transaksi -->
                                        <td class="py-3.5 px-3 text-stone-500 align-top text-[11px]">
                                            {{ Carbon::parse($item->created_at)->translatedFormat('d M Y, H:i') }}
                                        </td>

                                        <!-- Kode Booking -->
                                        <td class="py-3.5 px-3 align-top">
                                            <span class="font-mono font-bold px-1.5 py-0.5 rounded text-[10px] inline-block {{ $isCancelled ? 'text-rose-700 bg-rose-100 border border-rose-200' : 'text-[#0F3843] bg-[#FFF2E5] border border-amber-200' }}">
                                                {{ $kodeBooking }}
                                            </span>
                                        </td>

                                        <!-- Tamu -->
                                        <td class="py-3.5 px-3 font-bold text-stone-900 align-top text-[11px] truncate" title="{{ $item->guest_name }}">
                                            {{ $item->guest_name }}
                                        </td>

                                        <!-- Unit Villa -->
                                        <td class="py-3.5 px-3 font-bold text-[#0F3843] align-top text-[11px]">
                                            {{ $item->villa_name }}
                                        </td>

                                        <!-- Status & Info Pembatalan Jika Ada -->
                                        <td class="py-3.5 px-3 text-center align-top">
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
                                        <td class="py-3.5 px-3 text-right font-ticket align-top">
                                            @if($isCancelled)
                                                <span class="line-through text-stone-400 text-[10px] block">Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>
                                                <span class="text-rose-600 font-extrabold text-[11px] block">-Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>
                                            @else
                                                <span class="font-extrabold text-emerald-600 text-[11px]">
                                                    Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                @empty
                    <div class="card-clean rounded-3xl p-12 text-center text-stone-400 bg-white border border-stone-200">
                        <p class="text-sm italic">Belum ada data transaksi pendapatan ataupun pembatalan yang terekam di database.</p>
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

        </main>
    </div>

</body>
</html>