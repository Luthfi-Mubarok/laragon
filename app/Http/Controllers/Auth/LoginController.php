<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // tampilkan form login
    public function show()
    {
        return view('auth.login');
    }

    // proses login
    public function login(Request $request)
    {
        // VALIDASI
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // CEK LOGIN
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // 🔥 ARAHKAN KE HALAMAN CUSTOMER
            return redirect()->route('customer.home');
        }

        // JIKA GAGAL
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->withInput();
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
