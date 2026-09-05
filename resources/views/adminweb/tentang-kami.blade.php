<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tentang Kami - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-100/70 font-['Plus_Jakarta_Sans',sans-serif] text-slate-800">
    <div class="flex min-h-screen">
        <!-- Include Sidebar dari adminweb -->
        @include('adminweb.sidebar')

        <main class="flex-1 p-8 overflow-y-auto">
            <!-- Header Halaman -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Konten "Tentang Kami"</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola profil utama, deskripsi, gambar pendukung, dan poin keunggulan website.</p>
            </div>

            <!-- Flash Message Success -->
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-500 text-white p-4 rounded-2xl mb-6 shadow-md shadow-emerald-900/10 text-xs font-semibold">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form Edit Tentang Kami -->
            <form action="{{ route('adminweb.tentang.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                @csrf
                @method('PUT')
                
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#155337] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-xl">info</span>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Informasi Utama</h2>
                        <p class="text-[11px] text-slate-400">Judul dan narasi penjelasan tentang profil lokasi.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Judul Utama</label>
                    <input type="text" name="judul" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" value="{{ $tentang->judul ?? '' }}" required placeholder="Masukkan judul utama...">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" required placeholder="Tuliskan deskripsi lengkap...">{{ $tentang->deskripsi ?? '' }}</textarea>
                </div>

                <!-- Section Upload Gambar -->
                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-xs font-bold text-slate-800 mb-4 uppercase tracking-wider">Gambar Pendukung</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Gambar Utama -->
                        <div class="bg-slate-50/70 p-4 rounded-2xl border border-slate-200/60">
                            <label class="block text-xs font-bold text-slate-700 mb-3">Gambar Utama</label>
                            @if(!empty($tentang->gambar_utama))
                                <div class="w-full h-24 rounded-xl bg-slate-200 overflow-hidden mb-3 border border-slate-300/60">
                                    <img src="{{ asset('storage/' . $tentang->gambar_utama) }}" class="w-full h-full object-cover" alt="Gambar Utama">
                                </div>
                            @endif
                            <input type="file" name="gambar_utama" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#155337] file:text-white hover:file:bg-[#10402a] transition">
                        </div>

                        <!-- Gambar Suasana -->
                        <div class="bg-slate-50/70 p-4 rounded-2xl border border-slate-200/60">
                            <label class="block text-xs font-bold text-slate-700 mb-3">Gambar Suasana</label>
                            @if(!empty($tentang->gambar_suasana))
                                <div class="w-full h-24 rounded-xl bg-slate-200 overflow-hidden mb-3 border border-slate-300/60">
                                    <img src="{{ asset('storage/' . $tentang->gambar_suasana) }}" class="w-full h-full object-cover" alt="Gambar Suasana">
                                </div>
                            @endif
                            <input type="file" name="gambar_suasana" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#155337] file:text-white hover:file:bg-[#10402a] transition">
                        </div>

                        <!-- Gambar Fasilitas -->
                        <div class="bg-slate-50/70 p-4 rounded-2xl border border-slate-200/60">
                            <label class="block text-xs font-bold text-slate-700 mb-3">Gambar Fasilitas</label>
                            @if(!empty($tentang->gambar_fasilitas))
                                <div class="w-full h-24 rounded-xl bg-slate-200 overflow-hidden mb-3 border border-slate-300/60">
                                    <img src="{{ asset('storage/' . $tentang->gambar_fasilitas) }}" class="w-full h-full object-cover" alt="Gambar Fasilitas">
                                </div>
                            @endif
                            <input type="file" name="gambar_fasilitas" class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#155337] file:text-white hover:file:bg-[#10402a] transition">
                        </div>
                    </div>
                </div>

                <!-- Section Poin-Poin -->
                <div class="pt-4 border-t border-slate-100">
                    <h3 class="text-xs font-bold text-slate-800 mb-4 uppercase tracking-wider">Poin Keunggulan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Poin 1 -->
                        <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-200/60 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">Poin 1</label>
                            <input type="text" name="poin1_judul" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" value="{{ $tentang->poin1_judul ?? '' }}" placeholder="Judul Poin 1">
                            <textarea name="poin1_desc" rows="3" class="w-full bg-white border border-slate-200 rounded-xl p-3 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" placeholder="Penjelasan Poin 1">{{ $tentang->poin1_desc ?? '' }}</textarea>
                        </div>

                        <!-- Poin 2 -->
                        <div class="bg-slate-50/50 p-4 rounded-2xl border border-slate-200/60 space-y-3">
                            <label class="block text-xs font-bold text-slate-700">Poin 2</label>
                            <input type="text" name="poin2_judul" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" value="{{ $tentang->poin2_judul ?? '' }}" placeholder="Judul Poin 2">
                            <textarea name="poin2_desc" rows="3" class="w-full bg-white border border-slate-200 rounded-xl p-3 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" placeholder="Penjelasan Poin 2">{{ $tentang->poin2_desc ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Button Submit -->
                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 bg-[#155337] hover:bg-[#10402a] text-white px-6 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-950/10">
                        <span class="material-symbols-outlined text-sm">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>