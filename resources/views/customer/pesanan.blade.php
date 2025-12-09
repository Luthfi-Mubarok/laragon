@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="text-center mb-4">🧾 Riwayat Pesanan</h2>

    @if($pesanan->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tiket</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanan as $p)
                    <tr>
                        <td>{{ $p->tiket->nama }}</td>
                        <td>{{ $p->tiket->tujuan }}</td>
                        <td>{{ $p->tiket->tanggal }}</td>
                        <td>Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning text-center">
            Belum ada pesanan.
        </div>
    @endif

</div>
@endsection
