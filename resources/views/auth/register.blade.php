<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Kampoeng Ulin</title>
    
    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* Full Background Utama menggunakan gambar dari public/images/1.jpg */
        .full-bg-image {
            background-image: url('{{ asset("images/1.jpg") }}');
            background-size: cover;
            background-position: center;
        }

        /* Efek Glassmorphism Card dengan Backdrop Blur */
        .glass-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            border-radius: 24px;
        }

        /* Input Transparan dengan Border Halus */
        .glass-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 12px;
            outline: none;
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.8);
        }

        /* Tombol Daftar Hijau Gradien */
        .glass-btn {
            background: linear-gradient(135deg, #84cc16, #3f6212);
            border-radius: 12px;
            color: #ffffff;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .glass-btn:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-4 text-white full-bg-image relative">

    {{-- WRAPPER KARTU GLASSMORPHISM --}}
    <div class="relative w-full max-w-[420px] p-8 md:p-10 glass-card z-10">

        {{-- JUDUL & SUBJUDUL --}}
        <div class="mb-6">
            <h2 class="text-3xl font-bold tracking-tight text-white mb-1">Daftar</h2>
            <p class="text-xs text-white/85">Nikmati kemudahan layanan Kampoeng Ulin</p>
        </div>

        {{-- NOTIFIKASI ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500/40 text-white p-3 rounded-xl mb-4 text-xs font-semibold text-left">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form action="{{ route('register') }}" method="POST" class="space-y-3.5" x-data="{ showPassword: false, showConfirm: false }">
            @csrf
            
            {{-- NAMA LENGKAP --}}
            <div class="w-full">
                <input type="text" 
                       name="name" 
                       placeholder="Nama Lengkap"
                       value="{{ old('name') }}" 
                       required 
                       autofocus
                       class="glass-input w-full px-4 py-3.5 text-xs">
            </div>

            {{-- EMAIL --}}
            <div class="w-full">
                <input type="email" 
                       name="email" 
                       placeholder="Email"
                       value="{{ old('email') }}" 
                       required 
                       class="glass-input w-full px-4 py-3.5 text-xs">
            </div>

            {{-- NOMOR TELEPON / HP --}}
            <div class="w-full">
                <input type="text" 
                       name="phone_number" 
                       placeholder="Nomor WhatsApp / HP"
                       value="{{ old('phone_number') }}" 
                       required 
                       class="glass-input w-full px-4 py-3.5 text-xs">
            </div>

            {{-- KATA SANDI --}}
            <div class="w-full relative">
                <input :type="showPassword ? 'text' : 'password'" 
                       name="password" 
                       placeholder="Kata Sandi"
                       required 
                       class="glass-input w-full pl-4 pr-11 py-3.5 text-xs">
                
                <button type="button" 
                        @click="showPassword = !showPassword" 
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white focus:outline-none">
                    <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>

            {{-- KONFIRMASI KATA SANDI --}}
            <div class="w-full relative">
                <input :type="showConfirm ? 'text' : 'password'" 
                       name="password_confirmation" 
                       placeholder="Konfirmasi Kata Sandi"
                       required 
                       class="glass-input w-full pl-4 pr-11 py-3.5 text-xs">
                
                <button type="button" 
                        @click="showConfirm = !showConfirm" 
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white focus:outline-none">
                    <svg x-show="showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>

            {{-- TOMBOL DAFTAR --}}
            <button type="submit" class="glass-btn w-full text-xs py-3.5 mt-2 tracking-wide uppercase">
                Daftar Sekarang
            </button>
        </form>

        {{-- FOOTER LINK MASUK --}}
        <div class="mt-6 text-center text-xs">
            <p class="text-white/90">
                Sudah memiliki akun? 
                <a href="{{ route('login') }}" class="font-semibold text-white hover:underline">
                    Masuk sekarang
                </a>
            </p>
        </div>

    </div>

</body>
</html>