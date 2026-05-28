<?php
$meja = $_GET['meja'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
<title>Warkop Kaif</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {margin:0;font-family:Poppins;background:#0f0f0f;color:white;}

header {
  text-align:center;
  padding:50px;
  background:linear-gradient(135deg,#1c1c1c,#2b2b2b);
}

/* 🔥 tombol status */
.cek-status-box {
  position:fixed;
  top:20px;
  right:20px;
  z-index:999;
}

.cek-status-box button {
  background:#f0a500;
  border:none;
  padding:10px 15px;
  border-radius:10px;
  cursor:pointer;
  font-weight:bold;
}

.container {max-width:1100px;margin:auto;padding:20px;}

.section-title {color:#f0a500;margin-top:40px;}

.menu-grid {
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:20px;
}

.card {
  background:#1c1c1c;
  border-radius:15px;
  overflow:hidden;
  text-align:center;
  padding-bottom:15px;
  transition:0.3s;
}

.card:hover {transform:scale(1.03);}

.card img {width:100%;height:180px;object-fit:cover;}

button {
  background:#f0a500;
  border:none;
  padding:10px;
  border-radius:8px;
  cursor:pointer;
  margin-top:10px;
}

.qty-box {
  display:none;
  justify-content:center;
  gap:10px;
  margin-top:10px;
}

.qty-box input {
  width:40px;
  text-align:center;
  background:#000;
  color:white;
  border:none;
}

.submit-btn {
  width:100%;
  margin-top:30px;
  padding:15px;
  border-radius:10px;
  font-weight:bold;
}

.overlay {
  position:fixed;
  width:100%;
  height:100%;
  background:black;
  display:flex;
  justify-content:center;
  align-items:center;
}
</style>
</head>

<body>

<?php if(!$meja): ?>
<div class="overlay"><h2>Scan QR Meja Dulu</h2></div>
<?php endif; ?>

<!-- 🔥 PESANAN SAYA -->
<div class="cek-status-box">
  <button onclick="cekStatus()">Pesanan Saya</button>
</div>

<header>
<h1>WARKOP KAIF</h1>
<p>Meja: <?= $meja ?></p>
</header>

<div class="container">

<form action="checkout.php" method="POST">
<input type="hidden" name="meja" value="<?= $meja ?>">

<h2 class="section-title">🍽️ Makanan</h2>
<div class="menu-grid">

<?php
$menu = [
["id"=>"indomie","nama"=>"Indomie","harga"=>10000,"img"=>"Indomie.jpg"],
["id"=>"ayam","nama"=>"Ayam + Nasi","harga"=>15000,"img"=>"Ayam-Nasi.jpg"],
["id"=>"roti","nama"=>"Roti Bakar","harga"=>8000,"img"=>"roti-bakar.jpg"]
];
foreach($menu as $m):
?>

<div class="card">
<img src="images/<?= $m['img'] ?>">
<h3><?= $m['nama'] ?></h3>
<p>Rp <?= number_format($m['harga']) ?></p>

<button type="button" onclick="pesan('<?= $m['id'] ?>')">Pesan</button>

<div class="qty-box" id="box-<?= $m['id'] ?>">
<button type="button" onclick="kurang('<?= $m['id'] ?>')">-</button>
<input type="number" name="<?= $m['id'] ?>" id="<?= $m['id'] ?>" value="0">
<button type="button" onclick="tambah('<?= $m['id'] ?>')">+</button>
</div>
</div>

<?php endforeach; ?>
</div>

<h2 class="section-title">🥤 Minuman</h2>
<div class="menu-grid">

<?php
$minuman = [
["id"=>"kopi","nama"=>"Kopi","harga"=>5000,"img"=>"kopi.jpg"],
["id"=>"nutrisari","nama"=>"Nutrisari","harga"=>5000,"img"=>"nutrisari.jpg"],
["id"=>"esteh","nama"=>"Es Teh","harga"=>4000,"img"=>"es-teh.jpg"]
];
foreach($minuman as $m):
?>

<div class="card">
<img src="images/<?= $m['img'] ?>">
<h3><?= $m['nama'] ?></h3>
<p>Rp <?= number_format($m['harga']) ?></p>

<button type="button" onclick="pesan('<?= $m['id'] ?>')">Pesan</button>

<div class="qty-box" id="box-<?= $m['id'] ?>">
<button type="button" onclick="kurang('<?= $m['id'] ?>')">-</button>
<input type="number" name="<?= $m['id'] ?>" id="<?= $m['id'] ?>" value="0">
<button type="button" onclick="tambah('<?= $m['id'] ?>')">+</button>
</div>
</div>

<?php endforeach; ?>
</div>

<button class="submit-btn">Checkout</button>

</form>
</div>

<script>
function pesan(id){
  let box = document.getElementById("box-"+id);
  let input = document.getElementById(id);
  box.style.display="flex";
  if(input.value==0){input.value=1;}
}

function tambah(id){let el=document.getElementById(id); el.value=parseInt(el.value)+1;}
function kurang(id){let el=document.getElementById(id); if(el.value>0){el.value--;}}
function cekStatus(){
  let nomor=localStorage.getItem("nomorTerakhir");
  if(!nomor){alert("Belum ada pesanan!");return;}
  window.location="cek_status.php?nomor="+nomor;
}
</script>

</body>
</html>