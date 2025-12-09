<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tiket;
use App\Models\Pesanan;

class CustomerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN HOME CUSTOMER
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $tiket = Tiket::with(['maskapai'])
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('customer.home', compact('tiket'));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN DETAIL TIKET
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $tiket = Tiket::with(['maskapai', 'bandara'])
            ->findOrFail($id);

        return view('customer.show', compact('tiket'));
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES PESAN TIKET (LAMA — MASIH BOLEH DIPAKAI)
    |--------------------------------------------------------------------------
    */
    public function pesan(Request $request, $id)
    {
        $tiket = Tiket::findOrFail($id);

        Pesanan::create([
            'user_id'      => auth()->id(),
            'tiket_id'     => $tiket->id,
            'kode_booking' => $tiket->kode_booking,
            'status'       => 'belum_bayar',
        ]);

        return redirect()->route('customer.pesanan')
            ->with('success', 'Tiket berhasil dipesan!');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PESANAN CUSTOMER
    |--------------------------------------------------------------------------
    */
    public function pesanan()
    {
        $pesanan = Pesanan::where('user_id', auth()->id())
            ->with('tiket', 'tiket.maskapai')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.pesanan', compact('pesanan'));
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN CHECKOUT (TRAVELOKA STYLE)
    |--------------------------------------------------------------------------
    */
    public function checkout($id)
    {
        $tiket = Tiket::with('maskapai')->findOrFail($id);

        return view('customer.checkout', compact('tiket'));
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES CHECKOUT (SIMPAN PESANAN)
    |--------------------------------------------------------------------------
    */
    public function checkoutProcess(Request $req, $id)
    {
        $req->validate([
            'nama_penumpang' => 'required|string',
            'nik'            => 'required|string|min:8',
            'metode'         => 'required|string',
        ]);

        $tiket = Tiket::findOrFail($id);

        Pesanan::create([
            'user_id'        => auth()->id(),
            'tiket_id'       => $id,
            'kode_booking'   => $tiket->kode_booking,
            'nama_penumpang' => $req->nama_penumpang,
            'nik'            => $req->nik,
            'metode'         => $req->metode,
            'status'         => 'menunggu_pembayaran',
        ]);

        return redirect()->route('customer.pesanan')
            ->with('success', 'Checkout berhasil! Silakan lakukan pembayaran.');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN SEARCH PAGE (FORM CARI TIKET)
    |--------------------------------------------------------------------------
    */
    public function searchPage()
    {
        return view('customer.search', [
            'result' => null,
            'req' => null
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES PENCARIAN TIKET
    |--------------------------------------------------------------------------
    */
    public function search(Request $req)
    {
        $req->validate([
            'tujuan'  => 'required|string',
            'tanggal' => 'required|date',
        ]);

        $data = Tiket::with(['maskapai'])
            ->where('tujuan', 'like', "%{$req->tujuan}%")
            ->where('tanggal', $req->tanggal)
            ->orderBy('jam_berangkat', 'asc')
            ->get();

        return view('customer.search', [
            'result' => $data,
            'req'    => $req
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN E-TICKET (VIEW TRAVELOKA)
    |--------------------------------------------------------------------------
    */
    public function eTicket($id)
    {
        $pesanan = Pesanan::with(['tiket.maskapai'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // Generate QR (isi QR adalah kode booking)
        $qr = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)
            ->generate($pesanan->kode_booking);

        return view('customer.eticket', compact('pesanan', 'qr'));
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD E-TICKET (PDF + QR)
    |--------------------------------------------------------------------------
    */
    public function downloadEticket($id)
    {
        $pesanan = Pesanan::with(['tiket.maskapai'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $qr = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)
            ->generate($pesanan->kode_booking);

        // Render view ke PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('customer.eticket_pdf', [
            'pesanan' => $pesanan,
            'qr' => $qr
        ]);

        return $pdf->download('E-Ticket_'.$pesanan->kode_booking.'.pdf');
    }
}