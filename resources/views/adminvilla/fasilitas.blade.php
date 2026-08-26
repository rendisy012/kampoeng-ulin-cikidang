<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Fasilitas Unggulan - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js --}}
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
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" x-data="{ sidebarOpen: false, addModal: false, editModal: false, activeFacility: {} }">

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
            
            {{-- 🌟 HEADER SECTION KELOLA FASILITAS --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 opacity-15 pointer-events-none">
                    <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path fill="#FFFFFF" d="M39.9,-65.9C51.5,-57.4,61.1,-46.3,69.5,-33.8C77.8,-21.3,84.9,-7.4,84.2,6.3C83.6,20,75.2,33.5,65.3,44.5C55.3,55.5,43.9,64,30.7,71C17.5,78,2.4,83.5,-12.3,82.6C-27,81.7,-41.4,74.3,-53.4,63.9C-65.4,53.5,-75,40.1,-79.8,25.2C-84.5,10.3,-84.4,-6.1,-79.1,-20.3C-73.8,-34.5,-63.3,-46.5,-50.8,-54.7C-38.3,-62.9,-23.7,-67.3,-9.6,-66.4C4.5,-65.5,28.3,-74.4,39.9,-65.9Z" transform="translate(100 100)"/></svg>
                </div>

                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Kelola Fasilitas Unggulan</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Tambah, edit, atau hapus fasilitas yang tampil di halaman utama.
                    </p>
                </div>

                <button @click="addModal = true" class="w-full sm:w-auto bg-white hover:bg-stone-100 text-[#85583b] px-5 py-3 rounded-2xl font-black text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Fasilitas</span>
                </button>
            </div>

            <!-- Flash Message Sukses -->
            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0">
                    ✨ {{ session('success') }}
                </div>
            @endif

            <!-- Daftar Fasilitas (Grid Card) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($facilities as $facility)
                <div class="card-clean rounded-3xl overflow-hidden shadow-xs flex flex-col justify-between p-5 bg-white border border-[#efeae2]">
                    <div class="space-y-4">
                        <!-- Foto -->
                        <div class="relative h-48 rounded-2xl overflow-hidden bg-[#f7f4f0] shadow-inner">
                            <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-black text-[#85583b] shadow-xs border border-white/50">
                                {{ $facility->badge }}
                            </span>
                        </div>

                        <!-- Info -->
                        <div class="space-y-1">
                            <h3 class="text-lg font-black text-[#4a3b32]">{{ $facility->name }}</h3>
                            <p class="text-xs text-[#8c7a6b] line-clamp-2 leading-relaxed">{{ $facility->description ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Tombol Aksi (Edit & Hapus) -->
                    <div class="flex items-center justify-between pt-4 border-t border-[#efeae2] mt-4">
                        <button @click="editModal = true; activeFacility = {{ json_encode($facility) }}" class="px-4 py-2 bg-[#f3e9e1] text-[#85583b] hover:bg-[#e2d8cc] rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">
                            Edit
                        </button>

                        <form action="{{ route('adminvilla.facilities.destroy', $facility->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-xl text-xs font-bold transition shadow-xs cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-16 text-center card-clean rounded-3xl bg-white">
                    <p class="text-[#8c7a6b] font-bold text-sm">Belum ada fasilitas unggulan yang ditambahkan.</p>
                </div>
                @endforelse
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH FASILITAS -->
    <div x-show="addModal" x-cloak class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="card-clean bg-white w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 border border-[#efeae2]">
            <div class="flex justify-between items-center pb-3 border-b border-[#efeae2]">
                <h3 class="text-lg font-black text-[#4a3b32]">Tambah Fasilitas Unggulan</h3>
                <button @click="addModal = false" class="text-[#8c7a6b] hover:text-[#4a3b32] font-bold text-lg cursor-pointer">✕</button>
            </div>

            <form action="{{ route('adminvilla.facilities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Nama Fasilitas</label>
                    <input type="text" name="name" required placeholder="Contoh: Pantry Lengkap" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Label Badge (Atas Foto)</label>
                    <input type="text" name="badge" required placeholder="Contoh: Area Dapur Bersama" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" placeholder="Fasilitas memasak higienis & nyaman..." class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-medium focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs"></textarea>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Foto Fasilitas</label>
                    <input type="file" name="image" accept="image/*" required class="w-full p-2 bg-white border border-[#efeae2] rounded-xl font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#efeae2] file:text-[#4a3b32] cursor-pointer">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#efeae2]">
                    <button type="button" @click="addModal = false" class="px-4 py-2.5 bg-[#efeae2] hover:bg-[#e2d8cc] text-[#4a3b32] rounded-xl font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-xl font-bold shadow-md transition cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT FASILITAS -->
    <div x-show="editModal" x-cloak class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="card-clean bg-white w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 border border-[#efeae2]">
            <div class="flex justify-between items-center pb-3 border-b border-[#efeae2]">
                <h3 class="text-lg font-black text-[#4a3b32]">Edit Fasilitas Unggulan</h3>
                <button @click="editModal = false" class="text-[#8c7a6b] hover:text-[#4a3b32] font-bold text-lg cursor-pointer">✕</button>
            </div>

            <form :action="'/admin/villa/facilities/' + activeFacility.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Nama Fasilitas</label>
                    <input type="text" name="name" x-model="activeFacility.name" required class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Label Badge (Atas Foto)</label>
                    <input type="text" name="badge" x-model="activeFacility.badge" required class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" x-model="activeFacility.description" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-medium focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs"></textarea>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full p-2 bg-white border border-[#efeae2] rounded-xl font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#efeae2] file:text-[#4a3b32] cursor-pointer">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#efeae2]">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 bg-[#efeae2] hover:bg-[#e2d8cc] text-[#4a3b32] rounded-xl font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-xl font-bold shadow-md transition cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>