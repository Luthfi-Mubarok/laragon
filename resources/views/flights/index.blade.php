<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Flight; // Import Model Flight

class FlightController extends Controller
{
    /**
     * Menampilkan daftar semua jadwal penerbangan. (READ/INDEX)
     * Hanya bisa diakses oleh Admin.
     */
    public function index()
    {
        // Ambil semua data penerbangan dari database, diurutkan berdasarkan waktu berangkat terbaru
        $flights = Flight::orderBy('departure_time', 'desc')->get();
        
        // Arahkan ke view index, kirim data $flights
        return view('admin.flights.index', compact('flights'));
    }

    /**
     * Menampilkan formulir untuk membuat jadwal penerbangan baru. (CREATE)
     * Hanya bisa diakses oleh Admin.
     */
    public function create()
    {
        return view('admin.flights.create');
    }

    /**
     * Menyimpan jadwal penerbangan baru ke database. (STORE)
     * Hanya bisa diakses oleh Admin.
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $validatedData = $request->validate([
            'flight_number' => 'required|unique:flights|max:20',
            'origin_city' => 'required|string|max:100',
            'destination_city' => 'required|string|max:100',
            'departure_time' => 'required|date|after:now', // Harus di masa depan
            'arrival_time' => 'required|date|after:departure_time', // Harus setelah waktu berangkat
            'total_seats' => 'required|integer|min:10',
            'price' => 'required|numeric|min:100000',
        ]);

        // 2. Set kursi tersedia sama dengan total kursi saat penerbangan dibuat
        $validatedData['available_seats'] = $validatedData['total_seats'];
        
        // 3. Simpan data ke database
        Flight::create($validatedData);
        
        // 4. Redirect kembali dengan pesan sukses
        return redirect()->route('flights.index')->with('success', 'Jadwal Penerbangan berhasil ditambahkan.');
    }

    // Method Edit, Update, dan Destroy akan kita buat belakangan.
}