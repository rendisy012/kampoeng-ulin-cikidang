<!DOCTYPE html>
<html lang="id">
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #ffffff; 
            color: #1f2937; 
            min-height: 100vh; 
        }
        .font-ticket { font-family: 'Space Grotesk', sans-serif; }

        .menu-item {
            transition: all 0.2s ease;
        }
        .menu-item:hover {
            background-color: #FFF2E5;
            color: #0F3843;
        }

        .pattern-bg {
            background-image: radial-gradient(#0F3843 0.75px, transparent 0.75px);
            background-size: 16px 16px;
            opacity: 0.04;
        }

        .admin-chat-bg {
            background-color: #f8fafc;
            background-image: radial-gradient(#cbd5e1 0.75px, transparent 0.75px);
            background-size: 16px 16px;
        }
    </style>
</head>
<body class="w-full flex flex-col items-center overflow-x-hidden py-4 md:py-8 pb-16 px-4"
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

    <!-- WRAPPER UTAMA -->
    <div class="w-full max-w-5xl md:max-w-7xl relative grid grid-cols-1 md:grid-cols-12 gap-6 p-2 md:p-6 my-auto">

        @php
            use Illuminate\Support\Facades\DB;
            use Illuminate\Support\Facades\Schema;

            $userReservations = method_exists(auth()->user(), 'reservasiVillas') 
                ? auth()->user()->reservasiVillas()->latest()->get() 
                : (isset($reservations) ? $reservations : collect());

            $now = \Carbon\Carbon::now();

            // 1. TIKET AKTIF (Belum checkout jam 12:00)
            $activeTickets = $userReservations->filter(function($res) use ($now) {
                $statusLower = strtolower($res->status);
                $statusValid = in_array($statusLower, ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in', 'pending']);
                $checkOutLimit = \Carbon\Carbon::parse($res->check_out)->setTime(12, 0, 0);
                return $statusValid && $now->lte($checkOutLimit);
            });

            // 2. RIWAYAT PESANAN (Selesai, Batal, atau Sudah lewat jam 12:00)
            $historyTickets = $userReservations->filter(function($item) use ($now) {
                $statusLower = strtolower($item->status);
                $isExplicitHistory = in_array($statusLower, ['completed', 'checked_out', 'cancelled', 'refunded', 'expire', 'deny', 'failed']);
                $checkOutLimit = \Carbon\Carbon::parse($item->check_out)->setTime(12, 0, 0);
                $isPastCheckout = $now->gt($checkOutLimit);
                return $isExplicitHistory || $isPastCheckout;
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
        <div class="md:col-span-12 flex items-center justify-between pb-2">
            <a href="{{ route('home') }}" class="w-9 h-9 rounded-full flex items-center justify-center transition shadow-xs cursor-pointer" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.3);">
                <svg class="w-5 h-5" style="color: #F09A37;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-base font-extrabold text-stone-900 tracking-wide font-ticket md:text-lg">Profile</h1>

            <!-- KELOMPOK TOMBOL KANAN ATAS -->
            <div class="flex items-center gap-1.5 relative">

                <!-- IKON LONCENG NOTIFIKASI -->
                <div class="relative" x-data="{ bellDropdown: false }">
                    <button @click="bellDropdown = !bellDropdown" class="relative w-9 h-9 rounded-full flex items-center justify-center transition shadow-xs cursor-pointer" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.3);" title="Notifikasi Pesan & Refund">
                        <svg class="w-5 h-5" style="color: #F09A37;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadRepliesCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-[#FFA842] ring-2 ring-white rounded-full animate-pulse"></span>
                        @endif
                    </button>

                    <!-- DROPDOWN RIWAYAT PESAN & NOTIFIKASI REFUND -->
                    <div x-show="bellDropdown" @click.outside="bellDropdown = false" x-cloak class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-stone-200 py-3 z-[999] text-xs">
                        <div class="px-4 pb-2 border-b border-stone-100 flex justify-between items-center">
                            <span class="font-bold text-stone-900">Pusat Notifikasi & Balasan</span>
                            <span class="bg-[#0F3843]/10 text-[#0F3843] text-[10px] px-2 py-0.5 rounded-full font-bold">{{ $myServices->count() }} Total</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-stone-100">
                            @forelse($myServices as $srv)
                                @php
                                    $isRefundMsg = str_contains(strtolower($srv->message ?? ''), 'refund');
                                @endphp
                                <div class="p-3 hover:bg-stone-50 transition cursor-pointer" @click="bellDropdown = false; activeModal = 'serviceModal'">
                                    <div class="flex justify-between items-center mb-1">
                                        <div class="flex items-center gap-1.5">
                                            @if($isRefundMsg)
                                                <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-1.5 py-0.2 rounded border border-emerald-200 uppercase">Refund Sukses</span>
                                            @else
                                                <span class="font-bold text-stone-800">Layanan & Kendala</span>
                                            @endif
                                        </div>
                                        <span class="text-[9px] text-stone-400">{{ \Carbon\Carbon::parse($srv->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-stone-600 text-[11px] truncate">Pesan: {{ $srv->message }}</p>
                                    @if(!empty($srv->admin_reply))
                                        <p class="text-[#0F3843] text-[11px] font-semibold truncate mt-0.5">Admin: {{ $srv->admin_reply }}</p>
                                    @else
                                        <p class="text-amber-600 text-[10px] italic mt-0.5">Menunggu respon admin...</p>
                                    @endif
                                </div>
                            @empty
                                <div class="p-4 text-center text-stone-400 italic">
                                    Belum ada notifikasi atau riwayat pesan.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- TOMBOL SETTING PROFIL -->
                <button @click="activeModal = 'editProfile'" class="w-9 h-9 rounded-full flex items-center justify-center transition shadow-xs cursor-pointer group" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.3);" title="Edit Profile">
                    <svg class="w-5 h-5 transition" style="color: #F09A37;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
            </div>
        </div>

        <!-- KOLOM 1: PROFIL & MENU ACCORDION DI KIRI -->
        <div class="md:col-span-4 flex flex-col justify-between space-y-6 pb-6 relative overflow-visible">

            <div class="space-y-5 relative z-10">
                <!-- FOTO & INFO UTAMA -->
                <div class="flex flex-col items-center text-center space-y-3 pt-1">
                    <div class="relative group">
                        <form id="avatarForm" action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                            <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                            <input type="hidden" name="phone_number" value="{{ auth()->user()->phone_number }}">
                            <input type="hidden" name="remove_photo" id="removePhotoInput" value="0">

                            <div class="w-24 h-24 rounded-full border-4 border-orange-100 shadow-lg flex items-center justify-center text-2xl font-extrabold text-stone-700 uppercase overflow-hidden shrink-0 bg-white relative">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" alt="Preview Foto" class="w-full h-full object-cover rounded-full">
                                </template>
                                <template x-if="!photoPreview">
                                    @if(auth()->user()->poto_profile)
                                        <img src="{{ asset('storage/' . auth()->user()->poto_profile) }}" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                                    @else
                                        <span>{{ substr(auth()->user()->name, 0, 2) }}</span>
                                    @endif
                                </template>
                            </div>

                            <label for="avatarUploadInput" 
                                   class="absolute bottom-0 right-0 w-8 h-8 rounded-full shadow-md border-2 border-white flex items-center justify-center cursor-pointer transition hover:scale-110 active:scale-95" 
                                   style="background-color: #0F3843; color: #FFA842;" 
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
                                class="text-[11px] font-semibold text-rose-500 hover:text-rose-700 hover:underline cursor-pointer flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Hapus Foto</span>
                        </button>
                    @endif

                    <div class="space-y-1">
                        <h2 class="text-base font-bold tracking-tight" style="color: #F09A37;">{{ auth()->user()->name }}</h2>
                        <p class="text-xs text-stone-400 font-medium break-all">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <!-- MINI STATS WIDGET -->
                <div class="grid grid-cols-2 gap-2 pt-1">
                    <div class="p-2.5 rounded-2xl text-center shadow-xs" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.2);">
                        <span class="block text-base font-black font-ticket" style="color: #F09A37;">{{ $activeTickets->count() }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider" style="color: #F09A37;">Aktif Booking</span>
                    </div>
                    <div class="p-2.5 rounded-2xl text-center shadow-xs" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.2);">
                        <span class="block text-base font-black font-ticket" style="color: #F09A37;">{{ $historyTickets->count() }}</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider" style="color: #F09A37;">Riwayat / Batal</span>
                    </div>
                </div>
            </div>

            <!-- BANNER INFORMASI MINI -->
            <div class="bg-gradient-to-r from-[#0F3843] to-[#18414D] p-4 rounded-3xl text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3 relative overflow-hidden mt-2">
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-xl pointer-events-none"></div>

                <div class="space-y-1.5 relative z-10 flex-1">
                    <span class="bg-[#FFA842] text-stone-900 text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider inline-block">Fasilitas Eksklusif</span>
                    <h3 class="font-bold text-sm text-white">Nikmati Liburan Nyaman di Kampoeng Ulin Cikidang</h3>
                    <p class="text-[11px] text-slate-200">Setiap booking villa aktif berhak mendapatkan akses Free Pass kawasan wisata.</p>

                    <div class="pt-1">
                        <a href="{{ route('villas.index') }}" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-extrabold shadow-sm transition hover:scale-[1.02] active:scale-[0.98] cursor-pointer"
                           style="background-color: #FFA842; color: #0F3843;">
                            <span>Eksplor & Booking Villa</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- LIST MENU PENGATURAN -->
            <div class="space-y-1 pt-3 border-t border-stone-200/60 relative z-10">

                <!-- Detail Profile -->
                <div @click="activeModal = 'detailProfile'" class="menu-item bg-white border border-stone-200/80 flex items-center justify-between py-2.5 px-3 rounded-xl cursor-pointer shadow-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <span class="text-xs font-semibold text-stone-800">Detail Profile</span>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- 1. Booking & Nota Villa (DROPDOWN KE BAWAH) -->
                <div>
                    <div @click="showBookingDropdown = !showBookingDropdown; if(showBookingDropdown) showHistoryDropdown = false;" 
                         class="menu-item flex items-center justify-between py-2.5 px-3 rounded-xl cursor-pointer shadow-xs" 
                         style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.2);" 
                         :class="showBookingDropdown ? 'border-[#0F3843]' : ''">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold" style="color: #0F3843;">Booking & Nota Villa</span>
                                @if($activeTickets->count() > 0)
                                    <span class="text-[10px] font-bold px-1.5 py-0.2 rounded-full" style="background-color: #0F3843; color: #FFA842;">{{ $activeTickets->count() }}</span>
                                @endif
                            </div>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" style="color: #0F3843;" :class="showBookingDropdown ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>

                    <!-- SUB-MENU BOOKING AKTIF DI KIRI -->
                    <div x-show="showBookingDropdown" x-cloak class="pl-4 pr-1 py-2 space-y-2 my-1 ml-4" style="border-left: 2px solid #0F3843;">
                        @forelse($activeTickets as $reservation)
                            @php
                                $villaObj = $reservation->villa ?? $reservation->katalogVilla ?? null;
                                $namaVilla = $villaObj->name ?? $villaObj->nama_villa ?? 'Villa Cicalobak';
                                $rawCode = $reservation->booking_code ?? $reservation->code ?? ('RES-' . str_pad($reservation->id, 5, '0', STR_PAD_LEFT));
                                $kodeBooking = str_starts_with(strtoupper($rawCode), 'KUC-') ? $rawCode : 'KUC-' . ltrim($rawCode, 'KUC-');
                            @endphp
                            <div class="p-2.5 rounded-xl border border-stone-200 space-y-1.5 shadow-2xs transition" 
                                 :class="selectedReservationId === {{ $reservation->id }} ? 'ring-2 ring-[#0F3843] bg-white' : 'bg-[#FFF2E5]'">
                                <div class="flex justify-between items-center">
                                    <span class="text-[10px] font-mono font-bold" style="color: #0F3843;">{{ $kodeBooking }}</span>
                                    <span class="text-[9px] uppercase font-bold text-emerald-600 bg-emerald-50 px-1.5 py-0.2 rounded">Aktif</span>
                                </div>
                                <p class="text-xs font-bold truncate" style="color: #0F3843;">{{ $namaVilla }}</p>
                                
                                <button type="button" 
                                        @click="selectedReservationId = (selectedReservationId === {{ $reservation->id }} ? null : {{ $reservation->id }})" 
                                        class="w-full text-center text-[10px] font-bold py-1.5 rounded-lg shadow-2xs transition cursor-pointer" 
                                        :style="selectedReservationId === {{ $reservation->id }} ? 'background-color: #FFA842; color: #0F3843;' : 'background-color: #0F3843; color: #FFA842;'" 
                                        x-text="selectedReservationId === {{ $reservation->id }} ? '✕ Sembunyikan Nota' : 'Lihat Detail Nota'">
                                </button>
                            </div>
                        @empty
                            <p class="text-[11px] text-stone-400 italic py-1">Tidak ada booking aktif.</p>
                        @endforelse
                    </div>
                </div>

                <!-- 2. RIWAYAT PESANAN (DROPDOWN KE BAWAH) -->
                <div>
                    <div @click="showHistoryDropdown = !showHistoryDropdown; if(showHistoryDropdown) showBookingDropdown = false;" 
                         class="menu-item flex items-center justify-between py-2.5 px-3 rounded-xl cursor-pointer shadow-xs bg-white border border-stone-200/80"
                         :class="showHistoryDropdown ? 'border-[#0F3843] !bg-[#FFF2E5]' : ''">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-stone-800">Riwayat Pesanan</span>
                                @if($historyTickets->count() > 0)
                                    <span class="bg-stone-200 text-stone-700 text-[10px] font-bold px-1.5 py-0.2 rounded-full">{{ $historyTickets->count() }}</span>
                                @endif
                            </div>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200 text-stone-400" :class="showHistoryDropdown ? 'rotate-90 !text-[#0F3843]' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </div>

                    <!-- SUB-MENU RIWAYAT PESANAN -->
                    <div x-show="showHistoryDropdown" x-cloak class="pl-4 pr-1 py-2 space-y-2.5 my-1 ml-4" style="border-left: 2px solid #0F3843;">
                        @forelse($historyTickets as $item)
                            @php 
                                $itemVillaObj = $item->villa ?? $item->katalogVilla ?? null;
                                $itemVillaId = $itemVillaObj->id ?? 1;
                                $itemNamaVilla = $itemVillaObj->name ?? $itemVillaObj->nama_villa ?? 'Villa Cicalobak';
                                $statusLower = strtolower($item->status);
                                $isCancelledOrRefunded = in_array($statusLower, ['cancelled', 'refunded']);

                                $infoBatal = $isCancelledOrRefunded && !empty($item->pembatalan) 
                                    ? (is_array($item->pembatalan) ? $item->pembatalan : json_decode($item->pembatalan, true)) 
                                    : null;
                                $isRefundSelesai = isset($infoBatal['status_refund']) && $infoBatal['status_refund'] === 'selesai';

                                $hasReviewed = in_array($item->id, $reviewedReservationIds);
                            @endphp
                            <div class="p-3 rounded-2xl border border-stone-200 bg-white space-y-2 shadow-2xs text-xs">
                                <div class="flex justify-between items-start gap-1">
                                    <div>
                                        <h4 class="font-bold text-stone-900 leading-tight">{{ $itemNamaVilla }}</h4>
                                        <span class="text-[10px] text-stone-400 block mt-0.5">{{ \Carbon\Carbon::parse($item->check_in)->translatedFormat('d M Y') }}</span>
                                    </div>

                                    @if($isCancelledOrRefunded)
                                        @if($isRefundSelesai)
                                            <span class="bg-emerald-100 text-emerald-800 text-[9px] font-bold px-2 py-0.5 rounded-full border border-emerald-300 uppercase">
                                                ✓ Refund 100%
                                            </span>
                                        @else
                                            <span class="bg-amber-100 text-amber-800 text-[9px] font-bold px-2 py-0.5 rounded-full border border-amber-300 uppercase">
                                                Proses Refund
                                            </span>
                                        @endif
                                    @else
                                        <span class="bg-stone-100 text-stone-600 text-[9px] font-bold px-2 py-0.5 rounded-full border border-stone-200 uppercase">
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between pt-1 border-t border-stone-100">
                                    <span class="font-ticket font-bold text-stone-700 text-[11px]">Rp {{ number_format($item->total_price ?? 0, 0, ',', '.') }}</span>
                                    
                                    @if(!$isCancelledOrRefunded)
                                        @if($hasReviewed)
                                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-emerald-700 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-200">
                                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                Sudah Diulas
                                            </span>
                                        @else
                                            <button type="button" 
                                                    @click="openReviewModal('{{ $item->id }}', '{{ $itemVillaId }}', '{{ $itemNamaVilla }}')" 
                                                    class="bg-amber-500 hover:bg-amber-600 text-white font-bold text-[10px] px-2.5 py-1 rounded-lg shadow-2xs transition cursor-pointer flex items-center gap-1">
                                                <span>★ Beri Ulasan & Media</span>
                                            </button>
                                        @endif
                                    @else
                                        <span class="text-[9px] text-stone-400 italic">Dibatalkan</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-[11px] text-stone-400 italic py-1">Belum ada riwayat pesanan.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Service & Lapor Kendala -->
                <div @click="activeModal = 'serviceModal'" class="menu-item flex items-center justify-between py-2.5 px-3 rounded-xl cursor-pointer shadow-xs" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.2);">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold" style="color: #0F3843;">Pusat Layanan (Chat)</span>
                            @if($unreadRepliesCount > 0)
                                <span class="text-[9px] font-extrabold px-1.5 py-0.2 rounded-full" style="background-color: #0F3843; color: #FFA842;">{{ $unreadRepliesCount }} Balasan</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-4 h-4" style="color: #0F3843;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Menu Ulasan & Testimoni Saya -->
                <div @click="activeModal = 'myReviewsModal'" class="menu-item bg-white border border-stone-200/80 flex items-center justify-between py-2.5 px-3 rounded-xl cursor-pointer shadow-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-stone-800">Ulasan & Testimoni Saya</span>
                            @if($myReviews->count() > 0)
                                <span class="text-[10px] font-bold px-1.5 py-0.2 rounded-full bg-amber-100 text-amber-800 border border-amber-200">{{ $myReviews->count() }}</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Change Password -->
                <div @click="activeModal = 'changePassword'" class="menu-item flex items-center justify-between py-2.5 px-3 rounded-xl cursor-pointer shadow-xs" style="background-color: #FFF2E5; border: 1px solid rgba(240, 154, 55, 0.2);">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <span class="text-xs font-semibold" style="color: #0F3843;">Change Password</span>
                    </div>
                    <svg class="w-4 h-4" style="color: #0F3843;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </div>

                <!-- Log out -->
                <form action="{{ route('logout') }}" method="POST" class="pt-1">
                    @csrf
                    <button type="submit" class="w-full menu-item bg-white border border-stone-200/80 flex items-center justify-between py-2.5 px-3 rounded-xl text-rose-600 font-semibold cursor-pointer text-left shadow-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="background-color: #0F3843; color: #FFA842;">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </div>
                            <span class="text-xs font-bold">Log out</span>
                        </div>
                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- KOLOM 2: TAMPILAN UTAMA KANAN (NOTA YANG DIPILIH) -->
        <div class="md:col-span-8 space-y-4 w-full">

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-3.5 bg-rose-50 text-rose-800 border border-rose-200 rounded-2xl text-xs font-bold flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- KONDISI KOSONG -->
            <div x-show="selectedReservationId === null" x-cloak class="bg-white p-12 rounded-3xl border border-stone-200 text-center space-y-3 shadow-sm h-full flex flex-col items-center justify-center min-h-[400px]">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto shadow-xs" style="background-color: #0F3843; color: #FFA842;">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-stone-900 font-ticket">Informasi Booking & Nota</h3>
                    <p class="text-xs text-stone-400 max-w-sm mx-auto">Klik tombol <span class="font-bold text-stone-800">"Lihat Detail Nota"</span> pada salah satu unit di menu sebelah kiri untuk menampilkan rincian nota di sini.</p>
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

                <div x-show="selectedReservationId === {{ $reservation->id }}" x-cloak class="space-y-4">
                    
                    <div class="flex items-center justify-between px-1 pt-1">
                        <div class="flex items-center gap-2">
                            <button @click="selectedReservationId = null" class="w-7 h-7 rounded-full bg-stone-100 hover:bg-stone-200 flex items-center justify-center text-stone-700 transition cursor-pointer" title="Tutup Nota">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-stone-700">Rincian Nota: {{ $namaVilla }}</h3>
                        </div>
                        <span class="text-[11px] font-medium px-2.5 py-0.5 rounded-full border" style="background-color: #FFF2E5; color: #0F3843; border-color: rgba(15, 56, 67, 0.25);">Siap Check-In</span>
                    </div>

                    <div class="bg-white p-5 rounded-3xl border border-stone-200 shadow-sm space-y-4">

                        <!-- AREA NOTA RESMI -->
                        <div id="nota-pdf-{{ $reservation->id }}" class="bg-white p-6 rounded-2xl space-y-4 text-black border border-stone-200 shadow-2xs">

                            <!-- KOP NOTA -->
                            <div class="flex items-center justify-between border-b-2 border-stone-200 pb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-stone-200 shrink-0 bg-stone-50 flex items-center justify-center">
                                        <img src="{{ asset('images/logoKUC.jpg') }}" alt="Logo Kampoeng Ulin Cikidang" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="font-extrabold text-[11px] tracking-widest uppercase" style="color: #0F3843 !important;">KAMPOENG ULIN CIKIDANG</h4>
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
                                    <p class="text-stone-700" style="color: #44403c !important;"><span class="font-medium">Check-Out:</span> {{ $checkOutDate->translatedFormat('d M Y') }} (12:00 WIB)</p>
                                </div>
                            </div>

                            <!-- TABEL RINCIAN ITEM -->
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

                                                    <div class="mt-1 space-y-0.5">
                                                        <span class="text-[10px] text-emerald-600 font-semibold block" style="color: #059669 !important;">✓ Free Pass Masuk Kawasan Wisata</span>
                                                        <span class="text-[10px] text-emerald-600 font-semibold block" style="color: #059669 !important;">✓ Termasuk Sarapan Pagi (Free Breakfast)</span>
                                                        <span class="text-[10px] text-amber-600 font-semibold block" style="color: #d97706 !important;">✕ Tidak Menyediakan Toiletries & Sandal Slippers</span>
                                                    </div>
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

                            <!-- QR CODE CHECK-IN -->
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
                        <div class="pt-1 flex flex-col sm:flex-row items-center justify-end gap-2">
                            @if($isPaid)
                                <button @click="downloadPdfDirect('nota-pdf-{{ $reservation->id }}', 'Nota-Booking-{{ $kodeBooking }}')" 
                                        :disabled="isDownloading"
                                        class="w-full sm:w-auto flex-1 text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm inline-flex items-center justify-center gap-1.5 transition cursor-pointer disabled:opacity-50" style="background-color: #0F3843; color: #FFA842;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span x-text="isDownloading ? 'Mengunduh Dokumen Nota...' : 'Unduh Nota Resmi (PDF)'"></span>
                                </button>

                                @if($canCancel)
                                    <button type="button" 
                                            @click="activeModal = 'cancelModal-{{ $reservation->id }}'" 
                                            class="w-full sm:w-auto text-xs font-bold px-4 py-2.5 rounded-xl border border-rose-300 text-rose-600 bg-rose-50 hover:bg-rose-100 transition cursor-pointer flex items-center justify-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        <span>Batalkan Pesanan</span>
                                    </button>
                                @else
                                    <span class="text-[10px] text-stone-400 italic px-2 text-center sm:text-right">
                                        (Non-Refundable: Pembatalan ditutup H-3 check-in)
                                    </span>
                                @endif
                            @else
                                <a href="{{ route('reservasi.payment', $reservation->id) }}" class="w-full text-center bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm">Selesaikan Pembayaran Sekarang</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>

    <!-- MODAL FORM REVIEW/ULASAN VILLA DENGAN INPUT FOTO & VIDEO MULTIPLE/DINAMIS -->
    <div x-show="activeModal === 'reviewModal'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4 overflow-y-auto">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-md rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100 my-auto max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <h3 class="font-bold text-base text-stone-900">Ulasan & Rating Villa</h3>
                    <p class="text-[10px] text-stone-400">Bagikan penilaian, komentar, foto, serta video liburan Anda.</p>
                </div>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>
            <form action="{{ route('user.review.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="reservation_id" x-model="selectedReviewReservationId">
                <input type="hidden" name="villa_id" x-model="selectedReviewVillaId">

                <div class="text-center space-y-1 bg-stone-50 p-2.5 rounded-xl border border-stone-100">
                    <p class="text-[11px] text-stone-500 font-medium">Ulasan untuk Unit:</p>
                    <p class="font-black text-[#0F3843] text-sm" x-text="selectedReviewVillaName"></p>
                </div>

                <!-- Bintang Rating -->
                <div class="flex flex-col items-center gap-1">
                    <div class="flex justify-center gap-2">
                        <template x-for="i in 5">
                            <button type="button" @click="rating = i" class="text-3xl cursor-pointer transition transform hover:scale-110" :class="i <= rating ? 'text-amber-400' : 'text-stone-300'">★</button>
                        </template>
                    </div>
                    <span class="text-[10px] font-bold text-stone-500 tracking-wider uppercase" x-text="rating + ' dari 5 Bintang'"></span>
                </div>
                <input type="hidden" name="rating" x-model="rating">

                <!-- Komentar Ulasan -->
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Komentar / Pengalaman Anda</label>
                    <textarea name="comment" x-model="reviewComment" rows="3" required placeholder="Ceritakan pengalaman menginap, kebersihan, pemandangan, dan kenyamanan villa..." class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-stone-50 border border-stone-200 resize-none focus:outline-none focus:border-[#0F3843]"></textarea>
                </div>

                <!-- INPUT FOTO TESTIMONI -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-stone-700">Lampirkan Foto (Opsional)</label>
                        <span class="text-[10px] text-stone-400" x-text="reviewPhotoPreviews.length + ' Foto dipilih'"></span>
                    </div>
                    
                    <div class="border-2 border-dashed border-stone-300 hover:border-[#0F3843] rounded-2xl p-3 text-center transition bg-stone-50/50">
                        <input type="file" name="photos[]" multiple accept="image/*" x-ref="reviewPhotoInput" class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0F3843] file:text-[#FFA842] hover:file:bg-[#18414D] cursor-pointer" @change="handleReviewPhotos($event)">
                        <p class="text-[9px] text-stone-400 mt-1">Pilih banyak foto bebas (JPG, PNG, WEBP).</p>
                    </div>

                    <div x-show="reviewPhotoPreviews.length > 0" class="flex gap-2 overflow-x-auto py-1.5 no-scrollbar">
                        <template x-for="(src, idx) in reviewPhotoPreviews" :key="'preview-p-' + idx">
                            <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-stone-300 relative shadow-2xs group">
                                <img :src="src" class="w-full h-full object-cover">
                                <button type="button" @click="removeReviewPhoto(idx)" class="absolute top-1 right-1 w-4 h-4 bg-rose-600 text-white rounded-full flex items-center justify-center text-[9px] font-bold opacity-80 hover:opacity-100 cursor-pointer shadow-xs" title="Hapus foto ini">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- INPUT VIDEO TESTIMONI -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-stone-700">Lampirkan Video (Opsional)</label>
                        <span class="text-[10px] text-stone-400" x-text="reviewVideoPreviews.length + ' Video dipilih'"></span>
                    </div>

                    <div class="border-2 border-dashed border-stone-300 hover:border-[#0F3843] rounded-2xl p-3 text-center transition bg-stone-50/50">
                        <input type="file" name="videos[]" multiple accept="video/*" x-ref="reviewVideoInput" class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0F3843] file:text-[#FFA842] hover:file:bg-[#18414D] cursor-pointer" @change="handleReviewVideos($event)">
                        <p class="text-[9px] text-stone-400 mt-1">Pilih video dokumentasi suasana (MP4, MOV, WEBM).</p>
                    </div>

                    <div x-show="reviewVideoPreviews.length > 0" class="flex gap-2 overflow-x-auto py-1.5 no-scrollbar">
                        <template x-for="(vSrc, vIdx) in reviewVideoPreviews" :key="'preview-v-' + vIdx">
                            <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 border border-stone-300 relative bg-stone-900 flex items-center justify-center shadow-2xs group">
                                <video :src="vSrc" class="w-full h-full object-cover opacity-60"></video>
                                <span class="absolute text-[8px] text-white font-bold bg-black/70 px-1 py-0.5 rounded pointer-events-none">VID</span>
                                <button type="button" @click="removeReviewVideo(vIdx)" class="absolute top-1 right-1 w-4 h-4 bg-rose-600 text-white rounded-full flex items-center justify-center text-[9px] font-bold opacity-80 hover:opacity-100 cursor-pointer shadow-xs" title="Hapus video ini">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-stone-100">
                    <button type="button" @click="activeModal = null" class="bg-stone-100 text-stone-700 px-4 py-2.5 rounded-xl text-xs font-bold cursor-pointer hover:bg-stone-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold cursor-pointer shadow-md transition" style="background-color: #0F3843; color: #FFA842;">Kirim Ulasan & Media</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DAFTAR ULASAN & TESTIMONI SAYA LENGKAP DENGAN MEDIA -->
    <div x-show="activeModal === 'myReviewsModal'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-lg rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <h3 class="font-bold text-base text-stone-900">Ulasan & Testimoni Saya</h3>
                    <p class="text-[10px] text-stone-400">Daftar testimoni, foto, dan video yang telah Anda bagikan.</p>
                </div>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>
            <div class="space-y-3.5">
                @forelse($myReviews as $rev)
                    @php
                        $revPhotos = is_array($rev->photos) ? $rev->photos : (is_string($rev->photos) ? json_decode($rev->photos, true) ?? [$rev->photos] : []);
                        $revVideos = is_array($rev->videos) ? $rev->videos : (is_string($rev->videos) ? json_decode($rev->videos, true) ?? ($rev->video ? [$rev->video] : []) : []);
                    @endphp
                    <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200 space-y-2 text-xs">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-bold text-stone-900 text-sm">{{ $rev->villa_name ?? 'Villa Kampoeng Ulin' }}</h4>
                                <span class="text-[10px] text-stone-400">{{ \Carbon\Carbon::parse($rev->created_at)->translatedFormat('d F Y, H:i') }}</span>
                            </div>
                            <div class="text-amber-400 text-sm font-bold tracking-tight">
                                @for($s = 1; $s <= 5; $s++)
                                    <span>{{ $s <= ($rev->rating ?? 5) ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>

                        <p class="text-stone-700 bg-white p-3 rounded-xl border border-stone-100 leading-relaxed font-medium">
                            "{{ $rev->comment ?? '-' }}"
                        </p>

                        <!-- TAMPILAN LAMPIRAN FOTO & VIDEO -->
                        @if(count($revPhotos) > 0 || count($revVideos) > 0)
                            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-1">
                                @foreach($revPhotos as $photo)
                                    @php $imgSrc = Str::startsWith($photo, 'http') ? $photo : asset('storage/' . $photo); @endphp
                                    <button type="button" @click="openMedia('{{ $imgSrc }}', 'image')" class="w-14 h-14 rounded-xl overflow-hidden shrink-0 border border-stone-200 relative group cursor-pointer shadow-2xs">
                                        <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                    </button>
                                @endforeach

                                @foreach($revVideos as $video)
                                    @php $videoSrc = Str::startsWith($video, 'http') ? $video : asset('storage/' . $video); @endphp
                                    <button type="button" @click="openMedia('{{ $videoSrc }}', 'video')" class="w-14 h-14 rounded-xl overflow-hidden shrink-0 border border-stone-200 bg-stone-900 relative group cursor-pointer flex items-center justify-center shadow-2xs">
                                        <video src="{{ $videoSrc }}" class="w-full h-full object-cover opacity-60"></video>
                                        <span class="absolute w-5 h-5 rounded-full bg-black/70 flex items-center justify-center pl-0.5 text-[#FFA842]">
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-stone-400 italic space-y-1">
                        <p class="text-xs font-semibold text-stone-600">Belum ada ulasan yang Anda kirimkan.</p>
                        <p class="text-[10px]">Setelah selesai menginap, berikan ulasan Anda melalui menu Riwayat Pesanan.</p>
                    </div>
                @endforelse
            </div>
            <div class="flex justify-end pt-2">
                <button type="button" @click="activeModal = null" class="w-full bg-stone-100 text-stone-700 py-2.5 rounded-xl text-xs font-bold cursor-pointer hover:bg-stone-200 transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL LIGHTBOX PREVIEW FOTO / VIDEO -->
    <div x-show="previewMediaModal" class="fixed inset-0 bg-black/85 backdrop-blur-md flex items-center justify-center p-4 z-[9999]" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="relative max-w-3xl w-full max-h-[88vh] flex items-center justify-center">
            <button @click="closeMedia()" class="absolute -top-10 right-0 text-white/80 hover:text-white text-xs font-bold flex items-center gap-1 cursor-pointer">
                Tutup ✕
            </button>

            <template x-if="activeMediaType === 'image'">
                <img :src="activeMediaUrl" class="max-h-[82vh] max-w-full rounded-2xl shadow-2xl object-contain border border-white/10">
            </template>

            <template x-if="activeMediaType === 'video'">
                <video :src="activeMediaUrl" controls autoplay class="max-h-[82vh] max-w-full rounded-2xl shadow-2xl border border-white/10 bg-black"></video>
            </template>
        </div>
    </div>

    <!-- MODAL PUSAT LAYANAN & BANTUAN (PENANGANAN RESPONS ANTI-ALERT ERROR) -->
    <!-- MODAL PUSAT LAYANAN & BANTUAN (REAL-TIME AUTO POLLING) -->
<div x-show="activeModal === 'serviceModal'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
    <div @click.outside="activeModal = null" class="bg-white w-full max-w-md rounded-3xl overflow-hidden shadow-2xl border border-stone-100 flex flex-col h-[640px]"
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
         
         <!-- (Bagian HTML Isi Chat Tetap Sama Seperti Sebelumnya) -->

            <!-- HEADER CHAT -->
            <div class="bg-[#0F3843] text-white px-4 py-3.5 flex items-center justify-between shrink-0 border-b border-[#FFA842]/20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#FFA842]/20 text-[#FFA842] flex items-center justify-center font-bold text-sm border border-[#FFA842]/30">
                        AD
                    </div>
                    <div>
                        <h3 class="font-bold text-sm leading-tight text-[#FFA842]">Admin Pusat / Resepsionis</h3>
                        <p class="text-[10px] text-emerald-400 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Online - Kampoeng Ulin Cikidang
                        </p>
                    </div>
                </div>
                <button @click="activeModal = null" class="text-slate-300 hover:text-white font-bold text-lg px-2 cursor-pointer">✕</button>
            </div>

            <!-- LIST PESAN & CHAT -->
            <div x-ref="chatContainer" class="flex-1 admin-chat-bg p-4 overflow-y-auto space-y-4 text-xs scroll-smooth">
                <div class="text-center my-1">
                    <span class="bg-slate-200 text-slate-600 text-[10px] px-3 py-1 rounded-lg shadow-2xs inline-block font-medium">
                        🔒 Chat terhubung langsung dengan resepsionis dan admin operasional.
                    </span>
                </div>

                <template x-for="srv in servicesList" :key="srv.id">
                    <div class="space-y-3">
                        <!-- Pesan Tamu (Kanan) -->
                        <div class="flex flex-col items-end cursor-pointer group" @click="deleteMessage(srv.id)">
                            <div class="bg-[#0F3843] text-white px-4 py-2.5 rounded-2xl rounded-tr-xs max-w-[85%] shadow-sm space-y-2 group-hover:bg-rose-900 transition relative">
                                <span class="absolute top-1 left-2 text-[9px] text-[#FFA842] opacity-0 group-hover:opacity-100 font-bold">Hapus ✕</span>
                                <template x-if="srv.photo">
                                    <a :href="'{{ asset('storage') }}/' + srv.photo" target="_blank" @click.stop>
                                        <img :src="'{{ asset('storage') }}/' + srv.photo" class="rounded-xl max-h-48 object-cover w-full cursor-pointer border border-white/20">
                                    </a>
                                </template>
                                <template x-if="srv.message && srv.message !== '[Mengirim Lampiran Foto]'">
                                    <p class="text-xs leading-relaxed" x-text="srv.message"></p>
                                </template>
                                <span class="text-[9px] text-slate-300 block text-right pt-0.5" x-text="new Date(srv.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                            </div>
                        </div>

                        <!-- Balasan Admin (Kiri) -->
                        <template x-if="srv.admin_reply">
                            <div class="flex flex-col items-start">
                                <div class="bg-white text-stone-900 px-4 py-2.5 rounded-2xl rounded-tl-xs max-w-[85%] shadow-sm space-y-1 border border-slate-200">
                                    <span class="text-[10px] font-extrabold text-[#0F3843] block">Admin Pusat</span>
                                    <p class="text-xs leading-relaxed" x-text="srv.admin_reply"></p>
                                    <span class="text-[9px] text-slate-400 block text-right" x-text="new Date(srv.updated_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- PRATINJAU FOTO YANG AKAN DIKIRIM -->
            <div x-show="chatPhotoPreview" x-cloak class="px-4 py-2 bg-slate-100 border-t border-slate-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <img :src="chatPhotoPreview" class="w-12 h-12 object-cover rounded-lg border border-slate-300">
                    <span class="text-[11px] text-slate-600 font-medium">Foto siap dilampirkan</span>
                </div>
                <button type="button" @click="chatPhotoPreview = null; $refs.chatPhotoInput.value = ''" class="text-rose-600 font-bold text-xs px-2 py-1 hover:underline cursor-pointer">Hapus</button>
            </div>

            <!-- INPUT CHAT -->
            <div class="bg-white p-3 shrink-0 border-t border-slate-200">
                <form action="{{ route('user.service.store') }}" @submit.prevent="sendChatMessage($event)" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                    @csrf
                    <label class="p-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer transition shrink-0" title="Ambil / Unggah Foto">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <input type="file" name="photo" accept="image/*" capture="environment" class="hidden" x-ref="chatPhotoInput" @change="handleChatPhoto">
                    </label>

                    <input type="text" name="message" x-model="chatText" autocomplete="off" placeholder="Ketik kendala atau pesan..." class="flex-1 bg-slate-50 px-4 py-2.5 rounded-full text-xs border border-slate-300 focus:outline-none focus:border-[#0F3843] text-stone-800 shadow-2xs" :disabled="isSending">

                    <button type="submit" :disabled="isSending" class="w-10 h-10 rounded-full flex items-center justify-center shadow-md transition shrink-0 cursor-pointer bg-[#0F3843] hover:bg-[#18414D] text-[#FFA842] disabled:opacity-50" title="Kirim Pesan">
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
        <div x-show="activeModal === 'cancelModal-{{ $reservation->id }}'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4">
            <div @click.outside="activeModal = null" class="bg-white w-full max-w-md rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
                <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                    <h3 class="font-bold text-base text-stone-900">Konfirmasi Pembatalan Booking</h3>
                    <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
                </div>

                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1">
                    <p class="font-bold">⚠️ Kebijakan Pengembalian Dana (Refund 100%):</p>
                    <p>Pembatalan Anda memenuhi syarat (minimal 3 hari sebelum tanggal check-in). Dana akan dikembalikan penuh 100% ke rekening Anda dalam waktu <strong>maksimal 14 hari kerja</strong>.</p>
                </div>

                <form action="{{ route('user.reservasi.cancel', $reservation->id) }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Nama Bank / E-Wallet</label>
                        <input type="text" name="refund_bank" placeholder="Contoh: BCA / Mandiri / BRI / GoPay" required class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 focus:outline-none focus:border-[#0F3843]">
                    </div>

                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Nomor Rekening / No. HP Akun</label>
                        <input type="text" name="refund_account_number" placeholder="Contoh: 1234567890" required class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 focus:outline-none focus:border-[#0F3843]">
                    </div>

                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Atas Nama Rekening</label>
                        <input type="text" name="refund_account_name" placeholder="Nama pemilik rekening sesuai buku tabungan" required class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 focus:outline-none focus:border-[#0F3843]">
                    </div>

                    <div>
                        <label class="block font-bold text-stone-700 mb-1">Alasan Pembatalan (Opsional)</label>
                        <textarea name="cancellation_reason" rows="2" placeholder="Tuliskan alasan pembatalan..." class="w-full px-3.5 py-2.5 rounded-xl bg-stone-50 border border-stone-200 resize-none focus:outline-none focus:border-[#0F3843]"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-stone-100">
                        <button type="button" @click="activeModal = null" class="px-4 py-2.5 rounded-xl bg-stone-100 font-bold text-stone-700 hover:bg-stone-200 transition">Kembali</button>
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Pengajuan pembatalan tidak dapat diubah kembali.')" class="px-4 py-2.5 rounded-xl bg-rose-600 text-white font-bold hover:bg-rose-700 transition">
                            Ajukan Pembatalan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endforeach

</body>
</html>