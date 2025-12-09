@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Edit Tiket</h3>

    <form action="{{ route('admin.tiket.update', $tiket->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6">
                <label class="form-label">Nama Tiket</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama', $tiket->nama) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tujuan</label>
                <input type="text" name="tujuan" class="form-control"
                       value="{{ old('tujuan', $tiket->tujuan) }}" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', $tiket->tanggal) }}" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Jam Berangkat</label>
                <input type="time" name="jam_berangkat" class="form-control"
                       value="{{ old('jam_berangkat', $tiket->jam_berangkat) }}" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Durasi (menit)</label>
                <input type="number" name="durasi" class="form-control"
                       value="{{ old('durasi', $tiket->durasi) }}" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Gate</label>
                <input type="text" name="gate" class="form-control"
                       value="{{ old('gate', $tiket->gate) }}" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                       value="{{ old('harga', $tiket->harga) }}" required>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Maskapai</label>
                <select class="form-select" name="maskapai_id" required>
                    <option value="">-- Pilih Maskapai --</option>
                    @foreach ($maskapai as $m)
                        <option value="{{ $m->id }}"
                            {{ $tiket->maskapai_id == $m->id ? 'selected' : '' }}>
                            {{ $m->icon }} {{ $m->nama }} ({{ $m->kode }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Bandara</label>
                <select class="form-select" name="bandara_id" required>
                    <option value="">-- Pilih Bandara --</option>
                    @foreach ($bandara as $b)
                        <option value="{{ $b->id }}"
                            {{ $tiket->bandara_id == $b->id ? 'selected' : '' }}>
                            {{ $b->nama }} - {{ $b->kota }} ({{ $b->kode }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12 mt-3">
                <label class="form-label">Status Pesawat</label>
                <input type="text" class="form-control bg-light" value="{{ $tiket->status }}" disabled>
                <small class="text-muted">Status tidak bisa diubah di sini (nanti lewat tombol update status).</small>
            </div>

            <div class="col-md-12 mt-4">
                <button type="submit" class="btn btn-primary">Update Tiket</button>
                <a href="{{ route('admin.tiket.index') }}" class="btn btn-secondary">Kembali</a>
            </div>

        </div>
    </form>
</div>
@endsection
