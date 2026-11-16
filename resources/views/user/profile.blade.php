<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Kampoeng Ulin Cikidang</title>

    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- CDN html2pdf.js (Auto-Download PDF) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&family=Playfair+Display:ital,wght@1,500;1,600&display=swap" rel="stylesheet">

    <noscript><style>.hero-in { opacity: 1 !important; animation: none !important; }</style></noscript>

    <style>
        :root {
            --coklat-tua: #4a1f10;
            --coklat: #6b2a14;
            --krem: #f7ecd9;
            --krem-muda: #fbf4e6;
            --bata: #8b2611;
            --karamel: #c97b3d;
        }

        [x-cloak] { display: none !important; }
        html { -webkit-text-size-adjust: 100%; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fbf4e6;
            color: #3a1a0e;
            min-height: 100vh;
        }
        .font-ticket { font-family: 'Barlow Condensed', sans-serif; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .font-script { font-family: 'Playfair Display', serif; font-style: italic; text-transform: none; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ========== KOMPONEN ========== */
        .icon-btn {
            width: 2.5rem; height: 2.5rem; border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            background: #f7ecd9; border: 1px solid rgba(201,123,61,.55); color: #8b2611;
            transition: background .2s, color .2s, transform .2s;
            cursor: pointer;
        }
        .icon-btn:hover { background: #4a1f10; color: #f7ecd9; transform: translateY(-2px); }

        .menu-row {
            display: flex; align-items: center; justify-content: space-between; gap: .75rem;
            padding: .7rem .8rem; border-radius: 1.1rem; cursor: pointer;
            background: rgba(251,244,230,.85); border: 1px solid rgba(74,31,16,.15);
            transition: transform .25s cubic-bezier(.22,1,.36,1), border-color .2s, box-shadow .2s, background .2s;
            width: 100%; text-align: left;
        }
        .menu-row:hover { transform: translateX(4px); border-color: #c97b3d; box-shadow: 0 10px 20px -12px rgba(74,31,16,.5); background: #f7ecd9; }
        .menu-row.is-open { border-color: #c97b3d; background: #f7ecd9; }
        .menu-ico {
            width: 2.25rem; height: 2.25rem; border-radius: .8rem; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: #4a1f10; color: #e9a867;
            transition: transform .3s;
        }
        .menu-row:hover .menu-ico { transform: rotate(-8deg) scale(1.08); }

        .btn-bata { background: #8b2611; color: #fff; transition: background .2s, transform .2s, box-shadow .2s; box-shadow: 0 10px 20px -10px rgba(139,38,17,.6); }
        .btn-bata:hover { background: #6d1c0b; transform: translateY(-2px); }
        .btn-bata:active { transform: scale(.97); }
        .btn-coklat { background: #4a1f10; color: #f7ecd9; transition: background .2s, transform .2s; }
        .btn-coklat:hover { background: #6b2a14; transform: translateY(-2px); }

        .field {
            width: 100%; padding: .65rem .9rem; border-radius: .9rem; font-size: .75rem;
            background: #fff; border: 1px solid rgba(201,123,61,.45);
            transition: border-color .15s, box-shadow .15s;
        }
        .field:focus { outline: none; border-color: #4a1f10; box-shadow: 0 0 0 3px rgba(201,123,61,.25); }

        .modal-card {
            background: linear-gradient(180deg, #fffdf8 0%, #fbf4e6 100%);
            border: 1px solid rgba(201,123,61,.55);
            box-shadow: 0 35px 70px -18px rgba(74,31,16,.5);
        }

        .admin-chat-bg {
            background-color: #fbf4e6;
            background-image: radial-gradient(rgba(74,31,16,.18) 0.75px, transparent 0.75px);
            background-size: 16px 16px;
        }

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
            0% { opacity: 0; transform: translateY(24px); }
            100% { opacity: 1; transform: none; }
        }
        @keyframes bellRing {
            0%, 100% { transform: rotate(0); }
            10%, 30%, 50% { transform: rotate(14deg); }
            20%, 40% { transform: rotate(-14deg); }
            60% { transform: rotate(0); }
        }
        @keyframes floatY {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes pulseRing {
            0% { box-shadow: 0 0 0 0 rgba(201,123,61,.55); }
            70% { box-shadow: 0 0 0 12px rgba(201,123,61,0); }
            100% { box-shadow: 0 0 0 0 rgba(201,123,61,0); }
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        .animate-spin-slow { animation: spinSlow 40s linear infinite; }
        .animate-spin-mid { animation: spinSlow 18s linear infinite; }
        .animate-bob { animation: bob 5s ease-in-out infinite; }
        .animate-sway { animation: sway 6s ease-in-out infinite; transform-origin: 50% 100%; }
        .animate-float { animation: floatY 4.5s ease-in-out infinite; }
        .bell-ring { animation: bellRing 3.5s ease-in-out infinite; transform-origin: 50% 10%; }
        .pulse-ring { animation: pulseRing 2.4s ease-out infinite; }
        .hero-in { opacity: 0; animation: heroIn .8s cubic-bezier(.22,1,.36,1) forwards; }
        .shimmer {
            background-image: linear-gradient(110deg, transparent 30%, rgba(247,236,217,.35) 50%, transparent 70%);
            background-size: 200% 100%;
            animation: shimmer 3.5s linear infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-spin-slow, .animate-spin-mid, .animate-bob, .animate-sway, .animate-float, .bell-ring, .pulse-ring, .shimmer { animation: none !important; }
            .hero-in { opacity: 1; transform: none; animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body class="relative w-full flex flex-col items-center overflow-x-hidden py-4 md:py-8 pb-16 px-3 sm:px-4"
    x-data="{ 
        activeModal: null, 
        showTicketsModal: false,
        showBookingDropdown: true, 
        showHistoryDropdown: false,
        selectedReservationId: null, 
        photoPreview: null,
        removePhoto: false,
        isDownloading: false,

        // DATA REVIEW / ULASAN DENGAN FOTO & VIDEO MULTIPLE DINAMIS
        selectedReviewReservationId: null,
        selectedReviewVillaId: null,
        selectedReviewVillaName: '',
        rating: 5,
        reviewComment: '',
        reviewPhotoFiles: [],
        reviewPhotoPreviews: [],
        reviewVideoFiles: [],
        reviewVideoPreviews: [],

        // PREVIEW LIGHTBOX FOTO / VIDEO
        previewMediaModal: false,
        activeMediaUrl: '',
        activeMediaType: 'image',

        openMedia(url, type) {
            this.activeMediaUrl = url;
            this.activeMediaType = type;
            this.previewMediaModal = true;
        },
        closeMedia() {
            this.previewMediaModal = false;
            this.activeMediaUrl = '';
        },

        chatPhotoPreview: null,
        handleChatPhoto(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => { this.chatPhotoPreview = e.target.result; };
                reader.readAsDataURL(file);
            }
        },
        openReviewModal(reservationId, villaId, villaName) {
            this.selectedReviewReservationId = reservationId;
            this.selectedReviewVillaId = villaId;
            this.selectedReviewVillaName = villaName;
            this.rating = 5;
            this.reviewComment = '';
            this.reviewPhotoFiles = [];
            this.reviewPhotoPreviews = [];
            this.reviewVideoFiles = [];
            this.reviewVideoPreviews = [];
            if (this.$refs.reviewPhotoInput) this.$refs.reviewPhotoInput.value = '';
            if (this.$refs.reviewVideoInput) this.$refs.reviewVideoInput.value = '';
            this.activeModal = 'reviewModal';
        },
        handleReviewPhotos(e) {
            const newFiles = Array.from(e.target.files);
            newFiles.forEach(file => {
                this.reviewPhotoFiles.push(file);
                const reader = new FileReader();
                reader.onload = (ev) => {
                    this.reviewPhotoPreviews.push(ev.target.result);
                };
                reader.readAsDataURL(file);
            });
            this.syncPhotoInput();
        },
        removeReviewPhoto(idx) {
            this.reviewPhotoFiles.splice(idx, 1);
            this.reviewPhotoPreviews.splice(idx, 1);
            this.syncPhotoInput();
        },
        syncPhotoInput() {
            const dt = new DataTransfer();
            this.reviewPhotoFiles.forEach(file => dt.items.add(file));
            if (this.$refs.reviewPhotoInput) {
                this.$refs.reviewPhotoInput.files = dt.files;
            }
        },
        handleReviewVideos(e) {
            const newFiles = Array.from(e.target.files);
            newFiles.forEach(file => {
                this.reviewVideoFiles.push(file);
                const url = URL.createObjectURL(file);
                this.reviewVideoPreviews.push(url);
            });
            this.syncVideoInput();
        },
        removeReviewVideo(idx) {
            this.reviewVideoFiles.splice(idx, 1);
            this.reviewVideoPreviews.splice(idx, 1);
            this.syncVideoInput();
        },
        syncVideoInput() {
            const dt = new DataTransfer();
            this.reviewVideoFiles.forEach(file => dt.items.add(file));
            if (this.$refs.reviewVideoInput) {
                this.$refs.reviewVideoInput.files = dt.files;
            }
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
        toggleNota(id) {
            this.selectedReservationId = (this.selectedReservationId === id ? null : id);
            this.$nextTick(() => {
                const panel = document.getElementById('nota-panel');
                if (this.selectedReservationId && panel && window.innerWidth < 768) {
                    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        },
        downloadPdfDirect(elementId, filename) {
            this.isDownloading = true;
            const element = document.getElementById(elementId);

            if (!element) {
                alert('Elemen nota tidak ditemukan!');
                this.isDownloading = false;
                return;
            }

            const prevWidth = element.style.width;
            const prevMaxWidth = element.style.maxWidth;
            const prevBoxSizing = element.style.boxSizing;

            element.style.boxSizing = 'border-box';
            element.style.width = '680px';
            element.style.maxWidth = '680px';

            const opt = {
                margin:       [8, 8, 8, 8],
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

            setTimeout(() => {
                html2pdf().set(opt).from(element).save().then(() => {
                    element.style.width = prevWidth;
                    element.style.maxWidth = prevMaxWidth;
                    element.style.boxSizing = prevBoxSizing;
                    this.isDownloading = false;
                }).catch((err) => {
                    console.error('PDF Error:', err);
                    element.style.width = prevWidth;
                    element.style.maxWidth = prevMaxWidth;
                    element.style.boxSizing = prevBoxSizing;
                    this.isDownloading = false;
                });
            }, 300);
        }
    }">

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
        <svg class="animate-sway hidden xl:block absolute left-3 bottom-12 w-14 h-28 text-[#4a1f10]/10"><use href="#ranting"/></svg>
        <svg class="animate-sway hidden xl:block absolute right-3 top-24 w-14 h-28 text-[#4a1f10]/10 -scale-x-100"><use href="#ranting"/></svg>
        <span class="animate-bob absolute top-[20%] left-[4%] w-3 h-3 bg-[#c97b3d]/50"></span>
        <span class="animate-bob absolute top-[55%] left-[3%] w-2.5 h-2.5 border-2 border-[#4a1f10]/30" style="animation-delay:1.2s;"></span>
        <span class="animate-bob absolute top-[32%] right-[4%] w-2.5 h-2.5 border-2 border-[#c97b3d]/50" style="animation-delay:.6s;"></span>
        <span class="animate-bob absolute top-[78%] right-[5%] w-3 h-3 bg-[#4a1f10]/25" style="animation-delay:2s;"></span>
    </div>

    <!-- WRAPPER UTAMA -->
    <div class="w-full max-w-5xl md:max-w-7xl relative grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-6 p-1 sm:p-2 md:p-6 my-auto">

        @php
            use Illuminate\Support\Facades\DB;
            use Illuminate\Support\Facades\Schema;

            $userReservations = method_exists(auth()->user(), 'reservasiVillas') 
                ? auth()->user()->reservasiVillas()->latest()->get() 
                : (isset($reservations) ? $reservations : collect());

            $now = \Carbon\Carbon::now();
            $today = $now->copy()->startOfDay();

            // BOOKING HANGUS: tanggal check-in sudah terlewat, tetapi tamu belum check-in
            // (status belum checked_in / completed / checked_out dan belum dibatalkan)
            $cekHangus = function($res) use ($today) {
                $s = strtolower($res->status);
                $sudahCheckin = in_array($s, ['checked_in', 'completed', 'checked_out']);
                $sudahBatal   = in_array($s, ['cancelled', 'refunded', 'expire', 'deny', 'failed']);
                $tglCheckin   = \Carbon\Carbon::parse($res->check_in)->startOfDay();

                return !$sudahCheckin && !$sudahBatal && $tglCheckin->lt($today);
            };

            // 1. TIKET AKTIF (Belum checkout jam 12:00 DAN belum hangus)
            $activeTickets = $userReservations->filter(function($res) use ($now, $cekHangus) {
                $statusLower = strtolower($res->status);
                $statusValid = in_array($statusLower, ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in', 'pending']);
                $checkOutLimit = \Carbon\Carbon::parse($res->check_out)->setTime(12, 0, 0);
                return $statusValid && $now->lte($checkOutLimit) && !$cekHangus($res);
            });

            // 2. RIWAYAT PESANAN (Selesai, Batal, Hangus, atau Sudah lewat jam 12:00 checkout)
            $historyTickets = $userReservations->filter(function($item) use ($now, $cekHangus) {
                $statusLower = strtolower($item->status);
                $isExplicitHistory = in_array($statusLower, ['completed', 'checked_out', 'cancelled', 'refunded', 'expire', 'deny', 'failed']);
                $checkOutLimit = \Carbon\Carbon::parse($item->check_out)->setTime(12, 0, 0);
                $isPastCheckout = $now->gt($checkOutLimit);
                return $isExplicitHistory || $isPastCheckout || $cekHangus($item);
            });

            // 3. DAFTAR ULASAN USER
            $myReviews = collect();
            $reviewedReservationIds = [];
            if (Schema::hasTable('reviews')) {
                $myReviews = DB::table('reviews')
                    ->leftJoin('villas', 'reviews.villa_id', '=', 'villas.id')
                    ->select('reviews.*', 'villas.name as villa_name')
                    ->where('reviews.user_id', auth()->id())
                    ->latest()
                    ->get();
                $reviewedReservationIds = $myReviews->pluck('reservation_id')->filter()->toArray();
            }

            // 4. PESAN SERVICE/CHAT
            $myServices = Schema::hasTable('guest_services') 
                ? DB::table('guest_services')->where('user_id', auth()->id())->oldest()->get() 
                : collect();

            $unreadRepliesCount = $myServices->filter(function($s) {
                return !empty($s->admin_reply);
            })->count();
        @endphp

        <!-- HEADER / TOP NAVIGASI -->
        <div class="md:col-span-12 flex items-center justify-between gap-3 pb-1 hero-in">
            <a href="{{ route('home') }}" class="icon-btn" title="Kembali ke Beranda" aria-label="Kembali">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <span class="hidden xs:block h-px w-8 sm:w-16 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <h1 class="font-condensed font-black text-2xl sm:text-3xl text-[#4a1f10] leading-none tracking-wide">Profile</h1>
                <span class="w-2 h-2 rotate-45 bg-[#c97b3d] shrink-0"></span>
                <span class="hidden xs:block h-px w-8 sm:w-16 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
            </div>

            <!-- KELOMPOK TOMBOL KANAN ATAS -->
            <div class="flex items-center gap-1.5 sm:gap-2 relative">

                <!-- IKON LONCENG NOTIFIKASI -->
                <div class="relative" x-data="{ bellDropdown: false }">
                    <button @click="bellDropdown = !bellDropdown" class="icon-btn relative" title="Notifikasi Pesan & Refund" aria-label="Notifikasi">
                        <svg class="w-5 h-5 {{ $unreadRepliesCount > 0 ? 'bell-ring' : '' }}" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadRepliesCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-[#c97b3d] ring-2 ring-[#fbf4e6] rounded-full pulse-ring"></span>
                        @endif
                    </button>

                    <!-- DROPDOWN RIWAYAT PESAN & NOTIFIKASI REFUND -->
                    <div x-show="bellDropdown" @click.outside="bellDropdown = false" x-cloak
                         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         class="absolute right-0 mt-2 w-[19rem] sm:w-80 bg-[#fbf4e6] rounded-3xl shadow-2xl border border-[#c97b3d]/50 py-3 z-[999] text-xs overflow-hidden">
                        <div class="px-4 pb-2 border-b border-[#4a1f10]/15 flex justify-between items-center">
                            <span class="font-bold text-[#4a1f10]">Pusat Notifikasi & Balasan</span>
                            <span class="bg-[#4a1f10] text-[#e9a867] text-[10px] px-2 py-0.5 rounded-full font-bold">{{ $myServices->count() }} Total</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-[#4a1f10]/10">
                            @forelse($myServices as $srv)
                                @php
                                    $isRefundMsg = str_contains(strtolower($srv->message ?? ''), 'refund');
                                @endphp
                                <div class="p-3 hover:bg-[#f7ecd9] transition cursor-pointer" @click="bellDropdown = false; activeModal = 'serviceModal'">
                                    <div class="flex justify-between items-center mb-1">
                                        <div class="flex items-center gap-1.5">
                                            @if($isRefundMsg)
                                                <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-1.5 py-0.5 rounded border border-emerald-200 uppercase">Refund Sukses</span>
                                            @else
                                                <span class="font-bold text-[#4a1f10]">Layanan & Kendala</span>
                                            @endif
                                        </div>
                                        <span class="text-[9px] text-[#8a5a44]">{{ \Carbon\Carbon::parse($srv->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-[#6b4a3a] text-[11px] truncate">Pesan: {{ $srv->message }}</p>
                                    @if(!empty($srv->admin_reply))
                                        <p class="text-[#8b2611] text-[11px] font-semibold truncate mt-0.5">Admin: {{ $srv->admin_reply }}</p>
                                    @else
                                        <p class="text-amber-600 text-[10px] italic mt-0.5">Menunggu respon admin...</p>
                                    @endif
                                </div>
                            @empty
                                <div class="p-5 text-center text-[#8a5a44] italic">
                                    Belum ada notifikasi atau riwayat pesan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SETTING PROFIL -->
                <button @click="activeModal = 'editProfile'" class="icon-btn group" title="Edit Profile" aria-label="Edit Profile">
                    <svg class="w-5 h-5 transition-transform duration-500 group-hover:rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
            </div>
        </div>

        <!-- KOLOM 1: PROFIL & MENU ACCORDION DI KIRI -->
        <div class="md:col-span-5 lg:col-span-4 flex flex-col space-y-5 relative overflow-visible">

            <!-- KARTU PROFIL -->
            <div class="hero-in relative rounded-[2rem] overflow-hidden bg-[#4a1f10] text-[#f7ecd9] shadow-xl" style="animation-delay:.1s;">
                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-16 -right-16 w-44 h-44 rounded-full border border-dashed border-[#f7ecd9]/25 animate-spin-slow pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -bottom-20 -left-16 w-48 h-48 rounded-full pointer-events-none" style="background: rgba(201,123,61,.12);" aria-hidden="true"></div>
                <svg class="animate-sway absolute left-3 bottom-10 w-9 h-[4.5rem] text-[#f7ecd9]/15 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <svg class="animate-sway absolute right-3 bottom-10 w-9 h-[4.5rem] text-[#f7ecd9]/15 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <span class="absolute top-3 left-3 w-5 h-5 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-lg" aria-hidden="true"></span>
                <span class="absolute top-3 right-3 w-5 h-5 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-lg" aria-hidden="true"></span>

                <div class="relative flex flex-col items-center text-center px-5 pt-8 pb-5 space-y-3">

                    <!-- FOTO PROFIL DENGAN CINCIN ORNAMEN -->
                    <div class="relative w-32 h-32 sm:w-36 sm:h-36 flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d]/80 animate-spin-mid" aria-hidden="true"></span>
                        <span class="absolute inset-2 rounded-full border border-[#f7ecd9]/30" aria-hidden="true"></span>
                        <span class="absolute -top-1 left-1/2 -translate-x-1/2 w-3 h-3 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

                        <form id="avatarForm" action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="relative">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                            <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                            <input type="hidden" name="phone_number" value="{{ auth()->user()->phone_number }}">
                            <input type="hidden" name="remove_photo" id="removePhotoInput" value="0">

                            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full border-4 border-[#f7ecd9] shadow-lg flex items-center justify-center text-3xl font-extrabold text-[#4a1f10] uppercase overflow-hidden shrink-0 bg-[#f7ecd9] relative">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" alt="Preview Foto" class="w-full h-full object-cover rounded-full">
                                </template>
                                <template x-if="!photoPreview">
                                    @if(auth()->user()->poto_profile)
                                        <img src="{{ asset('storage/' . auth()->user()->poto_profile) }}" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                                    @else
                                        <span class="font-ticket">{{ substr(auth()->user()->name, 0, 2) }}</span>
                                    @endif
                                </template>
                            </div>

                            <label for="avatarUploadInput" 
                                   class="absolute -bottom-1 -right-1 w-9 h-9 rounded-full shadow-md border-2 border-[#f7ecd9] flex items-center justify-center cursor-pointer transition hover:scale-110 active:scale-95 bg-[#c97b3d] text-[#2a0f07]" 
                                   title="Ganti Foto Profil">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                                <input type="file" 
                                       id="avatarUploadInput" 
                                       name="poto_profile" 
                                       accept="image/*" 
                                       capture="user" 
                                       class="hidden" 
                                       @change="handlePhotoChange($event); $nextTick(() => { if(confirm('Gunakan foto ini sebagai foto profil baru?')) { document.getElementById('avatarForm').submit(); } });">
                            </label>
                        </form>
                    </div>

                    @if(auth()->user()->poto_profile)
                        <button type="button" 
                                @click="if(confirm('Yakin ingin menghapus foto profil?')) { document.getElementById('removePhotoInput').value = '1'; document.getElementById('avatarForm').submit(); }" 
                                class="text-[11px] font-semibold text-rose-300 hover:text-rose-200 hover:underline cursor-pointer flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Hapus Foto</span>
                        </button>
                    @endif

                    <div class="space-y-1 max-w-full">
                        <div class="flex items-center justify-center gap-2 text-[#e9a867]">
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                            <span class="text-[10px] font-extrabold uppercase tracking-[0.3em]">Tamu Kampoeng Ulin</span>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>
                        </div>
                        <h2 class="font-condensed font-black text-3xl sm:text-4xl leading-none text-[#f7ecd9] break-words">{{ auth()->user()->name }}</h2>
                        <p class="text-xs text-[#f7ecd9]/70 font-medium break-all">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <!-- MINI STATS WIDGET -->
                <div class="relative grid grid-cols-2 border-t border-[#f7ecd9]/15">
                    <div class="py-4 text-center border-r border-[#f7ecd9]/15">
                        <span class="block text-3xl font-black font-ticket text-[#e9a867] leading-none"><span data-count="{{ $activeTickets->count() }}">{{ $activeTickets->count() }}</span></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#f7ecd9]/70">Aktif Booking</span>
                    </div>
                    <div class="py-4 text-center">
                        <span class="block text-3xl font-black font-ticket text-[#e9a867] leading-none"><span data-count="{{ $historyTickets->count() }}">{{ $historyTickets->count() }}</span></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#f7ecd9]/70">Riwayat / Batal</span>
                    </div>
                </div>
                <div class="tumpal-krem opacity-25" aria-hidden="true"></div>
            </div>

            <!-- BANNER INFORMASI MINI -->
            <div class="hero-in relative overflow-hidden rounded-[1.75rem] border border-[#c97b3d]/60 bg-[#f7ecd9] p-4 sm:p-5" style="animation-delay:.2s;">
                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                <div class="relative flex items-start gap-3">
                    <span class="relative w-12 h-12 shrink-0 flex items-center justify-center" aria-hidden="true">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-9 h-9 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center animate-float">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                        </span>
                    </span>
                    <div class="space-y-1.5 flex-1 min-w-0">
                        <span class="bg-[#8b2611] text-[#f7ecd9] text-[9px] font-extrabold px-2.5 py-0.5 rounded-full uppercase tracking-wider inline-block">Fasilitas Eksklusif</span>
                        <h3 class="font-condensed font-black text-xl leading-tight text-[#4a1f10]">Nikmati Liburan Nyaman di Kampoeng Ulin Cikidang</h3>
                        <p class="text-[11px] text-[#6b4a3a] leading-relaxed">Setiap booking villa aktif berhak mendapatkan akses Free Pass kawasan wisata.</p>
                        <div class="pt-1">
                            <a href="{{ route('villas.index') }}" 
                               class="btn-bata group inline-flex items-center gap-1.5 px-4 py-2.5 min-h-[40px] rounded-full text-[11px] font-extrabold uppercase tracking-wider cursor-pointer">
                                <span>Eksplor & Booking Villa</span>
                                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LIST MENU PENGATURAN -->
            <div class="hero-in space-y-2 relative z-10" style="animation-delay:.3s;">
                <div class="flex items-center gap-2.5 pb-1 px-1">
                    <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                    <span class="text-[11px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Menu Akun</span>
                    <span class="h-px flex-1 bg-gradient-to-r from-[#c97b3d]/60 to-transparent"></span>
                </div>

                <!-- Detail Profile -->
                <div @click="activeModal = 'detailProfile'" class="menu-row">
                    <div class="flex items-center gap-3">
                        <div class="menu-ico">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <span class="text-xs font-bold text-[#4a1f10]">Detail Profile</span>
                    </div>
                    <svg class="w-4 h-4 text-[#8a5a44]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- 1. Booking & Nota Villa (DROPDOWN KE BAWAH) -->
                <div>
                    <div @click="showBookingDropdown = !showBookingDropdown; if(showBookingDropdown) showHistoryDropdown = false;" 
                         class="menu-row" :class="showBookingDropdown ? 'is-open' : ''">
                        <div class="flex items-center gap-3">
                            <div class="menu-ico">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#4a1f10]">Booking & Nota Villa</span>
                                @if($activeTickets->count() > 0)
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-[#8b2611] text-[#f7ecd9]">{{ $activeTickets->count() }}</span>
                                @endif
                            </div>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-300 text-[#4a1f10]" :class="showBookingDropdown ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>

                    <!-- SUB-MENU BOOKING AKTIF DI KIRI -->
                    <div x-show="showBookingDropdown" x-cloak
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                         class="pl-4 pr-1 py-2 space-y-2 my-1 ml-4 border-l-2 border-dashed border-[#c97b3d]">
                        @forelse($activeTickets as $reservation)
                            @php
                                $villaObj = $reservation->villa ?? $reservation->katalogVilla ?? null;
                                $namaVilla = $villaObj->name ?? $villaObj->nama_villa ?? 'Villa Cicalobak';
                                $rawCode = $reservation->booking_code ?? $reservation->code ?? ('RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT));
                                $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                            @endphp
                            <div class="relative p-3 rounded-2xl border space-y-1.5 shadow-sm transition-all duration-300" 
                                 :class="selectedReservationId === {{ $reservation->id }} ? 'ring-2 ring-[#c97b3d] bg-white border-[#c97b3d]' : 'bg-[#f7ecd9] border-[#4a1f10]/15'">
                                <span class="absolute -left-[1.45rem] top-5 w-2 h-2 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                                <div class="flex justify-between items-center">
                                    <span class="text-[10px] font-mono font-bold text-[#8b2611]">{{ $kodeBooking }}</span>
                                    <span class="text-[9px] uppercase font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded">Aktif</span>
                                </div>
                                <p class="text-sm font-bold truncate text-[#4a1f10]">{{ $namaVilla }}</p>

                                <button type="button" 
                                        @click="toggleNota({{ $reservation->id }})" 
                                        class="w-full text-center text-[11px] font-bold py-2 min-h-[36px] rounded-xl shadow-sm transition cursor-pointer" 
                                        :class="selectedReservationId === {{ $reservation->id }} ? 'bg-[#c97b3d] text-[#2a0f07]' : 'bg-[#4a1f10] text-[#e9a867] hover:bg-[#6b2a14]'" 
                                        x-text="selectedReservationId === {{ $reservation->id }} ? '✕ Sembunyikan Nota' : 'Lihat Detail Nota'">
                                </button>
                            </div>
                        @empty
                            <p class="text-[11px] text-[#8a5a44] italic py-1">Tidak ada booking aktif.</p>
                        @endforelse
                    </div>
                </div>

                <!-- 2. RIWAYAT PESANAN (DROPDOWN KE BAWAH) -->
                <div>
                    <div @click="showHistoryDropdown = !showHistoryDropdown; if(showHistoryDropdown) showBookingDropdown = false;" 
                         class="menu-row" :class="showHistoryDropdown ? 'is-open' : ''">
                        <div class="flex items-center gap-3">
                            <div class="menu-ico">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#4a1f10]">Riwayat Pesanan</span>
                                @if($historyTickets->count() > 0)
                                    <span class="bg-[#4a1f10]/15 text-[#4a1f10] text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $historyTickets->count() }}</span>
                                @endif
                            </div>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-300 text-[#4a1f10]" :class="showHistoryDropdown ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>

                    <!-- SUB-MENU RIWAYAT PESANAN -->
                    <div x-show="showHistoryDropdown" x-cloak
                         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                         class="pl-4 pr-1 py-2 space-y-2.5 my-1 ml-4 border-l-2 border-dashed border-[#c97b3d]">
                        @forelse($historyTickets as $item)
                            @php 
                                $itemVillaObj = $item->villa ?? $item->katalogVilla ?? null;
                                $itemVillaId = $itemVillaObj->id ?? 1;
                                $itemNamaVilla = $itemVillaObj->name ?? $itemVillaObj->nama_villa ?? 'Villa Cicalobak';
                                $statusLower = strtolower($item->status);
                                $isCancelledOrRefunded = in_array($statusLower, ['cancelled', 'refunded']);

                                // Booking hangus (check-in terlewat & belum check-in)
                                $isHangus = $cekHangus($item);

                                $infoBatal = $isCancelledOrRefunded && !empty($item->pembatalan) 
                                    ? (is_array($item->pembatalan) ? $item->pembatalan : json_decode($item->pembatalan, true)) 
                                    : null;
                                $isRefundSelesai = isset($infoBatal['status_refund']) && $infoBatal['status_refund'] === 'selesai';

                                $hasReviewed = in_array($item->id, $reviewedReservationIds);
                            @endphp
                            <div class="relative p-3 rounded-2xl border border-[#4a1f10]/15 bg-[#fbf4e6]/90 space-y-2 shadow-sm text-xs hover:border-[#c97b3d] transition">
                                <span class="absolute -left-[1.45rem] top-5 w-2 h-2 rotate-45 bg-[#c97b3d]/70" aria-hidden="true"></span>
                                <div class="flex justify-between items-start gap-2">
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-[#4a1f10] leading-tight truncate">{{ $itemNamaVilla }}</h4>
                                        <span class="text-[10px] text-[#8a5a44] block mt-0.5">{{ \Carbon\Carbon::parse($item->check_in)->translatedFormat('d M Y') }}</span>
                                    </div>

                                    @if($isHangus)
                                        <span class="bg-stone-200 text-stone-700 text-[9px] font-bold px-2 py-0.5 rounded-full border border-stone-300 uppercase shrink-0">
                                            Hangus (Tidak Check-In)
                                        </span>
                                    @elseif($isCancelledOrRefunded)
                                        @if($isRefundSelesai)
                                            <span class="bg-emerald-100 text-emerald-800 text-[9px] font-bold px-2 py-0.5 rounded-full border border-emerald-300 uppercase shrink-0">
                                                ✓ Refund 100%
                                            </span>
                                        @else
                                            <span class="bg-amber-100 text-amber-800 text-[9px] font-bold px-2 py-0.5 rounded-full border border-amber-300 uppercase shrink-0">
                                                Proses Refund
                                            </span>
                                        @endif
                                    @else
                                        <span class="bg-[#4a1f10]/10 text-[#4a1f10] text-[9px] font-bold px-2 py-0.5 rounded-full border border-[#4a1f10]/20 uppercase shrink-0">
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#4a1f10]/10">
                                    <span class="font-ticket font-bold text-[#4a1f10] text-sm">Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>

                                    @if($isHangus)
                                        <span class="text-[9px] text-[#8a5a44] italic">Hangus, tidak dapat diulas</span>
                                    @elseif(!$isCancelledOrRefunded)
                                        @if($hasReviewed)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                Sudah Diulas
                                            </span>
                                        @else
                                            <button type="button" 
                                                    @click="openReviewModal('{{ $item->id }}', '{{ $itemVillaId }}', '{{ $itemNamaVilla }}')" 
                                                    class="btn-bata font-bold text-[10px] px-3 py-1.5 min-h-[32px] rounded-full transition cursor-pointer flex items-center gap-1">
                                                <span>★ Beri Ulasan & Media</span>
                                            </button>
                                        @endif
                                    @else
                                        <span class="text-[9px] text-[#8a5a44] italic">Dibatalkan</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-[11px] text-[#8a5a44] italic py-1">Belum ada riwayat pesanan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Service & Lapor Kendala -->
                <div @click="activeModal = 'serviceModal'" class="menu-row">
                    <div class="flex items-center gap-3">
                        <div class="menu-ico">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold text-[#4a1f10]">Pusat Layanan (Chat)</span>
                            @if($unreadRepliesCount > 0)
                                <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded-full bg-[#8b2611] text-[#f7ecd9] pulse-ring">{{ $unreadRepliesCount }} Balasan</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-[#8a5a44]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Menu Ulasan & Testimoni Saya -->
                <div @click="activeModal = 'myReviewsModal'" class="menu-row">
                    <div class="flex items-center gap-3">
                        <div class="menu-ico">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-[#4a1f10]">Ulasan & Testimoni Saya</span>
                            @if($myReviews->count() > 0)
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full bg-[#c97b3d]/25 text-[#8b2611] border border-[#c97b3d]/50">{{ $myReviews->count() }}</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-[#8a5a44]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Log out -->
                <form action="{{ route('logout') }}" method="POST" class="pt-1">
                    @csrf
                    <button type="submit" class="menu-row text-rose-700">
                        <div class="flex items-center gap-3">
                            <div class="menu-ico" style="background:#8b2611;">
                                <svg class="w-4 h-4 text-[#f7ecd9]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </div>
                            <span class="text-xs font-bold">Log out</span>
                        </div>
                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM 2: TAMPILAN UTAMA KANAN (NOTA YANG DIPILIH) -->
        <div id="nota-panel" class="md:col-span-7 lg:col-span-8 space-y-4 w-full scroll-mt-4">

            @if(session('success'))
                <div class="hero-in p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="hero-in p-3.5 bg-rose-50 text-rose-800 border border-rose-200 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- KONDISI KOSONG -->
            <div x-show="selectedReservationId === null" x-cloak
                 class="hero-in relative overflow-hidden bg-[#fbf4e6]/90 p-8 sm:p-12 rounded-[2rem] sm:rounded-[2.5rem] border border-[#c97b3d]/60 text-center shadow-sm flex flex-col items-center justify-center min-h-[360px] md:min-h-[460px]" style="animation-delay:.25s;">
                <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <span class="absolute top-4 left-4 w-6 h-6 border-t-2 border-l-2 border-[#c97b3d] rounded-tl-xl" aria-hidden="true"></span>
                <span class="absolute top-4 right-4 w-6 h-6 border-t-2 border-r-2 border-[#c97b3d] rounded-tr-xl" aria-hidden="true"></span>
                <span class="absolute bottom-4 left-4 w-6 h-6 border-b-2 border-l-2 border-[#c97b3d] rounded-bl-xl" aria-hidden="true"></span>
                <span class="absolute bottom-4 right-4 w-6 h-6 border-b-2 border-r-2 border-[#c97b3d] rounded-br-xl" aria-hidden="true"></span>
                <svg class="animate-sway hidden sm:block absolute left-8 bottom-8 w-10 h-20 text-[#4a1f10]/12 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>
                <svg class="animate-sway hidden sm:block absolute right-8 bottom-8 w-10 h-20 text-[#4a1f10]/12 -scale-x-100 pointer-events-none" aria-hidden="true"><use href="#ranting"/></svg>

                <div class="relative space-y-5">
                    <div class="relative w-28 h-28 sm:w-32 sm:h-32 mx-auto flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full border-2 border-dashed border-[#c97b3d] animate-spin-mid" aria-hidden="true"></span>
                        <span class="absolute inset-3 rounded-full border border-[#c97b3d]/40" aria-hidden="true"></span>
                        <span class="absolute -top-1 left-1/2 -translate-x-1/2 w-3 h-3 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                        <span class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-[#4a1f10] text-[#e9a867] flex items-center justify-center shadow-lg animate-float">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                        </span>
                    </div>
                    <div class="space-y-2">
                        <div class="flex items-center justify-center gap-2.5">
                            <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#c97b3d]"></span>
                            <span class="w-2 h-2 rotate-45 bg-[#c97b3d]"></span>
                            <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#c97b3d]"></span>
                        </div>
                        <h3 class="font-condensed font-black text-3xl sm:text-4xl text-[#4a1f10] leading-none">Informasi Booking <span class="font-script font-semibold normal-case text-[#8b2611]">& nota</span></h3>
                        <p class="text-xs sm:text-sm text-[#6b4a3a] max-w-sm mx-auto leading-relaxed">Klik tombol <span class="font-bold text-[#4a1f10]">"Lihat Detail Nota"</span> pada salah satu unit di menu sebelah kiri untuk menampilkan rincian nota di sini.</p>
                    </div>
                </div>
            </div>

            <!-- KONDISI KETIKA SALAH SATU NOTA DIKLIK -->
            @foreach($activeTickets as $reservation)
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

                    $nowDay = \Carbon\Carbon::now()->startOfDay();
                    $checkInDay = \Carbon\Carbon::parse($reservation->check_in)->startOfDay();
                    $daysUntilCheckin = $nowDay->diffInDays($checkInDay, false);
                    $canCancel = $isPaid && ($daysUntilCheckin >= 3);
                @endphp

                <div x-show="selectedReservationId === {{ $reservation->id }}" x-cloak
                     x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                     class="space-y-4">

                    <div class="flex items-center justify-between gap-2 px-1 pt-1">
                        <div class="flex items-center gap-2 min-w-0">
                            <button @click="selectedReservationId = null" class="w-8 h-8 rounded-full bg-[#4a1f10] hover:bg-[#8b2611] flex items-center justify-center text-[#f7ecd9] transition cursor-pointer shrink-0" title="Tutup Nota" aria-label="Tutup Nota">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <h3 class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-[#4a1f10] truncate">Rincian Nota: {{ $namaVilla }}</h3>
                        </div>
                        <span class="text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full border border-[#c97b3d]/60 bg-[#f7ecd9] text-[#8b2611] shrink-0 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span>Siap Check-In</span>
                    </div>

                    <div class="relative bg-[#fbf4e6]/90 p-3 sm:p-5 rounded-[2rem] border border-[#c97b3d]/60 shadow-sm space-y-4">
                        <span class="absolute -top-2 left-1/2 -translate-x-1/2 w-4 h-4 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>

                        <!-- AREA NOTA RESMI -->
                        <div id="nota-pdf-{{ $reservation->id }}" class="bg-white p-4 sm:p-6 rounded-2xl space-y-4 text-black border border-stone-200 shadow-sm" style="border-top: 4px solid #c97b3d;">

                            <!-- KOP NOTA -->
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-stone-200 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-stone-200 shrink-0 bg-stone-50 flex items-center justify-center">
                                        <img src="{{ asset('images/logoKUC.jpg') }}" alt="Logo Kampoeng Ulin Cikidang" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-[11px] tracking-widest uppercase" style="color: #4a1f10 !important;">KAMPOENG ULIN CIKIDANG</h4>
                                        <h2 class="text-sm font-extrabold text-stone-900" style="color: #111827 !important;">NOTA RESERVASI VILLA</h2>
                                        <p class="text-[9px] text-stone-500 mt-0.5" style="color: #6b7280 !important;">Kawasan Wisata & Penginapan Alam Cikidang</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-mono font-bold text-xs px-2.5 py-1 rounded-md border inline-block" style="color: #8b2611 !important; background-color: #f7ecd9 !important; border-color: #e6d3b3 !important;">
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
                            <div class="grid grid-cols-2 gap-3 sm:gap-4 text-xs bg-stone-50 p-3 rounded-lg border border-stone-100" style="background-color: #fafaf9 !important; border-color: #f5f5f4 !important;">
                                <div class="space-y-1 min-w-0">
                                    <p class="text-stone-400 text-[10px] uppercase font-bold" style="color: #a8a29e !important;">Data Pemesan</p>
                                    <p class="font-bold text-stone-900 break-words" style="color: #1c1917 !important;">{{ auth()->user()->name }}</p>
                                    <p class="text-stone-600 break-all" style="color: #57534e !important;">{{ auth()->user()->email }}</p>
                                    <p class="text-stone-600" style="color: #57534e !important;">{{ auth()->user()->phone_number ?? '-' }}</p>
                                </div>
                                <div class="space-y-1 text-right">
                                    <p class="text-stone-400 text-[10px] uppercase font-bold" style="color: #a8a29e !important;">Detail Waktu</p>
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Dipesan:</span> {{ $bookingDate->translatedFormat('d M Y H:i') }}</p>
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Check-In:</span> {{ $checkInDate->translatedFormat('d M Y') }}</p>
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Check-Out:</span> {{ $checkOutDate->translatedFormat('d M Y') }} (12:00 WIB)</p>
                                </div>
                            </div>

                            <!-- TABEL RINCIAN ITEM -->
                            <div class="space-y-2">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-stone-700" style="color: #44403c !important;">Rincian Item Sewa</p>
                                <div class="border border-stone-200 rounded-lg overflow-x-auto">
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

                                                    <div class="mt-1 space-y-0.5">
                                                        <span class="text-[10px] text-emerald-600 font-semibold block" style="color: #059669 !important;">✓ Free Pass Masuk Kawasan Wisata</span>
                                                        <span class="text-[10px] text-emerald-600 font-semibold block" style="color: #059669 !important;">✓ Termasuk Sarapan Pagi (Free Breakfast)</span>
                                                        <span class="text-[10px] text-amber-600 font-semibold block" style="color: #d97706 !important;">✕ Tidak Menyediakan Toiletries & Sandal Slippers</span>
                                                    </div>
                                                </td>
                                                <td class="p-2.5 text-center align-top text-stone-800 whitespace-nowrap" style="color: #292524 !important;">
                                                    {{ $durasiMalam }} Malam
                                                </td>
                                                <td class="p-2.5 text-right align-top font-semibold text-stone-900 whitespace-nowrap" style="color: #111827 !important;">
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
                                        <span style="color: #8b2611 !important;">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-[11px] text-stone-500 pt-0.5" style="color: #78716c !important;">
                                        <span>Waktu Pelunasan:</span>
                                        <span>{{ $isPaid && $paymentDate ? $paymentDate->translatedFormat('d M Y H:i') : 'Belum Lunas' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- QR CODE CHECK-IN -->
                            @if($isPaid)
                                <div class="pt-4 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div class="space-y-1 text-center sm:text-left">
                                        <p class="font-bold text-xs text-stone-800" style="color: #292524 !important;">Instruksi Check-In:</p>
                                        <p class="text-[11px] text-stone-600 max-w-xs" style="color: #57534e !important;">Tunjukkan QR Code di samping kepada petugas resepsionis/pintu gerbang Kampoeng Ulin Cikidang saat kedatangan Anda.</p>
                                    </div>
                                    <div class="bg-white p-2 rounded-xl border border-stone-300 shadow-sm text-center" style="background-color: #ffffff !important;">
                                        <img src="{{ $qrUrl }}" crossorigin="anonymous" alt="QR Code Check-In" class="w-24 h-24 object-contain mx-auto">
                                        <span class="text-[9px] font-mono text-stone-500 block mt-1" style="color: #78716c !important;">SCAN ME</span>
                                    </div>
                                </div>
                            @endif

                            <!-- KLAUSUL KEBIJAKAN PEMBATALAN -->
                            <div class="mt-2 p-2.5 bg-stone-50 rounded-lg border border-stone-200 text-[9px] text-stone-500 space-y-0.5 leading-relaxed" style="color: #78716c !important; background-color: #fafaf9 !important;">
                                <p><strong>Ketentuan Pembatalan:</strong> Pembatalan reservasi dapat dilakukan selambat-lambatnya H-4 (sebelum 3 hari dari tanggal check-in) dengan pengembalian dana 100% diproses maksimal 14 hari kerja. Pembatalan H-3 ke bawah tidak dapat dilakukan (non-refundable).</p>
                            </div>

                            <!-- FOOTER NOTA -->
                            <div class="pt-3 border-t border-dashed border-stone-200 text-center text-[10px] text-stone-400 space-y-0.5" style="color: #a8a29e !important;">
                                <p>Terima kasih telah melakukan reservasi di Kampoeng Ulin Cikidang.</p>
                                <p>Nota ini sah dan dicetak secara elektronik oleh sistem.</p>
                            </div>

                        </div>

                        <!-- TOMBOL AKSI UNDUH PDF & PEMBATALAN -->
                        <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2">
                            @if($isPaid)
                                <button @click="downloadPdfDirect('nota-pdf-{{ $reservation->id }}', 'Nota-Booking-{{ $kodeBooking }}')" 
                                        :disabled="isDownloading"
                                        class="btn-coklat w-full sm:w-auto flex-1 text-xs font-bold px-4 py-3 min-h-[44px] rounded-full shadow-sm inline-flex items-center justify-center gap-1.5 cursor-pointer disabled:opacity-50">
                                    <svg class="w-4 h-4 text-[#e9a867]" :class="isDownloading ? 'animate-bounce' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span x-text="isDownloading ? 'Mengunduh Dokumen Nota...' : 'Unduh Nota Resmi (PDF)'"></span>
                                </button>

                                @if($canCancel)
                                    <button type="button" 
                                            @click="activeModal = 'cancelModal-{{ $reservation->id }}'" 
                                            class="w-full sm:w-auto text-xs font-bold px-4 py-3 min-h-[44px] rounded-full border border-rose-300 text-rose-600 bg-rose-50 hover:bg-rose-100 transition cursor-pointer flex items-center justify-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Batalkan Pesanan</span>
                                    </button>
                                @else
                                    <span class="text-[10px] text-[#8a5a44] italic px-2 text-center sm:text-right">
                                        (Non-Refundable: Pembatalan ditutup H-3 check-in)
                                    </span>
                                @endif
                            @else
                                <a href="{{ route('reservasi.payment', $reservation->id) }}" class="btn-bata w-full text-center text-xs font-bold px-4 py-3 min-h-[44px] rounded-full flex items-center justify-center">Selesaikan Pembayaran Sekarang</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>

    <!-- MODAL DETAIL PROFILE (hanya baca) -->
    <div x-show="activeModal === 'detailProfile'" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
        <div @click.outside="activeModal = null" class="modal-card relative w-full max-w-md rounded-[2rem] p-5 sm:p-6 space-y-4 my-auto">
            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
            <div class="flex items-center justify-between border-b border-[#4a1f10]/15 pb-3 pt-2">
                <div>
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Akun Saya</span></div>
                    <h3 class="font-condensed font-black text-2xl text-[#4a1f10] leading-none mt-1">Detail Profile</h3>
                </div>
                <button @click="activeModal = null" aria-label="Tutup" class="w-9 h-9 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] font-bold cursor-pointer transition">✕</button>
            </div>
            <dl class="space-y-3 text-xs">
                <div class="p-3 rounded-2xl bg-[#f7ecd9] border border-[#c97b3d]/40"><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Nama Lengkap</dt><dd class="font-bold text-[#4a1f10] text-sm mt-0.5 break-words">{{ auth()->user()->name }}</dd></div>
                <div class="p-3 rounded-2xl bg-[#f7ecd9] border border-[#c97b3d]/40"><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Email</dt><dd class="font-bold text-[#4a1f10] text-sm mt-0.5 break-all">{{ auth()->user()->email }}</dd></div>
                <div class="p-3 rounded-2xl bg-[#f7ecd9] border border-[#c97b3d]/40"><dt class="text-[10px] font-extrabold uppercase tracking-wider text-[#8a5a44]">Nomor Telepon</dt><dd class="font-bold text-[#4a1f10] text-sm mt-0.5">{{ auth()->user()->phone_number ?? '-' }}</dd></div>
            </dl>
            <div class="flex justify-end gap-2 pt-2 border-t border-[#4a1f10]/15">
                <button type="button" @click="activeModal = 'editProfile'" class="btn-coklat px-5 py-2.5 min-h-[44px] rounded-full text-xs font-bold cursor-pointer">Edit Profile</button>
                <button type="button" @click="activeModal = null" class="bg-[#f1e3cc] text-[#4a1f10] px-5 py-2.5 min-h-[44px] rounded-full text-xs font-bold cursor-pointer hover:bg-[#e6d3b3] transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT PROFILE -->
    <div x-show="activeModal === 'editProfile'" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
        <div @click.outside="activeModal = null" class="modal-card relative w-full max-w-md rounded-[2rem] p-5 sm:p-6 space-y-4 my-auto">
            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
            <div class="flex items-center justify-between border-b border-[#4a1f10]/15 pb-3 pt-2">
                <div>
                    <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rotate-45 bg-[#c97b3d]"></span><span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#8b2611]">Pengaturan</span></div>
                    <h3 class="font-condensed font-black text-2xl text-[#4a1f10] leading-none mt-1">Edit Profile</h3>
                </div>
                <button @click="activeModal = null" aria-label="Tutup" class="w-9 h-9 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] font-bold cursor-pointer transition">✕</button>
            </div>
            <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                @method('PATCH')
                <input type="hidden" name="remove_photo" value="0">
                <div>
                    <label class="block font-bold text-[#4a1f10] mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" required class="field">
                </div>
                <div>
                    <label class="block font-bold text-[#4a1f10] mb-1">Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" required class="field">
                </div>
                <div>
                    <label class="block font-bold text-[#4a1f10] mb-1">Nomor Telepon</label>
                    <input type="text" name="phone_number" value="{{ auth()->user()->phone_number }}" class="field">
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-[#4a1f10]/15">
                    <button type="button" @click="activeModal = null" class="bg-[#f1e3cc] text-[#4a1f10] px-5 py-2.5 min-h-[44px] rounded-full text-xs font-bold cursor-pointer hover:bg-[#e6d3b3] transition">Batal</button>
                    <button type="submit" class="btn-bata px-5 py-2.5 min-h-[44px] rounded-full text-xs font-bold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL FORM REVIEW/ULASAN VILLA DENGAN INPUT FOTO & VIDEO MULTIPLE/DINAMIS -->
    <div x-show="activeModal === 'reviewModal'" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
        <div @click.outside="activeModal = null" class="modal-card relative w-full max-w-md rounded-[2rem] p-5 sm:p-6 space-y-4 my-auto max-h-[92vh] overflow-y-auto">
            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
            <div class="flex items-center justify-between border-b border-[#4a1f10]/15 pb-3 pt-2">
                <div>
                    <h3 class="font-condensed font-black text-2xl text-[#4a1f10] leading-none">Ulasan & Rating Villa</h3>
                    <p class="text-[10px] text-[#8a5a44] mt-1">Bagikan penilaian, komentar, foto, serta video liburan Anda.</p>
                </div>
                <button @click="activeModal = null" aria-label="Tutup" class="w-9 h-9 shrink-0 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] font-bold cursor-pointer transition">✕</button>
            </div>
            <form action="{{ route('user.review.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="reservation_id" x-model="selectedReviewReservationId">
                <input type="hidden" name="villa_id" x-model="selectedReviewVillaId">

                <div class="relative overflow-hidden text-center space-y-1 bg-[#4a1f10] p-3 rounded-2xl">
                    <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <p class="relative text-[11px] text-[#f7ecd9]/70 font-medium">Ulasan untuk Unit:</p>
                    <p class="relative font-condensed font-black text-[#e9a867] text-2xl leading-none" x-text="selectedReviewVillaName"></p>
                </div>

                <!-- Bintang Rating -->
                <div class="flex flex-col items-center gap-1">
                    <div class="flex justify-center gap-1.5 sm:gap-2">
                        <template x-for="i in 5">
                            <button type="button" @click="rating = i" :aria-label="i + ' bintang'" class="text-4xl cursor-pointer transition transform hover:scale-125 hover:-rotate-6" :class="i <= rating ? 'text-[#c97b3d]' : 'text-stone-300'">★</button>
                        </template>
                    </div>
                    <span class="text-[10px] font-bold text-[#8a5a44] tracking-wider uppercase" x-text="rating + ' dari 5 Bintang'"></span>
                </div>
                <input type="hidden" name="rating" x-model="rating">

                <!-- Komentar Ulasan -->
                <div>
                    <label class="block text-xs font-bold text-[#4a1f10] mb-1">Komentar / Pengalaman Anda</label>
                    <textarea name="comment" x-model="reviewComment" rows="3" required placeholder="Ceritakan pengalaman menginap, kebersihan, pemandangan, dan kenyamanan villa..." class="field resize-none"></textarea>
                </div>

                <!-- INPUT FOTO TESTIMONI -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-[#4a1f10]">Lampirkan Foto (Opsional)</label>
                        <span class="text-[10px] text-[#8a5a44]" x-text="reviewPhotoPreviews.length + ' Foto dipilih'"></span>
                    </div>

                    <div class="border-2 border-dashed border-[#c97b3d]/60 hover:border-[#4a1f10] rounded-2xl p-3 text-center transition bg-white/70">
                        <input type="file" name="photos[]" multiple accept="image/*" x-ref="reviewPhotoInput" class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#4a1f10] file:text-[#e9a867] hover:file:bg-[#6b2a14] cursor-pointer" @change="handleReviewPhotos($event)">
                        <p class="text-[9px] text-[#8a5a44] mt-1">Pilih banyak foto bebas (JPG, PNG, WEBP).</p>
                    </div>

                    <div x-show="reviewPhotoPreviews.length > 0" class="flex gap-2 overflow-x-auto py-1.5 no-scrollbar">
                        <template x-for="(src, idx) in reviewPhotoPreviews" :key="'preview-p-' + idx">
                            <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-[#c97b3d]/50 relative shadow-sm group">
                                <img :src="src" class="w-full h-full object-cover">
                                <button type="button" @click="removeReviewPhoto(idx)" class="absolute top-1 right-1 w-4 h-4 bg-rose-600 text-white rounded-full flex items-center justify-center text-[9px] font-bold opacity-80 hover:opacity-100 cursor-pointer shadow-sm" title="Hapus foto ini">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- INPUT VIDEO TESTIMONI -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-[#4a1f10]">Lampirkan Video (Opsional)</label>
                        <span class="text-[10px] text-[#8a5a44]" x-text="reviewVideoPreviews.length + ' Video dipilih'"></span>
                    </div>

                    <div class="border-2 border-dashed border-[#c97b3d]/60 hover:border-[#4a1f10] rounded-2xl p-3 text-center transition bg-white/70">
                        <input type="file" name="videos[]" multiple accept="video/*" x-ref="reviewVideoInput" class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#4a1f10] file:text-[#e9a867] hover:file:bg-[#6b2a14] cursor-pointer" @change="handleReviewVideos($event)">
                        <p class="text-[9px] text-[#8a5a44] mt-1">Pilih video dokumentasi suasana (MP4, MOV, WEBM).</p>
                    </div>

                    <div x-show="reviewVideoPreviews.length > 0" class="flex gap-2 overflow-x-auto py-1.5 no-scrollbar">
                        <template x-for="(vSrc, vIdx) in reviewVideoPreviews" :key="'preview-v-' + vIdx">
                            <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-[#c97b3d]/50 relative bg-stone-900 flex items-center justify-center shadow-sm group">
                                <video :src="vSrc" class="w-full h-full object-cover opacity-60"></video>
                                <span class="absolute text-[8px] text-white font-bold bg-black/70 px-1 py-0.5 rounded pointer-events-none">VID</span>
                                <button type="button" @click="removeReviewVideo(vIdx)" class="absolute top-1 right-1 w-4 h-4 bg-rose-600 text-white rounded-full flex items-center justify-center text-[9px] font-bold opacity-80 hover:opacity-100 cursor-pointer shadow-sm" title="Hapus video ini">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#4a1f10]/15">
                    <button type="button" @click="activeModal = null" class="bg-[#f1e3cc] text-[#4a1f10] px-5 py-2.5 min-h-[44px] rounded-full text-xs font-bold cursor-pointer hover:bg-[#e6d3b3] transition">Batal</button>
                    <button type="submit" class="btn-bata px-5 py-2.5 min-h-[44px] rounded-full text-xs font-bold cursor-pointer">Kirim Ulasan & Media</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DAFTAR ULASAN & TESTIMONI SAYA LENGKAP DENGAN MEDIA -->
    <div x-show="activeModal === 'myReviewsModal'" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4">
        <div @click.outside="activeModal = null" class="modal-card relative w-full max-w-lg rounded-[2rem] p-5 sm:p-6 space-y-4 max-h-[88vh] overflow-y-auto">
            <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
            <div class="flex items-center justify-between border-b border-[#4a1f10]/15 pb-3 pt-2">
                <div>
                    <h3 class="font-condensed font-black text-2xl text-[#4a1f10] leading-none">Ulasan & Testimoni Saya</h3>
                    <p class="text-[10px] text-[#8a5a44] mt-1">Daftar testimoni, foto, dan video yang telah Anda bagikan.</p>
                </div>
                <button @click="activeModal = null" aria-label="Tutup" class="w-9 h-9 shrink-0 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] font-bold cursor-pointer transition">✕</button>
            </div>
            <div class="space-y-3.5">
                @forelse($myReviews as $rev)
                    @php
                        $revPhotos = is_array($rev->photos) ? $rev->photos : (is_string($rev->photos) ? json_decode($rev->photos, true) ?? [$rev->photos] : []);
                        $revVideos = is_array($rev->videos) ? $rev->videos : (is_string($rev->videos) ? json_decode($rev->videos, true) ?? ($rev->video ? [$rev->video] : []) : []);
                    @endphp
                    <div class="relative bg-[#f7ecd9] p-4 rounded-2xl border border-[#c97b3d]/40 space-y-2 text-xs hover:border-[#c97b3d] transition">
                        <span class="absolute -top-1.5 -right-1.5 w-3 h-3 rotate-45 bg-[#c97b3d]/80" aria-hidden="true"></span>
                        <div class="flex justify-between items-start gap-2">
                            <div class="min-w-0">
                                <h4 class="font-condensed font-black text-[#4a1f10] text-xl leading-none truncate">{{ $rev->villa_name ?? 'Villa Kampoeng Ulin' }}</h4>
                                <span class="text-[10px] text-[#8a5a44]">{{ \Carbon\Carbon::parse($rev->created_at)->translatedFormat('d F Y, H:i') }}</span>
                            </div>
                            <div class="text-[#c97b3d] text-sm font-bold tracking-tight shrink-0">
                                @for($s = 1; $s <= 5; $s++)
                                    <span>{{ $s <= ($rev->rating ?? 5) ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>

                        <p class="text-[#6b4a3a] bg-white/80 p-3 rounded-xl border border-[#4a1f10]/10 leading-relaxed font-medium">
                            "{{ $rev->comment ?? '-' }}"
                        </p>

                        <!-- TAMPILAN LAMPIRAN FOTO & VIDEO -->
                        @if(count($revPhotos) > 0 || count($revVideos) > 0)
                            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1">
                                @foreach($revPhotos as $photo)
                                    @php $imgSrc = Str::startsWith($photo, 'http') ? $photo : asset('storage/' . $photo); @endphp
                                    <button type="button" @click="openMedia('{{ $imgSrc }}', 'image')" class="w-14 h-14 rounded-xl overflow-hidden shrink-0 border border-[#c97b3d]/40 relative group cursor-pointer shadow-sm">
                                        <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                    </button>
                                @endforeach

                                @foreach($revVideos as $video)
                                    @php $videoSrc = Str::startsWith($video, 'http') ? $video : asset('storage/' . $video); @endphp
                                    <button type="button" @click="openMedia('{{ $videoSrc }}', 'video')" class="w-14 h-14 rounded-xl overflow-hidden shrink-0 border border-[#c97b3d]/40 bg-stone-900 relative group cursor-pointer flex items-center justify-center shadow-sm">
                                        <video src="{{ $videoSrc }}" class="w-full h-full object-cover opacity-60"></video>
                                        <span class="absolute w-5 h-5 rounded-full bg-black/70 flex items-center justify-center pl-0.5 text-[#e9a867]">
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-[#8a5a44] italic space-y-1">
                        <p class="text-xs font-semibold text-[#4a1f10]">Belum ada ulasan yang Anda kirimkan.</p>
                        <p class="text-[10px]">Setelah selesai menginap, berikan ulasan Anda melalui menu Riwayat Pesanan.</p>
                    </div>
                @endforelse
            </div>
            <div class="flex justify-end pt-2">
                <button type="button" @click="activeModal = null" class="w-full bg-[#f1e3cc] text-[#4a1f10] py-3 min-h-[44px] rounded-full text-xs font-bold cursor-pointer hover:bg-[#e6d3b3] transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL LIGHTBOX PREVIEW FOTO / VIDEO -->
    <div x-show="previewMediaModal" class="fixed inset-0 bg-[#2a0f07]/90 backdrop-blur-md flex items-center justify-center p-4 z-[9999]" x-cloak
         @keydown.escape.window="closeMedia()"
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="relative max-w-3xl w-full max-h-[88vh] flex items-center justify-center">
            <button @click="closeMedia()" class="absolute -top-10 right-0 text-[#f7ecd9]/80 hover:text-white text-xs font-bold flex items-center gap-1 cursor-pointer">
                Tutup ✕
            </button>

            <template x-if="activeMediaType === 'image'">
                <img :src="activeMediaUrl" class="max-h-[82vh] max-w-full rounded-3xl shadow-2xl object-contain border-2 border-[#c97b3d]/50">
            </template>

            <template x-if="activeMediaType === 'video'">
                <video :src="activeMediaUrl" controls autoplay class="max-h-[82vh] max-w-full rounded-3xl shadow-2xl border-2 border-[#c97b3d]/50 bg-black"></video>
            </template>
        </div>
    </div>

    <!-- MODAL PUSAT LAYANAN & BANTUAN (REAL-TIME AUTO POLLING) -->
    <div x-show="activeModal === 'serviceModal'" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4">
        <div @click.outside="activeModal = null" class="modal-card w-full max-w-md rounded-[2rem] overflow-hidden flex flex-col h-[85vh] max-h-[640px]"
             x-data="{ 
                 servicesList: {{ json_encode($myServices) }},
                 pollingInterval: null,
                 isSending: false,
                 chatText: '',

                 init() {
                     this.$nextTick(() => { this.scrollToBottom(); });

                     // Polling otomatis setiap 3 detik untuk mengecek balasan admin
                     this.pollingInterval = setInterval(() => {
                         // Perbaikan: gunakan this.activeModal
                         if (this.activeModal === 'serviceModal') {
                             this.fetchMessages();
                         }
                     }, 3000);
                 },

                 destroy() {
                     if (this.pollingInterval) clearInterval(this.pollingInterval);
                 },

                 scrollToBottom() {
                     const container = this.$refs.chatContainer;
                     if (container) container.scrollTop = container.scrollHeight;
                 },

                 fetchMessages() {
                     fetch('{{ route('user.service.messages') }}', {
                         headers: { 
                             'Accept': 'application/json',
                             'X-Requested-With': 'XMLHttpRequest'
                         }
                     })
                     .then(res => res.json())
                     .then(data => {
                         // Jika jumlah data atau isi balasan admin berubah, update list chat
                         if (JSON.stringify(this.servicesList) !== JSON.stringify(data)) {
                             this.servicesList = data;
                             this.$nextTick(() => { this.scrollToBottom(); });
                         }
                     })
                     .catch(err => console.error('Gagal menyinkronkan pesan:', err));
                 },

                 sendChatMessage(e) {
                     const form = e.target;
                     const formData = new FormData(form);

                     if (!this.chatText.trim() && !this.chatPhotoPreview) {
                         return;
                     }

                     this.isSending = true;

                     fetch(form.action, {
                         method: 'POST',
                         headers: {
                             'X-CSRF-TOKEN': '{{ csrf_token() }}',
                             'X-Requested-With': 'XMLHttpRequest',
                             'Accept': 'application/json'
                         },
                         body: formData
                     })
                     .then(async res => {
                         const text = await res.text();
                         try {
                             return JSON.parse(text);
                         } catch (err) {
                             return { status: 'success' };
                         }
                     })
                     .then(res => {
                         if (res && res.data) {
                             this.servicesList.push(res.data);
                         }
                         this.fetchMessages(); // Sinkronisasi langsung
                         this.chatText = '';
                         this.chatPhotoPreview = null;
                         if (this.$refs.chatPhotoInput) this.$refs.chatPhotoInput.value = '';
                         this.$nextTick(() => { this.scrollToBottom(); });
                     })
                     .catch(err => {
                         console.error('Chat notice:', err);
                         this.fetchMessages();
                     })
                     .finally(() => {
                         this.isSending = false;
                     });
                 },

                 deleteMessage(id) {
                     if (confirm('Yakin ingin menghapus pesan ini?')) {
                         fetch('{{ url('user/service/delete') }}/' + id, {
                             method: 'DELETE',
                             headers: { 
                                 'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                                 'Content-Type': 'application/json',
                                 'X-Requested-With': 'XMLHttpRequest'
                             }
                         }).then(res => {
                             if(res.ok) {
                                 this.servicesList = this.servicesList.filter(s => s.id !== id);
                             } else {
                                 alert('Gagal menghapus pesan.');
                             }
                         });
                     }
                 }
             }">

            <!-- HEADER CHAT -->
            <div class="relative overflow-hidden bg-[#4a1f10] text-white px-4 py-3.5 flex items-center justify-between shrink-0 border-b border-[#c97b3d]/40">
                <div class="pola-kawung absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                <div class="relative flex items-center gap-3 min-w-0">
                    <span class="relative w-11 h-11 shrink-0 flex items-center justify-center">
                        <span class="absolute inset-0 rounded-full border border-dashed border-[#c97b3d] animate-spin-slow"></span>
                        <span class="w-9 h-9 rounded-full bg-[#c97b3d]/25 text-[#e9a867] flex items-center justify-center font-bold text-sm border border-[#c97b3d]/40">AD</span>
                    </span>
                    <div class="min-w-0">
                        <h3 class="font-condensed font-black text-lg leading-tight text-[#e9a867] truncate">Admin Pusat / Resepsionis</h3>
                        <p class="text-[10px] text-emerald-300 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Online - Kampoeng Ulin Cikidang
                        </p>
                    </div>
                </div>
                <button @click="activeModal = null" aria-label="Tutup" class="relative text-[#f7ecd9]/80 hover:text-white font-bold text-lg px-2 cursor-pointer">✕</button>
            </div>
            <div class="tumpal-bawah shrink-0" aria-hidden="true"></div>

            <!-- LIST PESAN & CHAT -->
            <div x-ref="chatContainer" class="flex-1 admin-chat-bg p-4 overflow-y-auto space-y-4 text-xs scroll-smooth">
                <div class="text-center my-1">
                    <span class="bg-[#f1e3cc] text-[#6b4a3a] border border-[#c97b3d]/30 text-[10px] px-3 py-1 rounded-full shadow-sm inline-block font-medium">
                        🔒 Chat terhubung langsung dengan resepsionis dan admin operasional.
                    </span>
                </div>

                <template x-for="srv in servicesList" :key="srv.id">
                    <div class="space-y-3">
                        <!-- Pesan Tamu (Kanan) -->
                        <div class="flex flex-col items-end cursor-pointer group" @click="deleteMessage(srv.id)">
                            <div class="bg-[#4a1f10] text-white px-4 py-2.5 rounded-2xl rounded-tr-sm max-w-[85%] shadow-sm space-y-2 group-hover:bg-rose-900 transition relative">
                                <span class="absolute top-1 left-2 text-[9px] text-[#e9a867] opacity-0 group-hover:opacity-100 font-bold">Hapus ✕</span>
                                <template x-if="srv.photo">
                                    <a :href="'{{ asset('storage') }}/' + srv.photo" target="_blank" @click.stop>
                                        <img :src="'{{ asset('storage') }}/' + srv.photo" class="rounded-xl max-h-48 object-cover w-full cursor-pointer border border-white/20">
                                    </a>
                                </template>
                                <template x-if="srv.message && srv.message !== '[Mengirim Lampiran Foto]'">
                                    <p class="text-xs leading-relaxed break-words" x-text="srv.message"></p>
                                </template>
                                <span class="text-[9px] text-[#f7ecd9]/60 block text-right pt-0.5" x-text="new Date(srv.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                            </div>
                        </div>

                        <!-- Balasan Admin (Kiri) -->
                        <template x-if="srv.admin_reply">
                            <div class="flex flex-col items-start">
                                <div class="bg-white text-stone-900 px-4 py-2.5 rounded-2xl rounded-tl-sm max-w-[85%] shadow-sm space-y-1 border border-[#c97b3d]/40">
                                    <span class="text-[10px] font-extrabold text-[#8b2611] block">Admin Pusat</span>
                                    <p class="text-xs leading-relaxed break-words" x-text="srv.admin_reply"></p>
                                    <span class="text-[9px] text-[#8a5a44] block text-right" x-text="new Date(srv.updated_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- PRATINJAU FOTO YANG AKAN DIKIRIM -->
            <div x-show="chatPhotoPreview" x-cloak class="px-4 py-2 bg-[#f1e3cc] border-t border-[#c97b3d]/30 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <img :src="chatPhotoPreview" class="w-12 h-12 object-cover rounded-lg border border-[#c97b3d]/40">
                    <span class="text-[11px] text-[#6b4a3a] font-medium">Foto siap dilampirkan</span>
                </div>
                <button type="button" @click="chatPhotoPreview = null; $refs.chatPhotoInput.value = ''" class="text-rose-600 font-bold text-xs px-2 py-1 hover:underline cursor-pointer">Hapus</button>
            </div>

            <!-- INPUT CHAT -->
            <div class="bg-[#fbf4e6] p-3 shrink-0 border-t border-[#c97b3d]/40">
                <form action="{{ route('user.service.store') }}" @submit.prevent="sendChatMessage($event)" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                    @csrf
                    <label class="w-10 h-10 rounded-full bg-[#f1e3cc] hover:bg-[#e6d3b3] text-[#4a1f10] cursor-pointer transition shrink-0 flex items-center justify-center" title="Ambil / Unggah Foto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <input type="file" name="photo" accept="image/*" capture="environment" class="hidden" x-ref="chatPhotoInput" @change="handleChatPhoto">
                    </label>

                    <input type="text" name="message" x-model="chatText" autocomplete="off" placeholder="Ketik kendala atau pesan..." class="flex-1 min-w-0 bg-white px-4 py-2.5 rounded-full text-xs border border-[#c97b3d]/50 focus:outline-none focus:border-[#4a1f10] focus:ring-2 focus:ring-[#c97b3d]/25 text-stone-800 shadow-sm" :disabled="isSending">

                    <button type="submit" :disabled="isSending" class="w-10 h-10 rounded-full flex items-center justify-center shadow-md transition shrink-0 cursor-pointer bg-[#8b2611] hover:bg-[#6d1c0b] text-white disabled:opacity-50" title="Kirim Pesan" aria-label="Kirim">
                        <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL FORM PENGAJUAN PEMBATALAN PESANAN -->
    @foreach($activeTickets as $reservation)
        @php
            $nowDay = \Carbon\Carbon::now()->startOfDay();
            $checkInDay = \Carbon\Carbon::parse($reservation->check_in)->startOfDay();
            $daysUntilCheckin = $nowDay->diffInDays($checkInDay, false);
        @endphp

        @if($daysUntilCheckin >= 3)
        <div x-show="activeModal === 'cancelModal-{{ $reservation->id }}'" x-cloak
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-[#2a0f07]/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
            <div @click.outside="activeModal = null" class="modal-card relative w-full max-w-md rounded-[2rem] p-5 sm:p-6 space-y-4 my-auto">
                <span class="absolute top-3 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#c97b3d]" aria-hidden="true"></span>
                <div class="flex items-center justify-between border-b border-[#4a1f10]/15 pb-3 pt-2">
                    <h3 class="font-condensed font-black text-2xl text-[#4a1f10] leading-none">Konfirmasi Pembatalan Booking</h3>
                    <button @click="activeModal = null" aria-label="Tutup" class="w-9 h-9 shrink-0 rounded-full border border-[#4a1f10]/30 text-[#4a1f10] hover:bg-[#4a1f10] hover:text-[#f7ecd9] font-bold cursor-pointer transition">✕</button>
                </div>

                <div class="relative overflow-hidden p-3.5 rounded-2xl bg-[#f7ecd9] border border-[#c97b3d]/50 text-xs text-[#4a1f10] space-y-1">
                    <div class="pola-kawung-gelap absolute inset-0 pointer-events-none" aria-hidden="true"></div>
                    <p class="relative font-bold">⚠️ Kebijakan Pengembalian Dana (Refund 100%):</p>
                    <p class="relative leading-relaxed">Pembatalan Anda memenuhi syarat (minimal 3 hari sebelum tanggal check-in). Dana akan dikembalikan penuh 100% ke rekening Anda dalam waktu <strong>maksimal 14 hari kerja</strong>.</p>
                </div>
                <!-- pop up -->
                <form action="{{ route('user.reservasi.cancel', $reservation->id) }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-[#4a1f10] mb-1">Nama Bank / E-Wallet</label>
                        <input type="text" name="refund_bank" placeholder="Contoh: BCA / Mandiri / BRI / GoPay" required class="field">
                    </div>

                    <div>
                        <label class="block font-bold text-[#4a1f10] mb-1">Nomor Rekening / No. HP Akun</label>
                        <input type="text" name="refund_account_number" placeholder="Contoh: 1234567890" required class="field">
                    </div>

                    <div>
                        <label class="block font-bold text-[#4a1f10] mb-1">Atas Nama Rekening</label>
                        <input type="text" name="refund_account_name" placeholder="Nama pemilik rekening sesuai buku tabungan" required class="field">
                    </div>

                    <div>
                        <label class="block font-bold text-[#4a1f10] mb-1">Alasan Pembatalan (Opsional)</label>
                        <textarea name="cancellation_reason" rows="2" placeholder="Tuliskan alasan pembatalan..." class="field resize-none"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-[#4a1f10]/15">
                        <button type="button" @click="activeModal = null" class="px-5 py-2.5 min-h-[44px] rounded-full bg-[#f1e3cc] font-bold text-[#4a1f10] hover:bg-[#e6d3b3] transition">Kembali</button>
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Pengajuan pembatalan tidak dapat diubah kembali.')" class="px-5 py-2.5 min-h-[44px] rounded-full bg-rose-600 text-white font-bold hover:bg-rose-700 transition">
                            Ajukan Pembatalan
                        </button>
                    </div>
                </form>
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
                setTimeout(function () { requestAnimationFrame(step); }, 500);
            });
        })();
    </script>
</body>
</html>