<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Contracts\Auth\PasswordBroker;

class AuthController extends Controller
{
    // Tampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Mengirim email reset password asli lewat Laravel Broker
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    // 🌟 Proses Eksekusi Reset Password Baru
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        // Menggunakan perbandingan string langsung agar bebas dari error Intelephense
        return $status === 'passwords.reset'
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // Proses Login & Redirect Berdasarkan Role
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        // Menggunakan Auth::guard()->attempt() agar Intelephense membacanya dengan benar
        if (Auth::guard()->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda tidak aktif.']);
            }

            // Redirect otomatis disesuaikan ke satu panel admin terpusat (mendukung nama role lama maupun baru)
            return match ($user->role->name) {
                'admin', 'admin_web', 'admin_villa', 'admin_resto' => redirect()->route('admin.dashboard'), 
                default => redirect()->route('user.profile'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Tampilkan Form Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses Register User Baru
    public function register(Request $request)
    {
        // Validasi ketat sesuai permintaan
        $request->validate([
            'name' => [
            'required', 
            'string', 
            'min:5', 
            'max:10',
            'regex:/^[a-zA-Z\s]+$/', 
            'unique:users,name'
            ],
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255', 
                'unique:users,email', 
                'regex:/^[a-z0-9._%+-]+@gmail\.com$/'
            ],
            'phone_number' => [
                'required', 
                'string', 
                'regex:/^[0-9]{11,12}$/'
            ],
            'password' => [
                'required', 
                'string', 
                'min:8', 
                'confirmed'
            ],
        ], [
            // Pesan error
            'name.min' => 'Username minimal harus terdiri dari 5 karakter.',
            'name.max' => 'Username maksimal hanya boleh 10 karakter.',
            'name.regex' => 'Username hanya boleh berisi huruf dan spasi (tanpa angka atau simbol khusus).',
            'name.unique' => 'Username ini sudah digunakan oleh akun lain.',
            
            'email.required' => 'Kolom email wajib diisi.',
            'email.email' => 'Format email tidak valid. Gunakan email yang benar.',
            'email.regex' => 'Format email harus menggunakan huruf kecil dan wajib berakhiran @gmail.com (contoh: rendis012@gmail.com).',
            'email.unique' => 'Email ini sudah terdaftar di sistem.',
            
            'phone_number.required' => 'Kolom nomor telepon wajib diisi.',
            'phone_number.regex' => 'Nomor HP/WA harus berupa angka dan wajib memiliki panjang 11 hingga 12 digit.',
            
            'password.required' => 'Kolom password wajib diisi.',
            'password.min' => 'Password minimal harus terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $userRole = Role::where('name', 'user')->first();

        // Cek jika role 'user' belum ada di database
        if (!$userRole) {
            return back()->withErrors(['email' => 'Konfigurasi role default belum tersedia. Hubungi admin.']);
        }

        // Simpan data user baru ke database (email dipaksa lowercase)
        $user = User::create([
            'role_id' => $userRole->id,
            'name' => $request->name,
            'email' => strtolower($request->email),
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        // Diarahkan otomatis ke halaman login dengan membawa pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login menggunakan akun Anda.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}