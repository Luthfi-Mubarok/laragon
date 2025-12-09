@extends('layouts.customer')

@section('content')
<style>
    .ticket-box {
        max-width: 600px;
        margin: auto;
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        font-family: Arial, sans-serif;
    }
    .title { font-size: 22px; font-weight: bold; }
    .info p { margin: 4px 0; font-size: 15px; }
    .qr-box { text-align:center; margin-top:20px; }
</style>

<div class="ticket-box">
    <div class="title">E-TICKET — {{ $pesanan->kode_booking }}</div>
    <hr>

    <div class="info">
        <p><b>Penumpang:</b> {{ $pesanan->nama_penumpang }}</p>
        <p><b>NIK:</b> {{ $pesanan->nik }}</p>
        <p><b>Maskapai:</b> {{ $pesanan->tiket->maskapai->nama }}</p>
        <p><b>Tujuan:</b> {{ $pesanan->tiket->tujuan }}</p>
        <p><b>Tanggal:</b> {{ $pesanan->tiket->tanggal }}</p>
        <p><b>Jam Berangkat:</b> {{ $pesanan->tiket->jam_berangkat }}</p>
        <p><b>Gate:</b> {{ $pesanan->tiket->gate }}</p>
        <p><b>Status:</b> Sudah Dibayar</p>
    </div>

    <div class="qr-box">
        {!! $qr !!}
        <p>Scan untuk verifikasi tiket</p>
    </div>

    <a href="{{ route('customer.eticket.download', $pesanan->id) }}" class="btn btn-primary w-100 mt-3">
        Download PDF
    </a>
</div>
@endsection
