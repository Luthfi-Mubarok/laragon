<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /**
     * List semua booking (admin / dashboard)
     */
    public function index()
    {
        $bookings = Booking::with(['flight', 'user'])->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Form booking manual (admin)
     */
    public function create()
    {
        $flights = Flight::all();
        return view('bookings.create', compact('flights'));
    }

    /**
     * Simpan booking manual (admin / tanpa payment)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_id'   => 'required|exists:flights,id',
            'user_name'   => 'required|string',
            'user_email'  => 'required|email',
            'total_price' => 'required|numeric',
        ]);

        Booking::create([
            'flight_id'   => $validated['flight_id'],
            'user_name'   => $validated['user_name'],
            'user_email'  => $validated['user_email'],
            'total_price' => $validated['total_price'],
            'status'      => 'paid', // booking manual dianggap lunas
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat.');
    }

    /**
     * Booking dari customer (login)
     */
    public function storeFromFlight($flightId)
    {
        $flight = Flight::findOrFail($flightId);

        $booking = Booking::create([
            'user_id'     => auth()->id(),
            'flight_id'   => $flight->id,
            'total_price' => $flight->price,
            'status'      => 'pending',
        ]);

        return redirect()->route('payment.show', $booking->id);
    }

    /**
     * Download E-Ticket PDF
     */
    public function downloadEticket($id)
    {
        $booking = Booking::with(['flight', 'user'])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.eticket', compact('booking'));

        return $pdf->download(
            'E-Ticket-' . $booking->booking_code . '.pdf'
        );
    }

    /**
     * Hapus booking
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dihapus.');
    }
}
