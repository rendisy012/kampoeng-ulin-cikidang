<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Kampoeng Ulin</title>
    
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

        /* Full Background Utama */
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

        /* Tombol Masuk Hijau Gradien */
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
            <h2 class="text-3xl font-bold tracking-tight text-white mb-1">Masuk</h2>
            <p class="text-xs text-white/85">Silakan masuk ke akun Anda kembali</p>
        </div>

        {{-- FORM LOGIN --}}
        <form action="{{ route('login') }}" method="POST" class="space-y-4" x-data="{ showPassword: false }">
            @csrf
            
            {{-- EMAIL --}}
            <div class="w-full relative flex items-center">
                <input type="email" 
                       name="email" 
                       placeholder="Email"
                       value="{{ old('email') }}"
                       required 
                       autofocus
                       class="glass-input w-full pl-4 pr-11 py-3.5 text-xs">
                <span class="absolute right-4 text-white/80 pointer-events-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                </span>
            </div>

            {{-- PASSWORD --}}
            <div class="w-full relative flex items-center">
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

            {{-- REMEMBER ME --}}
            <div class="flex items-center justify-between text-xs px-0.5 pt-1">
                <label class="flex items-center space-x-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-white/40 bg-transparent text-lime-600 focus:ring-0 w-4 h-4">
                    <span class="text-white/90">Ingat Saya</span>
                </label>
            </div>

            {{-- TOMBOL MASUK --}}
            <button type="submit" class="glass-btn w-full text-xs py-3.5 mt-2 tracking-wide uppercase">
                Masuk
            </button>
        </form>

        {{-- LUPA KATA SANDI & FOOTER DAFTAR --}}
        <div class="mt-6 space-y-3 text-center text-xs">
            @if (Route::has('password.request'))
                <div>
                    <a href="{{ route('password.request') }}" class="text-white/90 hover:underline font-medium">Lupa Kata Sandi?</a>
                </div>
            @endif

            <p class="text-white/90">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-semibold text-white hover:underline">
                    Daftar
                </a>
            </p>
        </div>

    </div>

</body>
</html>