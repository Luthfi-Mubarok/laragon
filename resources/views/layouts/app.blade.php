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
.search-btn{
  grid-column:span 5;
}
.search-btn button{
  width:100%;
  padding:16px;
  background:var(--accent);
  color:white;
  font-size:18px;
  font-weight:800;
  border:none;
  border-radius:18px;
  cursor:pointer;
}

/* ===== RESULTS ===== */
.container{
  max-width:1100px;
  margin:50px auto;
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
  transform:translateY(-6px);
}
.flight-left h4{margin:0}
.flight-left p{margin:6px 0;color:#6b7280}
.price{
  font-size:24px;
  font-weight:800;
  color:var(--primary);
}
.flight-card button{
  margin-top:10px;
  background:var(--accent);
  color:white;
  border:none;
  padding:12px 18px;
  border-radius:14px;
  font-weight:700;
  cursor:pointer;
}

/* ===== MODAL ===== */
.modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.6);
  display:none;
  justify-content:center;
  align-items:center;
}
.modal.active{display:flex}
.modal-box{
  background:white;
  padding:30px;
  border-radius:20px;
  width:360px;
}
.modal-box h3{text-align:center}
.modal-box input{
  margin-bottom:12px;
}
.modal-box button{
  width:100%;
  padding:12px;
  background:var(--primary);
  color:white;
  border:none;
  border-radius:12px;
}

/* ===== FOOTER ===== */
footer{
  text-align:center;
  padding:40px;
  color:#6b7280;
}

@media(max-width:900px){
  .grid{grid-template-columns:1fr}
  .search-btn{grid-column:span 1}
  .flight-card{flex-direction:column;align-items:flex-start}
}
</style>
</head>

<body>

<header>
  <h1>✈ LutsalAir</h1>
  <nav>
    <a href="#" onclick="openLogin()">Masuk</a>
    <a href="#" class="btn" onclick="openRegister()">Daftar</a>
  </nav>
</header>

<section class="hero">
  <div class="search-box">
    <h2>Cari Tiket Pesawat Murah</h2>

    <div class="grid">
      <div>
        <label>Dari</label>
        <input placeholder="Jakarta">
      </div>
      <div>
        <label>Tujuan</label>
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

      <div class="search-btn">
        <button>🔍 Cari Penerbangan</button>
      </div>
    </div>
  </div>
</section>



<footer>
© 2025 LutsalAir • Flight Booking Platform
</footer>

<!-- LOGIN MODAL -->
<div class="modal" id="loginModal">
  <div class="modal-box">
    <h3>Masuk</h3>
    <input placeholder="Email">
    <input type="password" placeholder="Password">
    <button>Masuk</button>
  </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal" id="registerModal">
  <div class="modal-box">
    <h3>Daftar Akun</h3>
    <input placeholder="Nama Lengkap">
    <input placeholder="Email">
    <input type="password" placeholder="Password">
    <button>Daftar</button>
  </div>
</div>

<script>
function openLogin(){
  document.getElementById('loginModal').classList.add('active')
}
function openRegister(){
  document.getElementById('registerModal').classList.add('active')
}
window.onclick = e=>{
  if(e.target.classList.contains('modal')){
    e.target.classList.remove('active')
  }
}
</script>

</body>
<footer class="footer">
  <div class="footer-top">

    <div class="footer-col">
      <img src="https://cdn-icons-png.flaticon.com/512/201/201623.png" alt="Cute Airplane" width="150">

      <h4>LutsalAir</h4>
      <p>📱 WhatsApp<br><b>+62 898 6234 697</b></p>
      <p>📧 Email<br><b>rawr10@lutsalair.com</b></p>
      <p>🎧 Call Center Indonesia<br><b>+62 804 1500 878</b></p>
      <p>🌍 Internasional<br><b>+62 21 3973 0888</b></p>
    </div>

    <div class="footer-col">
      <h5>Perusahaan</h5>
      <a href="#">Tentang Kami</a>
      <a href="#">Blog</a>
      <a href="#">Karier</a>
      <a href="#">Afiliasi</a>
      <a href="#">Perlindungan Konsumen</a>
    </div>

    <div class="footer-col">
      <h5>Produk</h5>
      <a href="#">Tiket Pesawat</a>
      <a href="#">Domestik</a>
      <a href="#">Internasional</a>
      <a href="#">Group Booking</a>
    </div>

    <div class="footer-col">
      <h5>Dukungan</h5>
      <a href="#">Pusat Bantuan</a>
      <a href="#">Syarat & Ketentuan</a>
      <a href="#">Kebijakan Privasi</a>
      <a href="#">Hubungi Kami</a>
    </div>

    <div class="footer-col">
      <h5>Lebih Murah di Aplikasi</h5>
      <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" class="store">
      <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" class="store">
    </div>

  </div>

  <hr>

  <div class="footer-bottom">
    

    <div>
      <h6>Ikuti Kami</h6>
      <div class="social">
        <span>🌐</span>
        <span>📘</span>
        <span>📸</span>
        <span>🐦</span>
      </div>
    </div>
  </div>

  <div class="copyright">
    © 2025 LutsalAir. All rights reserved.
  </div>
</footer>