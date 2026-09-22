<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - Admin Villa</title>

    {{-- Tailwind CSS & Alpine.js CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { 
            font-family: 'Poppins', sans-serif;
            background-color: #f7f4f0;
            transition: background-color 0.5s ease;
        }
        .font-serif-title { font-family: 'Instrument Serif', serif; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Card / Elemen Komponen Bersih */
        .card-clean {
            background: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(120, 80, 50, 0.05), 0 1px 2px -1px rgba(120, 80, 50, 0.05);
            border-radius: 20px;
            border: 1px solid #efeae2;
            transition: all 0.3s ease;
        }

        /* 🌟 Desain Header Card Tema Coklat Hangat & Motif Dots */
        .header-card-custom {
            background: linear-gradient(135deg, #85583b 100%, #5c3a21 0%) !important;
            color: #ffffff !important;
            box-shadow: 0 10px 20px -5px rgba(133, 88, 59, 0.25);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            flex-direction: column;
            min-height: 120px;
        }
        
        .pattern-dots {
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 2px, transparent 2px);
            background-size: 20px 20px;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(0,0,0,0.03); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(133, 88, 59, 0.2); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(133, 88, 59, 0.4); }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f7f4f0] text-[#4a3b32] relative overflow-x-hidden flex flex-col justify-between m-0 p-0 no-scrollbar" x-data="{ sidebarOpen: false }">

    <!-- MAIN CONTAINER FULL SCREEN -->
    <div class="w-full min-h-screen flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4 relative">

        {{-- 📱 TOPBAR HP --}}
        <header class="lg:hidden card-clean rounded-2xl p-4 flex justify-between items-center shadow-xs relative z-30 bg-white">
            <div class="flex items-center gap-2">
                <span class="font-bold text-[#4a3b32]">Admin <span class="text-[#85583b]">Villa</span></span>
            </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-xl bg-[#85583b] text-white hover:bg-[#6c462c] transition shadow-xs cursor-pointer flex items-center gap-1.5 text-xs font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span x-text="sidebarOpen ? 'Tutup Menu' : 'Menu'"></span>
            </button>
        </header>

        {{-- 📑 SIDEBAR UTAMA ADMIN --}}
        @include('admin.sidebar')

        {{-- 💻 MAIN CONTENT --}}
        <main class="flex-1 flex flex-col gap-6 w-full overflow-y-auto no-scrollbar z-20 pr-0 lg:pr-2 py-2">
            
            {{-- 🌟 HEADER SECTION --}}
            <div class="header-card-custom pattern-dots px-6 py-6 sm:py-8 sm:px-10 rounded-3xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 w-full relative shadow-sm">
                <div class="flex flex-col gap-1.5 relative z-10">
                    <h1 class="text-xl sm:text-3xl font-black text-white tracking-tight">Pengaturan Akun Admin</h1>
                    <p class="text-xs sm:text-sm font-medium text-[#f3e9e1]">
                        Perbarui alamat email kredensial login atau ganti kata sandi keamanan Anda di sini.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs font-bold bg-white/20 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/30 text-white shadow-sm shrink-0 relative z-10">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span>Sistem Aktif</span>
                </div>
            </div>

            <div class="max-w-2xl w-full mx-auto space-y-4">
                {{-- Notifikasi Sukses --}}
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-bold shadow-xs flex items-center gap-2">
                        <span>✨</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Notifikasi Error Validasi --}}
                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs font-bold shadow-xs">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Ubah Akun --}}
                <div class="card-clean p-6 sm:p-8 shadow-xs bg-white border border-[#efeae2]" x-data="{ showOld: false, showNew: false }">
                    <form action="{{ route('admin.villa.settings.update') }}" method="POST" class="space-y-6 text-xs">
                        @csrf
                        @method('PUT')

                        {{-- Bagian Ubah Email --}}
                        <div class="space-y-2">
                            <h2 class="font-black text-sm text-[#4a3b32] uppercase tracking-wider mb-2">Ubah Alamat Email</h2>
                            <div>
                                <label class="block font-bold text-[#8c7a6b] uppercase tracking-wider text-[11px] mb-1">Email Baru</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full p-3 bg-white rounded-xl border border-[#efeae2] font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs">
                            </div>
                        </div>

                        {{-- Fixed Typo Class hr --}}
                        <hr class="border-[#efeae2]">

                        {{-- Bagian Ubah Kata Sandi --}}
                        <div class="space-y-4">
                            <h2 class="font-black text-sm text-[#4a3b32] uppercase tracking-wider mb-2">Ubah Kata Sandi (Password)</h2>
                            
                            {{-- Kata Sandi Lama --}}
                            <div class="space-y-1">
                                <label class="block font-bold text-[#8c7a6b] uppercase tracking-wider text-[11px] mb-1">Kata Sandi Lama</label>
                                <div class="relative">
                                    <input :type="showOld ? 'text' : 'password'" name="old_password" class="w-full p-3 pr-10 bg-white rounded-xl border border-[#efeae2] font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs" placeholder="Kosongkan jika tidak ingin mengubah sandi">
                                    <button type="button" @click="showOld = !showOld" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#8c7a6b] hover:text-[#4a3b32]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path x-show="!showOld" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            <path x-show="showOld" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.007 10.007 0 012.122-.363c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21f-9-9"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Kata Sandi Baru --}}
                            <div class="space-y-1">
                                <label class="block font-bold text-[#8c7a6b] uppercase tracking-wider text-[11px] mb-1">Kata Sandi Baru</label>
                                <div class="relative">
                                    <input :type="showNew ? 'text' : 'password'" name="new_password" class="w-full p-3 pr-10 bg-white rounded-xl border border-[#efeae2] font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs" placeholder="Minimal 8 karakter">
                                    <button type="button" @click="showNew = !showNew" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#8c7a6b] hover:text-[#4a3b32]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path x-show="!showNew" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            <path x-show="showNew" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a10.007 10.007 0 012.122-.363c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21f-9-9"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Konfirmasi Kata Sandi Baru --}}
                            <div class="space-y-1">
                                <label class="block font-bold text-[#8c7a6b] uppercase tracking-wider text-[11px] mb-1">Konfirmasi Kata Sandi Baru</label>
                                <input :type="showNew ? 'text' : 'password'" name="new_password_confirmation" class="w-full p-3 bg-white rounded-xl border border-[#efeae2] font-semibold text-[#4a3b32] focus:outline-none focus:ring-2 focus:ring-[#85583b] shadow-xs" placeholder="Ulangi kata sandi baru">
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full sm:w-auto bg-[#85583b] hover:bg-[#6c462c] text-white px-6 py-3 rounded-xl font-bold text-xs shadow-md transition cursor-pointer">
                                Simpan Perubahan Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

</body>
</html>