<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Kampoeng Ulin Cikidang</title>
    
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
            background-color: #0f172a;
        }

        /* Default Background (Layar HP / Mobile): Memakai 3.jpg */
        .full-bg-image {
            background-image: url('{{ asset("images/1.jpg") }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Responsive Background (Layar Tablet/Desktop >= 768px): Memakai 1.jpg */
        @media (min-width: 768px) {
            .full-bg-image {
                background-image: url('{{ asset("images/1.jpg") }}');
            }
        }

        /* Gradient Overlay Cerah */
        .bg-overlay {
            background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.5) 100%);
        }
        @media (min-width: 1024px) {
            .bg-overlay {
                background: linear-gradient(90deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.25) 100%);
            }
        }

        /* Custom Input Pill-Style */
        .glass-input-pill {
            background: rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 9999px;
            outline: none;
            color: #ffffff;
            transition: all 0.3s ease;
        }

        .glass-input-pill::placeholder {
            color: rgba(255, 255, 255, 0.75);
        }

        .glass-input-pill:focus {
            background: rgba(0, 0, 0, 0.65);
            border-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        /* Tombol Utama Hijau Gradien */
        .glass-btn-pill {
            background: linear-gradient(135deg, #84cc16, #3f6212);
            border-radius: 9999px;
            color: #ffffff;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .glass-btn-pill:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(132, 204, 22, 0.4);
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-6 text-white full-bg-image relative">

    {{-- DARK OVERLAY --}}
    <div class="absolute inset-0 bg-overlay z-0"></div>

    {{-- CONTAINER UTAMA --}}
    <div class="relative z-10 w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center my-auto">

        {{-- KOLOM KIRI: HERO / BRANDING TEXT --}}
        <div class="space-y-3 sm:space-y-4 text-center lg:text-left max-w-xs sm:max-w-md lg:max-w-lg mx-auto lg:mx-0">
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold tracking-tight text-white drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)] sm:whitespace-nowrap">
                Kampoeng Ulin Cikidang
            </h1>
            <p class="text-xs sm:text-sm text-white/95 leading-relaxed drop-shadow-[0_1px_3px_rgba(0,0,0,0.8)] font-medium">
                Nikmati keindahan alam dan suasana asri di Kampoeng Ulin Cikidang. Rasakan kenyamanan beristirahat dan jelajahi momen terbaik Anda bersama kami.
            </p>
        </div>

        {{-- KOLOM KANAN: FORM REGISTER --}}
        <div class="w-full max-w-[320px] sm:max-w-md mx-auto p-2">

            {{-- JUDUL FORM --}}
            <div class="mb-4 sm:mb-6 text-center">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white mb-1 sm:mb-2 drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">Daftar</h2>
                <p class="text-xs text-white/90 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">Nikmati kemudahan layanan Kampoeng Ulin</p>
            </div>

            {{-- FORM --}}
            <form action="{{ route('register') }}" method="POST" class="space-y-3 sm:space-y-4" x-data="{ showPassword: false, showConfirm: false }">
                @csrf
                
                {{-- NAMA LENGKAP --}}
                <div class="w-full relative flex flex-col">
                    <input type="text" 
                           name="name" 
                           placeholder="Nama Lengkap"
                           value="{{ old('name') }}"
                           required 
                           autofocus
                           class="glass-input-pill w-full px-5 py-3 sm:py-3.5 text-xs">
                    @error('name')
                        <span class="text-red-400 text-[11px] mt-1 ml-3 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">{{ $message }}</span>
                    @enderror
                </div>

                {{-- EMAIL DENGAN VALIDASI KETAT --}}
                <div class="w-full relative flex flex-col">
                    <input type="email" 
                           name="email" 
                           placeholder="Email (contoh: akungoogle123@gmail.com)"
                           value="{{ old('email') }}"
                           required 
                           pattern="^[a-zA-Z][a-zA-Z0-9.]*@[a-zA-Z]+\.[a-zA-Z]{2,}$"
                           title="Email harus valid (contoh: akungoogle@gmail.com). Diawali huruf, tanpa karakter khusus, dan domain valid."
                           class="glass-input-pill w-full px-5 py-3 sm:py-3.5 text-xs">
                    @error('email')
                        <span class="text-red-400 text-[11px] mt-1 ml-3 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">{{ $message }}</span>
                    @enderror
                </div>

                {{-- NOMOR TELEPON / HP --}}
                <div class="w-full relative flex flex-col">
                    <input type="text" 
                           name="phone_number" 
                           placeholder="Nomor WhatsApp / HP"
                           value="{{ old('phone_number') }}"
                           required 
                           class="glass-input-pill w-full px-5 py-3 sm:py-3.5 text-xs">
                    @error('phone_number')
                        <span class="text-red-400 text-[11px] mt-1 ml-3 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">{{ $message }}</span>
                    @enderror
                </div>

                {{-- KATA SANDI --}}
                <div class="w-full relative flex items-center">
                    <input :type="showPassword ? 'text' : 'password'" 
                           name="password" 
                           placeholder="Kata Sandi"
                           required 
                           class="glass-input-pill w-full px-5 pr-10 py-3 sm:py-3.5 text-xs">
                    
                    <button type="button" 
                            @click="showPassword = !showPassword" 
                            class="absolute right-4 sm:right-5 top-1/2 -translate-y-1/2 text-white/80 hover:text-white focus:outline-none">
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
                <div class="w-full relative flex items-center">
                    <input :type="showConfirm ? 'text' : 'password'" 
                           name="password_confirmation" 
                           placeholder="Konfirmasi Kata Sandi"
                           required 
                           class="glass-input-pill w-full px-5 pr-10 py-3 sm:py-3.5 text-xs">
                    
                    <button type="button" 
                            @click="showConfirm = !showConfirm" 
                            class="absolute right-4 sm:right-5 top-1/2 -translate-y-1/2 text-white/80 hover:text-white focus:outline-none">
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
                <button type="submit" class="glass-btn-pill w-full text-xs py-3 sm:py-3.5 tracking-wider uppercase font-bold mt-2">
                    Daftar Sekarang
                </button>
            </form>

            {{-- FOOTER MASUK --}}
            <div class="mt-6 sm:mt-8 text-center text-xs">
                <p class="text-white/90 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="font-semibold text-white hover:underline ml-1">
                        Masuk sekarang
                    </a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>