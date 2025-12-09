<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string $role The required role (e.g., 'admin', 'user')
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login
            return redirect('/login');
        }

        // 2. Cek role pengguna yang sedang login
        $user = Auth::user();

        // 3. Bandingkan role pengguna dengan role yang disyaratkan di route
        // Catatan: Role di database harus cocok persis (misalnya: 'admin' vs 'admin')
        if ($user->role === $role) {
            // Jika role cocok, izinkan request untuk dilanjutkan
            return $next($request);
        }

        // 4. Jika role tidak cocok (misalnya user biasa mencoba akses admin)
        // Hentikan request dan kembalikan error 403.
        abort(403, 'User does not have the right roles.');
    }
}