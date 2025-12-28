@extends('layouts.landing')

@section('content')

<style>
    .hero {
        background: url('https://images.unsplash.com/photo-1526772662000-3f88f10405ff') center/cover no-repeat;
        padding: 120px 20px;
        text-align: center;
        color: white;
    }
    .hero-title {
        font-size: 3rem;
        font-weight: bold;
        text-shadow: 0 4px 20px rgba(0,0,0,0.6);
    }
    .search-box {
        background: white;
        padding: 25px;
        margin-top: -40px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
</style>

<div class="hero">
    <h1 class="hero-title">Temukan Tiket Pesawat Terbaik</h1>
    <p>Bandingkan harga dan pesan tiket dengan mudah</p>
</div>

<div class="container">
    <div class="search-box">
        <form action="{{ route('search.tiket') }}" method="GET" class="row g-3">

            <!-- BERANGKAT DARI -->
            <div class="col-md-4">
                <label>Berangkat Dari</label>
                <input
                    type="text"
                    name="origin"
                    class="form-control"
                    placeholder="Jakarta"
                    value="{{ request('origin') }}"
                    required
                >
            </div>

            <!-- TUJUAN -->
            <div class="col-md-4">
                <label>Tujuan</label>
                <input
                    type="text"
                    name="destination"
                    class="form-control"
                    placeholder="Bali"
                    value="{{ request('destination') }}"
                    required
                >
            </div>

            <!-- TANGGAL -->
            <div class="col-md-3">
                <label>Tanggal Berangkat</label>
                <input
                    type="date"
                    name="date"
                    class="form-control"
                    value="{{ request('date') }}"
                    required
                >
            </div>

            <!-- BUTTON -->
            <div class="col-md-1 d-flex align-items-end">
                <button class="btn btn-primary w-100" style="padding: 10px;">
                    Cari
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
