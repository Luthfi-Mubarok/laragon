<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;

class FlightController extends Controller
{
    // 🛫 Menampilkan semua data penerbangan
    public function index()
    {
        $tiket = Flight::all();
        return view('tiket.index', compact('tiket'));
    }

    // ➕ Form Tambah Data
    public function create()
    {
        return view('tiket.create');
    }

    // 💾 Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'flight_number' => 'required',
            'airline' => 'required',
            'origin' => 'required',
            'destination' => 'required',
            'departure_time' => 'required',
            'arrival_time' => 'required',
            'price' => 'required|numeric',
        ]);

        Flight::create($request->all());
        return redirect()->route('tiket.index')->with('success', '✅ Data penerbangan berhasil ditambahkan!');
    }

    // ✏️ Form Edit
    public function edit($id)
    {
        $flight = Flight::findOrFail($id);
        return view('tiket.edit', compact('flight'));
    }

    // 🔄 Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'flight_number' => 'required',
            'airline' => 'required',
            'origin' => 'required',
            'destination' => 'required',
            'departure_time' => 'required',
            'arrival_time' => 'required',
            'price' => 'required|numeric',
        ]);

        $flight = Flight::findOrFail($id);
        $flight->update($request->all());

        return redirect()->route('tiket.index')->with('success', '✈️ Data penerbangan berhasil diperbarui!');
    }

    // 🗑️ Hapus Data
    public function destroy($id)
    {
        Flight::destroy($id);
        return redirect()->route('tiket.index')->with('success', '🗑️ Data penerbangan berhasil dihapus!');
    }
}
