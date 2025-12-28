<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Maskapai;
use App\Models\Bandara;
use App\Models\Tiket;

class TiketController extends Controller
{
    // ====================================
    // LIST TIKET
    // ====================================
    public function index()
    {
        $data = Tiket::latest()->paginate(10);
        return view('admin.tiket.index', compact('data'));
    }

    // ====================================
    // TAMBAH TIKET
    // ====================================
    public function create()
    {
        $maskapai = Maskapai::all();
        $bandara  = Bandara::all();

        return view('admin.tiket.create', compact('maskapai', 'bandara'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string',
            'tujuan'        => 'required|string',
            'tanggal'       => 'required|date',
            'jam_berangkat' => 'required',
            'durasi'        => 'required|integer',
            'gate'          => 'required|string',
            'harga'         => 'required|numeric',
            'maskapai_id'   => 'required|integer',
            'bandara_id'    => 'required|integer',
        ]);

        Tiket::create([
            'nama'          => $request->nama,
            'tujuan'        => $request->tujuan,
            'tanggal'       => $request->tanggal,
            'jam_berangkat' => $request->jam_berangkat,
            'durasi'        => $request->durasi,
            'gate'          => $request->gate,
            'harga'         => $request->harga,
            'maskapai_id'   => $request->maskapai_id,
            'bandara_id'    => $request->bandara_id,
            'kode_booking'  => 'KB-' . strtoupper(Str::random(6)),
            'status'        => 'tersedia',
        ]);

        return redirect()->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil ditambahkan');
    }

    // ====================================
    // EDIT TIKET
    // ====================================
    public function edit($id)
    {
        $tiket    = Tiket::findOrFail($id);
        $maskapai = Maskapai::all();
        $bandara  = Bandara::all();

        return view('admin.tiket.edit', compact('tiket', 'maskapai', 'bandara'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'          => 'required|string',
            'tujuan'        => 'required|string',
            'tanggal'       => 'required|date',
            'jam_berangkat' => 'required',
            'durasi'        => 'required|integer',
            'gate'          => 'required|string',
            'harga'         => 'required|numeric',
            'maskapai_id'   => 'required|integer',
            'bandara_id'    => 'required|integer',
        ]);

        $tiket = Tiket::findOrFail($id);

        $tiket->update([
            'nama'          => $request->nama,
            'tujuan'        => $request->tujuan,
            'tanggal'       => $request->tanggal,
            'jam_berangkat' => $request->jam_berangkat,
            'durasi'        => $request->durasi,
            'gate'          => $request->gate,
            'harga'         => $request->harga,
            'maskapai_id'   => $request->maskapai_id,
            'bandara_id'    => $request->bandara_id,
        ]);

        return redirect()->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil diperbarui');
    }

    // ====================================
    // HAPUS TIKET
    // ====================================
    public function destroy($id)
    {
        Tiket::destroy($id);

        return redirect()->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil dihapus');
    }

    // ====================================
    // UBAH STATUS TIKET
    // ====================================
    public function status($id)
    {
        $tiket = Tiket::findOrFail($id);
        return view('admin.tiket.status', compact('tiket'));
    }

    public function statusUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:tersedia,siap_terbang,sampai_tujuan,maintenance',
        ]);

        $tiket = Tiket::findOrFail($id);
        $tiket->update(['status' => $request->status]);

        return redirect()->route('admin.tiket.index')
            ->with('success', 'Status tiket berhasil diperbarui');
    }
}
