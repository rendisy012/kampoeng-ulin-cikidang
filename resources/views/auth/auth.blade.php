<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar - Kampoeng Ulin Cikidang</title>
    
    {{-- Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Font Awesome (Untuk Icon Sosial Media & User/Lock) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #c9d6ff;
            background: linear-gradient(to right, #e2e2e2, #c9d6ff);
        }

        .input-box {
            background-color: #eee;
            border: none;
            outline: none;
            border-radius: 8px;
            padding: 10px 15px 10px 40px;
            font-size: 13px;
            width: 100%;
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

        /* Kurva border animasi sesuai video */
        .overlay-panel-left {
            border-radius: 0 150px 150px 0;
        }

        .overlay-panel-right {
            border-radius: 150px 0 0 150px;
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-4" x-data="{ isRegister: false }">

    {{-- CONTAINER UTAMA --}}
    <div class="relative w-full max-w-[768px] min-h-[480px] bg-white rounded-[30px] shadow-2xl overflow-hidden flex">

        {{-- SISI KIRI: FORM REGISTER --}}
        <div class="w-1/2 p-10 flex flex-col justify-center items-center text-center z-10">
            <h1 class="text-2xl font-bold text-slate-800 mb-4">Registration</h1>

            <form action="{{ route('register') }}" method="POST" class="w-full space-y-3" x-data="{ showPassword: false, showConfirm: false }">
                @csrf
                
                <div class="relative flex items-center">
                    <i class="fa-solid fa-user absolute left-3.5 text-slate-400 text-xs"></i>
                    <input type="text" name="name" placeholder="Username" value="{{ old('name') }}" required class="input-box">
                </div>
                @error('name') <span class="text-red-500 text-[10px] block text-left">{{ $message }}</span> @enderror

                <div class="relative flex items-center">
                    <i class="fa-solid fa-envelope absolute left-3.5 text-slate-400 text-xs"></i>
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required class="input-box">
                </div>
                @error('email') <span class="text-red-500 text-[10px] block text-left">{{ $message }}</span> @enderror

                <div class="relative flex items-center">
                    <i class="fa-solid fa-phone absolute left-3.5 text-slate-400 text-xs"></i>
                    <input type="text" name="phone_number" placeholder="Nomor HP" value="{{ old('phone_number') }}" required class="input-box">
                </div>

                <div class="relative flex items-center">
                    <i class="fa-solid fa-lock absolute left-3.5 text-slate-400 text-xs"></i>
                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password" required class="input-box">
                </div>

                <div class="relative flex items-center">
                    <i class="fa-solid fa-lock absolute left-3.5 text-slate-400 text-xs"></i>
                    <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" placeholder="Konfirmasi Password" required class="input-box">
                </div>

                <button type="submit" class="w-full bg-[#512da8] text-white text-xs font-semibold py-3 rounded-lg tracking-wider uppercase hover:bg-[#42228f] transition mt-2">
                    Register
                </button>
            </form>

            {{-- Tombol Login Sosial --}}
            <div class="mt-4">
                <p class="text-[11px] text-slate-400 mb-2">or register with social platforms</p>
                <div class="flex justify-center">
                    <a href="#" class="social-icon"><i class="fa-brands fa-google text-xs"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-github text-xs"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in text-xs"></i></a>
                </div>
            </div>
        </div>

        {{-- SISI KANAN: FORM LOGIN --}}
        <div class="w-1/2 p-10 flex flex-col justify-center items-center text-center z-10">
            <h1 class="text-2xl font-bold text-slate-800 mb-6">Login</h1>

            <form action="{{ route('login') }}" method="POST" class="w-full space-y-3" x-data="{ showPassword: false }">
                @csrf
                
                <div class="relative flex items-center">
                    <i class="fa-solid fa-user absolute left-3.5 text-slate-400 text-xs"></i>
                    <input type="email" name="email" placeholder="Username" value="{{ old('email') }}" required autofocus class="input-box">
                </div>
                @error('email') <span class="text-red-500 text-[10px] block text-left">{{ $message }}</span> @enderror

                <div class="relative flex items-center">
                    <i class="fa-solid fa-lock absolute left-3.5 text-slate-400 text-xs"></i>
                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password" required class="input-box">
                </div>

                <div class="text-right w-full">
                    <a href="{{ route('password.request') }}" class="text-[11px] text-slate-500 hover:underline">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="w-full bg-[#512da8] text-white text-xs font-semibold py-3 rounded-lg tracking-wider uppercase hover:bg-[#42228f] transition mt-2">
                    Login
                </button>
            </form>

            {{-- Tombol Login Sosial --}}
            <div class="mt-6">
                <p class="text-[11px] text-slate-400 mb-2">or login with social platforms</p>
                <div class="flex justify-center">
                    <a href="#" class="social-icon"><i class="fa-brands fa-google text-xs"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-github text-xs"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in text-xs"></i></a>
                </div>
            </div>
        </div>

        {{-- PANEL BIRU GESER (SLIDING OVERLAY PANEL) --}}
        <div class="absolute top-0 h-full w-1/2 bg-gradient-to-r from-[#5c67f2] to-[#512da8] text-white p-10 flex flex-col justify-center items-center text-center transition-all duration-700 ease-in-out z-20 shadow-2xl"
             :class="isRegister ? 'left-0 overlay-panel-left' : 'left-1/2 overlay-panel-right'">
            
            {{-- Panel Kiri (Menutupi Form Register) --}}
            <div x-show="isRegister" class="space-y-3" x-cloak>
                <h1 class="text-2xl font-bold tracking-tight">Welcome Back!</h1>
                <p class="text-xs text-white/80 leading-relaxed max-w-[200px] mx-auto">
                    Already have an account?
                </p>
                <button @click="isRegister = false" 
                        class="border border-white px-8 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-white hover:text-[#512da8] transition-all">
                    Login
                </button>
            </div>

            {{-- Panel Kanan (Menutupi Form Login) --}}
            <div x-show="!isRegister" class="space-y-3" x-cloak>
                <h1 class="text-2xl font-bold tracking-tight">Hello, Welcome!</h1>
                <p class="text-xs text-white/80 leading-relaxed max-w-[200px] mx-auto">
                    Don't have an account?
                </p>
                <button @click="isRegister = true" 
                        class="border border-white px-8 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider hover:bg-white hover:text-[#512da8] transition-all">
                    Register
                </button>
            </div>

        </div>

    </div>

</body>
</html>