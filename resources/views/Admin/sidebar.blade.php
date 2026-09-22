<!-- 📑 SIDEBAR UTAMA ADMIN (ICON-ONLY DENGAN HOVER EXPAND) -->
<aside :class="sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0 lg:w-20 hover:lg:w-64'" 
       class="fixed lg:static inset-y-0 left-0 z-50 bg-[#0F3843] border-r lg:border border-white/10 p-4 lg:p-4 flex flex-col justify-between shadow-xs transition-all duration-300 ease-in-out shrink-0 group min-h-screen lg:min-h-[96vh]">
    
    <!-- Bagian Atas & Menu yang Bisa Di-scroll -->
    <div class="flex-1 overflow-y-auto no-scrollbar pr-1">
        <!-- Brand / Logo -->
        <a href="{{ route('home') }}" class="block mb-8 px-2 overflow-hidden">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#FFA842]/20 border border-[#FFA842]/30 flex items-center justify-center text-[#FFA842] shadow-sm shrink-0">
                    <svg class="w-5 h-5 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-white tracking-tight whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">
                    Admin<span class="text-[#FFA842]">Pusat</span>
                </h2>
            </div>
        </a>

        <!-- Navigation Links -->
        <nav class="space-y-1.5 font-circular pb-4">
            <!-- Tombol Dashboard Utama -->
            <a href="{{ route('admin.dashboard') }}" title="Dashboard" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.dashboard') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.2V21a1 1 0 001 1h4a1 1 0 001-1v-5a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 001 1h4a1 1 0 001-1v-7.8M3 13.2l8.354-8.354a1.5 1.5 0 012.122 0L21 13.2M3 13.2L12 4.2"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Dashboard Utama</span>
            </a>

            <!-- ================= SUB-MENU VILLA & RESERVASI ================= -->
            <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#FFA842]/70 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Manajemen Villa</div>

            <a href="{{ route('admin.villa.scanner') }}" title="Scanner Tiket" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.scanner*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Scanner Tiket</span>
            </a>

            <a href="{{ route('admin.villa.catalog.index') }}" title="Katalog Villa" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.catalog.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Katalog Villa</span>
            </a>

            <a href="{{ route('admin.villa.facilities.index') }}" title="Fasilitas Villa" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.facilities.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Fasilitas Villa</span>
            </a>
            
            <a href="{{ route('admin.villa.addons.index') }}" title="Kelola Add-on & Paket" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.addons.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Add-on & Paket</span>
            </a>

            <a href="{{ route('admin.villa.service.index') }}" title="Kelola pusat layanan" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.addons.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Pusat Layanan</span>
            </a>

            <a href="{{ route('admin.villa.reservations.index') }}" title="Reservasi" class="flex items-center justify-between py-3 px-3.5 {{ request()->routeIs('admin.villa.reservations.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <div class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Reservasi</span>
                </div>
                @if(isset($newReservationsCount) && $newReservationsCount > 0)
                    <span class="bg-[#FFA842] text-[#0F3843] text-[10px] font-bold px-1.5 py-0.2 rounded-full animate-pulse shrink-0">
                        {{ $newReservationsCount }}
                    </span>
                @endif
            </a>

            <!-- ================= SUB-MENU RESTORAN ================= -->
            <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#FFA842]/70 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Manajemen Resto</div>

            <a href="{{ route('admin.resto.menu.index') }}" title="Menu Resto" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.resto.menu.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Menu Restoran</span>
            </a>

            <a href="{{ route('admin.resto.settings.index') }}" title="Pengaturan Resto" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.resto.settings.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Pengaturan Resto</span>
            </a>

            <!-- ================= SUB-MENU WEB (CMS) ================= -->
            <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#FFA842]/70 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">CMS Web</div>

            <a href="{{ route('admin.web.tentang.edit') }}" title="Tentang Kami" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.web.tentang.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Tentang Kami</span>
            </a>

            <a href="{{ route('admin.web.tiket.edit') }}" title="Tiket & Jam" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.web.tiket.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Tiket & Jam</span>
            </a>

            <a href="{{ route('admin.web.fasilitas.index') }}" title="Fasilitas Umum" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.web.fasilitas.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Fasilitas Umum</span>
            </a>

            <a href="{{ route('admin.web.paket.index') }}" title="Paket Aktivitas" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.web.paket.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Paket Aktivitas</span>
            </a>

            <a href="{{ route('admin.web.berita.index') }}" title="Berita & Cerita" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.web.berita.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Berita & Cerita</span>
            </a>

            <!-- ================= LAPORAN & PENGATURAN AKUN ================= -->
            <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-[#FFA842]/70 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Sistem</div>

            <a href="{{ route('admin.villa.reports.index') }}" title="Laporan Pendapatan" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.reports.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Laporan Pendapatan</span>
            </a>

            <a href="{{ route('admin.villa.settings.account') }}" title="Pengaturan Akun" class="flex items-center gap-3.5 py-3 px-3.5 {{ request()->routeIs('admin.villa.settings.*') ? 'bg-[#FFA842]/20 text-[#FFA842] font-bold border-l-4 border-[#FFA842]' : 'text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium' }} rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Pengaturan Akun</span>
            </a>

            <!-- Lihat Web Utama -->
            <a href="{{ route('home') }}" target="_blank" title="Lihat Web Utama" class="flex items-center gap-3.5 py-3 px-3.5 text-slate-200 hover:text-[#FFA842] hover:bg-white/5 font-medium rounded-xl text-sm transition relative group/item">
                <svg class="w-5 h-5 stroke-current shrink-0 text-[#FFA842]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Lihat Web Utama</span>
            </a>
        </nav>
    </div>

    <!-- Form Logout (Fixed di Bagian Bawah Sidebar) -->
    <div class="shrink-0 pt-3 border-t border-white/10 bg-[#0F3843]">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button title="Logout" class="w-full text-rose-300 hover:text-rose-200 hover:bg-rose-900/30 py-3 px-3.5 rounded-xl font-medium text-sm transition flex items-center gap-3.5 cursor-pointer">
                <svg class="w-5 h-5 stroke-current shrink-0 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="whitespace-nowrap opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity duration-300">Logout</span>
            </button>
        </form>
    </div>
</aside>

<!-- Overlay Gelap Saat Mobile Sidebar Terbuka -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-stone-950/20 backdrop-blur-xs z-40 lg:hidden"></div>