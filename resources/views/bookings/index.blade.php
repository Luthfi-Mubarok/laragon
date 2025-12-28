@extends('layouts.app')

@section('title', 'Daftar Booking')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4">📋 Daftar Booking</h3>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Kode Booking</th>
                        <th>Nama</th>
                        <th>Rute</th>
                        <th>Maskapai</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <strong>{{ $booking->booking_code }}</strong>
                            </td>

                            <td>
                                {{ $booking->user->name ?? $booking->user_name }}
                                <br>
                                <small class="text-muted">
                                    {{ $booking->user->email ?? $booking->user_email }}
                                </small>
                            </td>

                            <td>
                                {{ $booking->flight->origin }}
                                →
                                {{ $booking->flight->destination }}
                            </td>

                            <td>
                                {{ $booking->flight->airline }}
                            </td>

                            <td>
                                Rp {{ number_format($booking->total_price,0,',','.') }}
                            </td>

                            <td class="text-center">
                                @if($booking->status === 'paid')
                                    <span class="badge bg-success">PAID</span>
                                @elseif($booking->status === 'pending')
                                    <span class="badge bg-warning text-dark">PENDING</span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ strtoupper($booking->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">

                                {{-- DOWNLOAD E-TICKET --}}
                                @if($booking->status === 'paid')
                                    <a href="{{ route('eticket.download', $booking->id) }}"
                                       class="btn btn-sm btn-success mb-1">
                                        ⬇ Download E-Ticket
                                    </a>
                                @endif

                                {{-- DELETE --}}
                                <form action="{{ route('bookings.destroy', $booking->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus booking ini?')"
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        🗑 Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Belum ada data booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection