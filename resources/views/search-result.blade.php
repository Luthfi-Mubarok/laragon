@extends('layouts.app')

@section('content')
<style>
.container{
  max-width:1100px;
  margin:40px auto;
  padding:0 16px;
}
.flight-card{
  background:white;
  border-radius:22px;
  padding:24px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
  box-shadow:0 15px 40px rgba(0,0,0,.1);
  transition:.3s;
}
.flight-card:hover{
  transform:translateY(-5px);
}
.flight-left h4{
  margin:0;
  font-weight:700;
}
.flight-left p{
  margin:6px 0;
  color:#6b7280;
}
.price{
  font-size:22px;
  font-weight:800;
  color:#2563eb;
}
.btn-book{
  margin-top:10px;
  background:#22c55e;
  color:white;
  border:none;
  padding:12px 20px;
  border-radius:14px;
  font-weight:700;
  cursor:pointer;
  text-decoration:none;
  display:inline-block;
}
.btn-login{
  background:#f59e0b;
}
.sort-box{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}
.sort-box select{
  padding:10px 14px;
  border-radius:12px;
  border:1px solid #e5e7eb;
}
.empty{
  text-align:center;
  padding:60px;
  color:#6b7280;
}
</style>

<div class="container">

  {{-- HEADER --}}
  <div class="sort-box">
    <h2>✈️ Hasil Pencarian Penerbangan</h2>

    {{-- SORTING --}}
    <form method="GET">
      <select name="sort" onchange="this.form.submit()">
        <option value="">Urutkan</option>
        <option value="harga_asc" {{ request('sort')=='harga_asc'?'selected':'' }}>
          Harga Termurah
        </option>
        <option value="harga_desc" {{ request('sort')=='harga_desc'?'selected':'' }}>
          Harga Termahal
        </option>
      </select>
    </form>
  </div>

  {{-- LIST FLIGHT --}}
  @forelse($flights as $f)
    <div class="flight-card">
      <div class="flight-left">
        <h4>{{ $f->maskapai }}</h4>
        <p>
          {{ $f->from }} → {{ $f->to }} <br>
          🕒 {{ $f->jam_berangkat }} • {{ $f->durasi }} menit
        </p>
      </div>

      <div>
        <div class="price">
          Rp {{ number_format($f->harga,0,',','.') }}
        </div>

        @auth
          <form action="{{ route('booking.store', $f->id) }}" method="POST">
            @csrf
            <button class="btn-book">Pesan</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="btn-book btn-login">
            Login untuk Pesan
          </a>
        @endauth
      </div>
    </div>
  @empty
    <div class="empty">
      <h3>😔 Tidak ada penerbangan</h3>
      <p>Coba ubah rute atau tanggal keberangkatan</p>
    </div>
  @endforelse

  {{-- PAGINATION --}}
  <div style="margin-top:30px">
    {{ $flights->withQueryString()->links() }}
  </div>

</div>
@endsection
