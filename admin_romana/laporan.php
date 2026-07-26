<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

require "auth.php";


if(!superAdmin()){

die("Akses ditolak");

}

require_once "koneksi.php";

/* OMZET */

$qOmzet = mysqli_query(
$conn,
"SELECT SUM(total_bayar) AS omzet
FROM pesanan
WHERE status='Selesai'"
);

$omzet =
mysqli_fetch_assoc($qOmzet)['omzet'] ?? 0;


/* PESANAN SELESAI */

$qSelesai = mysqli_query(
$conn,
"SELECT COUNT(*) AS total
FROM pesanan
WHERE status='Selesai'"
);

$totalSelesai =
mysqli_fetch_assoc($qSelesai)['total'];


/* ROTI TERJUAL */

$qTerjual = mysqli_query(
$conn,
"SELECT SUM(jumlah) AS total
FROM detail_pesanan"
);

$totalRoti =
mysqli_fetch_assoc($qTerjual)['total'] ?? 0;


/* DATA LAPORAN */

$qLaporan = mysqli_query(
$conn,
"SELECT *
FROM pesanan
WHERE status='Selesai'
ORDER BY id_pesanan DESC"
);

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Laporan Penjualan</title>

<link rel="stylesheet"
href="css/laporan.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="container">

<a href="dashboard.php" class="back-dashboard-btn">
    <i class="fa-solid fa-arrow-left"></i>
    Dashboard
</a>

<h1>
📊 Laporan Penjualan Romana
</h1>

<div class="cards">

<div class="card">

<h3>Omzet</h3>

<p>

Rp <?= number_format(
$omzet,
0,
",",
"."
); ?>

</p>

</div>

<div class="card">

<h3>Pesanan Selesai</h3>

<p>

<?= $totalSelesai; ?>

</p>

</div>

<div class="card">

<h3>Roti Terjual</h3>

<p>

<?= $totalRoti; ?>

</p>

</div>

</div>

<table>

<thead>

<tr>

<th>ID</th>
<th>Pelanggan</th>
<th>Total</th>
<th>Pembayaran</th>
<th>Tanggal</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($qLaporan)){ ?>

<tr>

<td>
#RM<?= $row['id_pesanan']; ?>
</td>

<td>
<?= $row['nama_pelanggan']; ?>
</td>

<td>

Rp <?= number_format(
$row['total_bayar'],
0,
",",
"."
); ?>

</td>

<td>
<?= $row['metode_pembayaran']; ?>
</td>

<td>
<?= $row['tanggal']; ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>
