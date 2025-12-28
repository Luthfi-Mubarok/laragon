<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;

class FlightController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LANDING PAGE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        return view('home');
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH FLIGHT (AJAX + NORMAL)
    |--------------------------------------------------------------------------
    */
    public function search(Request $request)
    {
        $query = Flight::query();

        // Filter asal
        if ($request->filled('from')) {
            $query->where('dari', $request->from);
        }

        // Filter tujuan
        if ($request->filled('to')) {
            $query->where('tujuan', $request->to);
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('tanggal', $request->date);
        }

        // Sorting
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'harga_asc':
                    $query->orderBy('harga', 'asc');
                    break;
                case 'harga_desc':
                    $query->orderBy('harga', 'desc');
                    break;
                case 'jam_asc':
                    $query->orderBy('jam_berangkat', 'asc');
                    break;
                case 'jam_desc':
                    $query->orderBy('jam_berangkat', 'desc');
                    break;
            }
        } else {
            $query->orderBy('jam_berangkat', 'asc');
        }

        // Pagination
        $flights = $query->paginate(5)->withQueryString();

        // AJAX request → return partial
        if ($request->ajax()) {
            return view('partials.flight-list', compact('flights'))->render();
        }

        // Normal request
        return view('search', compact('flights'));
    }

    /*
    |--------------------------------------------------------------------------
    | BOOKING PAGE
    |--------------------------------------------------------------------------
    */
    public function booking($id)
    {
        $flight = Flight::findOrFail($id);
        return view('booking', compact('flight'));
    }
}
