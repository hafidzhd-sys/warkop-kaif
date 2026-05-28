<?php
$meja = $_POST['meja'];

$menu = [
  "indomie" => ["nama"=>"Indomie","harga"=>10000],
  "ayam" => ["nama"=>"Ayam + Nasi","harga"=>15000],
  "roti" => ["nama"=>"Roti Bakar","harga"=>8000],
  "kopi" => ["nama"=>"Kopi","harga"=>5000],
  "nutrisari" => ["nama"=>"Nutrisari","harga"=>5000],
  "esteh" => ["nama"=>"Es Teh","harga"=>4000]
];

$total = 0;
$list = [];

foreach($menu as $key => $m){
  $qty = $_POST[$key] ?? 0;
  if($qty > 0){
    $sub = $qty * $m['harga'];
    $total += $sub;
    $list[] = ["nama"=>$m['nama'],"qty"=>$qty,"sub"=>$sub];
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0f0f0f;
  color:white;
}

.container {
  max-width:500px;
  margin:40px auto;
  padding:20px;
}

.card {
  background:#1c1c1c;
  padding:20px;
  border-radius:15px;
  box-shadow:0 10px 25px rgba(0,0,0,0.5);
}

.header {
  text-align:center;
  margin-bottom:20px;
}

.header h2 {
  margin:0;
}

.item {
  display:flex;
  justify-content:space-between;
  padding:10px 0;
  border-bottom:1px solid #333;
}

.total {
  text-align:right;
  font-size:18px;
  margin-top:15px;
  color:#f0a500;
  font-weight:bold;
}

.metode-box {
  margin-top:20px;
}

select {
  width:100%;
  padding:10px;
  border-radius:10px;
  border:none;
  background:#2a2a2a;
  color:white;
}

.qris, .cash {
  display:none;
  text-align:center;
  margin-top:15px;
  background:#2a2a2a;
  padding:15px;
  border-radius:10px;
}

.qris img {
  width:180px;
  border-radius:10px;
  margin-top:10px;
}

button {
  width:100%;
  margin-top:20px;
  padding:12px;
  border:none;
  border-radius:10px;
  background:#f0a500;
  font-weight:bold;
  cursor:pointer;
  transition:0.2s;
}

button:hover {
  background:#ffbb33;
}

.empty {
  text-align:center;
  opacity:0.7;
}
</style>
</head>

<body>

<div class="container">

<div class="card">

<div class="header">
<h2>Checkout</h2>
<p>Meja: <b><?= $meja ?></b></p>
</div>

<?php if(empty($list)): ?>
<p class="empty">Belum ada pesanan</p>
<?php else: ?>

<?php foreach($list as $item): ?>
<div class="item">
<span><?= $item['nama'] ?> x<?= $item['qty'] ?></span>
<span>Rp <?= number_format($item['sub']) ?></span>
</div>
<?php endforeach; ?>

<div class="total">
Total: Rp <?= number_format($total) ?>
</div>

<div class="metode-box">
<h3>Pilih Pembayaran</h3>

<select id="metode" onchange="pilih()">
<option value="">-- Pilih Metode --</option>
<option value="cash">💵 Cash</option>
<option value="qris">📱 QRIS</option>
</select>

<div class="qris" id="qris">
<p>Scan QRIS di bawah ini</p>
<img src="images/qris-warkop.jpeg">
<p>Silahkan tunjukkan bukti transfer ke kasir</p>
</div>

<div class="cash" id="cash">
<p>Silakan langsung bayar ke kasir 🙌</p>
</div>
</div>

<form action="proses_order.php" method="POST">
<input type="hidden" name="meja" value="<?= $meja ?>">
<input type="hidden" name="total" value="<?= $total ?>">
<input type="hidden" name="pesanan" value="<?php foreach($list as $i){ echo $i['nama'].' x'.$i['qty'].', '; } ?>">
<input type="hidden" name="metode" id="metodeInput">

<button>Kirim Pesanan</button>
</form>

<?php endif; ?>

</div>

</div>

<script>
function pilih(){
  let m = document.getElementById("metode").value;

  document.getElementById("metodeInput").value = m;

  document.getElementById("qris").style.display = (m==="qris")?"block":"none";
  document.getElementById("cash").style.display = (m==="cash")?"block":"none";
}
</script>

</body>
</html>