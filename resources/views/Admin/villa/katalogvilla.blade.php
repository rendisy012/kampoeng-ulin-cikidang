<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Villa - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f5;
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
            box-shadow: 0 1px 3px 0 rgba(15, 56, 67, 0.04), 0 1px 2px -1px rgba(15, 56, 67, 0.04);
            border-radius: 20px;
            border: 1px solid #dbe6ea;
            transition: all 0.3s ease;
        }

        /* 🌟 Desain Header Card Tema Dark Teal & Motif Konsisten */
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
        
        /* Motif Lingkaran Pojok (Corner Concentric Circles) */
        .pattern-corner-circles {
            background-color: #0F3843;
            background-image: 
                radial-gradient(circle at 100% 0%, transparent 40px, rgba(255, 255, 255, 0.06) 40px, rgba(255, 255, 255, 0.06) 55px, transparent 55px, transparent 80px, rgba(255, 255, 255, 0.04) 80px, rgba(255, 255, 255, 0.04) 95px, transparent 95px),
                radial-gradient(circle at 0% 100%, transparent 40px, rgba(255, 255, 255, 0.06) 40px, rgba(255, 255, 255, 0.06) 55px, transparent 55px, transparent 80px, rgba(255, 255, 255, 0.04) 80px, rgba(255, 255, 255, 0.04) 95px, transparent 95px);
        }

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(15, 56, 67, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(15, 56, 67, 0.4); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f0f4f5] text-[#0F3843] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" 
      x-data="{ 
          openAddModal: false, 
          sidebarOpen: false 
      }">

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

        {{-- 📑 SIDEBAR UTAMA ADMIN (TERPUSAT) --}}
        @include('admin.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            {{-- 🌟 HEADER SECTION KATALOG VILLA --}}
            <div class="header-card-custom pattern-corner-circles px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Kelola Katalog Villa</h1>
                    <p class="text-xs sm:text-sm font-medium text-slate-200">
                        Tambah & atur unit villa lengkap dengan harga weekday/weekend serta fasilitasnya
                    </p>
                </div>

                <button @click="openAddModal = true" class="w-full sm:w-auto bg-[#FFA842] hover:bg-[#ff9924] text-[#0F3843] px-5 py-3 rounded-2xl font-black text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Villa Baru</span>
                </button>
            </div>

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0">
                    ✨ {{ session('success') }}
                </div>
            @endif

            {{-- DAFTAR KARTU VILLA (DENGAN SLIDER OTOMATIS & DOTS DINAMIS) --}}
            <div class="flex-1 flex flex-col overflow-hidden">
                <div class="overflow-y-auto custom-scrollbar flex-1 pr-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($villas ?? [] as $villa)
                        @php
                            $mainImg = Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image);
                            $gallery = is_array($villa->gallery) ? $villa->gallery : [];
                            
                            // Gabungkan foto utama & galeri, lalu filter agar unik
                            $allImages = array_values(array_unique(array_merge([$mainImg], array_map(function($g) {
                                return Str::startsWith($g, 'http') ? $g : asset('storage/' . $g);
                            }, $gallery))));
                        @endphp

                        <div class="relative w-full rounded-[2.5rem] overflow-hidden shadow-xl bg-[#0b1c16] text-white border border-stone-800 flex flex-col group"
                             x-data="{ 
                                activeIndex: 0, 
                                images: {{ json_encode($allImages) }},
                                timer: null,
                                startSlide() {
                                    if(this.images.length > 1) {
                                        this.timer = setInterval(() => {
                                            this.activeIndex = (this.activeIndex + 1) % this.images.length;
                                        }, 3000); // Bergerak otomatis setiap 3 detik
                                    }
                                },
                                stopSlide() {
                                    clearInterval(this.timer);
                                }
                             }"
                             x-init="startSlide()"
                             @mouseenter="stopSlide()"
                             @mouseleave="startSlide()">
                            
                            {{-- Area Gambar & Slider Otomatis --}}
                            <div class="relative w-full h-80 overflow-hidden bg-stone-900">
                                <template x-for="(img, idx) in images" :key="idx">
                                    <img :src="img" 
                                         class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 transform group-hover:scale-105"
                                         :class="activeIndex === idx ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                                </template>
                                
                                {{-- Efek Gradasi Hitam Mewah di Bagian Bawah Gambar --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-[#0b1c16] via-black/20 to-transparent z-20 pointer-events-none"></div>

                                {{-- Badge "Newly Listed" --}}
                                <div class="absolute top-5 left-5 z-30 bg-black/40 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/10 text-white font-medium text-xs tracking-wide">
                                    Newly Listed
                                </div>

                                {{-- Indikator Titik Bulat (Dots) Otomatis Berpindah --}}
                                <div class="absolute bottom-6 inset-x-0 flex justify-center items-center gap-1.5 z-30 pointer-events-none" x-show="images.length > 1">
                                    <template x-for="(img, idx) in images" :key="'dot-' + idx">
                                        <span class="rounded-full transition-all duration-300"
                                              :class="activeIndex === idx ? 'bg-white w-4 h-1.5' : 'bg-white/40 w-1.5 h-1.5'"></span>
                                    </template>
                                </div>

                                {{-- Tombol Aksi (Edit & Hapus) di Pojok Kanan Atas --}}
                                <div class="absolute top-5 right-5 z-30 flex gap-2">
                                    <button type="button" onclick="openEditModalFromButton(this)" 
                                        data-id="{{ $villa->id }}"
                                        data-name="{{ $villa->name }}"
                                        data-capacity="{{ $villa->capacity }}"
                                        data-weekday="{{ $villa->weekday_price }}"
                                        data-weekend="{{ $villa->weekend_price ?? $villa->weekday_price }}"
                                        data-description="{{ $villa->description }}"
                                        data-facilities="{{ json_encode($villa->facilities ?? []) }}"
                                        data-shownotice="{{ $villa->show_notice ? '1' : '0' }}"
                                        data-noticetext="{{ $villa->notice_text ?? '' }}"
                                        class="bg-white/20 backdrop-blur-md hover:bg-white/40 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer border border-white/30 shadow-sm">
                                        Edit
                                    </button>
                                    
                                    <form action="{{ route('admin.villa.catalog.destroy', $villa->id) }}" method="POST" onsubmit="return confirm('Hapus villa ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-rose-500/30 backdrop-blur-md hover:bg-rose-500/50 text-rose-100 px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer border border-rose-500/30 shadow-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            {{-- Informasi Utama & Harga Lengkap (Tanpa huruf K) --}}
                            <div class="px-6 pt-4 pb-3 flex justify-between items-start gap-4">
                                <div>
                                    <h3 class="text-2xl font-black tracking-tight text-white">{{ $villa->name }}</h3>
                                    <p class="text-xs text-stone-400 font-medium mt-0.5">Kampoeng Ulin, Cikidang</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-base sm:text-xl font-black text-white">Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}</span>
                                    <span class="block text-[10px] text-stone-400 font-medium">/ malam</span>
                                </div>
                            </div>

                            {{-- Garis Pembatas Tipis --}}
                            <div class="px-6">
                                <div class="h-px w-full bg-stone-800"></div>
                            </div>

                            {{-- Footer Card: Statistik Fasilitas & Kapasitas & Weekend Price --}}
                            <div class="px-6 py-4 grid grid-cols-3 gap-2 text-[11px] font-semibold text-stone-300">
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    <span class="truncate">Kapasitas: {{ $villa->capacity }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 border-l border-stone-800 pl-3">
                                    <svg class="w-4 h-4 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                                    <span class="truncate">Fasilitas: {{ is_array($villa->facilities) ? count($villa->facilities) : 0 }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 border-l border-stone-800 pl-3">
                                    <svg class="w-4 h-4 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="truncate">Weekend: Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-12 text-center text-xs font-semibold text-[#0F3843]/60 italic bg-white rounded-3xl border border-[#dbe6ea]">
                            Belum ada data unit villa yang ditambahkan.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH VILLA -->
    <div x-show="openAddModal" class="fixed inset-0 bg-[#0F3843]/60 backdrop-blur-sm flex items-center justify-center p-3 z-50 overflow-y-auto" x-cloak>
        <div class="card-clean bg-white rounded-[2.5rem] max-w-xl w-full p-6 sm:p-8 shadow-2xl my-auto space-y-5 max-h-[90vh] overflow-y-auto custom-scrollbar border border-[#dbe6ea]">
            <div class="flex justify-between items-center pb-3 border-b border-[#dbe6ea]">
                <div>
                    <h2 class="text-xl font-black text-[#0F3843]">Tambah Unit Villa Baru</h2>
                    <p class="text-xs text-[#0F3843]/60 font-medium">Lengkapi informasi dan spesifikasi unit villa</p>
                </div>
                <button @click="openAddModal = false" class="w-8 h-8 rounded-full bg-[#f0f4f5] hover:bg-[#dbe6ea] flex items-center justify-center text-[#0F3843] font-bold transition cursor-pointer">✕</button>
            </div>
            
            <form action="{{ route('admin.villa.catalog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Nama Villa</label>
                    <input type="text" name="name" required placeholder="Contoh: Villa Kupu-Kupu" class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>
                
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Kapasitas Maksimal (Orang)</label>
                    <input type="number" name="capacity" required placeholder="Contoh: 10" class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>

                <!-- 🟢 PEMISAHAN HARGA WEEKDAY & WEEKEND -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-[#FFF2E5] p-4 rounded-2xl border border-[#fde4d0]">
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Harga Weekday (Sen-Kam)</label>
                        <input type="number" name="weekday_price" required placeholder="Contoh: 500000" class="w-full p-3 bg-white border border-[#fde4d0] rounded-xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Harga Weekend (Jum-Min)</label>
                        <input type="number" name="weekend_price" required placeholder="Contoh: 750000" class="w-full p-3 bg-white border border-[#fde4d0] rounded-xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Deskripsi Lengkap</label>
                    <textarea name="description" rows="3" placeholder="Tuliskan deskripsi menarik mengenai unit villa ini..." class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-medium text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs"></textarea>
                </div>

                <!-- Pilihan Fasilitas Villa Baru -->
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Fasilitas Unit Villa</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-white p-4 rounded-2xl border border-[#dbe6ea] max-h-56 overflow-y-auto custom-scrollbar shadow-xs">
                        @foreach([
                            'dispenser' => 'Dispenser', 
                            'smart-tv' => 'Smart TV', 
                            'water-heater' => 'Water Heater', 
                            'kamar-mandi-dalam' => 'Kamar Mandi Dalam', 
                            'kasur' => 'Kasur', 
                            'wifi' => 'Wi-Fi', 
                            'sarapan-pagi' => 'Sarapan Pagi', 
                            'selimut' => 'Selimut', 
                            'teh-dan-kopi' => 'Teh & Kopi', 
                            'aula' => 'Aula', 
                            'kolam-renang' => 'Kolam Renang', 
                            'ac' => 'AC'
                        ] as $key => $label)
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#0F3843]/80 hover:text-[#0F3843] transition p-1.5 rounded-lg hover:bg-[#f0f4f5]">
                            <input type="checkbox" name="facilities[]" value="{{ $key }}" class="w-4 h-4 accent-[#0F3843] rounded">
                            <span class="flex items-center gap-1.5 text-xs">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Pengaturan Informasi Khusus Tamu -->
                <div class="border-t border-[#dbe6ea] pt-3 space-y-3">
                    <label class="flex items-center gap-2.5 cursor-pointer bg-[#f0f4f5] p-3 rounded-xl border border-[#dbe6ea]">
                        <input type="checkbox" name="show_notice" value="1" onchange="document.getElementById('add_notice_box_container').style.display = this.checked ? 'block' : 'none'" class="w-4 h-4 accent-[#0F3843] rounded">
                        <span class="font-extrabold text-[#0F3843] text-xs uppercase tracking-wider">Tampilkan Pemberitahuan Khusus untuk Tamu</span>
                    </label>

                    <div id="add_notice_box_container" class="space-y-1" style="display: none;">
                        <label class="block text-[11px] font-extrabold text-[#0F3843]/60 uppercase">Isi Pesan / Pemberitahuan:</label>
                        <textarea name="notice_text" rows="2" 
                                class="w-full bg-white border border-[#dbe6ea] rounded-xl p-3 text-xs text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs"
                                placeholder="Contoh: Unit villa ini tidak menyediakan perlengkapan mandi..."></textarea>
                    </div>
                </div>

                <!-- 📸 UPLOAD FOTO DINAMIS DENGAN TOMBOL TAMBAH (+) -->
                <div class="space-y-3 bg-[#f0f4f5] p-4 rounded-2xl border border-[#dbe6ea]">
                    <div class="flex justify-between items-center">
                        <p class="font-black text-[#0F3843] uppercase tracking-wide text-xs">📸 Galeri Foto Villa</p>
                        <button type="button" onclick="addPhotoInput('container-tambah')" class="bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] px-3 py-1.5 rounded-xl font-bold text-[11px] transition cursor-pointer flex items-center gap-1">
                            <span>+ Tambah Kotak Foto</span>
                        </button>
                    </div>
                    <p class="text-[10px] text-[#0F3843]/60 font-medium">Klik tombol '+' untuk menambah kotak input foto sebanyak yang Anda inginkan (setiap kotak bisa diisi banyak foto sekaligus).</p>

                    <div id="container-tambah" class="space-y-2.5">
                        <!-- Kotak 1: Foto Utama (Wajib) -->
                        <div class="flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#dbe6ea]">
                            <div class="flex-1">
                                <label class="block font-bold text-[#0F3843]/80 text-[10px] mb-0.5">1. Foto Utama / Tampak Depan</label>
                                <input type="file" name="image" accept=".jpg, .jpeg, .png" required class="w-full text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#dbe6ea] file:text-[#0F3843] cursor-pointer">
                            </div>
                        </div>

                        <!-- Kotak 2: Galeri Pendukung Awal (Multiple) -->
                        <div class="flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#dbe6ea]">
                            <div class="flex-1">
                                <label class="block font-bold text-[#0F3843]/80 text-[10px] mb-0.5">2. Galeri Foto Pendukung (Bisa Pilih Banyak Foto)</label>
                                <input type="file" name="images[]" accept=".jpg, .jpeg, .png" multiple class="w-full text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#FFF2E5] file:text-[#d97706] cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#dbe6ea]">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2.5 bg-[#dbe6ea] hover:bg-[#c8d6dc] rounded-xl font-bold transition cursor-pointer text-[#0F3843]">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] rounded-xl font-bold shadow-md transition cursor-pointer">Simpan Villa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT VILLA -->
    <div id="modalEdit" class="fixed inset-0 bg-[#0F3843]/60 backdrop-blur-sm flex items-center justify-center p-3 z-50 overflow-y-auto" style="display: none;">
        <div class="card-clean bg-white rounded-[2.5rem] max-w-xl w-full p-6 sm:p-8 shadow-2xl my-auto space-y-5 max-h-[90vh] overflow-y-auto custom-scrollbar border border-[#dbe6ea]">
            <div class="flex justify-between items-center pb-3 border-b border-[#dbe6ea]">
                <div>
                    <h2 class="text-xl font-black text-[#0F3843]">Edit Unit Villa</h2>
                    <p class="text-xs text-[#0F3843]/60 font-medium">Perbarui informasi dan spesifikasi unit villa</p>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-full bg-[#f0f4f5] hover:bg-[#dbe6ea] flex items-center justify-center text-[#0F3843] font-bold transition cursor-pointer">✕</button>
            </div>
            
            <form id="formEditVilla" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf @method('PUT')
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Nama Villa</label>
                    <input type="text" id="edit_name" name="name" required class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>
                
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Kapasitas Maksimal (Orang)</label>
                    <input type="number" id="edit_capacity" name="capacity" required class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>

                <!-- 🟢 PEMISAHAN HARGA WEEKDAY & WEEKEND (EDIT) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-[#FFF2E5] p-4 rounded-2xl border border-[#fde4d0]">
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Harga Weekday (Sen-Kam)</label>
                        <input type="number" id="edit_weekday_price" name="weekday_price" required class="w-full p-3 bg-white border border-[#fde4d0] rounded-xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Harga Weekend (Jum-Min)</label>
                        <input type="number" id="edit_weekend_price" name="weekend_price" required class="w-full p-3 bg-white border border-[#fde4d0] rounded-xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Deskripsi Lengkap</label>
                    <textarea id="edit_description" name="description" rows="3" class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-medium text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs"></textarea>
                </div>

                <!-- Pilihan Fasilitas Villa Baru (Edit) -->
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Fasilitas Unit Villa</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-white p-4 rounded-2xl border border-[#dbe6ea] max-h-56 overflow-y-auto custom-scrollbar shadow-xs">
                        @foreach([
                            'dispenser' => 'Dispenser', 
                            'smart-tv' => 'Smart TV', 
                            'water-heater' => 'Water Heater', 
                            'kamar-mandi-dalam' => 'Kamar Mandi Dalam', 
                            'kasur' => 'Kasur', 
                            'wifi' => 'Wi-Fi', 
                            'sarapan-pagi' => 'Sarapan Pagi', 
                            'selimut' => 'Selimut', 
                            'teh-dan-kopi' => 'Teh & Kopi', 
                            'aula' => 'Aula', 
                            'kolam-renang' => 'Kolam Renang', 
                            'ac' => 'AC'
                        ] as $key => $label)
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#0F3843]/80 hover:text-[#0F3843] transition p-1.5 rounded-lg hover:bg-[#f0f4f5]">
                            <input type="checkbox" name="facilities[]" value="{{ $key }}" class="edit-facility-checkbox w-4 h-4 accent-[#0F3843] rounded">
                            <span class="flex items-center gap-1.5 text-xs">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Pengaturan Informasi Khusus Tamu -->
                <div class="border-t border-[#dbe6ea] pt-3 space-y-3">
                    <label class="flex items-center gap-2.5 cursor-pointer bg-[#f0f4f5] p-3 rounded-xl border border-[#dbe6ea]">
                        <input type="checkbox" id="edit_show_notice" name="show_notice" value="1" onchange="toggleNoticeBox(this.checked)" class="w-4 h-4 accent-[#0F3843] rounded">
                        <span class="font-extrabold text-[#0F3843] text-xs uppercase tracking-wider">Tampilkan Pemberitahuan Khusus untuk Tamu</span>
                    </label>

                    <div id="notice_box_container" class="space-y-1" style="display: none;">
                        <label class="block text-[11px] font-extrabold text-[#0F3843]/60 uppercase">Isi Pesan / Pemberitahuan:</label>
                        <textarea id="edit_notice_text" name="notice_text" rows="2" 
                                class="w-full bg-white border border-[#dbe6ea] rounded-xl p-3 text-xs text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs"
                                placeholder="Contoh: Unit villa ini tidak menyediakan perlengkapan mandi..."></textarea>
                    </div>
                </div>

                <!-- 📸 UPLOAD FOTO SAAT EDIT DENGAN TOMBOL TAMBAH (+) -->
                <div class="space-y-3 bg-[#f0f4f5] p-4 rounded-2xl border border-[#dbe6ea]">
                    <div class="flex justify-between items-center">
                        <p class="font-black text-[#0F3843] uppercase tracking-wide text-xs">📸 Perbarui Foto Villa</p>
                        <button type="button" onclick="addPhotoInput('container-edit')" class="bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] px-3 py-1.5 rounded-xl font-bold text-[11px] transition cursor-pointer flex items-center gap-1">
                            <span>+ Tambah Kotak Foto</span>
                        </button>
                    </div>
                    <p class="text-[10px] text-[#0F3843]/60 font-medium">Kosongkan jika tidak ingin mengubah foto utama. Klik '+' untuk menambah kotak galeri baru.</p>

                    <div id="container-edit" class="space-y-2.5">
                        <!-- Kotak 1: Ganti Foto Utama -->
                        <div class="flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#dbe6ea]">
                            <div class="flex-1">
                                <label class="block font-bold text-[#0F3843]/80 text-[10px] mb-0.5">1. Ganti Foto Utama Baru</label>
                                <input type="file" name="image" accept=".jpg, .jpeg, .png" class="w-full text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#dbe6ea] file:text-[#0F3843] cursor-pointer">
                            </div>
                        </div>

                        <!-- Kotak 2: Tambah Galeri Pendukung -->
                        <div class="flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#dbe6ea]">
                            <div class="flex-1">
                                <label class="block font-bold text-[#0F3843]/80 text-[10px] mb-0.5">2. Tambah Galeri Foto Baru (Bisa Banyak)</label>
                                <input type="file" name="images[]" accept=".jpg, .jpeg, .png" multiple class="w-full text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#FFF2E5] file:text-[#d97706] cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#dbe6ea]">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 bg-[#dbe6ea] hover:bg-[#c8d6dc] rounded-xl font-bold transition cursor-pointer text-[#0F3843]">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] rounded-xl font-bold shadow-md transition cursor-pointer">Perbarui Villa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT JS UNTUK MODAL EDIT & TOMBOL TAMBAH KOTAK FOTO DINAMIS -->
    <script>
        function addPhotoInput(containerId) {
            const container = document.getElementById(containerId);
            
            const div = document.createElement('div');
            div.className = 'flex items-center gap-2 bg-white p-2.5 rounded-xl border border-[#dbe6ea] transition';
            div.innerHTML = `
                <div class="flex-1">
                    <label class="block font-bold text-[#0F3843]/80 text-[10px] mb-0.5">Galeri Foto Tambahan (Bisa Pilih Banyak)</label>
                    <input type="file" name="images[]" accept=".jpg, .jpeg, .png" multiple class="w-full text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#FFF2E5] file:text-[#d97706] cursor-pointer">
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="w-8 h-8 rounded-xl bg-rose-100 hover:bg-rose-200 text-rose-600 flex items-center justify-center font-bold text-xs transition cursor-pointer" title="Hapus Kotak Ini">✕</button>
            `;
            container.appendChild(div);
        }

        function openEditModalFromButton(btn) {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const capacity = btn.getAttribute('data-capacity');
            const weekday = btn.getAttribute('data-weekday');
            const weekend = btn.getAttribute('data-weekend');
            const description = btn.getAttribute('data-description');
            const facilities = JSON.parse(btn.getAttribute('data-facilities') || '[]');
            const showNotice = btn.getAttribute('data-shownotice') === '1';
            const noticeText = btn.getAttribute('data-noticetext');

            // Set nilai input form
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_capacity').value = capacity;
            document.getElementById('edit_weekday_price').value = weekday;
            document.getElementById('edit_weekend_price').value = weekend;
            document.getElementById('edit_description').value = description;

            // Set Action URL form
            document.getElementById('formEditVilla').action = "{{ url('admin/villa/catalog') }}/" + id;

            // Set Checkbox fasilitas
            const checkboxes = document.querySelectorAll('.edit-facility-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = facilities.includes(cb.value);
            });

            // Set Notice checkbox & textarea
            const noticeCheckbox = document.getElementById('edit_show_notice');
            noticeCheckbox.checked = showNotice;
            document.getElementById('edit_notice_text').value = noticeText;
            toggleNoticeBox(showNotice);

            // Tampilkan modal
            document.getElementById('modalEdit').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('modalEdit').style.display = 'none';
        }

        function toggleNoticeBox(show) {
            const container = document.getElementById('notice_box_container');
            container.style.display = show ? 'block' : 'none';
        }
    </script>
</body>
</html>