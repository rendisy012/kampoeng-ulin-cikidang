<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Barcode Tiket Tamu - Admin Villa</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Tailwind CSS, Alpine.js, SweetAlert2, & Html5-Qrcode CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background-color: #f7f4f0;
            transition: background-color 0.5s ease;
        }
        .font-serif-title { font-family: 'Instrument Serif', serif; }

        /* Menghilangkan / Menyembunyikan Scrollbar Bawaan Browser */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Card / Elemen Komponen Bersih */
        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(120, 80, 50, 0.05), 0 1px 2px -1px rgba(120, 80, 50, 0.05);
            border-radius: 20px;
            border: 1px solid #efeae2;
            transition: all 0.3s ease;
        }

        /* 🌟 Desain Header Card Tema Coklat Hangat & Motif Dots */
        .header-card-custom {
            background: linear-gradient(135deg, #85583b 100%, #5c3a21 0%) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(133, 88, 59, 0.25);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            min-height: 120px;
        }
        
        /* Motif Dot Grid Halus untuk Header Card */
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
            background-size: 20px 20px;
        }

        /* Efek Tampilan Struk / Bill */
        .receipt-card {
            background: #ffffff;
            border: 1px dashed #d5c5b5;
            box-shadow: 0 10px 25px -5px rgba(120, 80, 50, 0.08);
            border-radius: 24px;
        }

        /* Animasi Daun Melayang Halus */
        @keyframes leafFloat1 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(10deg); }
        }
        @keyframes leafFloat2 {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(8px) rotate(-12deg); }
        }
        .animate-leaf-1 { animation: leafFloat1 5s ease-in-out infinite; }
        .animate-leaf-2 { animation: leafFloat2 7s ease-in-out infinite; }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar"
      x-data="{
          sidebarOpen: false,
          html5QrcodeScanner: null,
          isProcessing: false,
          scanData: null,
          showResultBox: false,

          initScanner() {
              if (this.html5QrcodeScanner) return;
              
              try {
                  this.html5QrcodeScanner = new Html5QrcodeScanner('reader', { 
                      fps: 10, 
                      qrbox: 250,
                      rememberLastUsedCamera: true
                  });
                  this.html5QrcodeScanner.render(
                      (decodedText) => this.onScanSuccess(decodedText),
                      (errorMessage) => this.onScanError(errorMessage)
                  );
              } catch(e) {
                  console.log('Scanner sudah aktif atau gagal dimuat');
              }
          },

          onScanSuccess(decodedText) {
              if (this.isProcessing) return;
              this.isProcessing = true;
              this.showResultBox = false;

              fetch('{{ route('adminvilla.scanner.process') }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]').getAttribute('content')
                  },
                  body: JSON.stringify({ kode_booking: decodedText })
              })
              .then(response => response.json())
              .then(result => {
                  this.isProcessing = false;
                  if (result.success) {
                      if (this.html5QrcodeScanner) {
                          this.html5QrcodeScanner.clear().then(() => {
                              this.html5QrcodeScanner = null;
                              document.getElementById('resetCameraBox').style.display = 'block';
                          }).catch(err => console.error('Gagal menghentikan kamera:', err));
                      }

                      this.scanData = result.data;
                      this.showResultBox = true;

                      Swal.fire({ icon: 'success', title: 'Scan Berhasil!', text: 'Data reservasi ditemukan.', timer: 2000, showConfirmButton: false });
                  } else {
                      Swal.fire({ icon: 'error', title: 'Scan Gagal', text: result.message });
                  }
              })
              .catch(error => {
                  this.isProcessing = false;
                  Swal.fire({ icon: 'error', title: 'Eror Sistem', text: 'Terjadi kegagalan komunikasi data dengan server.' });
              });
          },

          onScanError(errorMessage) {
              // Abaikan log pencarian fokus kamera rutin
          },

          scanFromFile(event) {
              const file = event.target.files[0];
              if (!file) return;

              const html5QrCode = new Html5Qrcode('reader');
              html5QrCode.scanFile(file, true)
                  .then(decodedText => {
                      html5QrCode.clear();
                      this.onScanSuccess(decodedText);
                  })
                  .catch(err => {
                      Swal.fire({ icon: 'error', title: 'Gagal Membaca File', text: 'QR Code tidak ditemukan pada gambar yang dipilih.' });
                  });
          },

          startScanningAgain() {
              document.getElementById('resetCameraBox').style.display = 'none';
              this.showResultBox = false;
              this.scanData = null;
              this.html5QrcodeScanner = null;
              this.initScanner();
          },

          eksekusiCheckIn() {
              const bookingId = document.getElementById('targetBookingId').value;
              const btn = document.getElementById('btnKonfirmasi');
              
              btn.disabled = true;
              btn.innerText = 'Sedang Memproses...';

              fetch(`/admin/villa/api/konfirmasi-checkin/${bookingId}`, {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]').getAttribute('content')
                  }
              })
              .then(response => response.json())
              .then(result => {
                  btn.disabled = false;
                  btn.innerText = '✓ Konfirmasi Tamu Masuk Villa';

                  if (result.success) {
                      Swal.fire({ 
                          icon: 'success', 
                          title: 'Check-In Sukses!', 
                          text: result.message 
                      }).then(() => {
                          this.startScanningAgain();
                      });
                  } else {
                      Swal.fire({ icon: 'error', title: 'Gagal', text: result.message });
                  }
              })
              .catch(error => {
                  btn.disabled = false;
                  btn.innerText = '✓ Konfirmasi Tamu Masuk Villa';
                  Swal.fire({ icon: 'error', title: 'Eror', text: 'Gagal mengeksekusi konfirmasi.' });
              });
          }
      }"
      x-init="initScanner()">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

        {{-- 🍃 5 GAMBAR DAUN DEKORASI SUDUT (Opsional) --}}
        <div class="absolute -top-4 -left-4 sm:-top-6 sm:-left-6 w-14 h-14 sm:w-20 sm:h-20 z-[100] pointer-events-none animate-leaf-1 drop-shadow-lg opacity-85">
            <img src="{{ asset('images/leaf-1.png') }}" alt="Leaf 1" class="w-full h-full object-contain transform -rotate-45" onerror="this.style.display='none'">
        </div>
        <div class="absolute -top-4 right-6 sm:right-10 w-12 h-12 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-2 drop-shadow-md opacity-85">
            <img src="{{ asset('images/leaf-2.png') }}" alt="Leaf 2" class="w-full h-full object-contain transform rotate-45" onerror="this.style.display='none'">
        </div>
        <div class="absolute top-1/2 -left-4 sm:-left-6 w-12 h-12 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-1 drop-shadow-md opacity-85">
            <img src="{{ asset('images/leaf-3.png') }}" alt="Leaf 3" class="w-full h-full object-contain transform rotate-90" onerror="this.style.display='none'">
        </div>
        <div class="absolute top-1/3 -right-4 sm:-right-6 w-12 h-12 sm:w-16 sm:h-16 z-[100] pointer-events-none animate-leaf-2 drop-shadow-md opacity-85">
            <img src="{{ asset('images/leaf-4.png') }}" alt="Leaf 4" class="w-full h-full object-contain transform -rotate-15" onerror="this.style.display='none'">
        </div>
        <div class="absolute -bottom-4 -right-4 sm:-bottom-6 sm:-right-6 w-14 h-14 sm:w-20 sm:h-20 z-[100] pointer-events-none animate-leaf-1 drop-shadow-lg opacity-85">
            <img src="{{ asset('images/leaf-5.png') }}" alt="Leaf 5" class="w-full h-full object-contain transform rotate-12" onerror="this.style.display='none'">
        </div>

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#4a3b32]">Admin <span class="text-[#85583b]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-[#85583b] text-white hover:bg-[#6c462c] transition shadow-xs cursor-pointer flex items-center gap-1.5 text-xs font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup Menu' : 'Menu'"></span>
            </button>
        </header>

        {{-- 📑 SIDEBAR UTAMA ADMIN (ICON-ONLY DENGAN HOVER EXPAND) --}}
        @include('adminvilla.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            {{-- 🌟 HEADER SECTION SCANNER --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 opacity-15 pointer-events-none">
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path fill="#FFFFFF" d="M39.9,-65.9C51.5,-57.4,61.1,-46.3,69.5,-33.8C77.8,-21.3,84.9,-7.4,84.2,6.3C83.6,20,75.2,33.5,65.3,44.5C55.3,55.5,43.9,64,30.7,71C17.5,78,2.4,83.5,-12.3,82.6C-27,81.7,-41.4,74.3,-53.4,63.9C-65.4,53.5,-75,40.1,-79.8,25.2C-84.5,10.3,-84.4,-6.1,-79.1,-20.3C-73.8,-34.5,-63.3,-46.5,-50.8,-54.7C-38.3,-62.9,-23.7,-67.3,-9.6,-66.4C4.5,-65.5,28.3,-74.4,39.9,-65.9Z" transform="translate(100 100)"/></svg>
                </div>

                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Scanner Barcode Tiket Tamu</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Arahkan kamera atau unggah foto QR code dari galeri untuk verifikasi check-in.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-bold bg-white/20 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/30 text-white shadow-sm shrink-0 relative z-10">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>

            <div class="space-y-4">
                {{-- Kotak Kamera Scanner & Tombol Upload Galeri --}}
                <div class="card-clean rounded-3xl p-6 shadow-xs flex flex-col items-center space-y-4 bg-white">
                    <div id="reader" class="w-full max-w-md rounded-2xl overflow-hidden border-2 border-[#efeae2] shadow-inner bg-stone-50"></div>
                    <p class="text-[11px] text-[#8c7a6b] font-bold text-center">Posisikan kode QR di dalam kotak kamera di atas.</p>

                    {{-- Tombol Pilih File dari Galeri --}}
                    <div class="w-full max-w-md pt-2 border-t border-[#efeae2] text-center">
                        <label class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-2xl font-bold text-xs shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>📁 Unggah & Scan QR Code dari Galeri</span>
                            <input type="file" accept="image/*" @change="scanFromFile($event)" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Tombol Nyalakan Kamera Lagi (Muncul Setelah Scan Berhasil) --}}
                <div id="resetCameraBox" style="display: none;" class="text-center">
                    <button @click="startScanningAgain()" class="px-5 py-3 bg-[#85583b] text-white rounded-2xl font-bold text-xs shadow-md hover:bg-[#6c462c] transition cursor-pointer">
                        📷 Nyalakan Kamera Lagi untuk Scan Berikutnya
                    </button>
                </div>

                {{-- 🌟 KOTAK INFORMASI STRUK / BILL PESANAN TAMU HASIL SCAN --}}
                <div x-show="showResultBox" x-cloak class="receipt-card rounded-3xl p-6 sm:p-8 space-y-6 relative overflow-hidden max-w-2xl mx-auto w-full bg-white">
                    
                    {{-- Header Struk / Bill --}}
                    <div class="text-center pb-4 border-b border-dashed border-[#efeae2] space-y-1">
                        <span class="text-[10px] font-black uppercase tracking-widest text-[#85583b] bg-[#f3e9e1] px-3 py-1 rounded-full border border-[#e2d8cc]">Struk Verifikasi Check-In</span>
                        <h3 class="font-black text-lg text-[#4a3b32] mt-2">Kampoeng Ulin Cikidang Resort</h3>
                        <p class="text-[11px] text-[#8c7a6b] font-medium">Bukti Resmi Pemesanan & Layanan Tamu</p>
                    </div>

                    {{-- Informasi Utama Tamu & Booking --}}
                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f7f4f0]">
                            <span class="text-[#8c7a6b] font-semibold">Kode Booking</span>
                            <span class="font-mono font-extrabold text-[#85583b] bg-[#efeae2] px-2.5 py-0.5 rounded-lg border border-[#e2d8cc]" x-text="scanData ? 'KUC-RES-' + scanData.kode_booking : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f7f4f0]">
                            <span class="text-[#8c7a6b] font-semibold">Nama Tamu</span>
                            <span class="font-bold text-[#4a3b32]" x-text="scanData ? scanData.nama_pelanggan : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f7f4f0]">
                            <span class="text-[#8c7a6b] font-semibold">Kontak (Email / No WA)</span>
                            <span class="font-bold text-[#4a3b32]" x-text="scanData ? (scanData.email + ' / ' + scanData.no_hp) : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f7f4f0]">
                            <span class="text-[#8c7a6b] font-semibold">Unit Villa Dipesan</span>
                            <span class="font-bold text-[#85583b]" x-text="scanData ? scanData.nama_villa : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f7f4f0]">
                            <span class="text-[#8c7a6b] font-semibold">Jadwal Menginap</span>
                            <span class="font-bold text-[#4a3b32]" x-text="scanData ? (scanData.checkin + ' s/d ' + scanData.checkout) : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f7f4f0]">
                            <span class="text-[#8c7a6b] font-semibold">Durasi Menginap</span>
                            <span class="font-bold text-[#4a3b32]" x-text="scanData ? scanData.durasi : ''"></span>
                        </div>
                    </div>

                    {{-- Bagian Rincian Add-on / Paket Tambahan --}}
                    <div class="bg-[#f7f4f0] p-4 rounded-2xl border border-[#efeae2] space-y-2">
                        <p class="text-[10px] font-bold text-[#8c7a6b] uppercase tracking-wider">Paket Tambahan & Layanan (Add-on)</p>
                        
                        <template x-if="scanData && scanData.addons && scanData.addons.length > 0">
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <template x-for="addon in scanData.addons">
                                    <span class="bg-[#efeae2] text-[#4a3b32] border border-[#e2d8cc] px-2.5 py-1 rounded-lg font-bold text-[11px]" x-text="'✓ ' + addon.replace('_', ' ').toUpperCase()"></span>
                                </template>
                            </div>
                        </template>

                        <template x-if="!scanData || !scanData.addons || scanData.addons.length === 0">
                            <p class="text-xs text-[#8c7a6b] italic">Tidak ada paket tambahan (add-on) yang diambil.</p>
                        </template>
                    </div>

                    {{-- Status Pelunasan Struk --}}
                    <div class="flex justify-between items-center pt-2 border-t border-dashed border-[#efeae2]">
                        <span class="text-xs font-bold text-[#8c7a6b] uppercase">Status Pembayaran</span>
                        <div>
                            <template x-if="scanData && scanData.status_pelunasan == 'belum_lunas'">
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full font-bold text-xs border border-amber-300">BELUM LUNAS</span>
                            </template>
                            <template x-if="scanData && scanData.status_pelunasan != 'belum_lunas'">
                                <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full font-bold text-xs border border-emerald-300">LUNAS / BERHASIL</span>
                            </template>
                        </div>
                    </div>

                    <input type="hidden" id="targetBookingId" :value="scanData ? scanData.booking_id : ''">
                    
                    {{-- Tombol Eksekusi Check-In --}}
                    <button id="btnKonfirmasi" @click="eksekusiCheckIn()" class="w-full bg-[#85583b] hover:bg-[#6c462c] text-white py-3.5 rounded-2xl font-bold text-xs sm:text-sm shadow-md transition cursor-pointer flex items-center justify-center gap-2 transform active:scale-[0.99]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>✓ Konfirmasi Tamu Masuk Villa</span>
                    </button>
                </div>
            </div>
        </main>
    </div>

</body>
</html>