@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    <h3>Ubah Status Pesawat</h3>

    <form action="{{ route('admin.tiket.status.update', $tiket->id) }}" method="POST">
        @csrf

        <label class="form-label">Status Saat Ini</label>
        <p style="font-size: 1.4rem;">
            {{ $tiket->status_icon['icon'] }}
            <strong>{{ ucfirst(str_replace('_', ' ', $tiket->status)) }}</strong>
        </p>

        <label class="form-label">Pilih Status Baru</label>
        <select name="status" class="form-select" required>
            <option value="tersedia">🟢 Tersedia</option>
            <option value="siap_terbang">🟡 Siap Terbang</option>
            <option value="sampai_tujuan">🔵 Sampai Tujuan</option>
            <option value="maintenance">🔴 Maintenance</option>
        </select>

        <button class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('admin.tiket.index') }}" class="btn btn-secondary mt-3">Kembali</a>
    </form>

</div>
@endsection
