<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tiket & Jam Operasional - Admin</title>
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
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Tiket Masuk & Jam Operasional</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola informasi harga tiket, penawaran khusus, serta jadwal operasional harian.</p>
            </div>

            <!-- Flash Message Success -->
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-500 text-white p-4 rounded-2xl mb-6 shadow-md shadow-emerald-900/10 text-xs font-semibold">
                    <span class="material-symbols-outlined text-lg">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form Edit Tiket & Jam Operasional -->
            <form action="{{ route('adminweb.tiket.update') }}" method="POST" class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Section Informasi Tiket -->
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#155337] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-xl">confirmation_number</span>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Detail Tiket Masuk</h2>
                        <p class="text-[11px] text-slate-400">Atur judul, deskripsi singkat, dan penentuan tarif tiket.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Judul Tiket</label>
                        <input type="text" name="judul_tiket" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" value="{{ $tiket->judul_tiket ?? '' }}" required placeholder="Contoh: Tiket Masuk Reguler">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Sub Judul / Slogan</label>
                        <input type="text" name="sub_judul" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" value="{{ $tiket->sub_judul ?? '' }}" required placeholder="Contoh: Akses Penuh Seluruh Area">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Harga Tiket (Angka Saja)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                            <input type="number" name="harga_tiket" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" value="{{ $tiket->harga_tiket ?? '' }}" required placeholder="50000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Label Info Tamu Villa</label>
                        <input type="text" name="label_gratis" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] focus:bg-white transition" value="{{ $tiket->label_gratis ?? '' }}" required placeholder="Contoh: Gratis untuk Tamu Menginap">
                    </div>
                </div>

                <!-- Section Jam Operasional -->
                <div class="pt-4 border-t border-slate-100">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-[#155337] flex items-center justify-center font-bold">
                            <span class="material-symbols-outlined text-xl">schedule</span>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Jam Operasional</h2>
                            <p class="text-[11px] text-slate-400">Jadwal waktu buka dan tutup lokasi wisata.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 bg-slate-50/50 p-4 rounded-2xl border border-slate-200/60">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Jam Buka</label>
                            <input type="text" name="jam_buka" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" value="{{ $tiket->jam_buka ?? '' }}" required placeholder="08:00 WIB">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Jam Tutup</label>
                            <input type="text" name="jam_tutup" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" value="{{ $tiket->jam_tutup ?? '' }}" required placeholder="17:00 WIB">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2 uppercase tracking-wider">Keterangan Hari</label>
                            <input type="text" name="keterangan_hari" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:border-[#155337] transition" value="{{ $tiket->keterangan_hari ?? '' }}" required placeholder="Setiap Hari (Senin - Minggu)">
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