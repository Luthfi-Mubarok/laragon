@extends('layouts.admin')

@section('content')

<style>
    body {
        background: #0d0f1a;
        font-family: 'Courier New', monospace;
    }

    .board-container {
        background: #111522;
        padding: 25px;
        border-radius: 14px;
        color: #fff;
        box-shadow: 0 0 25px rgba(0,0,0,0.6);
    }

    .board-title {
        text-align: center;
        color: #3cbaff;
        font-size: 2rem;
        margin-bottom: 20px;
        text-transform: uppercase;
        font-weight: bold;
        letter-spacing: 2px;
    }

    /* =============== SPLIT-FLAP =============== */
    .flip-board {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
    }

    .flip-board th {
        background: #1b2033;
        padding: 14px;
        font-size: 1rem;
        letter-spacing: 2px;
        border-bottom: 2px solid #2b314d;
        text-align: left;
    }

    .flip-board td {
        padding: 12px;
        border-bottom: 1px solid #2b314d;
        font-size: 1.2rem;
        position: relative;
    }

    .flip {
        display: inline-block;
        background: #0b0e18;
        padding: 5px 8px;
        border-radius: 4px;
        min-width: 22px;
        text-align: center;
        position: relative;
        overflow: hidden;
        color: #00eaff;
        border: 1px solid #1a2137;
    }

    .flip.animate {
        animation: flap 0.35s ease-in-out;
    }

    @keyframes flap {
        0%   { transform: rotateX(0deg); }
        50%  { transform: rotateX(-90deg); }
        100% { transform: rotateX(0deg); }
    }

    .status-icon {
        font-size: 1.4rem;
    }

    .blink {
        animation: blink 1s infinite;
    }

    @keyframes blink {
        50% { opacity: 0.3; }
    }

</style>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center bg-dark text-white">
            <h4>Total Tiket</h4>
            <h2>{{ $totalTiket }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center bg-dark text-white">
            <h4>Total Pesanan</h4>
            <h2>{{ $totalPesanan }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center bg-dark text-white">
            <h4>Total Pengguna</h4>
            <h2>{{ $totalUser }}</h2>
        </div>
    </div>
</div>

<div class="board-container mt-4">

    <div class="board-title">✈ Flight Departure Board</div>

    <table class="flip-board">
        <thead>
            <tr>
                <th>MASKAPAI</th>
                <th>KODE</th>
                <th>TUJUAN</th>
                <th>TANGGAL</th>
                <th>JAM</th>
                <th>GATE</th>
                <th>STATUS</th>
            </tr>
        </thead>

        <tbody id="flipTableBody">
            @foreach ($flightBoard as $f)
                @php
                    $s = $f->status_icon;
                    $blink = $f->status === 'siap_terbang' ? 'blink' : '';
                @endphp

                <tr>
                    <td>{{ $f->maskapai->icon ?? '✈️' }} {{ $f->maskapai->nama }}</td>

                    <td>
                        @foreach(str_split($f->kode_booking) as $c)
                            <span class="flip animate">{{ $c }}</span>
                        @endforeach
                    </td>

                    <td>
                        @foreach(str_split($f->tujuan) as $c)
                            <span class="flip animate">{{ strtoupper($c) }}</span>
                        @endforeach
                    </td>

                    <td>
                        @foreach(str_split(\Carbon\Carbon::parse($f->tanggal)->format('d M Y')) as $c)
                            <span class="flip animate">{{ $c }}</span>
                        @endforeach
                    </td>

                    <td>
                        @foreach(str_split($f->jam_berangkat ?? '--:--') as $c)
                            <span class="flip animate">{{ $c }}</span>
                        @endforeach
                    </td>

                    <td>
                        @foreach(str_split($f->gate ?? '-') as $c)
                            <span class="flip animate">{{ strtoupper($c) }}</span>
                        @endforeach
                    </td>

                    <td class="{{ $blink }}">
                        <span class="status-icon" style="color: {{ $s['color'] }}">
                            {{ $s['icon'] }}
                        </span>
                        {{ ucfirst(str_replace('_',' ',$f->status)) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    // Auto-animate split-flap effect tiap load
    document.querySelectorAll(".flip").forEach((el, i) => {
        setTimeout(() => {
            el.classList.add("animate");
        }, i * 30);
    });
</script>

@endsection
