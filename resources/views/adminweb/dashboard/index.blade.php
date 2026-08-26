<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Web</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
<aside class="w-64 bg-slate-900 text-white p-6 flex flex-col min-h-screen">
    <h2 class="text-xl font-bold mb-8 text-emerald-400">Super Admin</h2>
    
    <!-- Navigasi Utama -->
    <nav class="space-y-2 flex-grow">
        <a href="{{ route('adminweb.dashboard') }}" class="block py-2 px-4 bg-emerald-600 rounded">Dashboard</a>
        <a href="#" class="block py-2 px-4 hover:bg-slate-800 rounded transition">Kelola User</a>
        
        <div class="pt-6 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider">
            CMS Beranda
        </div>
        <a href="{{ route('adminweb.tentang.edit') }}" class="block py-2 px-4 hover:bg-slate-800 rounded transition text-sm">Tentang Kami</a>
        <a href="{{ route('adminweb.tiket.edit') }}" class="block py-2 px-4 hover:bg-slate-800 rounded transition text-sm">Tiket & Jam Op.</a>
        <a href="{{ route('adminweb.fasilitas.index') }}" class="block py-2 px-4 hover:bg-slate-800 rounded transition text-sm">Fasilitas Lengkap</a>
        <a href="{{ route('adminweb.paket.index') }}" class="block py-2 px-4 hover:bg-slate-800 rounded transition text-sm">Paket Aktivitas</a>
        <a href="{{ route('adminweb.berita.index') }}" class="block py-2 px-4 hover:bg-slate-800 rounded transition text-sm">Berita & Cerita</a>
    </nav>

    <!-- Tombol Lihat Halaman Utama di Paling Bawah -->
    <div class="mt-auto pt-6 border-t border-slate-800">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 rounded transition text-sm font-semibold">
            <span>Lihat Website</span>
        </a>
    </div>
</aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-slate-800">Panel Utama Admin Web</h1>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition">
                        Logout
                    </button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <p class="text-slate-700">Selamat datang, <strong>{{ auth()->user()->name }}</strong> (Super Admin Web)!</p>
                <p class="text-sm text-slate-500 mt-2">Gunakan menu di sidebar untuk mulai mengelola konten halaman depan website.</p>
            </div>
        </main>
    </div>
</body>
</html>