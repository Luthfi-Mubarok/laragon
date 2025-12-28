<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class PaymentController extends Controller
{
    /**
     * PAYMENT DUMMY (MIDTRANS STYLE)
     */
    public function pay(Request $request)
    {
        // validasi input
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        // ambil data booking
        $booking = Booking::findOrFail($request->booking_id);

        // ===============================
        // SIMULASI PAYMENT SUCCESS
        // ===============================
        $booking->update([
            'status' => 'PAID',
            'paid_at' => now(),
            'payment_method' => 'MIDTRANS-DUMMY',
            'transaction_id' => 'TRX-' . time(),
        ]);

        // redirect ke e-ticket customer
        return redirect()
            ->route('customer.eticket', $booking->id)
            ->with('success', 'Pembayaran berhasil 🎉 E-ticket siap diunduh.');
    }
}
