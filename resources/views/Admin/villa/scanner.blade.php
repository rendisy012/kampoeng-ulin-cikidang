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
            background-color: #f0f4f5;
            transition: background-color 0.5s ease;
        }
        .font-serif-title { font-family: 'Instrument Serif', serif; }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(15, 56, 67, 0.04), 0 1px 2px -1px rgba(15, 56, 67, 0.04);
            border-radius: 20px;
            border: 1px solid #dbe6ea;
            transition: all 0.3s ease;
        }

        .header-card-custom {
            background-color: #0F3843 !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(15, 56, 67, 0.25);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            min-height: 120px;
            overflow: hidden;
        }
        
        .pattern-corner-circles {
            background-color: #0F3843;
            background-image: 
                radial-gradient(circle at 100% 0%, transparent 40px, rgba(255, 255, 255, 0.06) 40px, rgba(255, 255, 255, 0.06) 55px, transparent 55px, transparent 80px, rgba(255, 255, 255, 0.04) 80px, rgba(255, 255, 255, 0.04) 95px, transparent 95px),
                radial-gradient(circle at 0% 100%, transparent 40px, rgba(255, 255, 255, 0.06) 40px, rgba(255, 255, 255, 0.06) 55px, transparent 55px, transparent 80px, rgba(255, 255, 255, 0.04) 80px, rgba(255, 255, 255, 0.04) 95px, transparent 95px);
        }

        .receipt-card {
            background: #ffffff;
            border: 1px dashed #dbe6ea;
            box-shadow: 0 10px 25px -5px rgba(15, 56, 67, 0.06);
            border-radius: 24px;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f0f4f5] text-[#0F3843] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar"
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

          formatKodeBooking(id, rawCode) {
              if (!rawCode) return 'KUC-RES-' + String(id).padStart(5, '0');
              let clean = rawCode.replace(/^KUC-/i, '').trim();
              return 'KUC-' + clean;
          },

          onScanSuccess(decodedText) {
              if (this.isProcessing) return;
              this.isProcessing = true;
              this.showResultBox = false;

              fetch('{{ route('admin.villa.scanner.process') }}', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]').getAttribute('content')
                  },
                  body: JSON.stringify({ kode_booking: decodedText })
              })
              .then(async response => {
                  const data = await response.json();
                  if (!response.ok) {
                      throw new Error(data.message || 'Terjadi kesalahan pada server (Status: ' + response.status + ')');
                  }
                  return data;
              })
              .then(result => {
                  this.isProcessing = false;
                  if (result.success) {
                      const data = result.data;

                      // --- VALIDASI TANGGAL CHECK-IN DI SISI CLIENT ---
                      const today = new Date();
                      today.setHours(0, 0, 0, 0);

                      const checkInDate = new Date(data.checkin);
                      checkInDate.setHours(0, 0, 0, 0);

                      const checkOutDate = new Date(data.checkout);
                      checkOutDate.setHours(0, 0, 0, 0);

                      if (today < checkInDate) {
                          Swal.fire({
                              icon: 'warning',
                              title: 'Belum Waktunya Check-In!',
                              html: `Jadwal check-in tamu ini adalah tanggal <b>${data.checkin}</b>.<br>Tamu belum dapat masuk villa hari ini.`
                          });
                          return;
                      }

                      if (today > checkOutDate) {
                          Swal.fire({
                              icon: 'error',
                              title: 'Masa Menginap Telah Lewat!',
                              html: `Jadwal check-out tiket ini adalah tanggal <b>${data.checkout}</b>.<br>Tiket sudah kedaluwarsa.`
                          });
                          return;
                      }
                      // ----------------------------------------------

                      if (this.html5QrcodeScanner) {
                          this.html5QrcodeScanner.clear().then(() => {
                              this.html5QrcodeScanner = null;
                              document.getElementById('resetCameraBox').style.display = 'block';
                          }).catch(err => console.error('Gagal menghentikan kamera:', err));
                      }

                      // Normalisasi kode booking ke format KUC-RES-XXXXX
                      data.kode_booking = this.formatKodeBooking(data.booking_id, data.kode_booking);

                      this.scanData = data;
                      this.showResultBox = true;

                      Swal.fire({ icon: 'success', title: 'Scan Berhasil!', text: 'Data reservasi ditemukan.', timer: 2000, showConfirmButton: false });
                  } else {
                      this.isProcessing = false;
                      Swal.fire({ icon: 'error', title: 'Scan Gagal', text: result.message });
                  }
              })
              .catch(error => {
                  this.isProcessing = false;
                  console.error('Fetch Error:', error);
                  Swal.fire({ icon: 'error', title: 'Scan Gagal', text: error.message || 'Gagal terhubung ke server.' });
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
                      Swal.fire({ icon: 'error', title: 'Gagal Membaca File', text: 'QR Code tidak ditemukan pada gambar yang dipilih. Pastikan gambar jelas.' });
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

              let confirmUrl = '{{ route("admin.villa.scanner.confirm", ":id") }}';
              confirmUrl = confirmUrl.replace(':id', bookingId);

              fetch(confirmUrl, {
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
                  Swal.fire({ icon: 'error', title: 'Eror', text: 'Gagal mengeksekusi konfirmasi ke server.' });
              });
          }
      }"
      x-init="initScanner()">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#0F3843]">Admin <span class="text-[#FFA842]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-[#0F3843] text-white hover:bg-[#12414C] transition shadow-xs cursor-pointer flex items-center gap-1.5 text-xs font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup Menu' : 'Menu'"></span>
            </button>
        </header>

        {{-- 📑 SIDEBAR UTAMA ADMIN --}}
        @include('admin.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            {{-- 🌟 HEADER SECTION SCANNER --}}
            <div class="header-card-custom pattern-corner-circles px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Scanner Barcode Tiket Tamu</h1>
                    <p class="text-xs sm:text-sm font-medium text-slate-200">
                        Arahkan kamera atau unggah foto QR code dari galeri untuk verifikasi check-in.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-bold bg-white/10 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/20 text-white shadow-sm shrink-0 relative z-10">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>

            <div class="space-y-4">
                {{-- Kotak Kamera Scanner & Tombol Upload Galeri --}}
                <div class="card-clean rounded-3xl p-6 shadow-xs flex flex-col items-center space-y-4 bg-white">
                    <div id="reader" class="w-full max-w-md rounded-2xl overflow-hidden border-2 border-[#dbe6ea] shadow-inner bg-stone-50"></div>
                    <p class="text-[11px] text-[#0F3843]/60 font-bold text-center">Posisikan kode QR di dalam kotak kamera di atas.</p>

                    {{-- Tombol Pilih File dari Galeri --}}
                    <div class="w-full max-w-md pt-2 border-t border-[#dbe6ea] text-center">
                        <label class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] rounded-2xl font-bold text-xs shadow-xs transition cursor-pointer">
                            <svg class="w-4 h-4 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>📁 Unggah & Scan QR Code dari Galeri</span>
                            <input type="file" accept="image/*" @change="scanFromFile($event)" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Tombol Nyalakan Kamera Lagi (Muncul Setelah Scan Berhasil) --}}
                <div id="resetCameraBox" style="display: none;" class="text-center">
                    <button @click="startScanningAgain()" class="px-5 py-3 bg-[#0F3843] text-[#FFA842] rounded-2xl font-bold text-xs shadow-md hover:bg-[#12414C] transition cursor-pointer">
                        📷 Nyalakan Kamera Lagi untuk Scan Berikutnya
                    </button>
                </div>

                {{-- 🌟 KOTAK INFORMASI STRUK / BILL PESANAN TAMU HASIL SCAN --}}
                <div x-show="showResultBox" x-cloak class="receipt-card rounded-3xl p-6 sm:p-8 space-y-6 relative overflow-hidden max-w-2xl mx-auto w-full bg-white">
                    
                    {{-- Header Struk / Bill --}}
                    <div class="text-center pb-4 border-b border-dashed border-[#dbe6ea] space-y-1">
                        <span class="text-[10px] font-black uppercase tracking-widest text-[#0F3843] bg-[#FFF2E5] px-3 py-1 rounded-full border border-[#fde4d0]">Struk Verifikasi Check-In</span>
                        <h3 class="font-black text-lg text-[#0F3843] mt-2">Kampoeng Ulin Cikidang Resort</h3>
                        <p class="text-[11px] text-[#0F3843]/60 font-medium">Bukti Resmi Pemesanan & Layanan Tamu</p>
                    </div>

                    {{-- Informasi Utama Tamu & Booking --}}
                    <div class="space-y-3 text-xs">
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f0f4f5]">
                            <span class="text-[#0F3843]/60 font-semibold">Kode Booking</span>
                            <span class="font-mono font-extrabold text-[#d97706] bg-cyan-50 px-2.5 py-0.5 rounded-lg border border-cyan-200" x-text="scanData ? scanData.kode_booking : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f0f4f5]">
                            <span class="text-[#0F3843]/60 font-semibold">Nama Tamu</span>
                            <span class="font-bold text-[#0F3843]" x-text="scanData ? scanData.nama_pelanggan : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f0f4f5]">
                            <span class="text-[#0F3843]/60 font-semibold">Kontak (Email / No WA)</span>
                            <span class="font-bold text-[#0F3843]" x-text="scanData ? (scanData.email + ' / ' + scanData.no_hp) : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f0f4f5]">
                            <span class="text-[#0F3843]/60 font-semibold">Unit Villa Dipesan</span>
                            <span class="font-bold text-[#0F3843]" x-text="scanData ? scanData.nama_villa : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f0f4f5]">
                            <span class="text-[#0F3843]/60 font-semibold">Jadwal Menginap</span>
                            <span class="font-bold text-[#0F3843]" x-text="scanData ? (scanData.checkin + ' s/d ' + scanData.checkout) : ''"></span>
                        </div>
                        <div class="flex justify-between items-center py-1.5 border-b border-[#f0f4f5]">
                            <span class="text-[#0F3843]/60 font-semibold">Durasi Menginap</span>
                            <span class="font-bold text-[#0F3843]" x-text="scanData ? scanData.durasi : ''"></span>
                        </div>
                    </div>

                    {{-- Status Pelunasan Struk --}}
                    <div class="flex justify-between items-center pt-2 border-t border-dashed border-[#dbe6ea]">
                        <span class="text-xs font-bold text-[#0F3843]/60 uppercase">Status Pembayaran</span>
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
                    <button id="btnKonfirmasi" @click="eksekusiCheckIn()" class="w-full bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] py-3.5 rounded-2xl font-bold text-xs sm:text-sm shadow-md transition cursor-pointer flex items-center justify-center gap-2 transform active:scale-[0.99]">
                        <svg class="w-5 h-5 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span>✓ Konfirmasi Tamu Masuk Villa</span>
                    </button>
                </div>
            </div>
        </main>
    </div>

</body>
</html>