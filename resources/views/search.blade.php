@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f5f8ff;
        font-family: 'Poppins', sans-serif;
    }

    .result-container {
        max-width: 900px;
        margin: 50px auto;
    }

    .flight-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,.1);
        transition: .3s;
    }

    .flight-card:hover {
        transform: translateY(-4px);
    }

    .price {
        font-size: 20px;
        font-weight: bold;
        color: #0d6efd;
    }
</style>

<div class="container result-container">

    <h2 class="fw-bold mb-4 text-center">✈️ Hasil Pencarian Penerbangan</h2>

    @forelse($flights as $flight)
        <div class="flight-card row align-items-center">

            <div class="col-md-3">
                <h5 class="fw-bold mb-1">{{ $flight->maskapai }}</h5>
                <small class="text-muted">{{ $flight->kelas }}</small>
            </div>

            <div class="col-md-4">
                <strong>{{ $flight->dari }}</strong>
                →
                <strong>{{ $flight->tujuan }}</strong><br>
                <small class="text-muted">
                    {{ $flight->jam_berangkat }} - {{ $flight->jam_tiba }}
                </small>
            </div>

            <div class="col-md-3 text-md-center">
                <div class="price">
                    Rp {{ number_format($flight->harga, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-2 text-md-end mt-3 mt-md-0">
                <a href="{{ route('booking.create', $flight->id) }}"
                   class="btn btn-primary w-100">
                    Pesan
                </a>
            </div>

        </div>
    @empty
        <div class="alert alert-warning text-center">
            ❌ Tidak ada penerbangan ditemukan
        </div>
    @endforelse

</div>
@endsection
