<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Fasilitas Unggulan - Admin Villa</title>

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

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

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

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(15, 56, 67, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(15, 56, 67, 0.4); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f0f4f5] text-[#0F3843] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" 
      x-data="{ sidebarOpen: false, addModal: false, editModal: false, activeFacility: {} }">

    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

        {{-- TOPBAR HP --}}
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

        {{-- SIDEBAR UTAMA ADMIN --}}
        @include('admin.sidebar')

        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            <div class="header-card-custom pattern-corner-circles px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Kelola Fasilitas Unggulan</h1>
                    <p class="text-xs sm:text-sm font-medium text-slate-200">
                        Tambah, edit, atau hapus fasilitas yang tampil di halaman utama.
                    </p>
                </div>

                <button @click="addModal = true" class="w-full sm:w-auto bg-[#FFA842] hover:bg-[#ff9924] text-[#0F3843] px-5 py-3 rounded-2xl font-black text-xs shadow-md transition flex items-center justify-center gap-2 shrink-0 relative z-10 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Fasilitas</span>
                </button>
            </div>

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-2xl text-xs font-bold shrink-0">
                    ✨ {{ session('success') }}
                </div>
            @endif

            {{-- GRID CARD FASILITAS (IMMERSIVE DESTINATION STYLE) --}}
            <div class="flex-1 flex flex-col overflow-hidden">
                <div class="overflow-y-auto custom-scrollbar flex-1 pr-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @forelse($facilities as $facility)
                        <div class="relative w-full h-[400px] rounded-[2.5rem] overflow-hidden shadow-xl bg-stone-900 text-white border border-stone-800 flex flex-col justify-between p-6 group">
                            
                            <div class="absolute inset-0 z-0">
                                <img src="{{ asset('storage/' . $facility->image) }}" alt="{{ $facility->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-black/10"></div>
                            </div>

                            <div class="relative z-10 flex justify-between items-start gap-2">
                                <span class="bg-black/40 backdrop-blur-md px-3.5 py-1.5 rounded-full text-[10px] font-bold text-white tracking-wide border border-white/20 shadow-sm">
                                    {{ $facility->badge }}
                                </span>

                                <div class="flex gap-1.5">
                                    <button @click="editModal = true; activeFacility = {{ json_encode($facility) }}" class="bg-white/20 backdrop-blur-md hover:bg-white/40 text-white px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer border border-white/30 shadow-sm">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.villa.facilities.destroy', $facility->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-500/30 backdrop-blur-md hover:bg-rose-500/50 text-rose-100 px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer border border-rose-500/30 shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="relative z-10 space-y-4">
                                <div class="space-y-1">
                                    <h3 class="text-2xl font-black tracking-tight text-white">{{ $facility->name }}</h3>
                                    <p class="text-xs text-stone-300 font-medium line-clamp-2 leading-relaxed">{{ $facility->description ?? 'Nikmati fasilitas eksklusif ini selama menginap.' }}</p>
                                </div>

                                <div class="w-full bg-white/15 hover:bg-white/25 backdrop-blur-md text-white py-3 px-4 rounded-2xl font-bold text-xs flex items-center justify-between transition border border-white/20 shadow-sm cursor-pointer">
                                    <span>Explore Now</span>
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-16 text-center card-clean rounded-3xl bg-white border border-[#dbe6ea]">
                            <p class="text-[#0F3843]/60 font-bold text-xs italic">Belum ada fasilitas unggulan yang ditambahkan.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH FASILITAS (HANYA JPG & PNG) -->
    <div x-show="addModal" x-cloak class="fixed inset-0 bg-[#0F3843]/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="card-clean bg-white w-full max-w-lg rounded-[2.5rem] p-6 sm:p-8 shadow-2xl space-y-5 border border-[#dbe6ea]">
            <div class="flex justify-between items-center pb-3 border-b border-[#dbe6ea]">
                <div>
                    <h3 class="text-lg font-black text-[#0F3843]">Tambah Fasilitas Unggulan</h3>
                    <p class="text-xs text-[#0F3843]/60 font-medium">Lengkapi informasi fasilitas baru</p>
                </div>
                <button @click="addModal = false" class="w-8 h-8 rounded-full bg-[#f0f4f5] hover:bg-[#dbe6ea] flex items-center justify-center text-[#0F3843] font-bold transition cursor-pointer">✕</button>
            </div>

            <form action="{{ route('admin.villa.facilities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Nama Fasilitas</label>
                    <input type="text" name="name" required placeholder="Contoh: Pantry Lengkap" class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Label Badge (Atas Foto)</label>
                    <input type="text" name="badge" required placeholder="Contoh: Area Dapur Bersama" class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" placeholder="Fasilitas memasak higienis & nyaman..." class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-medium text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs"></textarea>
                </div>
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Foto Fasilitas <span class="text-rose-600 font-bold">(Format: .jpg, .jpeg, .png)</span></label>
                    <input type="file" name="image" accept=".jpg, .jpeg, .png" required class="w-full p-2.5 bg-white border border-[#dbe6ea] rounded-xl text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#dbe6ea] file:text-[#0F3843] cursor-pointer">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#dbe6ea]">
                    <button type="button" @click="addModal = false" class="px-4 py-2.5 bg-[#dbe6ea] hover:bg-[#c8d6dc] rounded-xl font-bold transition cursor-pointer text-[#0F3843]">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] rounded-xl font-bold shadow-md transition cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT FASILITAS (HANYA JPG & PNG) -->
    <div x-show="editModal" x-cloak class="fixed inset-0 bg-[#0F3843]/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
        <div class="card-clean bg-white w-full max-w-lg rounded-[2.5rem] p-6 sm:p-8 shadow-2xl space-y-5 border border-[#dbe6ea]">
            <div class="flex justify-between items-center pb-3 border-b border-[#dbe6ea]">
                <div>
                    <h3 class="text-lg font-black text-[#0F3843]">Edit Fasilitas Unggulan</h3>
                    <p class="text-xs text-[#0F3843]/60 font-medium">Perbarui informasi fasilitas</p>
                </div>
                <button @click="editModal = false" class="w-8 h-8 rounded-full bg-[#f0f4f5] hover:bg-[#dbe6ea] flex items-center justify-center text-[#0F3843] font-bold transition cursor-pointer">✕</button>
            </div>

            <form :action="'/admin/villa/facilities/' + activeFacility.id" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Nama Fasilitas</label>
                    <input type="text" name="name" x-model="activeFacility.name" required class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Label Badge (Atas Foto)</label>
                    <input type="text" name="badge" x-model="activeFacility.badge" required class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-semibold text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs">
                </div>
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" x-model="activeFacility.description" class="w-full p-3 bg-white border border-[#dbe6ea] rounded-2xl font-medium text-[#0F3843] focus:outline-none focus:ring-2 focus:ring-[#0F3843] shadow-xs"></textarea>
                </div>
                <div class="space-y-1">
                    <label class="block font-extrabold text-[#0F3843] uppercase tracking-wider text-[11px]">Ganti Foto (Opsional, Format: .jpg / .png)</label>
                    <input type="file" name="image" accept=".jpg, .jpeg, .png" class="w-full p-2.5 bg-white border border-[#dbe6ea] rounded-xl text-xs font-bold file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#dbe6ea] file:text-[#0F3843] cursor-pointer">
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-[#dbe6ea]">
                    <button type="button" @click="editModal = false" class="px-4 py-2.5 bg-[#dbe6ea] hover:bg-[#c8d6dc] rounded-xl font-bold transition cursor-pointer text-[#0F3843]">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#0F3843] hover:bg-[#12414C] text-[#FFA842] rounded-xl font-bold shadow-md transition cursor-pointer">Perbarui</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>