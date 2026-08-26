<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket & Add-on - Admin Villa</title>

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

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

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
        
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
            background-size: 20px 20px;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(133, 88, 59, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(133, 88, 59, 0.4); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" 
      x-data="{ addModal: false, editModal: false, sidebarOpen: false, activeAddon: {} }">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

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
            
            {{-- 🌟 HEADER SECTION --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Kelola Paket & Add-on Tamu</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Tambah, edit, atau hapus paket bundling aktivitas dan add-on yang tampil di halaman tamu.
                    </p>
                </div>

                <button @click="addModal = true" class="w-full sm:w-auto bg-white hover:bg-stone-100 text-[#85583b] px-5 py-3 rounded-2xl font-black text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Paket Baru</span>
                </button>
            </div>

            <!-- Flash Message Sukses -->
            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0">
                    ✨ {{ session('success') }}
                </div>
            @endif

            <!-- DAFTAR ADD-ON (TABEL) -->
            <div class="card-clean rounded-3xl shadow-xs p-4 sm:p-6 flex-1 flex flex-col overflow-hidden bg-white border border-[#efeae2]">
                <div class="overflow-x-auto custom-scrollbar flex-1 pr-1">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm min-w-[850px]">
                        <thead class="sticky top-0 bg-[#f7f4f0]/90 backdrop-blur-md z-10 shadow-xs">
                            <tr class="border-b border-[#efeae2] text-[#8c7a6b] text-xs font-black uppercase tracking-wider">
                                <th class="py-3.5 px-4">Nama Paket</th>
                                <th class="py-3.5 px-4">Badge (Label Atas)</th>
                                <th class="py-3.5 px-4">Harga (Rp)</th>
                                <th class="py-3.5 px-4">Satuan</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f7f4f0] font-medium text-[#4a3b32]">
                            @forelse($addons ?? [] as $addon)
                            <tr class="hover:bg-[#f7f4f0]/50 transition">
                                <td class="py-4 px-4 align-middle font-extrabold text-[#4a3b32] text-xs sm:text-sm">
                                    {{ $addon->name }}
                                </td>
                                <td class="py-4 px-4 align-middle">
                                    <span class="bg-[#f3e9e1] text-[#85583b] font-bold px-2.5 py-1 rounded-xl text-[11px] border border-[#e2d8cc]">
                                        {{ $addon->badge ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-middle font-extrabold text-[#85583b]">
                                    Rp {{ number_format($addon->price, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 align-middle text-[#6c5545] font-semibold">
                                    {{ $addon->unit ?? '-' }}
                                </td>
                                <td class="py-4 px-4 align-middle text-center space-x-2 whitespace-nowrap">
                                    <button @click="editModal = true; activeAddon = {{ json_encode($addon) }}" class="px-3.5 py-1.5 bg-[#f3e9e1] hover:bg-[#e2d8cc] text-[#85583b] rounded-xl text-xs font-bold transition cursor-pointer shadow-xs">
                                        Edit
                                    </button>

                                    <form action="{{ route('adminvilla.addons.destroy', $addon->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold transition cursor-pointer shadow-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-[#8c7a6b] font-medium text-xs sm:text-sm italic">
                                    Belum ada data paket tambahan atau add-on yang ditambahkan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH ADD-ON -->
    <div x-show="addModal" x-cloak class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="card-clean bg-white w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 border border-[#efeae2] my-auto">
            <div class="flex justify-between items-center pb-3 border-b border-[#efeae2]">
                <h3 class="text-lg font-black text-[#4a3b32]">Tambah Paket / Add-on Baru</h3>
                <button @click="addModal = false" class="text-[#8c7a6b] hover:text-[#4a3b32] font-bold text-lg cursor-pointer">✕</button>
            </div>

            <form action="{{ route('adminvilla.addons.store') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Nama Paket / Add-on</label>
                    <input type="text" name="name" required placeholder="Contoh: Menginap + Rafting 5Km" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Badge (Label Atas Card)</label>
                    <input type="text" name="badge" placeholder="Contoh: ✨ Bundling 5Km atau 🔥 Rekreasi" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block font-bold text-[#4a3b32] uppercase mb-1">Harga (Rp)</label>
                        <input type="number" name="price" required placeholder="610000" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-bold text-[#4a3b32] uppercase mb-1">Satuan (Opsional)</label>
                        <input type="text" name="unit" placeholder="Contoh: /Orang atau /ekor" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Daftar Fasilitas / Termasuk (Pisahkan dengan baris baru / Enter)</label>
                    <textarea name="description" rows="3" placeholder="Menginap 2D1N&#10;Rafting 5Km&#10;Makan Malam" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-medium focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs"></textarea>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Warna Gradient CSS (Background Card di Halaman Tamu)</label>
                    <input type="text" name="gradient_color" value="linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%)" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#efeae2]">
                    <button type="button" @click="addModal = false" class="px-4 py-2.5 bg-[#efeae2] hover:bg-[#e2d8cc] text-[#4a3b32] rounded-xl font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-xl font-bold shadow-md transition cursor-pointer">Simpan Paket</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT ADD-ON -->
    <div x-show="editModal" x-cloak class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="card-clean bg-white w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 border border-[#efeae2] my-auto">
            <div class="flex justify-between items-center pb-3 border-b border-[#efeae2]">
                <h3 class="text-lg font-black text-[#4a3b32]">Edit Paket / Add-on</h3>
                <button @click="editModal = false" class="text-[#8c7a6b] hover:text-[#4a3b32] font-bold text-lg cursor-pointer">✕</button>
            </div>

            <form :action="'/admin/villa/addons/' + activeAddon.id" method="POST" class="space-y-4 text-xs">
                @csrf @method('PUT')
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Nama Paket / Add-on</label>
                    <input type="text" name="name" x-model="activeAddon.name" required class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Badge (Label Atas Card)</label>
                    <input type="text" name="badge" x-model="activeAddon.badge" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block font-bold text-[#4a3b32] uppercase mb-1">Harga (Rp)</label>
                        <input type="number" name="price" x-model="activeAddon.price" required class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-bold text-[#4a3b32] uppercase mb-1">Satuan (Opsional)</label>
                        <input type="text" name="unit" x-model="activeAddon.unit" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Daftar Fasilitas / Termasuk</label>
                    <textarea name="description" rows="3" x-model="activeAddon.description" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-medium focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs"></textarea>
                </div>
                <div class="space-y-1">
                    <label class="block font-bold text-[#4a3b32] uppercase mb-1">Warna Gradient CSS</label>
                    <input type="text" name="gradient_color" x-model="activeAddon.gradient_color" class="w-full px-4 py-3 bg-white rounded-xl border border-[#efeae2] font-semibold focus:ring-2 focus:ring-[#85583b] outline-none shadow-xs">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#efeae2]">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 bg-[#efeae2] hover:bg-[#e2d8cc] text-[#4a3b32] rounded-xl font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#85583b] hover:bg-[#6c462c] text-white rounded-xl font-bold shadow-md transition cursor-pointer">Perbarui Paket</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>