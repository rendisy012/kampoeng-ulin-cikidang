<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Web</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-100/80 font-['Plus_Jakarta_Sans',sans-serif] text-slate-800">
    <div class="flex flex-col md:flex-row min-h-screen">
        <!-- Include Sidebar dari folder adminweb -->
        @include('adminweb.sidebar')

        <!-- Main Content Area -->
        <main class="flex-1 pb-12 overflow-y-auto">
            
            <!-- SECTION HEADER BERWARNA HIJAU (Gaya Mobile App) -->
            <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 text-white p-6 pt-6 pb-16 rounded-b-3xl shadow-lg shadow-emerald-900/10">
                <!-- Top Navbar Info -->
                <div class="flex items-center justify-between gap-4 mb-6">
                    <!-- User Profile Bar -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md text-white border border-white/20 flex items-center justify-center font-bold text-sm shadow-inner">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <span class="block text-[11px] text-emerald-100/80 font-medium">Selamat Datang,</span>
                            <span class="block text-sm font-bold text-white tracking-wide">{{ auth()->user()->name ?? 'Admin Web' }}</span>
                        </div>
                    </div>

                    <!-- Search Bar & Badge Mobile -->
                    <div class="flex items-center gap-2">
                        <div class="relative hidden sm:block w-48 md:w-64">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-emerald-200 text-base">search</span>
                            <input type="text" placeholder="Cari..." class="w-full bg-emerald-700/50 text-white placeholder-emerald-200 border border-emerald-500/50 rounded-xl pl-9 pr-3 py-1.5 text-xs focus:outline-none focus:bg-emerald-700">
                        </div>
                        <span class="text-[10px] bg-emerald-500/30 text-emerald-100 border border-emerald-400/30 font-bold px-2.5 py-1 rounded-full">Admin Web</span>
                    </div>
                </div>

                <!-- Judul Ringkas Header -->
                <div class="text-center sm:text-left my-2">
                    <h1 class="text-xl md:text-2xl font-extrabold tracking-tight">Kelola Konten Website</h1>
                    <p class="text-xs text-emerald-100/80 mt-1 max-w-md">Atur informasi landing page Kampoeng Ulin secara cepat dan responsif.</p>
                </div>
            </div>

            <!-- CONTAINER UTAMA KONTEN (Dengan Margins & Overlap) -->
            <div class="px-4 sm:px-6 md:px-8">
                
               <!-- NAVIGASI UTAMA -->
<div class="mt-8 mb-8 px-2">
    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Navigasi Utama</h2>
    
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-y-6 gap-x-3">
        
        <!-- Menu 1: Tentang Kami -->
        <a href="{{ route('adminweb.tentang.edit') }}" class="flex flex-col items-center text-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-200">
                <span class="material-symbols-outlined text-2xl">info</span>
            </div>
            <h3 class="font-bold text-xs text-slate-700 group-hover:text-emerald-700 transition">Tentang Kami</h3>
            <span class="text-[10px] text-slate-400 mt-0.5 hidden md:block">Profil & Info</span>
        </a>

        <!-- Menu 2: Tiket & Jam -->
        <a href="{{ route('adminweb.tiket.edit') }}" class="flex flex-col items-center text-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-200">
                <span class="material-symbols-outlined text-2xl">confirmation_number</span>
            </div>
            <h3 class="font-bold text-xs text-slate-700 group-hover:text-emerald-700 transition">Tiket & Jam</h3>
            <span class="text-[10px] text-slate-400 mt-0.5 hidden md:block">Harga & Op.</span>
        </a>

        <!-- Menu 3: Fasilitas -->
        <a href="{{ route('adminweb.fasilitas.index') }}" class="flex flex-col items-center text-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-200">
                <span class="material-symbols-outlined text-2xl">pool</span>
            </div>
            <h3 class="font-bold text-xs text-slate-700 group-hover:text-emerald-700 transition">Fasilitas</h3>
            <span class="text-[10px] text-slate-400 mt-0.5 hidden md:block">Area & Sarana</span>
        </a>

        <!-- Menu 4: Paket Wahana -->
        <a href="{{ route('adminweb.paket.index') }}" class="flex flex-col items-center text-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-200">
                <span class="material-symbols-outlined text-2xl">hiking</span>
            </div>
            <h3 class="font-bold text-xs text-slate-700 group-hover:text-emerald-700 transition">Paket Wahana</h3>
            <span class="text-[10px] text-slate-400 mt-0.5 hidden md:block">Aktivitas Seru</span>
        </a>

        <!-- Menu 5: Berita & Artikel -->
        <a href="{{ route('adminweb.berita.index') }}" class="flex flex-col items-center text-center group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-200">
                <span class="material-symbols-outlined text-2xl">newspaper</span>
            </div>
            <h3 class="font-bold text-xs text-slate-700 group-hover:text-emerald-700 transition">Berita & Artikel</h3>
            <span class="text-[10px] text-slate-400 mt-0.5 hidden md:block">Publikasi Cerita</span>
        </a>

        <!-- Menu 6: Lainnya (Fleksibel untuk Banyak Menu) -->
