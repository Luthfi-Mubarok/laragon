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
        @foreach ($data as $t)
        <tr>
            <td>{{ $t->nama }}</td>
            <td>{{ $t->tujuan }}</td>
            <td>{{ optional($t->tanggal)->format('Y-m-d') }}</td>
            <td>{{ $t->jam_berangkat }}</td>
            <td>{{ $t->durasi }}</td>
            <td>{{ $t->gate }}</td>
            <td>{{ number_format($t->harga) }}</td>

            <td>
                @php
                    $status = $t->computed_status ?? $t->status; 
                    $icon   = $t->status_icon['icon'] ?? '✈️';
                    $color  = $t->status_icon['color'] ?? 'green';
                @endphp

                <span title="{{ $status }}" style="color: {{ $color }}; font-size: 1.2rem;">
                    {{ $icon }}
                </span>

                <small class="ms-1">
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </small>
            </td>

            <td>
                <a href="{{ route('admin.tiket.edit', $t->id) }}" class="btn btn-sm btn-warning">
                    Edit
                </a>

                <a href="{{ route('admin.tiket.status', $t->id) }}" class="btn btn-sm btn-info">
                    Ubah Status
                </a>

                <form 
                    action="{{ route('admin.tiket.destroy', $t->id) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus tiket?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-3">
    {{ $data->links() }}
</div>

@endsection
