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
            background: linear-gradient(135deg, #0F3843 0%, #18414D 100%);
            margin: 0;
            padding: 0;
        }

        .input-box {
            background-color: #f0f4f5;
            border: 1px solid #dbe6ea;
            outline: none;
            border-radius: 12px;
            padding: 12px 16px;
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

        .input-box::placeholder {
            color: #94a3b8;
        }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-4 md:p-8 text-stone-800">

    {{-- CONTAINER UTAMA CARD --}}
    <div class="relative w-full max-w-md bg-white rounded-[30px] shadow-2xl overflow-hidden p-8 sm:p-10 border border-[#dbe6ea] my-auto text-center">

        {{-- HEADER / LOGO INFO --}}
        <div class="mb-6">
            <span class="text-[10px] font-bold tracking-widest uppercase text-[#FFA842]">Kampoeng Ulin Cikidang</span>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0F3843] mt-1 mb-2">Reset Kata Sandi</h2>
            <p class="text-xs text-stone-500 font-medium leading-relaxed">
                Masukkan alamat email terdaftar Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        {{-- PESAN SUKSES / STATUS --}}
        @if (session('status'))
            <div class="mb-5 text-xs text-center text-emerald-700 bg-emerald-50 p-3.5 rounded-2xl border border-emerald-200 font-semibold shadow-2xs">
                {{ session('status') }}
            </div>
        @endif

        {{-- FORM --}}
        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf
            
            {{-- INPUT EMAIL --}}
            <div class="w-full text-left space-y-1">
                <label class="block text-[11px] font-bold text-stone-600 uppercase tracking-wide">Email Akun</label>
                <input type="email" 
                       name="email" 
                       placeholder="nama@email.com"
                       value="{{ old('email') }}"
                       required 
                       autofocus
                       class="input-box">
                @error('email') 
                    <span class="text-rose-600 text-[10px] block pl-1 font-semibold">{{ $message }}</span> 
                @enderror
            </div>

            {{-- TOMBOL KIRIM LINK & KEMBALI --}}
            <div class="space-y-3 pt-2">
                <button type="submit" class="w-full bg-[#0F3843] text-[#FFA842] text-xs font-bold py-3.5 rounded-xl tracking-wider uppercase hover:bg-[#18414D] transition shadow-md cursor-pointer">
                    Kirim Link Reset
                </button>

                <a href="{{ route('login') }}" class="block w-full text-center text-xs font-semibold py-3 rounded-xl text-stone-600 bg-stone-100 hover:bg-stone-200 transition">
                    Kembali ke Halaman Masuk
                </a>
            </div>
        </form>

    </div>

</body>
</html>