<details class="relative flex flex-col items-center text-center group/parent">
    <summary class="flex flex-col items-center text-center group cursor-pointer list-none focus:outline-none select-none">
        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center mb-2 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-200">
            <span class="material-symbols-outlined text-2xl">widgets</span>
        </div>
        <h3 class="font-bold text-xs text-slate-700 group-hover:text-emerald-700 transition">Lainnya</h3>
        <span class="text-[10px] text-slate-400 mt-0.5 hidden md:block">Menu Tambahan</span>
    </summary>

    <!-- Menu Popup Dropdown -->
    <div class="absolute right-0 top-16 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 text-left space-y-1">
        
        <!-- contoh MENU TAMBAHAN 1 (Aktifkan/Ubah sesuai kebutuhan nanti) -->
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
            <span class="material-symbols-outlined text-lg text-slate-400">settings</span>
            <span>Pengaturan</span>
        </a>

        <!-- CONTOH MENU TAMBAHAN 2 -->
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition">
            <span class="material-symbols-outlined text-lg text-slate-400">person</span>
            <span>Profil Admin</span>
        </a>

        <!-- Pembatas Garis Tipis (Opsional) -->
        <div class="border-t border-slate-100 my-1"></div>

        <!-- MENU LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                <span class="material-symbols-outlined text-lg">logout</span>
                <span>Keluar / Logout</span>
            </button>
        </form>

    </div>
</details>

    </div>
</div>

                <!-- RINGKASAN STATISTIK (2 Kolom di Mobile, 4 Kolom di Dekstop) -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5 mb-6">
                    <div class="bg-white p-4 md:p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-3">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-xl md:text-2xl">pool</span>
                        </div>
                        <div class="overflow-hidden">
                            <span class="block text-[10px] md:text-[11px] text-slate-400 font-medium truncate">Total Fasilitas</span>
                            <span class="text-base md:text-lg font-bold text-slate-900">12 Area</span>
                        </div>
                    </div>

                    <div class="bg-white p-4 md:p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-3">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-xl md:text-2xl">hiking</span>
                        </div>
                        <div class="overflow-hidden">
                            <span class="block text-[10px] md:text-[11px] text-slate-400 font-medium truncate">Paket Aktivitas</span>
                            <span class="text-base md:text-lg font-bold text-slate-900">8 Pilihan</span>
                        </div>
                    </div>

                    <div class="bg-white p-4 md:p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-3">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-xl md:text-2xl">article</span>
                        </div>
                        <div class="overflow-hidden">
                            <span class="block text-[10px] md:text-[11px] text-slate-400 font-medium truncate">Berita Terbit</span>
                            <span class="text-base md:text-lg font-bold text-slate-900">15 Artikel</span>
                        </div>
                    </div>

                    <div class="bg-white p-4 md:p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-3">
                        <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-xl md:text-2xl">check_circle</span>
                        </div>
                        <div class="overflow-hidden">
                            <span class="block text-[10px] md:text-[11px] text-slate-400 font-medium truncate">Status Jam Op.</span>
                            <span class="text-[11px] md:text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/60 inline-block">Buka / Aktif</span>
                        </div>
                    </div>
                </div>

                <!-- GRID KONTEN UTAMA: AKTIVITAS TERAKHIR & STATUS KONTEN -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- Log Pembaruan Terakhir -->
                    <div class="lg:col-span-2 bg-white rounded-3xl p-5 md:p-6 border border-slate-100 shadow-sm">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                            <div>
                                <h2 class="text-sm md:text-base font-bold text-slate-800">Aktivitas Pembaruan Terakhir</h2>
                                <p class="text-[11px] text-slate-400">Riwayat perubahan konten website Kampoeng Ulin.</p>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">history</span>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-start gap-3.5 p-3 hover:bg-slate-50 rounded-2xl transition">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-lg">edit_note</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xs font-bold text-slate-800">Pembaruan Jam Operasional</h4>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Memperbarui jam tutup akhir pekan menjadi 18:00 WIB.</p>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium flex-shrink-0">Baru saja</span>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 hover:bg-slate-50 rounded-2xl transition">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-lg">add_photo_alternate</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xs font-bold text-slate-800">Menambahkan Fasilitas Kolam Renang</h4>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Foto dan deskripsi fasilitas baru telah diunggah.</p>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium flex-shrink-0">2j yang lalu</span>
                            </div>

                            <div class="flex items-start gap-3.5 p-3 hover:bg-slate-50 rounded-2xl transition">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <span class="material-symbols-outlined text-lg">newspaper</span>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xs font-bold text-slate-800">Publikasi Berita "Event Liburan Akhir Tahun"</h4>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Artikel berita baru berhasil dipublikasikan.</p>
                                </div>
                                <span class="text-[10px] text-slate-400 font-medium flex-shrink-0">Kemarin</span>
                            </div>
                        </div>
                    </div>

                    <!-- Status Kelengkapan Konten Web -->
                    <div class="bg-white rounded-3xl p-5 md:p-6 border border-slate-100 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="pb-4 mb-4 border-b border-slate-100">
                                <h2 class="text-sm md:text-base font-bold text-slate-800">Kelengkapan Konten Web</h2>
                                <p class="text-[11px] text-slate-400">Status kelengkapan landing page.</p>
                            </div>

                            <div class="space-y-3 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Banner Hero Utama
                                    </span>
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Terisi</span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Tentang Kami
                                    </span>
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Terisi</span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Daftar Fasilitas
                                    </span>
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Terisi</span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Paket Aktivitas
                                    </span>
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Terisi</span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Tiket & Jam Kerja
                                    </span>
                                    <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Terisi</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 bg-slate-50 p-3 rounded-2xl">
                            <div class="flex items-center gap-2 text-slate-700 text-xs font-bold mb-1">
                                <span class="material-symbols-outlined text-sm text-emerald-700">help_outline</span>
                                <span>Tips Admin</span>
                            </div>
                            <p class="text-[11px] text-slate-500">Gunakan rasio gambar landscape untuk tampilan website yang lebih optimal di HP.</p>
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>
</body>
</html>