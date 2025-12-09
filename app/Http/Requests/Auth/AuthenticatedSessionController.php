<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // --- START PERUBAHAN UTAMA: Logic Redirect Berdasarkan Role ---
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Redirect Admin ke Admin Dashboard
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } else {
            // Redirect Pelanggan (atau lainnya) ke halaman utama (Frontend)
            return redirect()->intended(route('home', absolute: false));
        }
        // --- END PERUBAHAN UTAMA ---
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}