<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LutsalAir ✈ Booking Tiket Pesawat</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root{
  --primary:#2563eb;
  --accent:#22c55e;
  --bg:#f4f7fb;
}
*{box-sizing:border-box;font-family:'Inter',sans-serif}
body{margin:0;background:var(--bg);color:#1f2937}

/* ===== HEADER ===== */
header{
  position:sticky;top:0;z-index:100;
  background:white;
  padding:16px 32px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:0 4px 20px rgba(0,0,0,.06);
}
header h1{margin:0;color:var(--primary)}
nav a{
  margin-left:18px;
  text-decoration:none;
  font-weight:600;
  color:#374151;
}
nav .btn{
  background:var(--primary);
  color:white;
  padding:10px 16px;
  border-radius:12px;
  border:none;
  cursor:pointer;
}

/* ===== HERO SEARCH ===== */
.hero{
  background:linear-gradient(135deg,#1e40af,#2563eb);
  padding:70px 16px;
}
.search-box{
  max-width:1100px;
  margin:auto;
  background:white;
  border-radius:24px;
  padding:32px;
  box-shadow:0 30px 70px rgba(0,0,0,.3);
}
.search-box h2{
  text-align:center;
  margin-bottom:24px;
  color:#1e3a8a;
}
.grid{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:16px;
}
label{font-size:12px;font-weight:600;color:#6b7280}
input,select{
  width:100%;
  padding:14px;
  border-radius:14px;
  border:1px solid #e5e7eb;
}
.search-btn{grid-column:span 5}
.search-btn button,
.search-btn a{
  width:100%;
  padding:16px;
  display:block;
  text-align:center;
  background:var(--accent);
  color:white;
  font-size:18px;
  font-weight:800;
  border:none;
  border-radius:18px;
  cursor:pointer;
  text-decoration:none;
}

/* ===== FOOTER ===== */
.footer{
  background:#0f172a;
  color:#cbd5f5;
  padding:50px 20px;
}
.footer-top{
  max-width:1200px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:30px;
}
.footer a{
  display:block;
  text-decoration:none;
  color:#cbd5f5;
  margin:6px 0;
}
.footer h4,.footer h5{color:white}
.footer img.store{width:140px;margin:8px 0}
.footer-bottom{
  text-align:center;
  margin-top:30px;
}
.copyright{
  text-align:center;
  margin-top:20px;
  font-size:14px;
  color:#94a3b8;
}

@media(max-width:900px){
  .grid{grid-template-columns:1fr}
  .search-btn{grid-column:span 1}
}
</style>
</head>

<body>

{{-- ===== HEADER ===== --}}
<header>
  <h1>✈ LutsalAir</h1>
  <nav>
    @auth
      <span>👋 Halo, {{ auth()->user()->name }}</span>
      <form action="{{ route('logout') }}" method="POST" style="display:inline">
        @csrf
        <button class="btn">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}">Masuk</a>
      <a href="{{ route('register') }}" class="btn">Daftar</a>
    @endauth
  </nav>
</header>

{{-- ===== HERO SEARCH ===== --}}
<section class="hero">
  <div class="search-box">
    <h2>Cari Tiket Pesawat Murah</h2>

    <form action="{{ route('flight.search') }}" method="GET" class="grid">
      <div>
        <label>Dari</label>
        <input name="from" placeholder="Jakarta" required>
      </div>

      <div>
        <label>Tujuan</label>
        <input name="to" placeholder="Bali" required>
      </div>

      <div>
        <label>Tanggal</label>
        <input type="date" name="date" required>
      </div>

      <div>
        <label>Penumpang</label>
        <select name="passenger">
          <option>1 Dewasa</option>
          <option>2 Dewasa</option>
        </select>
      </div>

      <div>
        <label>Kelas</label>
        <select name="class">
          <option>Ekonomi</option>
          <option>Bisnis</option>
        </select>
      </div>

      <div class="search-btn">
        @auth
          <button type="submit">🔍 Cari Penerbangan</button>
        @else
          <a href="{{ route('login') }}">🔒 Login untuk Cari Penerbangan</a>
        @endauth
      </div>
    </form>
  </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer class="footer">
  <div class="footer-top">
    <div>
      <img src="https://cdn-icons-png.flaticon.com/512/201/201623.png" width="120">
      <h4>LutsalAir</h4>
      <p>📱 WhatsApp<br><b>+62 898 6234 697</b></p>
      <p>📧 Email<br><b>rawr10@lutsalair.com</b></p>
    </div>

    <div>
      <h5>Perusahaan</h5>
      <a href="#">Tentang Kami</a>
      <a href="#">Karier</a>
      <a href="#">Blog</a>
    </div>

    <div>
      <h5>Produk</h5>
      <a href="#">Tiket Domestik</a>
      <a href="#">Internasional</a>
      <a href="#">Group Booking</a>
    </div>

    <div>
      <h5>Dukungan</h5>
      <a href="#">Pusat Bantuan</a>
      <a href="#">Syarat & Ketentuan</a>
      <a href="#">Privasi</a>
    </div>
  </div>

  <div class="copyright">
    © 2025 LutsalAir. All rights reserved.
  </div>
</footer>

</body>
</html>
