@extends('layouts.app')

@section('content')
<style>
/* --- (STYLING SAMA SEPERTI SEBELUMNYA) --- */
.container-traveloka {
    display: flex;
    gap: 20px;
    padding: 20px 0;
}
.text-danger-custom { color: #ff3d00; }
.text-blue-custom { color: #0A5EB7; }
.bg-blue-light-custom { background: #e8f3ff; }
.rounded-12 { border-radius: 12px; }

/* HEADER */
.header-traveloka {
    background: #0A5EB7;
    padding: 20px;
    color: #fff;
    border-radius: 12px;
    margin-bottom: 25px;
}
.header-tabs {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}
.header-tab {
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}
.header-tab.inactive {
    background: rgba(255, 255, 255, 0.2);
}
.header-tab.active {
    background: #fff;
    color: #0A5EB7;
}

/* FILTER SIDEBAR */
.sidebar-filter {
    width: 300px;
    min-width: 300px;
}
.filter-box {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    margin-bottom: 15px;
}
.filter-title {
    font-size: 16px;
    font-weight: bold;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.filter-option {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    font-size: 14px;
}
.filter-checkbox {
    margin-right: 8px;
}
.flight-logo {
    width: 20px;
    height: 20px;
    margin-right: 5px;
}

/* FLIGHT RESULTS */
.main-results {
    flex-grow: 1;
}
.top-bar-results {
    display: flex;
    gap: 30px; /* Jarak antar pilihan sorting */
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    font-weight: 500;
}
.top-bar-item {
    cursor: pointer;
}
.top-bar-item.active {
    font-weight: bold;
    color: #0A5EB7; /* Active Sort */
    border-bottom: 2px solid #0A5EB7;
    padding-bottom: 10px;
    margin-bottom: -11px;
}
.card-flight {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 15px;
}
.flight-details-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.flight-time-info {
    display: flex;
    gap: 30px;
    align-items: center;
}
.flight-segment {
    text-align: left;
}
.price-section {
    text-align: right;
}
.price-section .price-value {
    color: #ff3d00;
    font-size: 24px;
    font-weight: bold;
}
.discount-tag {
    background: #FF5A71;
    color: #fff;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    margin-right: 10px;
}
.button-book {
    background: #FF5A71;
    color: #fff;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.2s;
}
.baggage-info {
    display: inline-flex;
    align-items: center;
    background: #f7f7f7;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    margin-right: 8px;
}
.promo-text {
    font-size: 12px;
    padding: 5px 10px;
    border-radius: 6px;
    border: 1px solid #0A5EB7;
    color: #0A5EB7;
}

</style>

{{-- Data Penerbangan Simulasi (Menggantikan $tickets) --}}
@php
    $flights = [
        ['nama' => 'Malaysia Airlines', 'logo' => '🇲🇾', 'waktu_berangkat' => '15:25', 'waktu_tiba' => '19:05', 'durasi' => '4h 40m', 'transit' => '1 stop', 'harga' => 1536200, 'diskon' => 299783, 'bagasi' => '20kg, 🍽️ +2'],
        ['nama' => 'TransNusa', 'logo' => '✈️', 'waktu_berangkat' => '11:40', 'waktu_tiba' => '12:25', 'durasi' => '1h 45m', 'transit' => 'Direct', 'harga' => 1997400, 'diskon' => 81419, 'bagasi' => '1x20kg'],
        ['nama' => 'Citilink', 'logo' => '💚', 'waktu_berangkat' => '10:20', 'waktu_tiba' => '21:40', 'durasi' => '12h 10m', 'transit' => '1 stop', 'harga' => 3176670, 'diskon' => null, 'bagasi' => '0kg, 🎒 +1'],
        ['nama' => 'Scoot', 'logo' => '🟡', 'waktu_berangkat' => '07:55', 'waktu_tiba' => '08:50', 'durasi' => '1h 55m', 'transit' => 'Direct', 'harga' => 3003650, 'diskon' => 25962, 'bagasi' => '0kg'],
        ['nama' => 'Garuda Indonesia', 'logo' => '🇮🇩', 'waktu_berangkat' => '06:00', 'waktu_tiba' => '08:00', 'durasi' => '2h 00m', 'transit' => 'Direct', 'harga' => 3392811, 'diskon' => null, 'bagasi' => '1x30kg'],
        ['nama' => 'Lion Air', 'logo' => '🦁', 'waktu_berangkat' => '19:30', 'waktu_tiba' => '23:40', 'durasi' => '5h 10m', 'transit' => '1 stop', 'harga' => 3057350, 'diskon' => 363974, 'bagasi' => '25kg, 🍽️ +2'],

    ];

    // Sorting Penerbangan berdasarkan harga termurah
    usort($flights, function($a, $b) {
        return $a['harga'] <=> $b['harga'];
    });

    // Data Maskapai untuk Filter
    $airlines_filter = [
        ['nama' => 'AirAsia Berhad (Malaysia)', 'harga' => 3195200, 'logo' => '🔴'],
        ['nama' => 'AirAsia Indonesia', 'harga' => 2776600, 'logo' => '🔴'],
        ['nama' => 'Batik Air', 'harga' => 2337300, 'logo' => '🟣'],
        ['nama' => 'Batik Air Malaysia', 'harga' => 2747800, 'logo' => '🟣'],
        ['nama' => 'Citilink', 'harga' => 1921200, 'logo' => '💚'],
        ['nama' => 'Garuda Indonesia', 'harga' => 3392811, 'logo' => '🇮🇩'],
        ['nama' => 'Lion Air', 'harga' => 3921100, 'logo' => '🦁'],
        ['nama' => 'Malaysia Airlines', 'harga' => 1536200, 'logo' => '🇲🇾'],
        ['nama' => 'Pelita Air', 'harga' => 2226900, 'logo' => '🌈'],
        ['nama' => 'Scoot', 'harga' => 3003650, 'logo' => '🟡'],
        ['nama' => 'Singapore Airlines', 'harga' => 3943358, 'logo' => '🔵'],
        ['nama' => 'TransNusa', 'harga' => 1997400, 'logo' => '✈️'],
    ];

    // Sorting Filter Maskapai berdasarkan harga termurah
    usort($airlines_filter, function($a, $b) {
        return $a['harga'] <=> $b['harga'];
    });

    // Simulasi variabel dari controller sebelumnya
    $from = 'Singapore';
    $to = 'Jakarta';
    $selectedDate = '2025-12-12';
    $dates = ['2025-12-11', '2025-12-12', '2025-12-13', '2025-12-14'];
@endphp

<div class="header-traveloka">
    <h2>{{ $from }} → {{ $to }}</h2>
    <p>{{ date('D, d M Y', strtotime($selectedDate)) }} | 1 Penumpang | Ekonomi</p>

    <div class="d-flex align-items-center mb-3" style="gap: 20px;">
        <div class="bg-white text-blue-custom p-3 rounded-12" style="font-weight: bold;">
            {{ date('D, d M Y', strtotime($selectedDate)) }}<br>
            Singapore → Jakarta
        </div>
        <div class="bg-blue-light-custom text-blue-custom p-3 rounded-12">
            Sun, 14 Dec 2025<br>
            Jakarta → Singapore
        </div>
    </div>
    <div class="header-tabs">
        @foreach ($dates as $d)
            <a href="{{ route('tickets.search', ['from'=>$from, 'to'=>$to, 'tanggal'=>$d]) }}" style="text-decoration: none;">
                <div class="header-tab {{ $d == $selectedDate ? 'active' : 'inactive' }}">
                    {{ date('D, d M', strtotime($d)) }}
                </div>
            </a>
        @endforeach
    </div>
</div>

<div class="container-traveloka">
    {{-- SIDEBAR FILTER --}}
    <div class="sidebar-filter">
        <div class="filter-title">Filter <a href="#" class="text-blue-custom" style="font-size: 14px; text-decoration: none;">Reset</a></div>

        {{-- Filter No. of Transit --}}
        <div class="filter-box">
            <div class="filter-title">No. of Transit</div>
            <div class="filter-option">
                <label><input type="checkbox" class="filter-checkbox"> Direct</label>
                <small>Rp 1.921.200</small>
            </div>
            <div class="filter-option">
                <label><input type="checkbox" class="filter-checkbox" checked> 1 Transit(s)</label>
                <small>Rp 1.536.200</small>
            </div>
            <div class="filter-option">
                <label><input type="checkbox" class="filter-checkbox"> 2+ transits</label>
                <small>Rp 3.207.950</small>
            </div>
        </div>

        {{-- Filter Airline (DATA LENGKAP DARI SCREENSHOT) --}}
        <div class="filter-box">
            <div class="filter-title">Airline</div>
             @foreach ($airlines_filter as $airline)
                <div class="filter-option">
                    <label>
                        <input type="checkbox" class="filter-checkbox">
                        <span class="flight-logo">{{ $airline['logo'] }}</span> {{ $airline['nama'] }}
                    </label>
                    <small>Rp {{ number_format($airline['harga']) }}</small>
                </div>
            @endforeach
        </div>
    </div>

    {{-- MAIN RESULTS --}}
    <div class="main-results">

        {{-- Banner Super Sale --}}
        <div style="background: linear-gradient(to right, #0A5EB7, #00C8F5); color: #fff; padding: 15px; border-radius: 12px; margin-bottom: 20px; text-align: center; font-weight: bold; font-size: 18px;">
            12.12 SUPER SALE Diskon s.d. 25% Tiket Pesawat Luar Negeri **Rp 120rb**
        </div>

        {{-- Top Bar Sorting (Harga Termurah sampai Termahal) --}}
        <div class="top-bar-results">
            <div class="top-bar-item active">
                Lowest price
                <p class="mb-0" style="font-size: 12px; font-weight: normal;">Rp 1.536.200 | 4h 40m</p>
            </div>
            <div class="top-bar-item">
                Shortest duration
                <p class="mb-0" style="font-size: 12px; font-weight: normal;">1h 45m</p>
            </div>
            <div class="top-bar-item">
                Others
                <p class="mb-0" style="font-size: 12px; font-weight: normal;">(Departure Time, Arrival Time)</p>
            </div>
        </div>


        {{-- Loop Hasil Penerbangan (Sudah disortir Termurah ke Termahal) --}}
        @foreach ($flights as $f)
        <div class="card-flight">
            <div class="flight-details-row">
                <div class="flight-time-info">
                    <div class="flight-segment">
                        <h4><span class="flight-logo">{{ $f['logo'] }}</span> {{ $f['nama'] }}</h4>
                        <p style="font-size: 12px; color: #555;">{{ $f['transit'] }}</p>
                    </div>

                    {{-- Waktu Keberangkatan dan Kedatangan --}}
                    <div class="flight-segment">
                        <p class="mb-0">**{{ $f['waktu_berangkat'] }}** <small>SIN</small></p>
                    </div>
                    <div class="flight-segment text-center">
                        <small>{{ $f['durasi'] }}</small>
                        <hr class="my-1" style="border-top: 1px solid #ddd;">
                        <small>{{ $f['transit'] }}</small>
                    </div>
                    <div class="flight-segment">
                        <p class="mb-0">**{{ $f['waktu_tiba'] }}** <small>CGK</small></p>
                    </div>
                </div>

                {{-- Harga dan Tombol --}}
                <div class="price-section">
                    @if ($f['diskon'])
                        <p class="mb-1"><span class="discount-tag">Save Rp {{ number_format($f['diskon']) }}</span> /pax</p>
                    @endif
                    <div class="price-value">
                        Rp {{ number_format($f['harga']) }}
                    </div>
                    <small class="text-blue-custom">Round-Trip Combo</small>
                    <button class="button-book mt-2" style="background: {{ $f['diskon'] ? '#FF5A71' : '#0A5EB7' }};">Choose</button>
                </div>
            </div>

            {{-- Detail Tambahan (Promo, Bagasi, dll) --}}
            <div class="mt-3 pt-3" style="border-top: 1px dashed #eee; font-size: 14px;">
                <span class="baggage-info">{{ $f['bagasi'] }}</span>
                <span class="promo-text">12.12 Super Sale</span>
                <span class="promo-text">Code FLYOVERSEANOW for your first flight!</span>
                <a href="#" style="text-decoration: none; margin-left: 10px;">Flight Details</a>
                <a href="#" style="text-decoration: none; margin-left: 10px;">Promos</a>
            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection