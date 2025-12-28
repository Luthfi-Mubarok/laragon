<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lutsal Airlines | Cari Tiket Pesawat</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:'Inter',sans-serif}
body{margin:0;background:#f4f7fb;color:#1f2937}

/* HEADER */
header{
  background:#ffffff;
  padding:16px 32px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  box-shadow:0 2px 10px rgba(0,0,0,.06);
}
header h1{font-size:20px;color:#2563eb;margin:0}
header button{
  background:#2563eb;
  color:#fff;
  border:none;
  padding:10px 18px;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
}

/* HERO SEARCH */
.hero{
  background:linear-gradient(120deg,#2563eb,#1e40af);
  padding:40px 16px;
}
.search-box{
  max-width:1100px;
  margin:auto;
  background:#fff;
  border-radius:18px;
  padding:24px;
  box-shadow:0 15px 30px rgba(0,0,0,.15);
}
.tabs{
  display:flex;
  gap:20px;
  margin-bottom:20px;
}
.tab{
  font-weight:600;
  color:#6b7280;
  cursor:pointer;
}
.tab.active{
  color:#2563eb;
  border-bottom:3px solid #2563eb;
  padding-bottom:6px;
}

/* SEARCH GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(6,1fr);
  gap:14px;
}
label{font-size:12px;font-weight:600;color:#6b7280}
input,select{
  width:100%;
  padding:12px;
  border-radius:12px;
  border:1px solid #e5e7eb;
}
.search-btn{
  grid-column:span 6;
}
.search-btn button{
  width:100%;
  padding:14px;
  border-radius:14px;
  border:none;
  background:#f97316;
  color:white;
  font-size:16px;
  font-weight:700;
  cursor:pointer;
}

/* MAIN CONTENT */
.container{
  max-width:1100px;
  margin:40px auto;
  display:grid;
  grid-template-columns:260px 1fr;
  gap:24px;
  padding:0 16px;
}

/* FILTER */
.filter{
  background:#fff;
  border-radius:16px;
  padding:20px;
  box-shadow:0 6px 18px rgba(0,0,0,.08);
}
.filter h3{margin-top:0;font-size:16px}
.filter label{margin-top:12px;display:block}

/* FLIGHT CARD */
.flight-card{
  background:#fff;
  border-radius:18px;
  padding:20px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px;
}
.flight-left h4{margin:0}
.flight-left p{margin:4px 0;color:#6b7280}
.flight-price{
  text-align:right;
}
.flight-price .price{
  font-size:22px;
  font-weight:800;
  color:#2563eb;
}
.flight-price button{
  margin-top:10px;
  background:#22c55e;
  color:white;
  border:none;
  padding:10px 16px;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
}

/* FOOTER */
footer{
  text-align:center;
  padding:30px;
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
  <h1>✈ Lutsal Airlines</h1>
  <button>Login</button>
</header>

<!-- HERO SEARCH -->
<section class="hero">
  <div class="search-box">
    <div class="tabs">
      <div class="tab active">✈ Pesawat</div>
      <div class="tab">🏨 Hotel</div>
    </div>

    <div class="grid">
      <div>
        <label>Dari</label>
        <input type="text" placeholder="Jakarta">
      </div>
      <div>
        <label>Tujuan</label>
        <input type="text" placeholder="Bali">
      </div>
      <div>
        <label>Tanggal</label>
        <input type="date">
      </div>
      <div>
        <label>Maskapai</label>
        <select>
          <option>Semua Maskapai</option>
          <option>Garuda Indonesia</option>
          <option>Lion Air</option>
        </select>
      </div>
      <div>
        <label>Harga Min</label>
        <input type="number" placeholder="500000">
      </div>
      <div>
        <label>Harga Max</label>
        <input type="number" placeholder="2000000">
      </div>

      <div class="search-btn">
        <button>Cari Tiket</button>
      </div>
    </div>
  </div>
</section>

<!-- RESULT -->
<div class="container">

  <!-- FILTER -->
  <aside class="filter">
    <h3>Filter</h3>
    <label>Harga</label>
    <input type="range">

    <label>Jam Berangkat</label>
    <select>
      <option>Semua</option>
      <option>Pagi</option>
      <option>Siang</option>
      <option>Malam</option>
    </select>
  </aside>

  

</div>

<footer>
© 2025 Lutsal Airlines • Powered like tiket.com ✨
</footer>

</body>
</html>
