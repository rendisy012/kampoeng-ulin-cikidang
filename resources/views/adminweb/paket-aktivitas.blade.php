<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Paket Aktivitas - Admin</title>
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
                <a href="{{ route('adminweb.paket.index') }}" class="block py-2 px-4 bg-emerald-600 rounded text-sm">Paket Aktivitas</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <h1 class="text-2xl font-bold mb-6 text-slate-800">Kelola Paket Aktivitas</h1>
            
            @if(session('success'))
                <div class="bg-emerald-500 text-white p-4 rounded mb-6">{{ session('success') }}</div>
            @endif

            <!-- Form Tambah Paket -->
            <div class="bg-white p-6 rounded-lg shadow mb-8">
                <h2 class="text-lg font-bold mb-4 text-slate-700">Tambah Aktivitas Baru</h2>
                <form action="{{ route('adminweb.paket.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold mb-2">Nama Aktivitas</label>
                        <input type="text" name="nama_aktivitas" class="w-full border rounded p-2" required placeholder="Contoh: Petualangan Arung Jeram">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Upload Gambar</label>
                        <input type="file" name="gambar" class="w-full border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Badge / Label (Opsional)</label>
                        <input type="text" name="badge" class="w-full border rounded p-2" placeholder="Contoh: Populer">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold mb-2">Keterangan / Deskripsi</label>
                        <textarea name="deskripsi" class="w-full border rounded p-2" placeholder="Keterangan singkat atau paket fasilitas yang didapat..."></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700">Simpan Aktivitas</button>
                    </div>
                </form>
            </div>

            <!-- Tabel Daftar Aktivitas -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-lg font-bold mb-4 text-slate-700">Daftar Paket Aktivitas</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-slate-50 text-sm text-slate-600">
                                <th class="p-3">Gambar</th>
                                <th class="p-3">Nama Aktivitas</th>
                                <th class="p-3">Badge</th>
                                <th class="p-3">Keterangan</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paket ?? [] as $item)
                            <tr class="border-b hover:bg-slate-50 text-sm">
                                <td class="p-3">
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="w-16 h-12 object-cover rounded">
                                </td>
                                <td class="p-3 font-bold text-slate-800">{{ $item->nama_aktivitas }}</td>
                                <td class="p-3"><span class="bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded">{{ $item->badge ?? '-' }}</span></td>
                                <td class="p-3 text-slate-600">{{ $item->deskripsi ?? '-' }}</td>
                                <td class="p-3 text-center">
                                    <form action="{{ route('adminweb.paket.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aktivitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                               <td colspan="5" class="p-4 text-center text-slate-400">Belum ada data aktivitas.</td>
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