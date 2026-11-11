<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Kampoeng Ulin Cikidang</title>
    
    {{-- CDN Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #3a1509; color: #4a1f10; }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; text-transform: uppercase; }
        .input-box { background-color: #fffdf8; border: 1.5px solid #e3cfae; border-radius: 14px; padding: 12px 46px 12px 50px; width: 100%; color: #4a1f10; font-weight: 500; outline: none; transition: border-color .25s ease, box-shadow .25s ease; }
        .input-box:focus { border-color: #c97b3d; box-shadow: 0 0 0 4px rgba(201, 123, 61, 0.2); }
        .chip { position: absolute; left: 7px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; background: #f1e3cc; color: #4a1f10; pointer-events: none; }
        .btn-submit { background: #4a1f10; color: #e8a35f; transition: background .25s ease; }
        .btn-submit:hover { background: #6b2a14; }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-[#fbf4e6] p-8 rounded-[2.2rem] shadow-2xl border border-[#c97b3d]/50">
        <div class="text-center mb-6">
            <h1 class="font-condensed font-black text-3xl text-[#4a1f10]">Reset Password</h1>
            <p class="text-xs text-[#8a5a44] mt-1">Masukkan email akun Anda dan buat password baru.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 text-red-700 text-xs rounded-xl border border-red-200">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.simple.update') }}" method="POST" class="space-y-4">
            @csrf
            
            {{-- Input Email --}}
            <div class="relative">
                <span class="chip"><i class="fa-solid fa-envelope"></i></span>
                <input type="email" name="email" placeholder="Email akun Anda" value="{{ old('email') }}" required class="input-box" style="padding-right: 14px;">
            </div>

            {{-- Input Password Baru dengan Tombol Mata --}}
            <div class="relative" x-data="{ showPassword: false }">
                <span class="chip"><i class="fa-solid fa-lock"></i></span>
                <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Password Baru (Min. 8 karakter)" required class="input-box">
                <button type="button" @click="showPassword = !showPassword" aria-label="Tampilkan password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 flex items-center justify-center text-[#8a5a44] hover:text-[#4a1f10] text-xs cursor-pointer">
                    <i class="fa-solid" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>

            {{-- Input Konfirmasi Password Baru dengan Tombol Mata --}}
            <div class="relative" x-data="{ showConfirmPassword: false }">
                <span class="chip"><i class="fa-solid fa-lock"></i></span>
                <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" placeholder="Konfirmasi Password Baru" required class="input-box">
                <button type="button" @click="showConfirmPassword = !showConfirmPassword" aria-label="Tampilkan konfirmasi password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 flex items-center justify-center text-[#8a5a44] hover:text-[#4a1f10] text-xs cursor-pointer">
                    <i class="fa-solid" :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>

            <button type="submit" class="btn-submit w-full py-3 rounded-xl text-xs font-extrabold tracking-widest uppercase cursor-pointer">
                Ubah Password
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-xs text-[#8a5a44] hover:underline font-semibold">Kembali ke Login</a>
            </div>
        </form>
    </div>
</body>
</html>