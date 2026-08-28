<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Kampoeng Ulin Cikidang</title>
    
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

        .full-bg-image {
            background-image: url('{{ asset("images/1.jpg") }}');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
        }

        @media (min-width: 768px) {
            .full-bg-image {
                background-image: url('{{ asset("images/1.jpg") }}');
            }
        }

        .bg-overlay {
            background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.5) 100%);
        }
        @media (min-width: 1024px) {
            .bg-overlay {
                background: linear-gradient(90deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.25) 100%);
            }
        }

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

        .glass-btn-outline {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 9999px;
            color: #ffffff;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .glass-btn-outline:hover {
            background: rgba(0, 0, 0, 0.5);
            border-color: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-6 text-white full-bg-image relative">

    {{-- DARK OVERLAY --}}
    <div class="absolute inset-0 bg-overlay z-0"></div>

    {{-- CONTAINER UTAMA --}}
    <div class="relative z-10 w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center my-auto">

        {{-- KOLOM KIRI --}}
        <div class="space-y-3 sm:space-y-4 text-center lg:text-left max-w-xs sm:max-w-md lg:max-w-lg mx-auto lg:mx-0">
            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold tracking-tight text-white drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)] sm:whitespace-nowrap">
                Kampoeng Ulin Cikidang
            </h1>
            <p class="text-xs sm:text-sm text-white/95 leading-relaxed drop-shadow-[0_1px_3px_rgba(0,0,0,0.8)] font-medium">
                Jangan khawatir jika Anda lupa kata sandi. Masukkan email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        {{-- KOLOM KANAN: FORM LUPA PASSWORD --}}
        <div class="w-full max-w-[320px] sm:max-w-md mx-auto p-2">

            {{-- JUDUL FORM --}}
            <div class="mb-5 sm:mb-8 text-center">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white mb-1 sm:mb-2 drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">Reset Kata Sandi</h2>
                <p class="text-xs text-white/90 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">Masukkan alamat email akun Anda</p>
            </div>

            {{-- PESAN SUKSES / STATUS --}}
            @if (session('status'))
                <div class="mb-4 text-xs text-center text-green-400 bg-black/40 p-3 rounded-xl border border-green-500/50">
                    {{ session('status') }}
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('password.email') }}" method="POST" class="space-y-4 sm:space-y-5">
                @csrf
                
                {{-- INPUT EMAIL --}}
                <div class="w-full relative flex items-center">
                    <input type="email" 
                           name="email" 
                           placeholder="Masukkan Email Anda"
                           value="{{ old('email') }}"
                           required 
                           autofocus
                           class="glass-input-pill w-full px-5 py-3 sm:py-3.5 text-xs">
                </div>

                {{-- TOMBOL KIRIM LINK & KEMBALI --}}
                <div class="space-y-2.5 mt-4">
                    <button type="submit" class="glass-btn-pill w-full text-xs py-3 sm:py-3.5 tracking-wider uppercase font-bold">
                        Kirim Link Reset
                    </button>

                    <a href="{{ route('login') }}" class="glass-btn-outline block w-full text-center text-xs py-2.5 sm:py-3 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">
                        Kembali ke Halaman Masuk
                    </a>
                </div>
            </form>

        </div>
    </div>

</body>
</html>