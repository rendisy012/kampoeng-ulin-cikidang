<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Cek apakah status akun aktif
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        // Cek apakah role user ada dalam daftar role yang dizinkan
        if (in_array($user->role->name, $roles)) {
            return $next($request);
        }

        // Jika tidak berhak, kembalikan response 403 Forbidden
        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}