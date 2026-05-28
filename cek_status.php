<?php
include "koneksi.php";

$nomor = $_GET['nomor'] ?? '';

$data = mysqli_query($conn,"SELECT * FROM orders WHERE id='$nomor'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Status Pesanan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body{
  background:#0f0f0f;
  color:white;
  font-family:Poppins;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

.box{
  background:#1c1c1c;
  padding:30px;
  border-radius:15px;
  text-align:center;
  width:300px;
}

.status{
  font-size:22px;
  margin-top:10px;
}

.menunggu{color:#f0a500;}
.diproses{color:#00c3ff;}
.selesai{color:#4CAF50;}
</style>
</head>

<body>

<div class="box">

<h2>Status Pesanan</h2>

<?php if($d): ?>

<p>No. Pesanan: <b><?= $d['id'] ?></b></p>
<p>Meja: <?= $d['meja'] ?></p>

<div class="status <?= $d['status'] ?>">
<?= strtoupper($d['status']) ?>
</div>

<?php else: ?>
<p>Pesanan tidak ditemukan</p>
<?php endif; ?>

</div>

<script>
// 🔥 AUTO REFRESH
setTimeout(function(){
  location.reload();
},3000);
</script>

</body>
</html>