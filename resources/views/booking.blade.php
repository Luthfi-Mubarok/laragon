@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f5f8ff;
        font-family: 'Poppins', sans-serif;
    }

    .booking-container {
        max-width: 850px;
        margin: 50px auto;
    }

    .flight-detail {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,.12);
    }

    .price {
        font-size: 26px;
        font-weight: bold;
        color: #0d6efd;
    }

    .info-label {
        font-weight: 600;
        color: #555;
    }
</style>

<div class="container booking-container">

    <h2 class="fw-bold mb-4 text-center">✈️ Detail Penerbangan</h2>

    <div class="flight-detail">

        <div class="row mb-3">
            <div class="col-md-4 info-label">Maskapai</div>
            <div class="col-md-8">{{ $flight->maskapai }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 info-label">Rute</div>
            <div class="col-md-8">
                {{ $flight->dari }} → {{ $flight->tujuan }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 info-label">Jam Penerbangan</div>
            <div class="col-md-8">
                {{ $flight->jam_berangkat }} - {{ $flight->jam_tiba }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 info-label">Kelas</div>
            <div class="col-md-8">{{ $flight->kelas }}</div>
        </div>

        <hr>

        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="info-label">Total Harga</span><br>
                <span class="price">
                    Rp {{ number_format($flight->harga, 0, ',', '.') }}
                </span>
            </div>

            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                {{-- STEP 1: BUAT BOOKING --}}
                <form action="{{ route('booking.store', $flight->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-primary btn-lg w-100">
                        Lanjut ke Pembayaran
                    </button>
                </form>
            </div>
        </div>

    </div>

</div>
@endsection
