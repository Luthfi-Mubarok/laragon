<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tiket;
use App\Models\Pesanan;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalTiket   = Tiket::count();
        $totalPesanan = Pesanan::count();
        $totalUser    = User::count();

        $flightBoard = Tiket::with(['maskapai', 'bandara'])
            ->orderBy('tanggal')
            ->orderBy('jam_berangkat')
            ->get();

        return view('admin.dashboard', compact(
            'totalTiket',
            'totalPesanan',
            'totalUser',
            'flightBoard'
        ));
    }
}
