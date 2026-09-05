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
            background: linear-gradient(to right, #e2e2e2, #c9d6ff);
            margin: 0;
            padding: 0;
        }

        .input-box {
            background-color: #eee;
            border: none;
            outline: none;
            border-radius: 8px;
            padding: 10px 15px 10px 40px;
            font-size: 13px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .input-box:focus {
            background-color: #e2e8f0;
            box-shadow: 0 0 0 2px rgba(81, 45, 168, 0.2);
        }

        .social-icon {
            border: 1px solid #ccc;
            border-radius: 20%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin: 0 3px;
            width: 35px;
            height: 35px;
            color: #333;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background-color: #512da8;
            color: #fff;
            border-color: #512da8;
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
<body class="min-h-screen w-full flex items-center justify-center p-4 md:p-8" x-data="{ isRegister: false }">

    {{-- KONTAINER UTAMA CARD --}}
    <div class="relative w-full max-w-[850px] h-[620px] md:h-auto md:min-h-[520px] bg-white rounded-[25px] md:rounded-[30px] shadow-2xl overflow-hidden flex flex-col md:flex-row">

        {{-- FORM LOGIN --}}
        <div class="w-full h-[66.66%] md:h-full md:w-1/2 p-6 md:p-10 flex flex-col justify-center items-center text-center z-10 
                    transition-all duration-700 ease-in-out"
             :class="isRegister 
                ? 'opacity-0 pointer-events-none translate-y-6 md:translate-y-0 md:-translate-x-6' 
                : 'opacity-100 pointer-events-auto translate-y-0 md:translate-x-0'">
            
            <div class="w-full my-auto flex flex-col justify-center items-center">
                <h1 class="text-2xl font-bold text-slate-800 mb-4 md:mb-6">Login</h1>

                <form action="{{ route('login') }}" method="POST" class="w-full space-y-3 md:space-y-4" x-data="{ showPassword: false }">
                    @csrf
                    
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-user absolute left-3.5 text-slate-400 text-xs"></i>
                        <input type="email" name="email" placeholder="Username / Email" value="{{ old('email') }}" required autofocus class="input-box">
                    </div>
                    @error('email') <span class="text-red-500 text-[10px] block text-left w-full pl-1">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-3.5 text-slate-400 text-xs"></i>
                        <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password" required class="input-box pr-9">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-slate-400 text-xs">
                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <div class="text-right w-full">
                        <a href="{{ route('password.request') }}" class="text-[11px] text-slate-500 hover:text-slate-800 hover:underline">
                            Forgot Password?
                        </a>
                    </div>

                    <button type="submit" class="w-full bg-[#512da8] text-white text-xs font-semibold py-3 rounded-lg tracking-wider uppercase hover:bg-[#42228f] transition shadow-md mt-2">
                        Login
                    </button>
                </form>

                <div class="mt-4 md:mt-6">
                    <p class="text-[11px] text-slate-400 mb-2">or login with social platforms</p>
                    <div class="flex justify-center space-x-1">
                        <a href="#" class="social-icon"><i class="fa-brands fa-google text-xs"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-github text-xs"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in text-xs"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM REGISTER --}}
        <div class="w-full h-[66.66%] md:h-full md:w-1/2 p-6 md:p-10 flex flex-col justify-center items-center text-center z-10 
                    transition-all duration-700 ease-in-out"
             :class="!isRegister 
                ? 'opacity-0 pointer-events-none -translate-y-6 md:translate-y-0 md:translate-x-6' 
                : 'opacity-100 pointer-events-auto translate-y-0 md:translate-x-0'">
            
            <div class="w-full my-auto flex flex-col justify-center items-center">
                <h1 class="text-2xl font-bold text-slate-800 mb-3 md:mb-4">Registration</h1>

                <form action="{{ route('register') }}" method="POST" class="w-full space-y-2.5 md:space-y-3" x-data="{ showPassword: false, showConfirm: false }">
                    @csrf
                    
                    <div class="relative flex items-center">
                        <i class="fa-solid fa-user absolute left-3.5 text-slate-400 text-xs"></i>
                        <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" required class="input-box">
                    </div>
                    @error('name') <span class="text-red-500 text-[10px] block text-left w-full pl-1">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-envelope absolute left-3.5 text-slate-400 text-xs"></i>
                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required class="input-box">
                    </div>
                    @error('email') <span class="text-red-500 text-[10px] block text-left w-full pl-1">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-phone absolute left-3.5 text-slate-400 text-xs"></i>
                        <input type="text" name="phone_number" placeholder="Nomor HP / WA" value="{{ old('phone_number') }}" required class="input-box">
                    </div>
                    @error('phone_number') <span class="text-red-500 text-[10px] block text-left w-full pl-1">{{ $message }}</span> @enderror

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-3.5 text-slate-400 text-xs"></i>
                        <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password" required class="input-box pr-9">
                        <button type="button" @click="showPassword = !showPassword" class="absolute right-3 text-slate-400 text-xs">
                            <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <div class="relative flex items-center">
                        <i class="fa-solid fa-lock absolute left-3.5 text-slate-400 text-xs"></i>
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" placeholder="Konfirmasi Password" required class="input-box pr-9">
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 text-slate-400 text-xs">
                            <i class="fa-solid" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <button type="submit" class="w-full bg-[#512da8] text-white text-xs font-semibold py-3 rounded-lg tracking-wider uppercase hover:bg-[#42228f] transition shadow-md mt-1">
                        Register
                    </button>
                </form>

                <div class="mt-3 md:mt-4">
                    <p class="text-[11px] text-slate-400 mb-2">or register with social platforms</p>
                    <div class="flex justify-center space-x-1">
                        <a href="#" class="social-icon"><i class="fa-brands fa-google text-xs"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-github text-xs"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in text-xs"></i></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- PANEL SLIDING OVERLAY --}}
        <div class="absolute w-full md:w-1/2 h-1/3 md:h-full bg-gradient-to-r from-[#5c67f2] to-[#512da8] text-white p-6 md:p-10 flex flex-col justify-center items-center text-center transition-all duration-700 ease-in-out z-20 shadow-2xl"
             :class="isRegister 
                ? 'top-0 left-0 md:top-0 md:left-0 overlay-panel-bottom md:overlay-panel-left' 
                : 'top-[66.66%] left-0 md:top-0 md:left-1/2 overlay-panel-top md:overlay-panel-right'">
            
            {{-- Teks dan Tombol saat Register Aktif --}}
            <div x-show="isRegister" 
                 x-transition:enter="transition ease-out duration-500 delay-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="space-y-2 md:space-y-4 my-auto" x-cloak>
                <h1 class="text-xl md:text-3xl font-bold tracking-tight">Welcome Back!</h1>
                <p class="text-[11px] md:text-xs text-white/90 leading-relaxed max-w-[220px] mx-auto">
                    Already have an account?
                </p>
                <button @click="isRegister = false" 
                        class="border-2 border-white px-6 md:px-8 py-2 md:py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-white hover:text-[#512da8] transition-all duration-300">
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
                <p class="text-[11px] md:text-xs text-white/90 leading-relaxed max-w-[220px] mx-auto">
                    Don't have an account?
                </p>
                <button @click="isRegister = true" 
                        class="border-2 border-white px-6 md:px-8 py-2 md:py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-white hover:text-[#512da8] transition-all duration-300">
                    Register
                </button>
            </div>

        </div>

    </div>

</body>
</html>