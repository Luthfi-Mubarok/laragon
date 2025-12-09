@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>{{ $tiket->nama }}</h3>

    <p><strong>Tujuan:</strong> {{ $tiket->tujuan }}</p>
    <p><strong>Tanggal:</strong> {{ $tiket->tanggal }}</p>
    <p><strong>Harga:</strong> Rp {{ number_format($tiket->harga,0,',','.') }}</p>

    <form action="{{ route('customer.tiket.pesan', $tiket->id) }}" method="POST">
        @csrf
        <button class="btn btn-success">Pesan Sekarang</button>
    </form>

    <a href="{{ route('customer.home') }}" class="btn btn-secondary mt-3">Kembali</a>

</div>
@endsection
