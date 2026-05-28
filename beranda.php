<!DOCTYPE html>
<html>
<head>
<title>Warkop Kaif</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
  margin:0;
  font-family:Poppins;
  background:#0f0f0f;
  color:white;
}

/* HERO */
.hero {
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
  background:linear-gradient(135deg,#1c1c1c,#000);
}

.hero h1 {
  font-size:50px;
}

.hero p {
  color:#ccc;
}

.btn {
  padding:15px 25px;
  background:#f0a500;
  border:none;
  border-radius:10px;
  font-size:18px;
  cursor:pointer;
  margin-top:15px;
}

/* SECTION */
.section {
  padding:60px 20px;
  text-align:center;
}

.section h2 {
  color:#f0a500;
}

/* MENU */
.menu-preview {
  display:flex;
  justify-content:center;
  gap:20px;
  flex-wrap:wrap;
  margin-top:30px;
}

.card {
  background:#1c1c1c;
  border-radius:15px;
  padding:15px;
  width:200px;
}

.card img {
  width:100%;
  border-radius:10px;
}

/* 🔥 WHATSAPP FLOAT MODERN */
.wa-float {
  position:fixed;
  bottom:20px;
  right:20px;
  background:#25D366;
  width:60px;
  height:60px;
  border-radius:50%;
  display:flex;
  justify-content:center;
  align-items:center;
  font-size:28px;
  cursor:pointer;
  box-shadow:0 5px 20px rgba(0,0,0,0.6);
  transition:0.3s;
}

.wa-float:hover {
  transform:scale(1.1);
}

/* tooltip */
.wa-text {
  position:fixed;
  bottom:30px;
  right:90px;
  background:#1c1c1c;
  padding:8px 12px;
  border-radius:8px;
  font-size:12px;
  opacity:0;
  transition:0.3s;
}

.wa-float:hover + .wa-text {
  opacity:1;
}
</style>

</head>

<body>

<!-- HERO -->
<div class="hero">
  <div>
    <h1>WARKOP KAIF ☕</h1>
    <p>Tempat nongkrong santai, murah, dan penuh cerita.</p>

    <button class="btn" onclick="masukMenu()">Pesan Sekarang</button>
  </div>
</div>

<!-- TENTANG -->
<div class="section">
  <h2>Tentang Kami</h2>
  <p>
    Warkop Kaif adalah tempat nongkrong nyaman dengan suasana santai,
    cocok untuk kumpul bareng teman, nugas, atau sekadar ngopi santai.
  </p>
</div>

<!-- MENU -->
<div class="section">
  <h2>Menu Favorit</h2>

  <div class="menu-preview">
    <div class="card">
      <img src="images/indomie.jpg">
      <h4>Indomie</h4>
    </div>

    <div class="card">
      <img src="images/kopi.jpg">
      <h4>Kopi</h4>
    </div>

    <div class="card">
      <img src="images/roti.jpg">
      <h4>Roti Bakar</h4>
    </div>
  </div>
</div>

<!-- 🔥 WA FLOAT -->
<div class="wa-float" onclick="waAdmin()">
  💬
</div>
<div class="wa-text">Chat Admin</div>

<script>
// 🔥 MASUK MENU
function masukMenu(){
  let params = new URLSearchParams(window.location.search);
  let meja = params.get("meja");

  if(!meja){
    meja = prompt("Masukkan nomor meja:");
  }

  if(!meja){
    alert("Nomor meja wajib diisi!");
    return;
  }

  window.location.href = "index.php?meja=" + meja;
}

// 🔥 WHATSAPP ADMIN
function waAdmin(){
  let nomor = "6289507889372"; // 🔥 GANTI NOMOR KAMU
  let pesan = "Halo admin Warkop Kaif, saya ingin bertanya";

  window.open("https://wa.me/" + nomor + "?text=" + encodeURIComponent(pesan));
}
</script>

</body>
</html>