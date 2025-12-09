@extends('layouts.admin')

@section('content')
<h3 class="mb-4">Edit Tiket</h3>

<form action="{{ route('admin.tiket.update', $t->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- reuse same fields as create, prefill with $t->... --}}
    <div class="mb-3">
        <label class="form-label">Nama Tiket</label>
        <input type="text" name="nama" class="form-control" required value="{{ old('nama', $t->nama) }}">
    </div>

    {{-- ... other fields similar to create ... --}}

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="tersedia" {{ $t->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="siap_terbang" {{ $t->status == 'siap_terbang' ? 'selected' : '' }}>Siap Terbang</option>
            <option value="sampai_tujuan" {{ $t->status == 'sampai_tujuan' ? 'selected' : '' }}>Sampai Tujuan</option>
            <option value="maintenance" {{ $t->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.tiket.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
