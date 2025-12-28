@extends('layouts.app')

@section('content')
<style>
.traveloka-header {
    background: #0A5EB7;
    padding: 20px;
    color: #fff;
    border-radius: 12px;
    margin-bottom: 25px;
}
.date-tabs {
    display: flex;
    gap: 12px;
    margin-top: 15px;
}
.date-tab {
    padding: 10px 18px;
    background: #e8f3ff;
    border-radius: 10px;
    cursor: pointer;
}
.date-tab.active {
    background: #fff;
    border: 2px solid #0A5EB7;
}
.ticket-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    margin-top: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.flight-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.price {
    color: #ff3d00;
    font-size: 22px;
    font-weight: bold;
}
</style>

<div class="traveloka-header">
    <h2>{{ $from }} → {{ $to }}</h2>
    <p>{{ date('D, d M Y', strtotime($selectedDate)) }} | 1 Passenger | Economy</p>

    <!-- DATE TABS -->
    <div class="date-tabs">
        @foreach ($dates as $d)
            <a href="{{ route('tickets.search', ['from'=>$from, 'to'=>$to, 'tanggal'=>$d]) }}">
                <div class="date-tab {{ $d == $selectedDate ? 'active' : '' }}">
                    {{ date('D, d M', strtotime($d)) }}
                </div>
            </a>
        @endforeach
    </div>
</div>

<!-- SORT OPTIONS -->
<div style="display:flex; gap:20px; margin-bottom:15px;">
    <button class="btn btn-light">Lowest price</button>
    <button class="btn btn-light">Shortest duration</button>
    <button class="btn btn-light">Others</button>
</div>

<!-- TICKET LIST -->
@forelse ($tickets as $t)
<div class="ticket-card">
    <div class="flight-row">
        <div>
            <h4>{{ $t->maskapai ?? 'Maskapai' }}</h4>
            <p><b>{{ substr($t->jam_berangkat,0,5) }}</b> → {{ $t->durasi }} menit</p>
        </div>

        <div class="price">
            Rp {{ number_format($t->harga) }}
        </div>
    </div>
</div>
@empty
<div class="alert alert-warning mt-3">
    Tidak ada penerbangan ditemukan untuk tanggal ini.
</div>
@endforelse
@endsection
