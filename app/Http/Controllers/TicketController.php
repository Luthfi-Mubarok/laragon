<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TiketPesawat;

class TicketController extends Controller
{
    public function search(Request $request)
    {
        // Validasi input
        $request->validate([
            'from'    => 'required',
            'to'      => 'required',
            'tanggal' => 'required|date',
        ]);

        $tanggal = $request->tanggal;

        // Query tiket
        $tickets = TiketPesawat::where('nama', 'like', "%{$request->from}%")
            ->where('tujuan', 'like', "%{$request->to}%")
            ->whereDate('tanggal', $tanggal)
            ->orderBy('harga')
            ->get();

        // Generate tanggal -2 sampai +2
        $dates = [];
        for ($i = -2; $i <= 2; $i++) {
            $dates[] = date('Y-m-d', strtotime("$tanggal $i day"));
        }

        return view('tickets.traveloka-result', [
            'tickets'      => $tickets,
            'from'         => $request->from,
            'to'           => $request->to,
            'selectedDate' => $tanggal,
            'dates'        => $dates,
        ]);
    }
}
