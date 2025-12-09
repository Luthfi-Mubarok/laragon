<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('flight')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $flights = Flight::all();
        return view('bookings.create', compact('flights'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'user_name' => 'required',
            'user_email' => 'required|email',
            'total_price' => 'required|numeric',
        ]);

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking successful!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted.');
    }
}
