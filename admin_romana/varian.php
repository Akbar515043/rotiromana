<?php

session_start();

require_once "koneksi.php";

/* TOTAL VARIAN */

$qTotal = mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM varian"
);

$totalVarian =
mysqli_fetch_assoc($qTotal)['total'];

/* TOTAL STOK */

$qStok = mysqli_query(
$conn,
"SELECT SUM(stok) total
FROM varian"
);

$totalStok =
mysqli_fetch_assoc($qStok)['total'];

/* TOTAL TERJUAL */

$qTerjual = mysqli_query(
$conn,
"SELECT SUM(terjual) total
FROM varian"
);

$totalTerjual =
mysqli_fetch_assoc($qTerjual)['total'];

$data =
mysqli_query(
$conn,
"SELECT * FROM varian
ORDER BY id_varian DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Varian Roti</title>

<link rel="stylesheet"
href="css/varian.css">

</head>

<body>

<div class="varian-container">

<a
href="dashboard.php"
class="btn-dashboard">

← Dashboard

</a>

<h1>🍞 Kelola Varian Roti</h1>

<div class="stats-row">

<div class="stat-box">
<h3><?= $totalVarian ?></h3>
<p>Total Varian</p>
</div>

<div class="stat-box">
<h3><?= $totalStok ?></h3>
<p>Total Stok</p>
</div>

<div class="stat-box">
<h3><?= $totalTerjual ?></h3>
<p>Total Terjual</p>
</div>

</div>

<div class="top-action">

<a
href="tambah_varian.php"
class="btn-add">

+ Tambah Varian

</a>

<div class="search-box">

<input
type="text"
id="searchVarian"
placeholder="Cari varian roti...">

</div>

</div>

<table class="varian-table">

<thead>

<tr>

<th>ID</th>
<th>Gambar</th>
<th>Nama Varian</th>
<th>Stok</th>
<th>Terjual</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody id="varianTable">

<?php while($row =
mysqli_fetch_assoc($data)){ ?>

<tr>

<td>
<?= $row['id_varian'] ?>
</td>

<td>

<img
src="../uploads/<?= htmlspecialchars($row['gambar']); ?>"
class="img-roti"
alt="<?= htmlspecialchars($row['nama_varian']); ?>">

</td>

<td>

<b>
<?= $row['nama_varian'] ?>
</b>

</td>

<td>

<?php

if($row['stok'] <= 10){

echo
"<span class='stok-habis'>"
.$row['stok'].
"</span>";

}else{

echo $row['stok'];

}

?>

</td>

<td>

<?= $row['terjual'] ?>

</td>

<td>

<?php

if($row['status']=="Aktif"){

echo
"<span class='badge success'>
Aktif
</span>";

}else{

echo
"<span class='badge danger'>
Nonaktif
</span>";

}

?>

</td>

<td>

<a
href="edit_varian.php?id=<?= $row['id_varian'] ?>"
class="btn-edit">

Edit

</a>

<a
href="hapus_varian.php?id=<?= $row['id_varian'] ?>"
class="btn-delete"
onclick="return confirm('Hapus varian ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<script src="js/varian.js"></script>

</body>
</html>