<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Fasilitas Lengkap - Admin</title>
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
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Kelola Fasilitas Lengkap</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola data fasilitas utama dan pendukung yang ditampilkan pada website.</p>
            </div>

            <!-- Flash Message Success -->
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-500 text-white p-4 rounded-2xl mb-6 shadow-md shadow-emerald-900/10 text-xs font-semibold">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form Tambah Fasilitas -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm mb-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#155337] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-xl">add_location_alt</span>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Tambah Fasilitas Baru</h2>
                        <p class="text-[11px] text-slate-400">Isi formulir berikut untuk menambah area atau fasilitas baru.</p>
                    </div>
                </div>

                <form action="{{ route('adminweb.fasilitas.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" required placeholder="Contoh: Kolam Renang">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Upload Gambar</label>
                        <input type="file" name="gambar" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:outline-none focus:border-[#155337] focus:bg-white transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#155337] file:text-white hover:file:bg-[#10402a]" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" placeholder="Keterangan singkat fasilitas..."></textarea>
                    </div>

                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 bg-[#155337] hover:bg-[#10402a] text-white px-6 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-950/10">
                            <span class="material-symbols-outlined text-sm">save</span>
                            <span>Simpan Fasilitas</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Fasilitas -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Daftar Fasilitas Saat Ini</h2>
                        <p class="text-[11px] text-slate-400">Seluruh data fasilitas yang saat ini aktif di sistem.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] uppercase tracking-wider text-slate-400 font-extrabold">
                                <th class="p-4 pl-6">Gambar</th>
                                <th class="p-4">Nama Fasilitas</th>
                                <th class="p-4">Deskripsi</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            @forelse($fasilitas ?? [] as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 pl-6">
                                    <div class="w-16 h-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200/60 shadow-sm flex-shrink-0">
                                        <img src="{{ asset('storage/' . $item->gambar) }}" class="w-full h-full object-cover" alt="{{ $item->nama_fasilitas }}">
                                    </div>
                                </td>
                                <td class="p-4 font-bold text-slate-900 max-w-xs truncate">{{ $item->nama_fasilitas }}</td>
                                <td class="p-4 text-slate-600 max-w-md line-clamp-2 leading-relaxed">{{ $item->deskripsi ?? '-' }}</td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('adminweb.fasilitas.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                            <span class="material-symbols-outlined text-sm">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-8 text-center text-slate-400">
                                    <span class="material-symbols-outlined text-3xl block mb-2 text-slate-300">pool</span>
                                    Belum ada data fasilitas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>