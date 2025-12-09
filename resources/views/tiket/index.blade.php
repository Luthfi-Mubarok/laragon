@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Tiket</h3>
    <a class="btn btn-primary" href="{{ route('admin.tiket.create') }}">+ Tambah Tiket</a>
</div>

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Jam Berangkat</th>
            <th>Durasi (menit)</th>
            <th>Gate</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tiket as $t)
        <tr>
            <td>{{ $t->nama }}</td>
            <td>{{ $t->tujuan }}</td>
            <td>{{ $t->tanggal?->format('Y-m-d') }}</td>
            <td>{{ $t->jam_berangkat }}</td>
            <td>{{ $t->durasi }}</td>
            <td>{{ $t->gate }}</td>
            <td>{{ number_format($t->harga) }}</td>
            <td class="text-center">
                @if($t->status == 'sampai_tujuan')
                    <span title="Sudah sampai" style="color:red;font-size:18px;">🔴</span>
                @elseif($t->status == 'siap_terbang')
                    <span title="Siap terbang" style="color:orange;font-size:18px;">🟠</span>
                @elseif($t->status == 'maintenance')
                    <span title="Maintenance" style="color:blue;font-size:18px;">🔵</span>
                @else
                    <span title="Tersedia" style="color:green;font-size:18px;">🟢</span>
                @endif
                <div style="font-size:12px;">{{ $t->status }}</div>
            </td>
            <td>
                <a href="{{ route('admin.tiket.edit', $t->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form method="POST" action="{{ route('admin.tiket.destroy', $t->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus tiket?')">Hapus</button>
                </form>

                <!-- tombol ganti status -->
                <form method="POST" action="{{ route('admin.tiket.updateStatus', $t->id) }}" style="display:inline;">
                    @csrf
                    <button class="btn btn-sm btn-info" onclick="return confirm('Ganti status tiket?')">Ganti Status</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $tiket->links() }}
@endsection
