<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require "auth.php";

if (!superAdmin()) {
    die("Akses ditolak");
}

require_once "koneksi.php";

$paket = mysqli_query($conn,"
SELECT *
FROM paket
ORDER BY id_paket DESC
");

$totalPaket = mysqli_num_rows($paket);

$aktif = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM paket
WHERE status='Aktif'
"))['total'];

$nonaktif = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM paket
WHERE status='Nonaktif'
"))['total'];

$rata = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT AVG(harga) rata
FROM paket
"));

mysqli_data_seek($paket,0);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Kelola Paket</title>

<link rel="stylesheet"
href="css/paket.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="container">

<div class="header">

<div>

<h1>

<i class="fa-solid fa-box-open"></i>

Kelola Paket Roti

</h1>

<p>
Kelola seluruh paket penjualan Roti Romana
</p>

</div>

<a href="dashboard.php"
class="btn-back">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

</div>


<div class="stats">

<div class="card">

<i class="fa-solid fa-box"></i>

<h2><?= $totalPaket ?></h2>

<p>Total Paket</p>

</div>

<div class="card aktif">

<i class="fa-solid fa-circle-check"></i>

<h2><?= $aktif ?></h2>

<p>Paket Aktif</p>

</div>

<div class="card nonaktif">

<i class="fa-solid fa-ban"></i>

<h2><?= $nonaktif ?></h2>

<p>Paket Nonaktif</p>

</div>

<div class="card harga">

<i class="fa-solid fa-money-bill-wave"></i>

<h2>

Rp <?= number_format($rata['rata'] ?? 0,0,",",".") ?>

</h2>

<p>Harga Rata-rata</p>

</div>

</div>



<div class="toolbar">

<input

type="text"

id="search"

placeholder="Cari paket...">

<a
href="tambah_paket.php"
class="btn-add">

<i class="fa-solid fa-plus"></i>

Tambah Paket

</a>

</div>



<div class="table-wrapper">

<table id="tablePaket">

<thead>

<tr>

<th>ID</th>

<th>Nama Paket</th>

<th>Isi Roti</th>

<th>Harga</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($p=mysqli_fetch_assoc($paket)){ ?>

<tr>

<td><?= $p['id_paket'] ?></td>

<td><?= $p['nama_paket'] ?></td>

<td><?= $p['isi_roti'] ?> Roti</td>

<td>

Rp <?= number_format($p['harga'],0,",",".") ?>

</td>

<td>

<span class="badge <?= strtolower($p['status']) ?>">

<?= $p['status'] ?>

</span>

</td>

<td>

<a
href="edit_paket.php?id=<?= $p['id_paket']; ?>"
class="btn-edit">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<a

href="hapus_paket.php?id=<?= $p['id_paket'] ?>"

class="btn-delete"

onclick="return confirm('Hapus paket ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script src="js/paket.js"></script>

</body>
</html>