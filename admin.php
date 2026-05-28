<?php
include "koneksi.php";
$data = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Warkop</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
  background:#0f0f0f;
  color:white;
  font-family:Poppins;
  margin:0;
  padding:20px;
}

h1 {
  text-align:center;
  margin-bottom:30px;
}

table {
  width:100%;
  border-collapse:collapse;
}

th, td {
  padding:12px;
  text-align:center;
}

th {
  background:#1c1c1c;
}

tr {
  background:#2a2a2a;
  border-bottom:1px solid #444;
}

select {
  padding:5px;
  border-radius:6px;
  border:none;
}

.menunggu { color:#f0a500; }
.proses { color:#00c3ff; }
.selesai { color:#4CAF50; }
</style>
</head>

<body>

<h1>Admin Warkop</h1>

<table>
<tr>
<th>Meja</th>
<th>Pesanan</th>
<th>Total</th>
<th>Metode</th>
<th>Status</th>
</tr>

<?php while($d=mysqli_fetch_array($data)): ?>
<tr>

<td><?= $d['meja'] ?></td>
<td><?= $d['pesanan'] ?></td>
<td>Rp <?= number_format($d['total']) ?></td>
<td><?= $d['metode'] ?></td>

<td>
<form method="GET" action="update.php">

<input type="hidden" name="id" value="<?= $d['id'] ?>">

<select name="status" onchange="this.form.submit()"
class="<?= $d['status'] ?>">

<option value="menunggu" <?= $d['status']=="menunggu"?"selected":"" ?>>🟡 Menunggu</option>
<option value="diproses" <?= $d['status']=="diproses"?"selected":"" ?>>🔵 Diproses</option>
<option value="selesai" <?= $d['status']=="selesai"?"selected":"" ?>>🟢 Selesai</option>

</select>

</form>
</td>

</tr>
<?php endwhile; ?>

</table>

</body>
</html>