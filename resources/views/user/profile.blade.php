<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Kampoeng Ulin Cikidang</title>
    
    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- CDN html2pdf.js (Auto-Download PDF) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
            color: #1f2937;
            min-height: 100vh;
        }
        .font-ticket { font-family: 'Space Grotesk', sans-serif; }

        .app-container {
            background: #ffffff;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08);
            border-radius: 2.5rem;
            border: 1px solid rgba(229, 231, 235, 0.8);
        }

        .menu-item {
            transition: all 0.2s ease;
        }
        .menu-item:hover {
            background-color: #fcf6f2;
            color: #ea580c;
        }

        .pattern-bg {
            background-image: radial-gradient(#ea580c 0.75px, transparent 0.75px);
            background-size: 16px 16px;
            opacity: 0.04;
        }
    </style>
</head>
<body class="w-full flex flex-col items-center overflow-x-hidden py-4 md:py-10 pb-16 px-4"
    x-data="{ 
        activeModal: null, 
        showTicketsModal: false,
        showHistoryModal: false,
        photoPreview: null,
        removePhoto: false,
        isDownloading: false,
        selectedReviewReservationId: null,
        selectedReviewVillaId: null,
        selectedReviewVillaName: '',
        rating: 5,
        reviewComment: '',
        openReviewModal(reservationId, villaId, villaName) {
            this.selectedReviewReservationId = reservationId;
            this.selectedReviewVillaId = villaId;
            this.selectedReviewVillaName = villaName;
            this.rating = 5;
            this.reviewComment = '';
            this.activeModal = 'reviewModal';
        },
        handlePhotoChange(e) {
            const file = e.target.files[0];
            if (file) {
                this.removePhoto = false;
                const reader = new FileReader();
                reader.onload = (e) => { this.photoPreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        },
        downloadPdfDirect(elementId, filename) {
            this.isDownloading = true;
            const originalElement = document.getElementById(elementId);
            
            if (!originalElement) {
                alert('Elemen nota tidak ditemukan!');
                this.isDownloading = false;
                return;
            }

            const clone = originalElement.cloneNode(true);
            
            clone.style.display = 'block';
            clone.style.visibility = 'visible';
            clone.style.opacity = '1';
            clone.style.position = 'fixed';
            clone.style.left = '-9999px';
            clone.style.top = '0';
            clone.style.width = '600px'; 
            clone.style.height = 'auto';
            clone.style.backgroundColor = '#ffffff';
            
            const allChildren = clone.querySelectorAll('*');
            allChildren.forEach(child => {
                child.style.visibility = 'visible';
                if (child.style.display === 'none') {
                    child.style.display = 'block';
                }
            });

            document.body.appendChild(clone);

            const opt = {
                margin:       [10, 10, 10, 10],
                filename:     filename + '.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { 
                    scale: 2, 
                    useCORS: true,
                    logging: false,
                    scrollY: 0,
                    scrollX: 0
                },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            const images = clone.getElementsByTagName('img');
            const promises = Array.from(images).map(img => {
                if (img.complete) return Promise.resolve();
                return new Promise(resolve => {
                    img.onload = resolve;
                    img.onerror = resolve;
                });
            });

            Promise.all(promises).then(() => {
                setTimeout(() => {
                    html2pdf().set(opt).from(clone).save().then(() => {
                        if (document.body.contains(clone)) document.body.removeChild(clone);
                        this.isDownloading = false;
                    }).catch((err) => {
                        console.error(err);
                        if (document.body.contains(clone)) document.body.removeChild(clone);
                        this.isDownloading = false;
                    });
                }, 300);
            });
        }
    }">

    <!-- WRAPPER UTAMA -->
    <div class="w-full max-w-5xl app-container overflow-hidden relative grid grid-cols-1 md:grid-cols-3 gap-6 p-6 md:p-8 my-auto">
        
        @php
            $userReservations = method_exists(auth()->user(), 'reservasiVillas') 
                ? auth()->user()->reservasiVillas()->latest()->get() 
                : (isset($reservations) ? $reservations : collect());

            $now = \Carbon\Carbon::now();

            $activeTickets = $userReservations->filter(function($res) use ($now) {
                $statusValid = in_array(strtolower($res->status), ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in', 'pending']);
                $checkOutDate = \Carbon\Carbon::parse($res->check_out)->endOfDay();
                $isNotExpired = $now->lte($checkOutDate);

                return $statusValid && $isNotExpired;
            });

            $historyTickets = $userReservations->filter(function($item) use ($now) {
                $statusLower = strtolower($item->status);
                $isCompletedStatus = in_array($statusLower, ['completed', 'checked_out', 'cancelled', 'expire', 'deny', 'failed']);
                $checkOutDate = \Carbon\Carbon::parse($item->check_out)->endOfDay();
                $isExpired = $now->gt($checkOutDate);

                return $isCompletedStatus || $isExpired;
            });
        @endphp

        <!-- KOLOM 1: PROFIL & MENU PENGATURAN DI KIRI -->
        <div class="md:col-span-1 flex flex-col justify-between space-y-6 border-b md:border-b-0 md:border-r border-stone-200 pb-6 md:pb-0 md:pr-6 relative">
            <div class="absolute inset-0 pattern-bg pointer-events-none"></div>
            
            <div class="space-y-5 relative z-10">
                <!-- TOP NAVIGASI -->
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('home') }}" class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 flex items-center justify-center transition shadow-xs">
                        <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <h1 class="text-base font-extrabold text-stone-900 tracking-wide font-ticket">User Profile</h1>
                    <button @click="activeModal = 'editProfile'" class="w-9 h-9 rounded-full bg-stone-100 hover:bg-orange-100 hover:text-orange-600 flex items-center justify-center transition shadow-xs cursor-pointer group" title="Edit Profile">
                        <svg class="w-5 h-5 text-stone-800 group-hover:text-orange-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </div>

                <!-- FOTO & INFO UTAMA DENGAN BADGE VIP -->
                <div class="flex flex-col items-center text-center space-y-3 pt-1">
                    <div class="relative">
                        <div class="w-24 h-24 rounded-full border-4 border-orange-100 shadow-lg flex items-center justify-center text-2xl font-extrabold text-stone-700 uppercase overflow-hidden shrink-0 bg-stone-100">
                            @if(auth()->user()->poto_profile)
                                <img src="{{ asset('storage/' . auth()->user()->poto_profile) }}" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                            @else
                                {{ substr(auth()->user()->name, 0, 2) }}
                            @endif
                        </div>
                        <span class="absolute bottom-0 right-0 bg-orange-600 text-white p-1 rounded-full shadow-md border-2 border-white" title="Verified Member">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                    </div>

                    <div class="space-y-1">
                        <h2 class="text-base font-bold text-stone-900 tracking-tight">{{ auth()->user()->name }}</h2>
                        <p class="text-xs text-stone-400 font-medium break-all">{{ auth()->user()->email }}</p>
                        <div class="inline-flex items-center gap-1 bg-orange-50 text-orange-700 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-orange-200 mt-1">
                            <span>⭐ Member Kampoeng Ulin</span>
                        </div>
                    </div>
                </div>

                <!-- MINI STATS WIDGET -->
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <div class="bg-stone-50 border border-stone-200/80 p-2.5 rounded-2xl text-center shadow-2xs">
                        <span class="block text-base font-black text-orange-600 font-ticket">{{ $activeTickets->count() }}</span>
                        <span class="text-[10px] font-semibold text-stone-500 uppercase tracking-wider">Aktif Booking</span>
                    </div>
                    <div class="bg-stone-50 border border-stone-200/80 p-2.5 rounded-2xl text-center shadow-2xs">
                        <span class="block text-base font-black text-stone-800 font-ticket">{{ $historyTickets->count() }}</span>
                        <span class="text-[10px] font-semibold text-stone-500 uppercase tracking-wider">Riwayat Selesai</span>
                    </div>
                </div>
            </div>

            <!-- LIST MENU PENGATURAN & INFORMASI DI BAWAHNYA -->
            <div class="space-y-1 pt-3 border-t border-stone-100 relative z-10">
                
                <!-- Detail Profile -->
                <div @click="activeModal = 'detailProfile'" class="menu-item flex items-center justify-between py-2 px-2.5 rounded-xl cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-stone-100 flex items-center justify-center text-stone-700 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-stone-800">Detail Profile</span>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Bukti Booking & Nota Villa Aktif -->
                <div @click="activeModal = 'activeTicketsModal'" class="menu-item flex items-center justify-between py-2 px-2.5 rounded-xl cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-stone-800">Booking & Nota Villa</span>
                            @if($activeTickets->count() > 0)
                                <span class="bg-orange-100 text-orange-700 text-[10px] font-bold px-1.5 py-0.2 rounded-full">{{ $activeTickets->count() }}</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Riwayat Pesanan -->
                <div @click="activeModal = 'historyModal'" class="menu-item flex items-center justify-between py-2 px-2.5 rounded-xl cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-stone-100 flex items-center justify-center text-stone-700 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-stone-800">Riwayat Pesanan</span>
                            @if($historyTickets->count() > 0)
                                <span class="bg-stone-200 text-stone-700 text-[10px] font-bold px-1.5 py-0.2 rounded-full">{{ $historyTickets->count() }}</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Free Pass -->
                <div @click="alert('Status Tiket Masuk Kawasan Anda Otomatis Bebas Biaya Jika Punya Booking Villa Aktif.')" class="menu-item flex items-center justify-between py-2 px-2.5 rounded-xl cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-stone-800">Status Free Pass</span>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Change Password -->
                <div @click="activeModal = 'changePassword'" class="menu-item flex items-center justify-between py-2 px-2.5 rounded-xl cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-stone-100 flex items-center justify-center text-stone-700 shadow-2xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-stone-800">Change Password</span>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Log out -->
                <form action="{{ route('logout') }}" method="POST" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full menu-item flex items-center justify-between py-2 px-2.5 rounded-xl text-rose-600 font-semibold cursor-pointer text-left">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-600 shadow-2xs">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </div>
                            <span class="text-xs font-bold">Log out</span>
                        </div>
                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM 2 & 3: TAMPILAN UTAMA KANAN (NOTA AKTIF) -->
        <div class="md:col-span-2 space-y-4">
            
            <!-- BANNER INFORMASI MINI (HIJAU STABILO) -->
            <div class="bg-gradient-to-r from-lime-500 to-emerald-600 p-4 rounded-2xl text-stone-900 shadow-md flex items-center justify-between relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/20 rounded-full blur-xl pointer-events-none"></div>
                <div class="space-y-1 relative z-10">
                    <span class="bg-stone-900/10 text-stone-900 text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider">Fasilitas Eksklusif</span>
                    <h3 class="font-bold text-sm text-stone-900">Nikmati Liburan Nyaman di Kampoeng Ulin Cikidang</h3>
                    <p class="text-[11px] text-stone-800">Setiap booking villa aktif berhak mendapatkan akses Free Pass kawasan wisata.</p>
                </div>
                <div class="hidden sm:flex w-10 h-10 rounded-xl bg-stone-900/10 items-center justify-center shrink-0 relative z-10 backdrop-blur-xs">
                    <svg class="w-6 h-6 text-stone-900" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
            </div>

            <div class="flex items-center justify-between px-1 pt-1">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-stone-700">Nota & Rincian Pesanan Villa Aktif</h3>
                <span class="text-[11px] font-medium text-orange-600 bg-orange-50 px-2.5 py-0.5 rounded-full border border-orange-200">Siap Check-In</span>
            </div>

            <div class="grid grid-cols-1 gap-5">
                @forelse($activeTickets as $reservation)
                    @php
                        $statusLower = strtolower($reservation->status);
                        $isPaid = in_array($statusLower, ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in']);
                        
                        $checkInDate = \Carbon\Carbon::parse($reservation->check_in);
                        $checkOutDate = \Carbon\Carbon::parse($reservation->check_out);
                        $bookingDate = \Carbon\Carbon::parse($reservation->created_at);
                        $paymentDate = $reservation->updated_at ? \Carbon\Carbon::parse($reservation->updated_at) : null;
                        
                        $durasiMalam = $checkInDate->diffInDays($checkOutDate);
                        if ($durasiMalam <= 0) $durasiMalam = 1;

                        $totalHarga = $reservation->total_harga ?? $reservation->total_price ?? 0;
                        
                        $rawCode = $reservation->booking_code ?? $reservation->code ?? ('RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT));
                        $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                        
                        $villaObj = $reservation->villa ?? $reservation->katalogVilla ?? null;
                        $namaVilla = $villaObj->name ?? $villaObj->nama_villa ?? 'Villa Cicalobak';
                        $kapasitasVilla = $reservation->kapasitas ?? $villaObj->capacity ?? $villaObj->kapasitas ?? 'Standar';
                        
                        $qrData = "VILLA-{$kodeBooking}-" . auth()->id();
                        $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($qrData);
                    @endphp
                    
                    <div class="bg-stone-50/80 p-5 rounded-2xl border border-stone-200 shadow-sm space-y-4">
                        
                        <!-- AREA NOTA LENGKAP -->
                        <div id="nota-pdf-{{ $reservation->id }}" class="bg-white p-6 rounded-xl space-y-4 text-black border border-stone-200 shadow-sm">
                            
                            <!-- KOP NOTA DENGAN LOGO -->
                            <div class="flex items-center justify-between border-b-2 border-stone-200 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-stone-200 shrink-0 bg-stone-50 flex items-center justify-center">
                                        <img src="{{ asset('images/logoKUC.jpg') }}" crossorigin="anonymous" alt="Logo Kampoeng Ulin Cikidang" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-[11px] tracking-widest text-orange-600 uppercase" style="color: #ea580c !important;">KAMPOENG ULIN CIKIDANG</h4>
                                        <h2 class="text-sm font-extrabold text-stone-900" style="color: #111827 !important;">NOTA RESERVASI VILLA</h2>
                                        <p class="text-[9px] text-stone-500 mt-0.5" style="color: #6b7280 !important;">Kawasan Wisata & Penginapan Alam Cikidang</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-mono font-bold text-xs text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-200 inline-block" style="color: #1d4ed8 !important; background-color: #eff6ff !important;">
                                        {{ $kodeBooking }}
                                    </span>
                                    <div class="mt-2">
                                        @if($isPaid)
                                            <span class="bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-emerald-300 uppercase inline-block" style="background-color: #d1fae5 !important; color: #065f46 !important;">LUNAS (PAID)</span>
                                        @else
                                            <span class="bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-amber-300 uppercase inline-block" style="background-color: #fef3c7 !important; color: #92400e !important;">PENDING</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- INFORMASI PEMESAN & WAKTU -->
                            <div class="grid grid-cols-2 gap-4 text-xs bg-stone-50 p-3 rounded-lg border border-stone-100" style="background-color: #fafaf9 !important; border-color: #f5f5f4 !important;">
                                <div class="space-y-1">
                                    <p class="text-stone-400 text-[10px] uppercase font-bold" style="color: #a8a29e !important;">Data Pemesan</p>
                                    <p class="font-bold text-stone-900" style="color: #1c1917 !important;">{{ auth()->user()->name }}</p>
                                    <p class="text-stone-600" style="color: #57534e !important;">{{ auth()->user()->email }}</p>
                                    <p class="text-stone-600" style="color: #57534e !important;">{{ auth()->user()->phone_number ?? '-' }}</p>
                                </div>
                                <div class="space-y-1 text-right">
                                    <p class="text-stone-400 text-[10px] uppercase font-bold" style="color: #a8a29e !important;">Detail Waktu</p>
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Dipesan:</span> {{ $bookingDate->translatedFormat('d M Y H:i') }}</p>
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Check-In:</span> {{ $checkInDate->translatedFormat('d M Y') }}</p>
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Check-Out:</span> {{ $checkOutDate->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>

                            <!-- TABEL RINCIAN ITEM / PESANAN VILLA -->
                            <div class="space-y-2">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-stone-700" style="color: #44403c !important;">Rincian Item Sewa</p>
                                <div class="border border-stone-200 rounded-lg overflow-hidden">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead>
                                            <tr class="bg-stone-100 text-stone-700 border-b border-stone-200" style="background-color: #f5f5f4 !important; color: #44403c !important;">
                                                <th class="p-2.5 font-bold">Deskripsi Unit / Layanan</th>
                                                <th class="p-2.5 font-bold text-center">Durasi</th>
                                                <th class="p-2.5 font-bold text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-100">
                                            <tr>
                                                <td class="p-2.5 align-top">
                                                    <span class="font-bold text-stone-900 block" style="color: #111827 !important;">Sewa Unit: {{ $namaVilla }}</span>
                                                    <span class="text-[11px] text-stone-500 block" style="color: #78716c !important;">Kapasitas Maksimal: {{ $kapasitasVilla }} Orang</span>
                                                    <span class="text-[10px] text-emerald-600 font-semibold block mt-0.5" style="color: #059669 !important;">✓ Free Pass Masuk Kawasan Wisata</span>
                                                </td>
                                                <td class="p-2.5 text-center align-top text-stone-800" style="color: #292524 !important;">
                                                    {{ $durasiMalam }} Malam
                                                </td>
                                                <td class="p-2.5 text-right align-top font-semibold text-stone-900" style="color: #111827 !important;">
                                                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- RINGKASAN PEMBAYARAN -->
                            <div class="flex justify-end pt-2">
                                <div class="w-full md:w-64 space-y-1.5 text-xs">
                                    <div class="flex justify-between text-stone-600" style="color: #57534e !important;">
                                        <span>Total Sewa Unit:</span>
                                        <span class="font-semibold">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-stone-600 border-b border-stone-200 pb-1.5" style="color: #57534e !important;">
                                        <span>Biaya Layanan & Pajak:</span>
                                        <span class="font-semibold">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-sm font-extrabold text-stone-900 pt-1" style="color: #111827 !important;">
                                        <span>Total Pembayaran:</span>
                                        <span class="text-blue-600" style="color: #2563eb !important;">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-[11px] text-stone-500 pt-0.5" style="color: #78716c !important;">
                                        <span>Waktu Pelunasan:</span>
                                        <span>{{ $isPaid && $paymentDate ? $paymentDate->translatedFormat('d M Y H:i') : 'Belum Lunas' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- QR CODE CHECK-IN & CATATAN KAKI NOTA -->
                            @if($isPaid)
                                <div class="pt-4 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="space-y-1 text-center sm:text-left">
                                        <p class="font-bold text-xs text-stone-800" style="color: #292524 !important;">Instruksi Check-In:</p>
                                        <p class="text-[11px] text-stone-600 max-w-xs" style="color: #57534e !important;">Tunjukkan QR Code di samping kepada petugas resepsionis/pintu gerbang Kampoeng Ulin Cikidang saat kedatangan Anda.</p>
                                    </div>
                                    <div class="bg-white p-2 rounded-xl border border-stone-300 shadow-xs text-center" style="background-color: #ffffff !important;">
                                        <img src="{{ $qrUrl }}" crossorigin="anonymous" alt="QR Code Check-In" class="w-24 h-24 object-contain mx-auto">
                                        <span class="text-[9px] font-mono text-stone-500 block mt-1" style="color: #78716c !important;">SCAN ME</span>
                                    </div>
                                </div>
                            @endif

                            <!-- FOOTER NOTA -->
                            <div class="pt-3 border-t border-dashed border-stone-200 text-center text-[10px] text-stone-400 space-y-0.5" style="color: #a8a29e !important;">
                                <p>Terima kasih telah melakukan reservasi di Kampoeng Ulin Cikidang.</p>
                                <p>Nota ini sah dan dicetak secara elektronik oleh sistem.</p>
                            </div>

                        </div>

                        <!-- TOMBOL AKSI UNDUH PDF / BAYAR -->
                        <div class="pt-1 flex items-center justify-end">
                            @if($isPaid)
                                <button @click="downloadPdfDirect('nota-pdf-{{ $reservation->id }}', 'Nota-Booking-{{ $kodeBooking }}')" 
                                        :disabled="isDownloading"
                                        class="w-full bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm inline-flex items-center justify-center gap-1.5 transition cursor-pointer disabled:opacity-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span x-text="isDownloading ? 'Mengunduh Dokumen Nota...' : 'Unduh Nota Resmi (PDF)'"></span>
                                </button>
                            @else
                                <a href="{{ route('reservasi.payment', $reservation->id) }}" class="w-full text-center bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm">Selesaikan Pembayaran Sekarang</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-stone-50 p-10 rounded-2xl border border-stone-200 text-center space-y-3">
                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center mx-auto shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-stone-800">Belum ada booking villa aktif</p>
                            <p class="text-[11px] text-stone-400 mt-0.5">Pesan villa impian Anda sekarang untuk menikmati liburan di Cikidang.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- MODAL DETAIL PROFILE -->
    <div x-show="activeModal === 'detailProfile'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-sm rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Informasi Detail Profil</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

            <div class="flex flex-col items-center space-y-3 py-2">
                <div class="w-20 h-20 rounded-full border-2 border-orange-200 shadow flex items-center justify-center text-xl font-extrabold text-stone-700 uppercase overflow-hidden bg-orange-50">
                    @if(auth()->user()->poto_profile)
                        <img src="{{ asset('storage/' . auth()->user()->poto_profile) }}" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                    @else
                        {{ substr(auth()->user()->name, 0, 2) }}
                    @endif
                </div>
                <div class="text-center">
                    <h4 class="font-bold text-stone-900 text-sm">{{ auth()->user()->name }}</h4>
                    <span class="text-[10px] bg-orange-100 text-orange-800 font-bold px-2 py-0.5 rounded-full uppercase">Pelanggan / Member</span>
                </div>
            </div>

            <div class="space-y-2 text-xs bg-stone-50 p-3.5 rounded-2xl border border-stone-200">
                <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                    <span class="text-stone-500 font-medium">Nama Lengkap:</span>
                    <span class="font-bold text-stone-800 text-right">{{ auth()->user()->name }}</span>
                </div>
                <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                    <span class="text-stone-500 font-medium">Email Akun:</span>
                    <span class="font-semibold text-stone-800 text-right break-all">{{ auth()->user()->email }}</span>
                </div>
                <div class="flex justify-between border-b border-stone-200/60 pb-1.5">
                    <span class="text-stone-500 font-medium">No. WhatsApp / HP:</span>
                    <span class="font-semibold text-stone-800 text-right">{{ auth()->user()->phone_number ?? '-' }}</span>
                </div>
                <div class="flex justify-between pt-1">
                    <span class="text-stone-500 font-medium">Bergabung Sejak:</span>
                    <span class="font-semibold text-stone-800 text-right">{{ auth()->user()->created_at ? auth()->user()->created_at->translatedFormat('d M Y') : '-' }}</span>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" @click="activeModal = null" class="w-full bg-stone-900 hover:bg-black text-white py-2.5 rounded-xl text-xs font-bold cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP: DAFTAR BUKTI BOOKING & NOTA VILLA AKTIF -->
    <div x-show="activeModal === 'activeTicketsModal'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-md rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Nota & Booking Villa Aktif</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

            <div class="space-y-3">
                @forelse($activeTickets as $reservation)
                    @php
                        $statusLower = strtolower($reservation->status);
                        $isPaid = in_array($statusLower, ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in']);
                        $checkInDate = \Carbon\Carbon::parse($reservation->check_in);
                        $checkOutDate = \Carbon\Carbon::parse($reservation->check_out);
                        $totalHarga = $reservation->total_harga ?? $reservation->total_price ?? 0;
                        
                        $rawCode = $reservation->booking_code ?? $reservation->code ?? ('RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT));
                        $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                        
                        $villaObj = $reservation->villa ?? $reservation->katalogVilla ?? null;
                        $namaVilla = $villaObj->name ?? $villaObj->nama_villa ?? 'Villa Cicalobak';
                    @endphp
                    <div class="bg-stone-50 p-3.5 rounded-xl border border-stone-200 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-stone-900 block">{{ $namaVilla }}</span>
                            <span class="text-stone-400 text-[11px] font-mono">{{ $kodeBooking }}</span>
                            <span class="text-stone-500 block text-[10px] mt-0.5">Check-In: {{ $checkInDate->format('d M Y') }}</span>
                        </div>
                        <div class="text-right space-y-1">
                            <span class="font-bold text-blue-600 block">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                            @if($isPaid)
                                <span class="text-[9px] font-bold uppercase text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Lunas</span>
                            @else
                                <span class="text-[9px] font-bold uppercase text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">Pending</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-center text-xs text-stone-400 py-4">Tidak ada tiket atau booking aktif.</p>
                @endforelse
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" @click="activeModal = null" class="w-full bg-stone-100 hover:bg-stone-200 text-stone-700 py-2.5 rounded-xl text-xs font-bold cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL POPUP: RIWAYAT PESANAN DENGAN FITUR ULASAN / REVIEW -->
    <div x-show="activeModal === 'historyModal'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-lg rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Riwayat Pesanan & Ulasan Saya</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

            <div class="space-y-3">
                @forelse($historyTickets as $item)
                    @php 
                        $itemVillaObj = $item->villa ?? $item->katalogVilla ?? null;
                        $itemVillaId = $itemVillaObj->id ?? 1;
                        $itemNamaVilla = $itemVillaObj->name ?? $itemVillaObj->nama_villa ?? 'Villa Cicalobak';
                        $itemCheckOut = \Carbon\Carbon::parse($item->check_out);
                    @endphp
                    <div class="bg-stone-50 p-3.5 rounded-xl border border-stone-200 space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="font-bold text-stone-900 block">{{ $itemNamaVilla }}</span>
                                <span class="text-stone-400 text-[11px]">Check-Out: {{ $itemCheckOut->format('d M Y') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="font-semibold text-stone-800 block">Rp {{ number_format($item->total_harga ?? $item->total_price ?? 0, 0, ',', '.') }}</span>
                                <span class="text-[9px] font-bold uppercase text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">Selesai</span>
                            </div>
                        </div>

                        <!-- TOMBOL BERI ULASAN -->
                        <div class="pt-2 border-t border-stone-200 flex justify-between items-center">
                            <span class="text-[11px] text-stone-500 italic">Bagikan pengalaman menginap Anda</span>
                            <button @click="openReviewModal('{{ $item->id }}', '{{ $itemVillaId }}', '{{ $itemNamaVilla }}')" 
                                    class="bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold px-3 py-1.5 rounded-lg shadow-xs transition cursor-pointer inline-flex items-center gap-1">
                                <span>⭐ Beri Ulasan & Rating</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-xs text-stone-400 py-6">Belum ada riwayat pesanan yang selesai.</p>
                @endforelse
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" @click="activeModal = null" class="w-full bg-stone-100 hover:bg-stone-200 text-stone-700 py-2.5 rounded-xl text-xs font-bold cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL FORM ULASAN & RATING BINTANG 1-5 -->
    <div x-show="activeModal === 'reviewModal'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-sm rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Ulasan & Rating Villa</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

            <form action="{{ route('user.review.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="reservation_id" x-model="selectedReviewReservationId">
                <input type="hidden" name="villa_id" x-model="selectedReviewVillaId">

                <div class="text-center space-y-1">
                    <p class="text-xs text-stone-500">Anda akan memberikan ulasan untuk:</p>
                    <p class="font-bold text-stone-900 text-sm" x-text="selectedReviewVillaName"></p>
                </div>

                <!-- PILIHAN BINTANG 1 SAMPAI 5 -->
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold text-stone-700 text-center">Beri Rating (1 - 5 Bintang)</label>
                    <div class="flex justify-center gap-2 py-1">
                        <template x-for="i in 5">
                            <button type="button" @click="rating = i" class="text-2xl transition transform hover:scale-110 focus:outline-none" :class="i <= rating ? 'text-amber-400' : 'text-stone-300'">
                                ★
                            </button>
                        </template>
                    </div>
                    <input type="hidden" name="rating" x-model="rating">
                </div>

                <!-- INPUT KOMENTAR -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Komentar & Pengalaman</label>
                    <textarea name="comment" x-model="reviewComment" rows="4" required placeholder="Tuliskan ulasan jujur tentang fasilitas, kebersihan, dan pelayanan villa..." class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500 resize-none"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="activeModal = 'historyModal'" class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-4 py-2.5 rounded-xl text-xs font-bold cursor-pointer">Kembali</button>
                    <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PROFIL -->
    <div x-show="activeModal === 'editProfile'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-sm rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Edit Data Profil</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PATCH')

                <input type="hidden" name="remove_photo" :value="removePhoto ? '1' : '0'">

                <div class="flex flex-col items-center gap-3">
                    <div class="relative w-24 h-24 rounded-full border-2 border-stone-200 flex items-center justify-center text-2xl font-extrabold text-stone-700 uppercase overflow-hidden shrink-0 bg-stone-50 shadow-inner">
                        <template x-if="photoPreview && !removePhoto">
                            <img :src="photoPreview" class="w-full h-full object-cover rounded-full">
                        </template>
                        <template x-if="!photoPreview && !removePhoto && '{{ auth()->user()->poto_profile }}'">
                            <img src="{{ asset('storage/' . auth()->user()->poto_profile) }}" class="w-full h-full object-cover rounded-full">
                        </template>
                        <template x-if="removePhoto || (!photoPreview && !'{{ auth()->user()->poto_profile }}')">
                            <span>{{ substr(auth()->user()->name, 0, 2) }}</span>
                        </template>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="bg-stone-100 hover:bg-stone-200 text-stone-700 text-[11px] font-bold px-3 py-1.5 rounded-xl cursor-pointer transition">
                            📷 Pilih Foto Baru
                            <input type="file" name="profile_photo" accept="image/*" class="hidden" @change="handlePhotoChange">
                        </label>

                        <button type="button" 
                                x-show="(photoPreview || '{{ auth()->user()->poto_profile }}') && !removePhoto" 
                                @click="removePhoto = true; photoPreview = null;" 
                                class="text-rose-600 text-[11px] font-bold hover:underline px-2 py-1">
                            Hapus
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required class="w-full px-4 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required class="w-full px-4 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone_number" value="{{ auth()->user()->phone_number }}" required class="w-full px-4 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="activeModal = null" class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-xl text-xs font-bold cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL UBAH PASSWORD -->
    <div x-show="activeModal === 'changePassword'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-sm rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Ubah Kata Sandi</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

            <form action="{{ route('user.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Password Lama</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Password Baru</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:border-orange-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="activeModal = null" class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2 rounded-xl text-xs font-bold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>