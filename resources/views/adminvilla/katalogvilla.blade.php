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

        /* Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(133, 88, 59, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(133, 88, 59, 0.4); }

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
          openAddModal: false, 
          openEditModal: false, 
          sidebarOpen: false,
          form: { id: '', name: '', capacity: '', weekday_price: '', weekend_price: '', description: '', facilities: [], show_notice: false, notice_text: '' }
      }">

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
            
            {{-- 🌟 HEADER SECTION KATALOG VILLA --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 opacity-15 pointer-events-none">
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path fill="#FFFFFF" d="M39.9,-65.9C51.5,-57.4,61.1,-46.3,69.5,-33.8C77.8,-21.3,84.9,-7.4,84.2,6.3C83.6,20,75.2,33.5,65.3,44.5C55.3,55.5,43.9,64,30.7,71C17.5,78,2.4,83.5,-12.3,82.6C-27,81.7,-41.4,74.3,-53.4,63.9C-65.4,53.5,-75,40.1,-79.8,25.2C-84.5,10.3,-84.4,-6.1,-79.1,-20.3C-73.8,-34.5,-63.3,-46.5,-50.8,-54.7C-38.3,-62.9,-23.7,-67.3,-9.6,-66.4C4.5,-65.5,28.3,-74.4,39.9,-65.9Z" transform="translate(100 100)"/></svg>
                </div>

                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Kelola Katalog Villa</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Tambah & atur unit villa lengkap dengan harga weekday/weekend serta fasilitasnya
                    </p>
                </div>

                <button @click="openAddModal = true; form = { id: '', name: '', capacity: '', weekday_price: '', weekend_price: '', description: '', facilities: [], show_notice: false, notice_text: '' }" class="w-full sm:w-auto bg-white hover:bg-stone-100 text-[#85583b] px-5 py-3 rounded-2xl font-black text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Villa Baru</span>
                </button>
            </div>

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0">
                    ✨ {{ session('success') }}
                </div>
            @endif

            {{-- DAFTAR KARTU VILLA --}}
            <div class="flex-1 flex flex-col overflow-hidden">
                <div class="overflow-y-auto custom-scrollbar flex-1 pr-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($villas ?? [] as $villa)
                        <div class="relative w-full h-52 rounded-3xl overflow-hidden shadow-sm group border border-[#efeae2]">
                            <!-- Background Gambar Villa -->
                            <img src="{{ Str::startsWith($villa->image, 'http') ? $villa->image : asset('storage/' . $villa->image) }}" 
                                 class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                            
                            <!-- Gradasi Overlay Agar Teks Terbaca Jelas -->
                            <div class="absolute inset-0 bg-gradient-to-r from-stone-900/90 via-stone-900/60 to-transparent"></div>

                            <!-- Konten Informasi Villa -->
                            <div class="relative z-10 p-5 h-full flex flex-col justify-between text-white">
                                <div>
                                    <h3 class="text-xl font-black tracking-tight">{{ $villa->name }}</h3>
                                    <p class="text-xs font-semibold text-stone-200 mt-1">👥 Kapasitas: {{ $villa->capacity }} Orang</p>
                                </div>
                                
                                <div class="flex flex-col gap-1 bg-black/30 backdrop-blur-md p-3 rounded-2xl border border-white/10 w-fit">
                                    <div class="flex gap-4 text-xs font-black">
                                        <span class="text-emerald-300">Weekday: Rp {{ number_format($villa->weekday_price, 0, ',', '.') }}</span>
                                        <span class="text-amber-300">Weekend: Rp {{ number_format($villa->weekend_price ?? $villa->weekday_price, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi (Edit & Hapus) -->
                            <div class="absolute top-4 right-4 z-10 flex gap-2">
                                <button @click="
                                    form.id = '{{ $villa->id }}';
                                    form.name = `{{ addslashes($villa->name) }}`;
                                    form.capacity = '{{ $villa->capacity }}';
                                    form.weekday_price = '{{ $villa->weekday_price }}';
                                    form.weekend_price = '{{ $villa->weekend_price ?? $villa->weekday_price }}';
                                    form.description = `{{ addslashes($villa->description) }}`;
                                    form.facilities = @json(is_array($villa->facilities) ? $villa->facilities : []);
                                    form.show_notice = {{ $villa->show_notice ? 'true' : 'false' }};
                                    form.notice_text = `{{ addslashes($villa->notice_text ?? '') }}`;
                                    openEditModal = true;
                                " class="bg-white/25 backdrop-blur-md hover:bg-white/40 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer border border-white/30 shadow-sm">Edit</button>
                                
                                <form action="{{ route('adminvilla.catalog.destroy', $villa->id) }}" method="POST" onsubmit="return confirm('Hapus villa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-rose-500/30 backdrop-blur-md hover:bg-rose-500/50 text-rose-100 px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer border border-rose-500/30 shadow-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-12 text-center text-xs font-semibold text-[#8c7a6b] italic">
                            Belum ada data unit villa yang ditambahkan.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH VILLA -->
    <div x-show="openAddModal" class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm flex items-center justify-center p-3 z-50 overflow-y-auto" x-cloak>
        <div class="card-clean bg-white rounded-[2.5rem] max-w-xl w-full p-6 sm:p-8 shadow-2xl my-auto space-y-5 max-h-[90vh] overflow-y-auto custom-scrollbar border border-[#efeae2]">
            <div class="flex justify-between items-center pb-3 border-b border-[#efeae2]">
                <div>
                    <h2 class="text-xl font-black text-[#4a3b32]">Tambah Unit Villa Baru</h2>
                    <p class="text-xs text-[#8c7a6b] font-medium">Lengkapi informasi dan spesifikasi unit villa</p>
                </div>
                <button @click="openAddModal = false" class="w-8 h-8 rounded-full bg-[#f7f4f0] hover:bg-[#efeae2] flex items-center justify-center text-[#4a3b32] font-bold transition cursor-pointer">✕</button>
            </div>
            
            <form action="{{ route('adminvilla.catalog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Nama Villa</label>
                    <input type="text" name="name" required placeholder="Contoh: Villa Kupu-Kupu" class="w-full p-3 bg-white border border-[#efeae2] rounded-2xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                </div>
                
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Kapasitas Maksimal (Orang)</label>
                    <input type="number" name="capacity" required placeholder="Contoh: 10" class="w-full p-3 bg-white border border-[#efeae2] rounded-2xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                </div>

                <!-- 🟢 PEMISAHAN HARGA WEEKDAY & WEEKEND -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-[#f3e9e1] p-4 rounded-2xl border border-[#e2d8cc]">
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#85583b] uppercase tracking-wider text-[11px]">Harga Weekday (Sen-Kam)</label>
                        <input type="number" name="weekday_price" required placeholder="Contoh: 500000" class="w-full p-3 bg-white border border-[#e2d8cc] rounded-xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#6c462c] uppercase tracking-wider text-[11px]">Harga Weekend (Jum-Min)</label>
                        <input type="number" name="weekend_price" required placeholder="Contoh: 750000" class="w-full p-3 bg-white border border-[#e2d8cc] rounded-xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Deskripsi Lengkap</label>
                    <textarea name="description" rows="3" placeholder="Tuliskan deskripsi menarik mengenai unit villa ini..." class="w-full p-3 bg-white border border-[#efeae2] rounded-2xl font-medium text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs"></textarea>
                </div>

                <!-- Pilihan Fasilitas Villa -->
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Fasilitas Unit Villa</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-white p-4 rounded-2xl border border-[#efeae2] max-h-56 overflow-y-auto custom-scrollbar shadow-xs">
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="dispenser" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Dispenser</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="smart-tv" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Smart TV</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="water-heater" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Water Heater</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="kamar-mandi-dalam" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Kamar Mandi Dalam</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="kasur" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Kasur</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="wifi" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Wi-Fi</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="bakar-bakar" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Alat Bakar-Bakar (BBQ)</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="api-unggun" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Area Api Unggun</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="pemancingan" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Area Pemancingan</span>
                        </label>
                    </div>
                </div>

                <!-- Pengaturan Informasi Khusus Tamu -->
                <div class="border-t border-[#efeae2] pt-3 space-y-3">
                    <label class="flex items-center gap-2.5 cursor-pointer bg-[#f7f4f0] p-3 rounded-xl border border-[#efeae2]">
                        <input type="checkbox" name="show_notice" value="1" x-model="form.show_notice" class="w-4 h-4 accent-[#85583b] rounded">
                        <span class="font-extrabold text-[#4a3b32] text-xs uppercase tracking-wider">Tampilkan Pemberitahuan Khusus untuk Tamu</span>
                    </label>

                    <div x-show="form.show_notice" class="space-y-1">
                        <label class="block text-[11px] font-extrabold text-[#8c7a6b] uppercase">Isi Pesan / Pemberitahuan:</label>
                        <textarea name="notice_text" x-model="form.notice_text" rows="2" 
                                class="w-full bg-white border border-[#efeae2] rounded-xl p-3 text-xs text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs"
                                placeholder="Contoh: Unit villa ini tidak menyediakan perlengkapan mandi..."></textarea>
                    </div>
                </div>

                <!-- UPLOAD FOTO -->
                <div class="space-y-3 bg-[#f7f4f0] p-4 rounded-2xl border border-[#efeae2]">
                    <p class="font-black text-[#4a3b32] uppercase tracking-wide text-xs">📸 Galeri Foto Villa <span class="text-[10px] text-[#8c7a6b] font-normal lowercase">(format .jpg & .png saja)</span></p>
                    <div class="space-y-2">
                        <div>
                            <label class="block font-bold text-[#6c5545] mb-1">1. Foto Utama / Tampak Depan</label>
                            <input type="file" name="image" accept=".jpg, .jpeg, .png" required class="w-full p-2.5 bg-white border border-[#efeae2] rounded-xl text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#efeae2] file:text-[#4a3b32] cursor-pointer">
                        </div>
                        <div>
                            <label class="block font-bold text-[#6c5545] mb-1">2. Foto Interior / Ruang Tamu / Kamar Tidur</label>
                            <input type="file" name="interior_images[]" accept=".jpg, .jpeg, .png" multiple class="w-full p-2.5 bg-white border border-[#efeae2] rounded-xl text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#efeae2] file:text-[#4a3b32] cursor-pointer">
                        </div>
                        <div>
                            <label class="block font-bold text-[#6c5545] mb-1">3. Foto Kamar Mandi (WC)</label>
                            <input type="file" name="bathroom_images[]" accept=".jpg, .jpeg, .png" multiple class="w-full p-2.5 bg-white border border-[#efeae2] rounded-xl text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#efeae2] file:text-[#4a3b32] cursor-pointer">
                        </div>
                        <div>
                            <label class="block font-bold text-[#6c5545] mb-1">4. Foto Lainnya</label>
                            <input type="file" name="images[]" accept=".jpg, .jpeg, .png" multiple class="w-full p-2.5 bg-white border border-[#efeae2] rounded-xl text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#f3e9e1] file:text-[#85583b] cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#efeae2]">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2.5 bg-[#efeae2] hover:bg-[#e2d8cc] rounded-xl font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-xl font-bold shadow-md transition cursor-pointer">Simpan Villa</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT VILLA -->
    <div x-show="openEditModal" class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm flex items-center justify-center p-3 z-50 overflow-y-auto" x-cloak>
        <div class="card-clean bg-white rounded-[2.5rem] max-w-xl w-full p-6 sm:p-8 shadow-2xl my-auto space-y-5 max-h-[90vh] overflow-y-auto custom-scrollbar border border-[#efeae2]">
            <div class="flex justify-between items-center pb-3 border-b border-[#efeae2]">
                <div>
                    <h2 class="text-xl font-black text-[#4a3b32]">Edit Unit Villa</h2>
                    <p class="text-xs text-[#8c7a6b] font-medium">Perbarui informasi dan spesifikasi unit villa</p>
                </div>
                <button @click="openEditModal = false" class="w-8 h-8 rounded-full bg-[#f7f4f0] hover:bg-[#efeae2] flex items-center justify-center text-[#4a3b32] font-bold transition cursor-pointer">✕</button>
            </div>
            
            <form :action="'/admin/villa/catalog/' + form.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf @method('PUT')
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Nama Villa</label>
                    <input type="text" name="name" x-model="form.name" required class="w-full p-3 bg-white border border-[#efeae2] rounded-2xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                </div>
                
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Kapasitas Maksimal (Orang)</label>
                    <input type="number" name="capacity" x-model="form.capacity" required class="w-full p-3 bg-white border border-[#efeae2] rounded-2xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                </div>

                <!-- 🟢 PEMISAHAN HARGA WEEKDAY & WEEKEND (EDIT) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 bg-[#f3e9e1] p-4 rounded-2xl border border-[#e2d8cc]">
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#85583b] uppercase tracking-wider text-[11px]">Harga Weekday (Sen-Kam)</label>
                        <input type="number" name="weekday_price" x-model="form.weekday_price" required class="w-full p-3 bg-white border border-[#e2d8cc] rounded-xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-extrabold text-[#6c462c] uppercase tracking-wider text-[11px]">Harga Weekend (Jum-Min)</label>
                        <input type="number" name="weekend_price" x-model="form.weekend_price" required class="w-full p-3 bg-white border border-[#e2d8cc] rounded-xl font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Deskripsi Lengkap</label>
                    <textarea name="description" x-model="form.description" rows="3" class="w-full p-3 bg-white border border-[#efeae2] rounded-2xl font-medium text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs"></textarea>
                </div>

                <!-- Pilihan Fasilitas Villa -->
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#4a3b32] uppercase tracking-wider text-[11px]">Fasilitas Unit Villa</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-white p-4 rounded-2xl border border-[#efeae2] max-h-56 overflow-y-auto custom-scrollbar shadow-xs">
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="dispenser" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Dispenser</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="smart-tv" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Smart TV</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="water-heater" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Water Heater</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="kamar-mandi-dalam" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Kamar Mandi Dalam</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="kasur" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Kasur</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="wifi" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Wi-Fi</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="bakar-bakar" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Alat Bakar-Bakar (BBQ)</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="api-unggun" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Area Api Unggun</span>
                        </label>
                        <label class="flex items-center gap-2.5 cursor-pointer font-semibold text-[#6c5545] hover:text-[#4a3b32] transition p-1.5 rounded-lg hover:bg-[#f7f4f0]">
                            <input type="checkbox" name="facilities[]" value="pemancingan" x-model="form.facilities" class="w-4 h-4 accent-[#85583b] rounded">
                            <span class="flex items-center gap-1.5 text-xs">Area Pemancingan</span>
                        </label>
                    </div>
                </div>

                <!-- Pengaturan Informasi Khusus Tamu -->
                <div class="border-t border-[#efeae2] pt-3 space-y-3">
                    <label class="flex items-center gap-2.5 cursor-pointer bg-[#f7f4f0] p-3 rounded-xl border border-[#efeae2]">
                        <input type="checkbox" name="show_notice" value="1" x-model="form.show_notice" class="w-4 h-4 accent-[#85583b] rounded">
                        <span class="font-extrabold text-[#4a3b32] text-xs uppercase tracking-wider">Tampilkan Pemberitahuan Khusus untuk Tamu</span>
                    </label>

                    <div x-show="form.show_notice" class="space-y-1">
                        <label class="block text-[11px] font-extrabold text-[#8c7a6b] uppercase">Isi Pesan / Pemberitahuan:</label>
                        <textarea name="notice_text" x-model="form.notice_text" rows="2" 
                                class="w-full bg-white border border-[#efeae2] rounded-xl p-3 text-xs text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs"
                                placeholder="Contoh: Unit villa ini tidak menyediakan perlengkapan mandi..."></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#efeae2]">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2.5 bg-[#efeae2] hover:bg-[#e2d8cc] rounded-xl font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-xl font-bold shadow-md transition cursor-pointer">Perbarui Villa</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>