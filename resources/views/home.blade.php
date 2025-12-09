@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(180deg, #e3f2fd, #ffffff);
        font-family: 'Poppins', sans-serif;
    }

    /* ✅ Hero Section */
    .hero {
        position: relative;
        text-align: center;
        padding: 120px 20px;
        background: url('https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;

        color: white;
    }

    /* Overlay agar teks terlihat jelas */
    .hero::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.45); /* ubah 0.45 jadi 0.6 kalau masih kurang gelap */
        z-index: 0;
    }

    .hero h1, .hero p, .hero a {
        position: relative;
        z-index: 1;
    }

    .hero h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #fff;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
    }

    .hero p {
        color: #f0f0f0;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #084298;
    }

    /* ✅ Promo Section */
    .promo-section {
        padding: 60px 20px;
        text-align: center;
    }

    .card {
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    /* ✅ Tentang & Kontak */
    #tentang, #kontak {
        text-align: center;
        padding: 60px 20px;
    }

    footer {
        text-align: center;
        padding: 20px;
        background: #f8f9fa;
    }
</style>

<!-- ✅ Hero Section -->
<section class="hero">
    <h1>✈️ Waktunya healing bareng travel terbaik!</h1>
    <p class="lead">Liburan hemat, bersama travel hebat!</p>
    <a href="{{ route('tiket.create') }}" class="btn btn-primary btn-lg mt-3">Lihat Daftar Penerbangan</a>
</section>

<!-- ✅ Promo Section -->
<section class="promo-section">
    <h2 class="mb-5">🔥 Impian liburanmu, kami bantu wujudkan!</h2>
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-3">
                    <img src="https://images.unsplash.com/photo-1504196606672-aef5c9cefc92?auto=format&fit=crop&w=800&q=60" class="card-img-top rounded">
                    <div class="card-body text-center">
                        <h5>Jakarta ✈ Bali</h5>
                        <p>Mulai dari <b>Rp 550.000</b></p>
                        <a href="{{ route('tiket.create') }}" class="btn btn-outline-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=60" class="card-img-top rounded">
                    <div class="card-body text-center">
                        <h5>Surabaya ✈ Makassar</h5>
                        <p>Mulai dari <b>Rp 600.000</b></p>
                        <a href="{{ route('tiket.create') }}" class="btn btn-outline-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3">
                    <img src="https://images.unsplash.com/photo-1506863530036-1efeddceb993?auto=format&fit=crop&w=800&q=60" class="card-img-top rounded">
                    <div class="card-body text-center">
                        <h5>Jakarta ✈ Bangkok</h5>
                        <p>Mulai dari <b>Rp 1.200.000</b></p>
                        <a href="{{ route('tiket.create') }}" class="btn btn-outline-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ✅ Tentang Kami -->
<section id="tentang" class="mt-5">
    <h2 class="text-center mb-3">Tentang Kami</h2>
    <p class="text-center mx-auto" style="max-width: 700px;">
        <b>lutsalAirlines</b> adalah platform pemesanan tiket pesawat modern yang memudahkan Anda menemukan
        penerbangan terbaik dengan harga terjangkau. Kami bekerja sama dengan berbagai maskapai ternama
        di Asia Tenggara untuk menghadirkan pengalaman terbang yang aman, nyaman, dan menyenangkan.
    </p>
</section>

<!-- ✅ Kontak -->
<section id="kontak" class="mt-5 mb-5">
    <h2 class="text-center mb-3">Kontak Kami</h2>
    <p class="text-center">📧 luthfimubarok1010@gmail.com | ☎️ +62 898 6234 697</p>
    <div class="text-center">
        <a href="mailto:luthfimubarok1010@gmail.com" class="btn btn-primary me-2">Kirim Email</a>
        <a href="https://wa.me/628986234697" target="_blank" class="btn btn-success">Chat WhatsApp</a>
    </div>
</section>

<!-- ✅ Footer -->
<footer>
    <p>© 2025 lutsalAirlines. Semua hak dilindungi.</p>
</footer>
@endsection
