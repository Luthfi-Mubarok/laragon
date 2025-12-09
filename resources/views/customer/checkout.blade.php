@extends('layouts.app')

@section('content')

<style>
.checkout-card {
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.label {
    font-weight: 600;
    margin-bottom: 4px;
}
</style>

<div class="container mt-4">
    <div class="row">

        <!-- LEFT: FORM PENUMPANG -->
        <div class="col-md-7">
            <div class="checkout-card">

                <h3 class="mb-3">🧍 Data Penumpang</h3>

                <form action="{{ route('customer.checkout.process', $tiket->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="label">Nama Penumpang</label>
                        <input type="text" name="nama_penumpang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="label">NIK / Passport</label>
                        <input type="text" name="nik" class="form-control" required>
                    </div>

                    <h4 class="mt-4 mb-2">💳 Metode Pembayaran</h4>

                    <select name="metode" class="form-control mb-4" required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="ewallet">E-Wallet (Dana/OVO/Gopay)</option>
                        <option value="va">Virtual Account</option>
                    </select>

                    <button class="btn btn-primary w-100">
                        Bayar Sekarang
                    </button>
                </form>

            </div>
        </div>

        <!-- RIGHT: RINGKASAN TIKET -->
        <div class="col-md-5">
            <div class="checkout-card">

                <h4 class="mb-3">✈ Ringkasan Penerbangan</h4>

                <p><strong>Maskapai:</strong> {{ $tiket->maskapai->nama }}</p>
                <p><strong>Kode:</strong> {{ $tiket->kode_booking }}</p>
                <p><strong>Tujuan:</strong> {{ $tiket->tujuan }}</p>
                <p><strong>Tanggal:</strong> {{ $tiket->tanggal }}</p>
                <p><strong>Jam:</strong> {{ $tiket->jam_berangkat }}</p>
                <p><strong>Gate:</strong> {{ $tiket->gate }}</p>

                <hr>

                <h3 class="text-end">
                    Rp {{ number_format($tiket->harga) }}
                </h3>
            </div>
        </div>

    </div>
</div>

@endsection
