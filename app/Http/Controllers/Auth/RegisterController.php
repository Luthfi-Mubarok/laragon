<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    // =========================
    // TAMPILKAN FORM REGISTER
    // =========================
    public function show()
    {
        return view('auth.register');
    }

    // =========================
    // PROSES REGISTER (DEBUG)
    // =========================
    public function register(Request $request)
    {
        // 🔥 DEBUG PALING PENTING
        // Kalau ini TIDAK MUNCUL → route / form bermasalah
        dd('MASUK REGISTER', $request->all());

        /*
        // =========================
        // VALIDASI
        // =========================
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // =========================
        // SIMPAN KE DATABASE
        // =========================
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // WAJIB HASH
            'role'     => 'pelanggan',
            'status'   => 'aktif',
        ]);

        // =========================
        // AUTO LOGIN
        // =========================
        Auth::login($user);

        return redirect()->route('customer.home');
        */
    }
}
