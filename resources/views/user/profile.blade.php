<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Kampoeng Ulin Cikidang</title>
    
    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f3f4f6;
            color: #1f2937;
            min-height: 100vh;
        }
        .font-ticket { font-family: 'Space Grotesk', sans-serif; }

        /* CLEAN IOS / MOBILE APP STYLE CARD */
        .app-container {
            background: #ffffff;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.08);
            border-radius: 2.5rem;
            border: 1px solid #e5e7eb;
        }

        .menu-item {
            transition: all 0.2s ease;
        }
        .menu-item:hover {
            background-color: #f9fafb;
        }

        /* TOMBOL MERAH ALA REFERENSI */
        .btn-ios-danger {
            background: #ef4444;
            color: #fff;
            transition: all 0.2s ease;
        }
        .btn-ios-danger:hover {
            background: #dc2626;
        }

        /* STYLING KHUSUS CETAK PDF / PRINT */
        @media print {
            body {
                background: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
            .app-container {
                background: white !important;
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</head>
<body class="w-full flex flex-col items-center overflow-x-hidden py-0 md:py-10 pb-16"
      x-data="{ 
          activeModal: null, 
          showTickets: true,
          showHistory: true,
          photoPreview: null,
          removePhoto: false,
          handlePhotoChange(e) {
              const file = e.target.files[0];
              if (file) {
                  this.removePhoto = false;
                  const reader = new FileReader();
                  reader.onload = (e) => { this.photoPreview = e.target.result; };
                  reader.readAsDataURL(file);
              }
          },
          downloadQr(url, filename) {
              fetch(url)
                  .then(response => response.blob())
                  .then(blob => {
                      const link = document.createElement('a');
                      link.href = window.URL.createObjectURL(blob);
                      link.download = filename;
                      document.body.appendChild(link);
                      link.click();
                      document.body.removeChild(link);
                  });
          },
          downloadPdf(reservationId) {
              window.print();
          }
      }">

    <!-- WRAPPER UTAMA GAYA LAYAR HP -->
    <div class="w-full max-w-md app-container overflow-hidden relative flex flex-col justify-between my-auto">
        
        <!-- BAGIAN ATAS: HEADER & PROFIL -->
        <div class="p-6 pb-2 space-y-6">
            
            <!-- TOP NAVIGASI (Back, Title, Settings Icon) -->
            <div class="flex items-center justify-between no-print pt-2">
                <a href="{{ route('home') }}" class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 flex items-center justify-center transition">
                    <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <h1 class="text-base font-bold text-stone-900 tracking-wide">Profile</h1>
                <button @click="activeModal = 'editProfile'" class="w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 flex items-center justify-center transition cursor-pointer">
                    <svg class="w-5 h-5 text-stone-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </button>
            </div>

            <!-- FOTO & INFO UTAMA -->
            <div class="flex flex-col items-center text-center space-y-3 pt-2 no-print">
                <div class="w-24 h-24 rounded-full border-2 border-stone-200 shadow-md flex items-center justify-center text-2xl font-extrabold text-stone-700 uppercase overflow-hidden shrink-0 bg-stone-100">
                    @if(auth()->user()->poto_profile)
                        <img src="{{ asset('storage/' . auth()->user()->poto_profile) }}" alt="Foto Profil" class="w-full h-full object-cover rounded-full">
                    @else
                        {{ substr(auth()->user()->name, 0, 2) }}
                    @endif
                </div>

                <div class="space-y-0.5">
                    <h2 class="text-lg font-bold text-stone-900 tracking-tight">{{ auth()->user()->name }}</h2>
                    <p class="text-xs text-stone-400 font-medium">{{ auth()->user()->email }}</p>
                </div>

                <!-- TOMBOL EDIT PROFILE MERAH -->
                <div class="w-full pt-1">
                    <button @click="activeModal = 'editProfile'" class="btn-ios-danger text-xs font-bold px-6 py-2.5 rounded-full shadow-md transition cursor-pointer inline-flex items-center gap-1.5">
                        <span>Edit Profile</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- ================= BAGIAN TIKET & RIWAYAT (DIPINDAHKAN KE BAWAH TOMBOL EDIT PROFILE) ================= -->
        <div class="px-6 py-3 space-y-4">
            @php
                $userReservations = method_exists(auth()->user(), 'reservasiVillas') 
                    ? auth()->user()->reservasiVillas()->latest()->get() 
                    : (isset($reservations) ? $reservations : collect());

                $activeTickets = $userReservations->filter(function($res) {
                    return in_array(strtolower($res->status), ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in', 'pending']);
                });

                $historyTickets = $userReservations->filter(function($item) {
                    return in_array(strtolower($item->status), ['completed', 'checked_out', 'cancelled', 'expire', 'deny', 'failed']);
                });
            @endphp

            <!-- BUKTI BOOKING / TIKET VILLA AKTIF -->
            <div class="space-y-3">
                <div class="flex items-center justify-between px-1 no-print">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Bukti Booking & Nota Villa</h3>
                    <button @click="showTickets = !showTickets" class="text-[11px] text-orange-600 font-bold hover:underline cursor-pointer">
                        <span x-text="showTickets ? 'Sembunyikan' : 'Tampilkan'"></span>
                    </button>
                </div>

                <div x-show="showTickets" class="space-y-3">
                    @forelse($activeTickets as $reservation)
                        @php
                            $statusLower = strtolower($reservation->status);
                            $isPaid = in_array($statusLower, ['confirmed', 'success', 'settlement', 'paid', 'approved', 'checked_in']);
                            
                            $checkInDate = \Carbon\Carbon::parse($reservation->check_in);
                            $checkOutDate = \Carbon\Carbon::parse($reservation->check_out);
                            $durationDays = $checkInDate->diffInDays($checkOutDate);
                            $durationDays = $durationDays > 0 ? $durationDays : 1;

                            $totalHarga = $reservation->total_harga ?? $reservation->total_price ?? 0;
                            $hargaPerMalam = $durationDays > 0 ? round($totalHarga / $durationDays) : $totalHarga;
                        @endphp
                        
                        <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between border-b border-stone-200 pb-2">
                                <div>
                                    <h4 class="font-bold text-[9px] tracking-wider text-orange-600 uppercase">KAMPOENG ULIN</h4>
                                    <h2 class="text-xs font-extrabold text-stone-900">NOTA BOOKING</h2>
                                </div>
                                <span class="font-mono font-bold text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                                    #{{ $reservation->id }}
                                </span>
                            </div>

                            <div class="text-[11px] space-y-1">
                                <div class="flex justify-between"><span class="text-stone-500">Villa:</span><span class="font-bold text-orange-700">{{ $reservation->villa->name ?? ($reservation->katalogVilla->nama_villa ?? 'Villa Cicalobak') }}</span></div>
                                <div class="flex justify-between"><span class="text-stone-500">Check-In:</span><span class="font-semibold text-stone-800">{{ $checkInDate->translatedFormat('d M Y') }}</span></div>
                                <div class="flex justify-between"><span class="text-stone-500">Total:</span><span class="font-bold text-blue-600">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span></div>
                            </div>

                            <div class="pt-1 flex items-center justify-between">
                                @if($isPaid)
                                    <span class="bg-emerald-50 text-emerald-700 text-[9px] font-extrabold px-2 py-0.5 rounded-full border border-emerald-200 uppercase">LUNAS</span>
                                    <div class="flex gap-1.5 no-print">
                                        <button @click="downloadQr('https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=VILLA-RES-{{ $reservation->id }}-{{ $reservation->user_id }}', 'Nota-Villa-{{ $reservation->id }}.png')" 
                                                class="bg-stone-900 hover:bg-black text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">QR</button>
                                        <button @click="downloadPdf({{ $reservation->id }})" 
                                                class="bg-orange-600 hover:bg-orange-700 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg">PDF</button>
                                    </div>
                                @else
                                    <span class="bg-amber-50 text-amber-700 text-[9px] font-extrabold px-2 py-0.5 rounded-full border border-amber-200 uppercase">PENDING</span>
                                    <a href="{{ route('reservasi.payment', $reservation->id) }}" class="bg-amber-600 hover:bg-amber-700 text-white text-[10px] font-bold px-3 py-1 rounded-lg no-print">Bayar</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-stone-50 p-3 rounded-xl border border-stone-200 text-center text-[11px] text-stone-500">
                            Tidak ada tiket aktif.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- LIST MENU PENGATURAN BERGAYA IOS (SUBSCRIPTION DIGANTI DENGAN RIWAYAT PESANAN) -->
        <div class="px-6 pb-6 space-y-1 no-print">
            
            <!-- 1. FAVOURITES -->
            <div @click="alert('Status Tiket Masuk Kawasan Anda Otomatis Bebas Biaya Jika Punya Booking Villa Aktif.')" class="menu-item flex items-center justify-between py-3 px-2 rounded-xl cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="text-stone-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-stone-800">Status Free Pass Kawasan</span>
                </div>
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>

            <!-- 2. SUBSCRIPTION DIGANTI RIWAYAT PESANAN -->
            <div @click="showHistory = !showHistory" class="menu-item flex items-center justify-between py-3 px-2 rounded-xl cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="text-stone-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-stone-800">Riwayat Pesanan Saya</span>
                </div>
                <svg class="w-4 h-4 text-stone-400 transition-transform" :class="showHistory ? 'rotate-90' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>

            <!-- CONTAINER DROPDOWN RIWAYAT PESANAN -->
            <div x-show="showHistory" class="space-y-2 py-2 pl-2 pr-1 bg-stone-50 rounded-xl border border-stone-200 mb-2">
                @forelse($historyTickets as $item)
                    @php $itemStatus = strtolower($item->status); @endphp
                    <div class="bg-white p-2.5 rounded-lg border border-stone-200 flex items-center justify-between text-[11px]">
                        <div>
                            <span class="font-bold text-stone-900 block">{{ $item->villa->name ?? ($item->katalogVilla->nama_villa ?? 'Villa Cicalobak') }}</span>
                            <span class="text-stone-400">{{ \Carbon\Carbon::parse($item->check_in)->format('d M Y') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="font-semibold text-stone-800 block">Rp {{ number_format($item->total_harga ?? $item->total_price ?? 0, 0, ',', '.') }}</span>
                            <span class="text-[9px] font-bold uppercase text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">{{ $item->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-[11px] text-stone-400 py-2">Belum ada riwayat pesanan.</p>
                @endforelse
            </div>

            <!-- 3. LANGUAGE -->
            <div @click="alert('Bahasa Indonesia Aktif.')" class="menu-item flex items-center justify-between py-3 px-2 rounded-xl cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="text-stone-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-stone-800">Language</span>
                </div>
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>

            <!-- 4. LOCATION -->
            <div @click="alert('Lokasi: Cikidang, Sukabumi, Jawa Barat.')" class="menu-item flex items-center justify-between py-3 px-2 rounded-xl cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="text-stone-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-stone-800">Location</span>
                </div>
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>

            <!-- 5. APPLICATION SECURITY -->
            <div @click="alert('Akun Anda terlindung enkripsi standar.')" class="menu-item flex items-center justify-between py-3 px-2 rounded-xl cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="text-stone-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-stone-800">Application Security</span>
                </div>
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>

            <!-- 6. CHANGE PASSWORD -->
            <div @click="activeModal = 'changePassword'" class="menu-item flex items-center justify-between py-3 px-2 rounded-xl cursor-pointer">
                <div class="flex items-center gap-3">
                    <div class="text-stone-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <span class="text-xs font-semibold text-stone-800">Change Password</span>
                </div>
                <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </div>

            <!-- 7. LOG OUT -->
            <form action="{{ route('logout') }}" method="POST" class="pt-1">
                @csrf
                <button type="submit" class="w-full menu-item flex items-center justify-between py-3 px-2 rounded-xl text-rose-600 font-semibold cursor-pointer text-left">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span class="text-xs font-bold">Log out</span>
                    </div>
                    <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </form>

        </div>

    </div>

    <!-- ================= MODAL EDIT PROFIL ================= -->
    <div x-show="activeModal === 'editProfile'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4 no-print">
        <div @click.outside="activeModal = null" class="bg-white w-full max-w-sm rounded-3xl p-6 space-y-4 shadow-2xl border border-stone-100">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="font-bold text-base text-stone-900">Edit Data Profil</h3>
                <button @click="activeModal = null" class="text-stone-400 hover:text-stone-700 font-bold">✕</button>
            </div>

             <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PATCH') <!-- <-- Wajib PATCH agar cocok dengan web.php -->

                <input type="hidden" name="remove_photo" :value="removePhoto ? '1' : '0'">
                <!-- sisa input form lainnya tetap -->

                <div class="flex flex-col items-center gap-3">
                    <div class="relative w-24 h-24 rounded-full border-2 border-stone-200 flex items-center justify-center text-2xl font-extrabold text-stone-700 overflow-hidden shrink-0 bg-stone-50 shadow-inner">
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

    <!-- ================= MODAL UBAH PASSWORD ================= -->
    <div x-show="activeModal === 'changePassword'" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-sm p-4 no-print">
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