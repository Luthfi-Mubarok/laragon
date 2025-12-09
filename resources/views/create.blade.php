@extends('layouts.admin')

@section('content')
<h2>Tambah Tiket</h2>
<form action="{{ route('admin.tiket.store') }}" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama Tiket" value="{{ old('nama') }}" required><br><br>
    <input type="text" name="tujuan" placeholder="Tujuan" value="{{ old('tujuan') }}" required><br><br>
    <input type="number" name="harga" placeholder="Harga" value="{{ old('harga') }}" required><br><br>
    <input type="number" name="stok" placeholder="Stok" value="{{ old('stok') }}" required><br><br>

    <select name="maskapai_id" required>
        @foreach(\App\Models\Maskapai::all() as $maskapai)
            <option value="{{ $maskapai->id }}">{{ $maskapai->nama }}</option>
        @endforeach
    </select><br><br>

    <select name="bandara_id" required>
        @foreach(\App\Models\Bandara::all() as $bandara)
            <option value="{{ $bandara->id }}">{{ $bandara->nama }}</option>
        @endforeach
    </select><br><br>

    <button type="submit">Simpan</button>
</form>
@endsection
