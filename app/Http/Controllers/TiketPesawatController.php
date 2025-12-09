<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TiketPesawat;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index()
    {
        $data = TiketPesawat::latest()->paginate(10);
        return view('admin.tiket.index', compact('data'));
    }

    public function create()
{
    return view('admin.tiket.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'tujuan' => 'required',
        'tanggal' => 'required',
        'jam_berangkat' => 'required',
        'durasi' => 'required',
        'gate' => 'required',
        'harga' => 'required|numeric',
    ]);

    Tiket::create($request->all());

    return redirect()->route('admin.tiket.index')->with('success', 'Tiket berhasil ditambahkan');
}


    public function edit($id)
    {
        $tiket = TiketPesawat::findOrFail($id);
        return view('admin.tiket.edit', compact('tiket'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'tujuan' => 'required',
            'tanggal' => 'required',
            'harga' => 'required|numeric',
        ]);

        $tiket = TiketPesawat::findOrFail($id);
        $tiket->update($request->all());

        return redirect()->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil diupdate!');
    }

    public function destroy($id)
    {
        TiketPesawat::destroy($id);

        return redirect()->route('admin.tiket.index')
            ->with('success', 'Tiket berhasil dihapus!');
    }
}
