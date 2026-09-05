<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket Aktivitas - Admin</title>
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
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Kelola Paket Aktivitas</h1>
                <p class="text-xs text-slate-500 mt-1">Atur daftar paket wisata, aktivitas rekreasi, dan wahana unggulan yang ditawarkan.</p>
            </div>

            <!-- Flash Message Success -->
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-500 text-white p-4 rounded-2xl mb-6 shadow-md shadow-emerald-900/10 text-xs font-semibold">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form Tambah Paket -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm mb-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#155337] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-xl">hiking</span>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Tambah Aktivitas Baru</h2>
                        <p class="text-[11px] text-slate-400">Isi data di bawah untuk menambahkan variasi paket rekreasi baru.</p>
                    </div>
                </div>

                <form action="{{ route('adminweb.paket.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Nama Aktivitas</label>
                        <input type="text" name="nama_aktivitas" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" required placeholder="Contoh: Petualangan Arung Jeram">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Upload Gambar</label>
                        <input type="file" name="gambar" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:outline-none focus:border-[#155337] focus:bg-white transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#155337] file:text-white hover:file:bg-[#10402a]" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Badge / Label (Opsional)</label>
                        <input type="text" name="badge" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" placeholder="Contoh: Populer">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Keterangan / Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" placeholder="Keterangan singkat atau paket fasilitas yang didapat..."></textarea>
                    </div>

                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 bg-[#155337] hover:bg-[#10402a] text-white px-6 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-950/10">
                            <span class="material-symbols-outlined text-sm">save</span>
                            <span>Simpan Aktivitas</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Aktivitas -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Daftar Paket Aktivitas</h2>
                        <p class="text-[11px] text-slate-400">Seluruh paket rekreasi dan aktivitas yang saat ini tersedia.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] uppercase tracking-wider text-slate-400 font-extrabold">
                                <th class="p-4 pl-6">Gambar</th>
                                <th class="p-4">Nama Aktivitas</th>
                                <th class="p-4">Badge</th>
                                <th class="p-4">Keterangan</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            @forelse($paket ?? [] as $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 pl-6">
                                    <div class="w-16 h-12 rounded-xl bg-slate-100 overflow-hidden border border-slate-200/60 shadow-sm flex-shrink-0">
                                        <img src="{{ asset('storage/' . $item->gambar) }}" class="w-full h-full object-cover" alt="{{ $item->nama_aktivitas }}">
                                    </div>
                                </td>
                                <td class="p-4 font-bold text-slate-900 max-w-xs truncate">{{ $item->nama_aktivitas }}</td>
                                <td class="p-4">
                                    @if($item->badge)
                                        <span class="inline-block bg-amber-50 text-amber-700 text-[10px] font-extrabold px-2.5 py-1 rounded-lg border border-amber-200/60">
                                            {{ $item->badge }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-normal">-</span>
                                    @endif
                                </td>
                                <td class="p-4 text-slate-600 max-w-md line-clamp-2 leading-relaxed">{{ $item->deskripsi ?? '-' }}</td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('adminweb.paket.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aktivitas ini?')" class="inline-block">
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
                                <td colspan="5" class="p-8 text-center text-slate-400">
                                    <span class="material-symbols-outlined text-3xl block mb-2 text-slate-300">confirmation_number</span>
                                    Belum ada data aktivitas.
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