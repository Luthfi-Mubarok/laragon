<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TiketPesawat;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalTiket' => TiketPesawat::count(),
            'tiketBaru' => TiketPesawat::latest()->take(5)->get(),
        ]);
    }
}
