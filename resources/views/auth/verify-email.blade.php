@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <div class="card p-4 shadow-sm mx-auto" style="max-width: 480px">
        <h3 class="mb-3">Verifikasi Email</h3>

        <p>
            Kami sudah mengirim link verifikasi ke email Anda.
            Jika belum menerima, klik tombol di bawah.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success">
                Link verifikasi baru sudah dikirim.
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary w-100">Kirim Ulang Email Verifikasi</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="btn btn-danger w-100">Logout</button>
        </form>
    </div>
</div>
@endsection
