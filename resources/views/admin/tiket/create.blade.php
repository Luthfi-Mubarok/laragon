@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h3>Tambah Tiket Baru</h3>

    <form action="{{ route('admin.tiket.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-md-6">
                <label class="form-label">Nama Tiket</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tujuan</label>
                <input type="text" name="tujuan" class="form-control" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Jam Berangkat</label>
                <input type="time" name="jam_berangkat" class="form-control" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Durasi (menit)</label>
                <input type="number" name="durasi" class="form-control" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Gate</label>
                <input type="text" name="gate" class="form-control" required>
            </div>

            <div class="col-md-4 mt-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Maskapai</label>
                <select name="maskapai_id" class="form-select" required>
                    <option value="">-- Pilih Maskapai --</option>
                    @foreach ($maskapai as $m)
                        <option value="{{ $m->id }}">
                            {{ $m->icon }} {{ $m->nama }} ({{ $m->kode }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mt-3">
                <label class="form-label">Bandara</label>
                <select name="bandara_id" class="form-select" required>
                    <option value="">-- Pilih Bandara --</option>
                    @foreach ($bandara as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->nama }} - {{ $b->kota }} ({{ $b->kode }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-12 mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.tiket.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </div>

    </form>
</div>
@endsection
