<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar - Kampoeng Ulin Cikidang</title>
    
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
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .bg-overlay {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.6) 0%, rgba(0, 0, 0, 0.8) 100%);
        }

        .form-input-box {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .form-input-box:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.3);
        }

        .btn-primary-custom {
            background: #3b82f6;
            border-radius: 8px;
            color: #ffffff;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background: #2563eb;
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-4 text-slate-800 full-bg-image relative"
      x-data="{ isRegister: true }">

    {{-- DARK OVERLAY BACKGROUND --}}
    <div class="absolute inset-0 bg-overlay z-0"></div>

    {{-- KONTAINER UTAMA (CARD PUTIH DI TENGAH) --}}
    <div class="relative z-10 w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden min-h-[520px] flex items-center">

        {{-- SISI KIRI: FORM REGISTER (Fungsi, rute, dan validasi asli dipertahankan) --}}
        <div class="w-1/2 p-8 flex flex-col justify-center">
            <div class="mb-4">
                <h2 class="text-2xl font-bold tracking-tight text-slate-800 mb-1">Registration</h2>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-3" x-data="{ showPassword: false, showConfirm: false }">
                @csrf
                
                <div class="relative flex flex-col">
                    <input type="text" 
                           name="name" 
                           placeholder="Nama Lengkap"
                           value="{{ old('name') }}"
                           required 
                           autofocus
                           class="form-input-box w-full px-4 py-2 text-xs">
                    @error('name')
                        <span class="text-red-500 text-[10px] mt-0.5">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative flex flex-col">
                    <input type="email" 
                           name="email" 
                           placeholder="Email (contoh: akungoogle123@gmail.com)"
                           value="{{ old('email') }}"
                           required 
                           pattern="^[a-zA-Z][a-zA-Z0-9.]*@[a-zA-Z]+\.[a-zA-Z]{2,}$"
                           title="Email harus valid (contoh: akungoogle@gmail.com). Diawali huruf, tanpa karakter khusus, dan domain valid."
                           class="form-input-box w-full px-4 py-2 text-xs">
                    @error('email')
                        <span class="text-red-500 text-[10px] mt-0.5">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative flex flex-col">
                    <input type="text" 
                           name="phone_number" 
                           placeholder="Nomor WhatsApp / HP"
                           value="{{ old('phone_number') }}"
                           required 
                           class="form-input-box w-full px-4 py-2 text-xs">
                    @error('phone_number')
                        <span class="text-red-500 text-[10px] mt-0.5">{{ $message }}</span>
                    @enderror
                </div>

                <div class="relative flex items-center">
                    <input :type="showPassword ? 'text' : 'password'" 
                           name="password" 
                           placeholder="Kata Sandi"
                           required 
                           class="form-input-box w-full px-4 pr-9 py-2 text-xs">
                    
                    <button type="button" 
                            @click="showPassword = !showPassword" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                        👁
                    </button>
                </div>

                <div class="relative flex items-center">
                    <input :type="showConfirm ? 'text' : 'password'" 
                           name="password_confirmation" 
                           placeholder="Konfirmasi Kata Sandi"
                           required 
                           class="form-input-box w-full px-4 pr-9 py-2 text-xs">
                    
                    <button type="button" 
                            @click="showConfirm = !showConfirm" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                        👁
                    </button>
                </div>

                <button type="submit" class="btn-primary-custom w-full text-xs py-2.5 uppercase font-bold tracking-wider mt-1">
                    Register
                </button>
            </form>
        </div>

        {{-- SISI KANAN: FORM LOGIN --}}
        <div class="w-1/2 p-8 flex flex-col justify-center">
            <div class="mb-6">
                <h2 class="text-2xl font-bold tracking-tight text-slate-800 mb-1">Login</h2>
            </div>

            <form action="{{ route('login') }}" method="POST" class="space-y-4" x-data="{ showPassword: false }">
                @csrf
                
                <div class="relative flex flex-col">
                    <input type="email" 
                           name="email" 
                           placeholder="Username / Email"
                           value="{{ old('email') }}"
                           required 
                           class="form-input-box w-full px-4 py-2.5 text-xs">
                </div>

                <div class="relative flex items-center">
                    <input :type="showPassword ? 'text' : 'password'" 
                           name="password" 
                           placeholder="Password"
                           required 
                           class="form-input-box w-full px-4 pr-9 py-2.5 text-xs">
                    
                    <button type="button" 
                            @click="showPassword = !showPassword" 
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">
                        👁
                    </button>
                </div>

                <div class="text-right">
                    <a href="{{ route('password.request') }}" class="text-[11px] text-slate-500 hover:text-slate-800">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn-primary-custom w-full text-xs py-2.5 uppercase font-bold tracking-wider">
                    Login
                </button>
            </form>
        </div>

        {{-- PANEL BIRU GESER (SLIDING OVERLAY PANEL) --}}
        <div class="absolute top-0 bottom-0 w-1/2 bg-blue-500 text-white p-10 flex flex-col justify-center items-center text-center transition-all duration-700 ease-in-out z-20 shadow-lg"
             :class="isRegister ? 'left-0 rounded-r-[60px]' : 'left-1/2 rounded-l-[60px]'">
            
            {{-- Konten saat Panel di Kiri (Menutupi Register - Posisi Default / Halaman Register) --}}
            <div x-show="isRegister" class="space-y-4" x-cloak>
                <h1 class="text-2xl font-bold tracking-tight">Welcome Back!</h1>
                <p class="text-xs text-white/90 leading-relaxed">
                    Already have an account?
                </p>
                <button @click="isRegister = false" 
                        class="border-2 border-white px-6 py-2 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-white hover:text-blue-500 transition-all">
                    Login
                </button>
            </div>

            {{-- Konten saat Panel di Kanan (Menutupi Login) --}}
            <div x-show="!isRegister" class="space-y-4" x-cloak>
                <h1 class="text-2xl font-bold tracking-tight">Hello, Welcome!</h1>
                <p class="text-xs text-white/90 leading-relaxed">
                    Don't have an account?
                </p>
                <button @click="isRegister = true" 
                        class="border-2 border-white px-6 py-2 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-white hover:text-blue-500 transition-all">
                    Register
                </button>
            </div>

        </div>

    </div>

</body>
</html>