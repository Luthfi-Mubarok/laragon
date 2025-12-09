<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        // Jika kamu punya data tambahan untuk dashboard, kirim di sini
        return view('admin.dashboard', [
            'title' => 'Dashboard Admin',
            'subtitle' => 'Selamat datang di halaman admin!',
        ]);
    }
}
