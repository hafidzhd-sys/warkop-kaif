<?php
include "koneksi.php";

$meja = $_POST['meja'];
$pesanan = $_POST['pesanan'];
$total = $_POST['total'];
$metode = $_POST['metode'];

mysqli_query($conn,"INSERT INTO orders (meja,pesanan,total,status,metode)
VALUES ('$meja','$pesanan','$total','menunggu','$metode')");

$nomor = mysqli_insert_id($conn);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pesanan Berhasil</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
  margin:0;
  font-family:Poppins;
  background:#0f0f0f;
  color:white;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

.box {
  background:#1c1c1c;
  padding:30px;
  border-radius:20px;
  text-align:center;
  width:300px;
}

.kode {
  background:#000;
  padding:10px;
  margin:15px 0;
  border-radius:10px;
  color:#f0a500;
  font-size:20px;
}

.success {
  font-size:50px;
  color:#4CAF50;
}

button {
  width:100%;
  margin-top:10px;
  padding:12px;
  border:none;
  border-radius:10px;
  font-weight:bold;
  cursor:pointer;
}

.btn1 { background:#f0a500; }
.btn2 { background:#2a2a2a; color:white; }
</style>
</head>

<body>

<div class="box">

<div class="success">✔</div>

<h2>Pesanan Berhasil</h2>

<p>Meja: <b><?= $meja ?></b></p>

<div class="kode">No. Pesanan: <?= $nomor ?></div>

<p>Status: <b>MENUNGGU</b></p>

<button class="btn1" onclick="window.location='cek_status.php?nomor=<?= $nomor ?>'">
Cek Status Pesanan
</button>

<button class="btn2" onclick="window.location='index.php?meja=<?= $meja ?>'">
Pesan Lagi
</button>

</div>

<script>
// 🔥 SIMPAN NOMOR TERAKHIR
localStorage.setItem("nomorTerakhir", "<?= $nomor ?>");
</script>

</body>
</html>