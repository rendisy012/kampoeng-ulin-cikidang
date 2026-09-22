<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar - Kampoeng Ulin Cikidang</title>
    
    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0F3843 0%, #18414D 100%);
            margin: 0;
            padding: 0;
        }

        .input-box {
            background-color: #f0f4f5;
            border: 1px solid #dbe6ea;
            outline: none;
            border-radius: 12px;
            padding: 9px 15px 9px 40px;
            font-size: 13px;
            width: 100%;
            color: #0F3843;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .input-box:focus {
            background-color: #ffffff;
            border-color: #0F3843;
            box-shadow: 0 0 0 3px rgba(15, 56, 67, 0.12);
        }

        /* Border radius melengkung pada Overlay Panel (Desktop & Mobile) */
        @media (min-width: 768px) {
            .overlay-panel-left { border-radius: 0 150px 150px 0; }
            .overlay-panel-right { border-radius: 150px 0 0 150px; }
        }
        @media (max-width: 767px) {
            .overlay-panel-top { border-radius: 0 0 40px 40px; }
            .overlay-panel-bottom { border-radius: 40px 40px 0 0; }
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-3 sm:p-4 md:p-8 overflow-y-auto" x-data="{ isRegister: false }">

    {{-- KONTAINER UTAMA CARD (Diperbesar tinggi minimumnya agar muat di mobile) --}}
    <div class="relative w-full max-w-[850px] min-h-[640px] md:min-h-[550px] bg-white rounded-[25px] md:rounded-[30px] shadow-2xl overflow-hidden flex flex-col md:flex-row border border-[#dbe6ea] my-auto">

        {{-- FORM LOGIN --}}
        <div class="w-full h-[60%] md:h-full md:w-1/2 p-6 md:p-10 flex flex-col justify-center items-center text-center z-10 
                    transition-all duration-700 ease-in-out"
             :class="isRegister 
                ? 'opacity-0 pointer-events-none translate-y-6 md:translate-y-0 md:-translate-x-6' 
                : 'opacity-100 pointer-events-auto translate-y-0 md:translate-x-0'">
            
            <div class="w-full my-auto flex flex-col justify-center items-center py-6 md:py-0">
                <h1 class="text-2xl font-bold text-[#0F3843] mb-4 md:mb-6">Login</h1>

                <form action="{{ route('login') }}" method="POST" class="w-full space-y-3 md:space-y-4" x-data="{ showPassword: false }">
                    @csrf
                    
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-user absolute left-3.5 text-stone-400 text-xs"></i>
                        <input type="email" name="email" placeholder="Username / Email" value="{{ old('email') }}" required autofocus class="input-box">
                    </div>
                    @error('email') <span class="text-rose-600 text-[10px] block text-left w-full pl-1 font-semibold">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-3.5 text-stone-400 text-xs"></i>
                        <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password" required class="input-box pr-9">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-stone-400 text-xs cursor-pointer">
                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <div class="text-right w-full">
                        <a href="{{ route('password.request') }}" class="text-[11px] text-stone-500 hover:text-[#0F3843] hover:underline font-medium">
                            Forgot Password?
                        </a>
                    </div>

                    <button type="submit" class="w-full bg-[#0F3843] text-[#FFA842] text-xs font-bold py-3 rounded-xl tracking-wider uppercase hover:bg-[#18414D] transition shadow-md mt-2 cursor-pointer">
                        Login
                    </button>
                </form>
            </div>
        </div>

        {{-- FORM REGISTER (Dilengkapi overflow-y-auto agar aman di layar kecil) --}}
        <div class="w-full h-[60%] md:h-full md:w-1/2 p-6 md:p-10 flex flex-col justify-center items-center text-center z-10 
                    transition-all duration-700 ease-in-out overflow-y-auto"
             :class="!isRegister 
                ? 'opacity-0 pointer-events-none -translate-y-6 md:translate-y-0 md:translate-x-6' 
                : 'opacity-100 pointer-events-auto translate-y-0 md:translate-x-0'">
            
            <div class="w-full my-auto flex flex-col justify-center items-center py-4 md:py-0">
                <h1 class="text-2xl font-bold text-[#0F3843] mb-3 md:mb-4">Registration</h1>

                <form action="{{ route('register') }}" method="POST" class="w-full space-y-2 md:space-y-3" x-data="{ showPassword: false, showConfirm: false }">
                    @csrf
                    
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-user absolute left-3.5 text-stone-400 text-xs"></i>
                        <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" required class="input-box">
                    </div>
                    @error('name') <span class="text-rose-600 text-[10px] block text-left w-full pl-1 font-semibold">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-envelope absolute left-3.5 text-stone-400 text-xs"></i>
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required class="input-box">
                    </div>
                    @error('email') <span class="text-rose-600 text-[10px] block text-left w-full pl-1 font-semibold">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-phone absolute left-3.5 text-stone-400 text-xs"></i>
                        <input type="text" name="phone_number" placeholder="Nomor HP / WA" value="{{ old('phone_number') }}" required class="input-box">
                    </div>
                    @error('phone_number') <span class="text-rose-600 text-[10px] block text-left w-full pl-1 font-semibold">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-3.5 text-stone-400 text-xs"></i>
                        <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password" required class="input-box pr-9">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-stone-400 text-xs cursor-pointer">
                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-3.5 text-stone-400 text-xs"></i>
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" placeholder="Konfirmasi Password" required class="input-box pr-9">
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 text-stone-400 text-xs cursor-pointer">
                            <i class="fa-solid" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <button type="submit" class="w-full bg-[#0F3843] text-[#FFA842] text-xs font-bold py-2.5 md:py-3 rounded-xl tracking-wider uppercase hover:bg-[#18414D] transition shadow-md mt-1 cursor-pointer">
                        Register
                    </button>
                </form>
            </div>
        </div>

        {{-- PANEL SLIDING OVERLAY (Card Biru Tua Geser dikembalikan dengan proporsi seimbang) --}}
        <div class="absolute w-full md:w-1/2 h-[40%] md:h-full bg-gradient-to-br from-[#0F3843] to-[#18414D] text-white p-6 md:p-10 flex flex-col justify-center items-center text-center transition-all duration-700 ease-in-out z-20 shadow-2xl border border-white/10"
             :class="isRegister 
                ? 'top-0 left-0 md:top-0 md:left-0 overlay-panel-bottom md:overlay-panel-left' 
                : 'top-[60%] left-0 md:top-0 md:left-1/2 overlay-panel-top md:overlay-panel-right'">
            
            {{-- Teks dan Tombol saat Register Aktif --}}
            <div x-show="isRegister" 
                 x-transition:enter="transition ease-out duration-500 delay-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="space-y-2 md:space-y-4 my-auto" x-cloak>
                <h1 class="text-xl md:text-3xl font-bold tracking-tight">Welcome Back!</h1>
                <p class="text-[11px] md:text-xs text-slate-200 leading-relaxed max-w-[220px] mx-auto font-medium">
                    Already have an account?
                </p>
                <button @click="isRegister = false" 
                        class="bg-[#FFA842] text-white border-2 border-[#FFA842] px-6 md:px-8 py-2 md:py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-[#ff9924] hover:border-[#ff9924] transition-all duration-300 cursor-pointer shadow-md">
                    Login
                </button>
            </div>

            {{-- Teks dan Tombol saat Login Aktif --}}
            <div x-show="!isRegister" 
                 x-transition:enter="transition ease-out duration-500 delay-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="space-y-2 md:space-y-4 my-auto" x-cloak>
                <h1 class="text-xl md:text-3xl font-bold tracking-tight">Hello, Welcome!</h1>
                <p class="text-[11px] md:text-xs text-slate-200 leading-relaxed max-w-[220px] mx-auto font-medium">
                    Don't have an account?
                </p>
                <button @click="isRegister = true" 
                        class="bg-[#FFA842] text-white border-2 border-[#FFA842] px-6 md:px-8 py-2 md:py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-[#ff9924] hover:border-[#ff9924] transition-all duration-300 cursor-pointer shadow-md">
                    Register
                </button>
            </div>

        </div>

    </div>

</body>
</html>