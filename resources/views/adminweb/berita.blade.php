<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Berita & Cerita - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-xl font-bold mb-8 text-emerald-400">Super Admin</h2>
            <nav class="space-y-2">
                <a href="{{ route('adminweb.dashboard') }}" class="block py-2 px-4 hover:bg-slate-800 rounded text-sm">Dashboard</a>
                <a href="{{ route('adminweb.tentang.edit') }}" class="block py-2 px-4 hover:bg-slate-800 rounded text-sm">Tentang Kami</a>
                <a href="{{ route('adminweb.tiket.edit') }}" class="block py-2 px-4 hover:bg-slate-800 rounded text-sm">Tiket & Jam Op.</a>
                <a href="{{ route('adminweb.fasilitas.index') }}" class="block py-2 px-4 hover:bg-slate-800 rounded text-sm">Fasilitas Lengkap</a>
                <a href="{{ route('adminweb.paket.index') }}" class="block py-2 px-4 hover:bg-slate-800 rounded text-sm">Paket Aktivitas</a>
                <a href="{{ route('adminweb.berita.index') }}" class="block py-2 px-4 bg-emerald-600 rounded text-sm">Berita & Cerita</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <h1 class="text-2xl font-bold mb-6 text-slate-800">Kelola Berita & Cerita</h1>
            
            @if(session('success'))
                <div class="bg-emerald-500 text-white p-4 rounded mb-6">{{ session('success') }}</div>
            @endif

            <!-- Form Tambah Berita -->
            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h2 class="text-lg font-bold mb-4 text-slate-700">Tambah Cerita / Berita Baru</h2>
                <form action="{{ route('adminweb.berita.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold mb-2">Judul Cerita / Berita</label>
                        <input type="text" name="judul" class="w-full border rounded p-2" required placeholder="Judul artikel...">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Upload Gambar</label>
                        <input type="file" name="gambar" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Kategori / Label</label>
                        <input type="text" name="kategori" class="w-full border rounded p-2" placeholder="Contoh: Cerita Pilihan / Tips">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold mb-2">Isi Ringkasan / Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="w-full border rounded p-2" required placeholder="Tulis ringkasan artikel di sini..."></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700">Simpan Berita</button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Berita -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-lg font-bold mb-4 text-slate-700">Daftar Berita & Cerita</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-slate-50 text-sm text-slate-600">
                                <th class="p-3">Gambar</th>
                                <th class="p-3">Judul</th>
                                <th class="p-3">Kategori</th>
                                <th class="p-3">Tanggal</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($berita ?? [] as $item)
                            <tr class="border-b hover:bg-slate-50 text-sm">
                                <td class="p-3">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="w-16 h-12 object-cover rounded">
                                </td>
                                <td class="p-3 font-bold text-slate-800">{{ $item->judul }}</td>
                                <td class="p-3"><span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-1 rounded">{{ $item->kategori }}</span></td>
                                <td class="p-3 text-slate-500 text-xs">{{ $item->created_at->format('d M Y') }}</td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('adminweb.berita.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                               <td colspan="5" class="p-4 text-center text-slate-400">Belum ada data berita atau cerita.</td>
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