<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Ticket PDF</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .box { border:1px solid #ddd; padding:20px; border-radius:10px; }
        .header { font-size:20px; font-weight: bold; }
        .info p { margin:3px 0; }
    </style>
</head>
<body>

<div class="box">
    <div class="header">E-TICKET — {{ $pesanan->kode_booking }}</div>
    <hr>

    <div class="info">
        <p><b>Penumpang:</b> {{ $pesanan->nama_penumpang }}</p>
        <p><b>NIK:</b> {{ $pesanan->nik }}</p>
        <p><b>Maskapai:</b> {{ $pesanan->tiket->maskapai->nama }}</p>
        <p><b>Tujuan:</b> {{ $pesanan->tiket->tujuan }}</p>
        <p><b>Tanggal:</b> {{ $pesanan->tiket->tanggal }}</p>
        <p><b>Jam Berangkat:</b> {{ $pesanan->tiket->jam_berangkat }}</p>
        <p><b>Gate:</b> {{ $pesanan->tiket->gate }}</p>
    </div>

    <div style="text-align:center; margin-top:20px;">
        {!! $qr !!}
        <p>Scan untuk verifikasi tiket</p>
    </div>
</div>

</body>
</html>
