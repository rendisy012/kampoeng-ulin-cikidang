<!-- resources/views/adminweb/sidebar.blade.php -->

<!-- 1. TAMPILAN SIDEBAR DESKTOP (PC / Screen Besar) -->
<aside class="hidden md:flex w-64 bg-slate-50 border-r border-slate-200/80 p-6 flex-col justify-between min-h-screen font-['Plus_Jakarta_Sans',sans-serif] flex-shrink-0">
    <div>
        <!-- Logo / Brand -->
        <div class="flex items-center gap-3 px-2 mb-8">
            <div class="w-9 h-9 rounded-xl bg-[#155337] flex items-center justify-center text-white font-black text-lg shadow-md shadow-emerald-900/10">
                U
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800 leading-none">Kampoeng Ulin</h2>
                <span class="text-[11px] font-medium text-slate-400">Admin Panel</span>
            </div>
        </div>

        <!-- Menu Navigation -->
        <nav class="space-y-1">
            <div class="px-3 pb-2 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                Menu Utama
            </div>
            
            <a href="{{ route('adminweb.dashboard') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('adminweb.dashboard') ? 'bg-[#155337] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/60 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-xl">dashboard</span>
                <span>Dashboard</span>
            </a>

            <div class="pt-6 pb-2 px-3 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                CMS Beranda
            </div>

            <a href="{{ route('adminweb.tentang.edit') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('adminweb.tentang.*') ? 'bg-[#155337] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/60 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-xl">info</span>
                <span>Tentang Kami</span>
            </a>

            <a href="{{ route('adminweb.tiket.edit') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('adminweb.tiket.*') ? 'bg-[#155337] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/60 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-xl">confirmation_number</span>
                <span>Tiket & Jam Op.</span>
            </a>

            <a href="{{ route('adminweb.fasilitas.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('adminweb.fasilitas.*') ? 'bg-[#155337] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/60 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-xl">pool</span>
                <span>Fasilitas Lengkap</span>
            </a>

            <a href="{{ route('adminweb.paket.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('adminweb.paket.*') ? 'bg-[#155337] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/60 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-xl">explore</span>
                <span>Paket Aktivitas</span>
            </a>

            <a href="{{ route('adminweb.berita.index') }}" 
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('adminweb.berita.*') ? 'bg-[#155337] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-200/60 hover:text-slate-900' }}">
                <span class="material-symbols-outlined text-xl">newspaper</span>
                <span>Berita & Cerita</span>
            </a>
        </nav>
    </div>

    <!-- Bottom Action Widget -->
    <div class="mt-8">
        <div class="p-4 rounded-2xl bg-[#155337] text-white relative overflow-hidden shadow-lg shadow-emerald-950/20 mb-4">
            <div class="relative z-10">
                <span class="text-[10px] uppercase font-extrabold tracking-widest text-emerald-300 block mb-1">Pratinjau Live</span>
                <h4 class="font-bold text-sm mb-3">Lihat Website Utama</h4>
                <a href="{{ route('home') }}" target="_blank" 
                   class="inline-flex items-center justify-center gap-2 w-full py-2 px-3 bg-emerald-500 hover:bg-emerald-400 text-stone-950 rounded-xl text-xs font-bold transition-all shadow-sm">
                    <span>Buka Web</span>
                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                </a>
            </div>
        </div>

        <!-- Logout Button -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition-all">
                <span class="material-symbols-outlined text-lg">logout</span>
                <span>Keluar Akun</span>
            </button>
        </form>
    </div>
</aside>


