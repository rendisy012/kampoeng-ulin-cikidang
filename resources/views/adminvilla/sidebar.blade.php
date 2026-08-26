<!-- 📑 SIDEBAR UTAMA ADMIN (ICON-ONLY DENGAN HOVER EXPAND) -->
<aside :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-20 hover:lg:w-64'" 
       class="fixed lg:static inset-y-0 left-0 z-50 bg-white border-r lg:border border-[#efeae2] p-4 lg:p-4 flex flex-col justify-between shadow-xs transition-all duration-300 ease-in-out shrink-0 overflow-y-auto no-scrollbar group min-h-screen lg:min-h-[96vh]">
    <div>
        <!-- Brand / Logo -->
        <a href="{{ route('home') }}" class="block mb-8 px-2 overflow-hidden">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#85583b] flex items-center justify-center text-white shadow-sm shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-[#4a3b32] tracking-tight whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">
                    Admin<span class="text-[#85583b]">Villa</span>
                </h2>
            </div>
        </a>

        <!-- Navigation Links -->
        <nav class="space-y-1.5">
            <!-- Tombol Dashboard -->
            <a href="{{ route('adminvilla.dashboard') }}" title="Dashboard" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.dashboard') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.2V21a1 1 0 001 1h4a1 1 0 001-1v-5a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 001 1h4a1 1 0 001-1v-7.8M3 13.2l8.354-8.354a1.5 1.5 0 012.122 0L21 13.2M3 13.2L12 4.2"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Dashboard</span>
            </a>

            <!-- Tombol Scanner Tiket -->
            <a href="{{ route('adminvilla.scanner') }}" title="Scanner Tiket" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.scanner*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Scanner Tiket</span>
            </a>

            <!-- Tombol Katalog Villa -->
            <a href="{{ route('adminvilla.catalog.index') }}" title="Katalog Villa" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.catalog.*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Katalog Villa</span>
            </a>

            <!-- Tombol Fasilitas -->
            <a href="{{ route('adminvilla.facilities.index') }}" title="Fasilitas" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.facilities.*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Fasilitas</span>
            </a>
            
            <!-- Tombol addons -->
            <a href="{{ route('adminvilla.addons.index') }}" title="Kelola Add-on & Paket" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.addons.*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Kelola Add-on & Paket</span>
            </a>

            <!-- Tombol Reservasi -->
            <a href="{{ route('adminvilla.reservations.index') }}" title="Reservasi" class="flex items-center justify-between py-3 px-3.5 {{ request()->routeIs('adminvilla.reservations.*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <div class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Reservasi</span>
                </div>
                @if(isset($newReservationsCount) && $newReservationsCount > 0)
                    <span class="bg-[#85583b] text-white text-[10px] font-bold px-1.5 py-0.2 rounded-full animate-pulse shrink-0">
                        {{ $newReservationsCount }}
                    </span>
                @endif
            </a>

            <!-- Tombol Laporan Pendapatan -->
            <a href="{{ route('adminvilla.reports.index') }}" title="Laporan Pendapatan" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.reports.*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Laporan Pendapatan</span>
            </a>

            <!-- Tombol Pengaturan Akun -->
            <a href="{{ route('adminvilla.settings.account') }}" title="Pengaturan Akun" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('adminvilla.settings.*') ? 'bg-[#f3e9e1] text-[#85583b] font-semibold' : 'text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Pengaturan Akun</span>
            </a>

            <!-- Lihat Web Utama -->
            <a href="{{ route('restoran.index') }}" target="_blank" title="Lihat Web Utama" class="flex items-center gap-3.5 py-3 px-3.5 text-[#6c5545] hover:text-[#4a3b32] hover:bg-[#f7f4f0] font-medium rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Lihat Web Utama</span>
            </a>
        </nav>
    </div>

    <!-- Form Logout -->
    <form action="{{ route('logout') }}" method="POST" class="mt-4 pt-4 border-t border-[#efeae2] overflow-hidden">
        @csrf
        <button title="Logout" class="w-full text-[#6c5545] hover:text-rose-600 hover:bg-rose-50 py-3 px-3.5 rounded-xl font-medium text-sm transition flex items-center gap-3.5 cursor-pointer">
            <svg class="w-5 h-5 stroke-current shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Logout</span>
        </button>
    </form>
</aside>

<!-- Overlay Gelap Saat Mobile Sidebar Terbuka -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-stone-950/20 backdrop-blur-xs z-40 lg:hidden"></div>