<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LutsalAir ✈ Cari Tiket Pesawat Murah</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root{
  --primary:#2563eb;
  --secondary:#1e40af;
  --accent:#f97316;
  --success:#22c55e;
  --bg:#f4f7fb;
}
*{box-sizing:border-box;font-family:'Inter',sans-serif}
body{margin:0;background:var(--bg);color:#1f2937}

/* ===== HEADER ===== */
header{
  position:sticky;top:0;z-index:100;
  background:rgba(255,255,255,.9);
  backdrop-filter:blur(12px);
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:16px 32px;
  box-shadow:0 4px 20px rgba(0,0,0,.06);
}
header h1{margin:0;color:var(--primary)}
header nav{display:flex;gap:20px;font-weight:600}
header button{
  background:var(--primary);
  color:#fff;border:none;
  padding:10px 18px;
  border-radius:12px;
  cursor:pointer;
}

/* ===== HERO ===== */
.hero{
  background:linear-gradient(135deg,var(--primary),var(--secondary));
  padding:60px 16px;
}
.hero-inner{
  max-width:1150px;
  margin:auto;
  background:rgba(255,255,255,.95);
  border-radius:24px;
  padding:30px;
  box-shadow:0 25px 60px rgba(0,0,0,.25);
}

/* ===== TABS ===== */
.tabs{display:flex;gap:24px;margin-bottom:25px}
.tab{
  font-weight:700;
  cursor:pointer;
  color:#6b7280;
  padding-bottom:6px;
}
.tab.active{
  color:var(--primary);
  border-bottom:3px solid var(--primary);
}

/* ===== SEARCH FORM ===== */
.grid{
  display:grid;
  grid-template-columns:repeat(6,1fr);
  gap:16px;
}
label{font-size:12px;font-weight:600;color:#6b7280}
input,select{
  width:100%;
  padding:14px;
  border-radius:14px;
  border:1px solid #e5e7eb;
}
.search-btn{
  grid-column:span 6;
}
.search-btn button{
  width:100%;
  padding:16px;
  background:var(--accent);
  color:white;
  font-size:17px;
  font-weight:800;
  border:none;
  border-radius:18px;
  cursor:pointer;
}

/* ===== CONTENT ===== */
.container{
  max-width:1150px;
  margin:50px auto;
  display:grid;
  grid-template-columns:280px 1fr;
  gap:24px;
  padding:0 16px;
}

/* ===== FILTER ===== */
.filter{
  background:white;
  border-radius:20px;
  padding:22px;
  box-shadow:0 12px 30px rgba(0,0,0,.08);
}
.filter h3{margin-top:0}

/* ===== SORT BAR ===== */
.sort-bar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}
.sort-bar select{
  padding:10px 14px;
  border-radius:12px;
}

/* ===== FLIGHT CARD ===== */
.flight-card{
  background:white;
  border-radius:22px;
  padding:22px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:0 15px 40px rgba(0,0,0,.1);
  margin-bottom:20px;
  transition:.3s;
}
.flight-card:hover{
  transform:translateY(-6px);
  box-shadow:0 25px 60px rgba(0,0,0,.18);
}
.flight-left h4{margin:0}
.flight-left p{margin:4px 0;color:#6b7280}

.badge{
  display:inline-block;
  background:var(--success);
  color:white;
  padding:4px 10px;
  border-radius:10px;
  font-size:11px;
  font-weight:700;
}

.flight-price{text-align:right}
.flight-price .price{
  font-size:24px;
  font-weight:800;
  color:var(--primary);
}
.flight-price button{
  margin-top:10px;
  background:var(--success);
  color:white;
  border:none;
  padding:12px 18px;
  border-radius:14px;
  font-weight:700;
  cursor:pointer;
}

/* ===== FOOTER ===== */
footer{
  text-align:center;
  padding:40px;
  font-size:14px;
  color:#6b7280;
}

@media(max-width:900px){
  .grid{grid-template-columns:1fr}
  .container{grid-template-columns:1fr}
}
</style>
</head>

<body>

<header>
  <h1>✈ LutsalAir</h1>
  <nav>
    <span>Pesawat</span>
    <span>Hotel</span>
    <span>Promo</span>
  </nav>
  <button>Masuk</button>
</header>

<section class="hero">
  <div class="hero-inner">

    <div class="tabs">
      <div class="tab active">Sekali Jalan</div>
      <div class="tab">Pulang-Pergi</div>
      <div class="tab">Multi Kota</div>
    </div>

    <div class="grid">
      <div>
        <label>Dari</label>
        <input placeholder="Jakarta">
      </div>
      <div>
        <label>Ke</label>
        <input placeholder="Bali">
      </div>
      <div>
        <label>Tanggal</label>
        <input type="date">
      </div>
      <div>
        <label>Penumpang</label>
        <select>
          <option>1 Dewasa</option>
          <option>2 Dewasa</option>
        </select>
      </div>
      <div>
        <label>Kelas</label>
        <select>
          <option>Ekonomi</option>
          <option>Bisnis</option>
        </select>
      </div>
      <div>
        <label>Maskapai</label>
        <select>
          <option>Semua</option>
          <option>Garuda</option>
          <option>Lion</option>
        </select>
      </div>

      <div class="search-btn">
        <button>🔍 Cari Tiket Termurah</button>
      </div>
    </div>

  </div>
</section>

<div class="container">

  <aside class="filter">
    <h3>Filter</h3>
    <label>Harga</label>
    <input type="range">
    <label>Jam</label>
    <select>
      <option>Semua</option>
      <option>Pagi</option>
      <option>Siang</option>
      <option>Malam</option>
    </select>
  </aside>

  <main>
    <div class="sort-bar">
      <strong>Hasil Terbaik</strong>
      <select>
        <option>Harga Termurah</option>
        <option>Berangkat Paling Awal</option>
        <option>Durasi Tercepat</option>
      </select>
    </div>

    <div class="flight-card">
      <div class="flight-left">
        <span class="badge">BEST CHOICE</span>
        <h4>Garuda Indonesia</h4>
        <p>Jakarta → Bali • 08:00 - 10:30</p>
      </div>
      <div class="flight-price">
        <div class="price">Rp 850.000</div>
        <button>Pesan</button>
      </div>
    </div>

    <div class="flight-card">
      <div class="flight-left">
        <span class="badge" style="background:#f97316">TERMURAH</span>
        <h4>Lion Air</h4>
        <p>Jakarta → Bali • 13:00 - 15:30</p>
      </div>
      <div class="flight-price">
        <div class="price">Rp 650.000</div>
        <button>Pesan</button>
      </div>
    </div>
  </main>

</div>

<footer>
© 2025 LutsalAir • Booking Platform Level Startup 🚀
</footer>

</body>
</html>
