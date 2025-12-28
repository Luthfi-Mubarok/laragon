@props(['flight'])

<div class="card mb-3 shadow-sm flight-card">
    <div class="card-body d-flex justify-content-between align-items-center">

        {{-- INFO PENERBANGAN --}}
        <div>
            <h5 class="mb-1 fw-bold">
                {{ $flight->maskapai }}
            </h5>

            <div class="text-muted small">
                {{ $flight->dari }} → {{ $flight->tujuan }}
            </div>

            <div class="small">
                ⏰ {{ $flight->jam_berangkat }} - {{ $flight->jam_tiba }}
            </div>
        </div>

        {{-- HARGA & AKSI --}}
        <div class="text-end">
            <div class="fw-bold text-primary mb-2 fs-5">
                Rp {{ number_format($flight->harga, 0, ',', '.') }}
            </div>

            <a href="{{ route('booking.create', $flight->id) }}"
               class="btn btn-primary btn-sm px-3">
                Pesan
            </a>
        </div>

    </div>
</div>
