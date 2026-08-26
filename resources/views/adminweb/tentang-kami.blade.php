<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Tentang Kami - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-xl font-bold mb-8 text-emerald-400">Super Admin</h2>
            <nav class="space-y-2">
                <a href="{{ route('adminweb.dashboard') }}" class="block py-2 px-4 hover:bg-slate-800 rounded">Dashboard</a>
                <a href="{{ route('adminweb.tentang.edit') }}" class="block py-2 px-4 bg-emerald-600 rounded">Tentang Kami</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <h1 class="text-2xl font-bold mb-6 text-slate-800">Edit Konten "Tentang Kami"</h1>
            
            @if(session('success'))
                <div class="bg-emerald-500 text-white p-4 rounded mb-6">{{ session('success') }}</div>
            @endif

            <form action="{{ route('adminweb.tentang.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-bold mb-2">Judul Utama</label>
                    <input type="text" name="judul" class="w-full border rounded p-2" value="{{ $tentang->judul ?? '' }}" required>
                </div>

                <div>
                    <label class="block text-sm font-bold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full border rounded p-2" required>{{ $tentang->deskripsi ?? '' }}</textarea>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-2">Gambar Utama</label>
                        @if(!empty($tentang->gambar_utama))
                            <img src="{{ asset('storage/' . $tentang->gambar_utama) }}" class="h-20 mb-2 object-cover rounded">
                        @endif
                        <input type="file" name="gambar_utama" class="w-full border rounded p-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Gambar Suasana</label>
                        @if(!empty($tentang->gambar_suasana))
                            <img src="{{ asset('storage/' . $tentang->gambar_suasana) }}" class="h-20 mb-2 object-cover rounded">
                        @endif
                        <input type="file" name="gambar_suasana" class="w-full border rounded p-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Gambar Fasilitas</label>
                        @if(!empty($tentang->gambar_fasilitas))
                            <img src="{{ asset('storage/' . $tentang->gambar_fasilitas) }}" class="h-20 mb-2 object-cover rounded">
                        @endif
                        <input type="file" name="gambar_fasilitas" class="w-full border rounded p-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 border-t pt-6">
                    <div>
                        <label class="block text-sm font-bold mb-2">Poin 1: Judul</label>
                        <input type="text" name="poin1_judul" class="w-full border rounded p-2 mb-2" value="{{ $tentang->poin1_judul ?? '' }}">
                        <textarea name="poin1_desc" class="w-full border rounded p-2">{{ $tentang->poin1_desc ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Poin 2: Judul</label>
                        <input type="text" name="poin2_judul" class="w-full border rounded p-2 mb-2" value="{{ $tentang->poin2_judul ?? '' }}">
                        <textarea name="poin2_desc" class="w-full border rounded p-2">{{ $tentang->poin2_desc ?? '' }}</textarea>
                    </div>
                </div>

                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700">Simpan Perubahan</button>
            </form>
        </main>
    </div>
</body>
</html>