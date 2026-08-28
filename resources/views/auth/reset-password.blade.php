<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kata Sandi - Kampoeng Ulin Cikidang</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; margin: 0; padding: 0; background-color: #0f172a; }
        .full-bg-image { background-image: url('{{ asset("images/3.jpg") }}'); background-size: 100% 100%; background-position: center; background-repeat: no-repeat; }
        @media (min-width: 768px) { .full-bg-image { background-image: url('{{ asset("images/1.jpg") }}'); } }
        .bg-overlay { background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.5) 100%); }
        @media (min-width: 1024px) { .bg-overlay { background: linear-gradient(90deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.25) 100%); } }
        .glass-input-pill { background: rgba(0, 0, 0, 0.45); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 9999px; outline: none; color: #ffffff; transition: all 0.3s ease; }
        .glass-input-pill::placeholder { color: rgba(255, 255, 255, 0.75); }
        .glass-input-pill:focus { background: rgba(0, 0, 0, 0.65); border-color: rgba(255, 255, 255, 0.95); box-shadow: 0 0 10px rgba(255, 255, 255, 0.3); }
        .glass-btn-pill { background: linear-gradient(135deg, #84cc16, #3f6212); border-radius: 9999px; color: #ffffff; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); }
        .glass-btn-pill:hover { opacity: 0.95; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(132, 204, 22, 0.4); }
    </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center p-6 text-white full-bg-image relative">
    <div class="absolute inset-0 bg-overlay z-0"></div>

    <div class="relative z-10 w-full max-w-md mx-auto p-2">
        <div class="mb-5 sm:mb-8 text-center">
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white mb-1 sm:mb-2 drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">Buat Kata Sandi Baru</h2>
            <p class="text-xs text-white/90 drop-shadow-[0_1px_2px_rgba(0,0,0,0.8)]">Masukkan kata sandi baru untuk akun Anda</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4 sm:space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <input type="email" name="email" placeholder="Alamat Email" value="{{ request('email') }}" required autofocus class="glass-input-pill w-full px-5 py-3 text-xs">
            </div>

            <div>
                <input type="password" name="password" placeholder="Kata Sandi Baru" required class="glass-input-pill w-full px-5 py-3 text-xs">
            </div>

            <div>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi Baru" required class="glass-input-pill w-full px-5 py-3 text-xs">
            </div>

            <button type="submit" class="glass-btn-pill w-full text-xs py-3.5 tracking-wider uppercase font-bold mt-4">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </div>
</body>
</html>