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
            <div class="col-md-5">
                <label>Tujuan</label>
                <input type="text" name="tujuan" class="form-control" placeholder="Jakarta, Bali, Surabaya..." required>
            </div>
            <div class="col-md-4">
                <label>Tanggal Berangkat</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label>
                <button class="btn btn-primary w-100" style="padding: 10px; font-size: 18px;">
                    Cari Tiket ✈️
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
