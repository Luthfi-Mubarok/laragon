@extends('layouts.app')

@section('content')
<style>
body {
    background: #f5f8ff;
    font-family: 'Poppins', sans-serif;
}

.hero {
    position: relative;
    padding: 150px 20px;
    text-align: center;
    background: url('https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80')
        center/cover no-repeat;
    border-radius: 0 0 40px 40px;
    margin-bottom: -50px;
}

.hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,.55);
    border-radius: 0 0 40px 40px;
}

.hero h1,
.hero p {
    position: relative;
    color: #fff;
    z-index: 1;
}

.search-box {
    background: #fff;
    padding: 25px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,.15);
    max-width: 900px;
    margin: 30px auto 0;
    position: relative;
    z-index: 2;
}

.search-btn {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    font-size: 18px;
    font-weight: 700;
    border: none;
}

.main-footer {
    background: #263238;
    color: #b0bec5;
    padding: 40px 0;
}
</style>

{{-- HERO --}}
<section class="hero">
    <h1 class="fw-bold">✈️ Waktunya Healing Bareng LutsalAirlines</h1>
    <p>Cari tiket pesawat murah dengan cepat & mudah</p>

    {{-- FORM SEARCH --}}
    <form action="{{ route('tickets.search') }}" method="GET" class="search-box row g-3">
        <div class="col-md-4">
            <input type="text" name="from" class="form-control form-control-lg"
                   placeholder="Dari (Jakarta)" required>
        </div>

        <div class="col-md-4">
            <input type="text" name="to" class="form-control form-control-lg"
                   placeholder="Tujuan (Bali)" required>
        </div>

        <div class="col-md-3">
            <input type="date" name="date" class="form-control form-control-lg" required>
        </div>

        <div class="col-md-1 d-grid">
            @auth
                <button type="submit" class="btn btn-success btn-lg search-btn">
                    🔍 Cari
                </button>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-warning btn-lg search-btn text-center">
                    🔒 Login
                </a>
            @endauth
        </div>
    </form>
</section>

{{-- PROMO --}}
<section class="container mt-5">
    <h2 class="text-center fw-bold mb-4">🔥 Promo Terbaik</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <img src="https://images.unsplash.com/photo-1504196606672-aef5c9cefc92?auto=format&fit=crop&w=800&q=60"
                     class="card-img-top">
                <div class="card-body text-center">
                    <h5>Jakarta ✈ Bali</h5>
                    <p>Mulai Rp 550.000</p>
                    <a href="#" class="btn btn-outline-primary">Pesan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=60"
                     class="card-img-top">
                <div class="card-body text-center">
                    <h5>Surabaya ✈ Makassar</h5>
                    <p>Mulai Rp 600.000</p>
                    <a href="#" class="btn btn-outline-primary">Pesan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <img src="https://images.unsplash.com/photo-1506863530036-1efeddceb993?auto=format&fit=crop&w=800&q=60"
                     class="card-img-top">
                <div class="card-body text-center">
                    <h5>Jakarta ✈ Bangkok</h5>
                    <p>Mulai Rp 1.200.000</p>
                    <a href="#" class="btn btn-outline-primary">Pesan</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="main-footer mt-5 text-center">
    <p class="mb-0">© {{ date('Y') }} LutsalAirlines. All rights reserved.</p>
</footer>
@endsection
