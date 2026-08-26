<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Tiket & Jam Operasional - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-xl font-bold mb-8 text-emerald-400">Super Admin</h2>
            <nav class="space-y-2">
                <a href="{{ route('adminweb.dashboard') }}" class="block py-2 px-4 hover:bg-slate-800 rounded">Dashboard</a>
                <a href="{{ route('adminweb.tentang.edit') }}" class="block py-2 px-4 hover:bg-slate-800 rounded text-sm">Tentang Kami</a>
                <a href="{{ route('adminweb.tiket.edit') }}" class="block py-2 px-4 bg-emerald-600 rounded text-sm">Tiket & Jam Op.</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <h1 class="text-2xl font-bold mb-6 text-slate-800">Edit Tiket Masuk & Jam Operasional</h1>
            
            @if(session('success'))
                <div class="bg-emerald-500 text-white p-4 rounded mb-6">{{ session('success') }}</div>
            @endif

            <form action="{{ route('adminweb.tiket.update') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-2">Judul Tiket</label>
                        <input type="text" name="judul_tiket" class="w-full border rounded p-2" value="{{ $tiket->judul_tiket ?? '' }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Sub Judul / Slogan</label>
                        <input type="text" name="sub_judul" class="w-full border rounded p-2" value="{{ $tiket->sub_judul ?? '' }}" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-2">Harga Tiket (Angka Saja)</label>
                        <input type="number" name="harga_tiket" class="w-full border rounded p-2" value="{{ $tiket->harga_tiket ?? '' }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Label Info Tamu Villa</label>
                        <input type="text" name="label_gratis" class="w-full border rounded p-2" value="{{ $tiket->label_gratis ?? '' }}" required>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 border-t pt-4">
                    <div>
                        <label class="block text-sm font-bold mb-2">Jam Buka</label>
                        <input type="text" name="jam_buka" class="w-full border rounded p-2" value="{{ $tiket->jam_buka ?? '' }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Jam Tutup</label>
                        <input type="text" name="jam_tutup" class="w-full border rounded p-2" value="{{ $tiket->jam_tutup ?? '' }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Keterangan Hari</label>
                        <input type="text" name="keterangan_hari" class="w-full border rounded p-2" value="{{ $tiket->keterangan_hari ?? '' }}" required>
                    </div>
                </div>

                <button type="submit" class="bg-emerald-600 text-white px-6 py-2 rounded hover:bg-emerald-700">Simpan Perubahan</button>
            </form>
        </main>
    </div>
</body>
</html>