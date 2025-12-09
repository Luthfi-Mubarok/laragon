@extends('layouts.admin')

@section('content')
<h3 class="mb-4">Tambah Tiket Baru</h3>

<form action="{{ route('admin.tiket.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Tiket</label>
        <input type="text" name="nama" class="form-control" required value="{{ old('nama') }}">
        @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tujuan</label>
        <input type="text" name="tujuan" class="form-control" required value="{{ old('tujuan') }}">
        @error('tujuan') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Tanggal Penerbangan</label>
        <input type="date" name="tanggal" class="form-control" required value="{{ old('tanggal') }}">
        @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Jam Berangkat</label>
        <input type="time" name="jam_berangkat" class="form-control" value="{{ old('jam_berangkat') }}">
        @error('jam_berangkat') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Durasi (menit)</label>
        <input type="number" name="durasi" class="form-control" value="{{ old('durasi') }}">
        @error('durasi') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Gate</label>
        <input type="text" name="gate" class="form-control" value="{{ old('gate') }}">
        @error('gate') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kode Booking</label>
        <input type="text" name="kode_booking" class="form-control" value="{{ old('kode_booking') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" required value="{{ old('harga') }}">
        @error('harga') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="tersedia">Tersedia</option>
            <option value="siap_terbang">Siap Terbang</option>
            <option value="sampai_tujuan">Sampai Tujuan</option>
            <option value="maintenance">Maintenance</option>
        </select>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.tiket.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