<!-- 2. BOTTOM NAV HP (IKON FLUSH DENGAN TOMBOL LIVE WEB MENGAMBANG KE ATAS) -->
<div class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.06)] py-1.5 px-1">
    <div class="flex items-center justify-around w-full max-w-md mx-auto relative">
        
        <!-- Menu 1: Home -->
        <a href="{{ route('adminweb.dashboard') }}" 
           class="flex flex-col items-center justify-center flex-1 py-1 transition-all {{ request()->routeIs('adminweb.dashboard') ? 'text-[#155337] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
            <span class="material-symbols-outlined text-xl">dashboard</span>
            <span class="text-[10px] mt-0.5 tracking-tight">Home</span>
        </a>

        <!-- Menu 2: Fasilitas -->
        <a href="{{ route('adminweb.fasilitas.index') }}" 
           class="flex flex-col items-center justify-center flex-1 py-1 transition-all {{ request()->routeIs('adminweb.fasilitas.*') ? 'text-[#155337] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
            <span class="material-symbols-outlined text-xl">pool</span>
            <span class="text-[10px] mt-0.5 tracking-tight">Fasilitas</span>
        </a>

        <!-- TOMBOL TENGAH MENGAMBANG (Live Web) -->
        <div class="flex-1 flex flex-col items-center relative -top-3">
            <a href="{{ route('home') }}" target="_blank" 
               class="w-11 h-11 rounded-full bg-gradient-to-tr from-[#155337] to-emerald-500 text-white flex items-center justify-center shadow-md shadow-emerald-900/30 border-2 border-white hover:scale-105 transition-transform">
                <span class="material-symbols-outlined text-xl">open_in_new</span>
            </a>
            <span class="text-[9px] font-bold text-[#155337] mt-0.5">Live Web</span>
        </div>

        <!-- Menu 3: Berita -->
        <a href="{{ route('adminweb.berita.index') }}" 
           class="flex flex-col items-center justify-center flex-1 py-1 transition-all {{ request()->routeIs('adminweb.berita.*') ? 'text-[#155337] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
            <span class="material-symbols-outlined text-xl">newspaper</span>
            <span class="text-[10px] mt-0.5 tracking-tight">Berita</span>
        </a>

        <!-- Menu 4: Lainnya -->
        <button onclick="toggleMobileMenu()" type="button" 
                class="flex flex-col items-center justify-center flex-1 py-1 transition-all text-slate-400 hover:text-slate-600">
            <span class="material-symbols-outlined text-xl">grid_view</span>
            <span class="text-[10px] mt-0.5 tracking-tight">Lainnya</span>
        </button>

    </div>
</div>

<!-- 3. POPUP MODAL MENU LENGKAP SAAT KLIK 'LAINNYA' -->
<div id="mobileMenuModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden md:hidden flex items-end justify-center transition-all">
    <div class="bg-white w-full rounded-t-3xl p-5 shadow-2xl space-y-4 border-t border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="font-bold text-sm text-slate-800">Semua Menu Admin</h3>
            <button onclick="toggleMobileMenu()" class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-1 pb-6">
            <a href="{{ route('adminweb.tentang.edit') }}" class="p-3 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#155337] flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-lg">info</span>
                </div>
                <div class="text-left">
                    <h4 class="font-bold text-xs text-slate-800">Tentang Kami</h4>
                    <span class="text-[10px] text-slate-400">Edit Profil</span>
                </div>
            </a>

            <a href="{{ route('adminweb.paket.index') }}" class="p-3 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#155337] flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-lg">explore</span>
                </div>
                <div class="text-left">
                    <h4 class="font-bold text-xs text-slate-800">Paket Aktivitas</h4>
                    <span class="text-[10px] text-slate-400">Atur Paket</span>
                </div>
            </a>

            <a href="{{ route('adminweb.tiket.edit') }}" class="p-3 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#155337] flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined text-lg">confirmation_number</span>
                </div>
                <div class="text-left">
                    <h4 class="font-bold text-xs text-slate-800">Tiket & Jam Op.</h4>
                    <span class="text-[10px] text-slate-400">Update Harga</span>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full p-3 bg-rose-50 rounded-2xl border border-rose-100 flex items-center gap-3 text-left">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-lg">logout</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-rose-600">Keluar Akun</h4>
                        <span class="text-[10px] text-rose-400">Logout</span>
                    </div>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleMobileMenu() {
        const modal = document.getElementById('mobileMenuModal');
        modal.classList.toggle('hidden');
    }
</script>