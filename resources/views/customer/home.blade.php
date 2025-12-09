@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4">✈️ Daftar Tiket Pesawat</h2>

    <div class="row">
        @foreach($tikets as $tiket)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>{{ $tiket->nama }}</h5>
                        <p><strong>Tujuan:</strong> {{ $tiket->tujuan }}</p>
                        <p><strong>Tanggal:</strong> {{ $tiket->tanggal }}</p>
                        <p><strong>Harga:</strong> Rp {{ number_format($tiket->harga,0,',','.') }}</p>

                        <a href="{{ route('customer.tiket.show', $tiket->id) }}" class="btn btn-primary w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
