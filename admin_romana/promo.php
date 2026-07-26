<?php

require_once "auth.php";
loginCheck();

require_once "koneksi.php";

$data = mysqli_query($conn,"
SELECT *
FROM promo
ORDER BY id DESC
");

$qAktif=mysqli_query($conn,"
SELECT COUNT(*) total
FROM promo
WHERE aktif=1
");

$aktif=mysqli_fetch_assoc($qAktif)['total'];

$qNon=mysqli_query($conn,"
SELECT COUNT(*) total
FROM promo
WHERE aktif=0
");

$non=mysqli_fetch_assoc($qNon)['total'];

$qPakai=mysqli_query($conn,"
SELECT SUM(dipakai) total
FROM promo
");

$dipakai =
mysqli_fetch_assoc($qPakai)['total'] ?? 0;

$qDiskon=mysqli_query($conn,"
SELECT MAX(diskon) maksimal
FROM promo
");

$max =
mysqli_fetch_assoc($qDiskon)['maksimal'] ?? 0;

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Kelola Promo</title>

<link rel="stylesheet" href="css/promo.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<a href="dashboard.php" class="btn-back">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

<div class="page-header">

<h1>

🎁 Kelola Promo

</h1>

<p>

Kelola seluruh kode promo yang tersedia untuk pelanggan.

</p>

</div>

<br>

<a href="promo_tambah.php" class="btn-add">

<i class="fa-solid fa-plus"></i>

Tambah Promo

</a>

<br><br>


<table class="table-premium">

<tr>

<th>Kode</th>

<th>Diskon</th>

<th>Status</th>

<th>Dipakai</th>

<th>Aksi</th>

</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td>

<?= htmlspecialchars($row['kode']) ?>

</td>

<td>

<?= $row['diskon'] ?>%

</td>

<td>

<?php

if($row['aktif']){

echo "<span class='success'>Aktif</span>";

}else{

echo "<span class='danger'>Nonaktif</span>";

}

?>

</td>

<td>

<?= $row['dipakai'] ?>

kali

</td>

<td>

<a 
class="btn-edit"
href="promo_edit.php?id=<?= $row['id']; ?>">

<i class="fa-solid fa-pen"></i>

Edit

</a>

|

<?php

if($row['aktif']){

?>

<a
class="btn-red"
href="promo_hapus.php?id=<?=$row['id']?>"
onclick="return confirm('Nonaktifkan promo ini?')">

<i class="fa-solid fa-ban"></i>

Nonaktifkan

</a>

<?php }else{ ?>

<a
class="btn-green"
href="promo_aktif.php?id=<?=$row['id']?>">

<i class="fa-solid fa-check"></i>

Aktifkan

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

<div class="promo-stats">

<div class="promo-card">

<h4>

Promo Aktif

</h4>

<h2>

<?= $aktif ?>

</h2>

</div>

<div class="promo-card">

<h4>

Promo Nonaktif

</h4>

<h2>

<?= $non ?>

</h2>

</div>

<div class="promo-card">

<h4>

Total Digunakan

</h4>

<h2>

<?= $dipakai ?>

</h2>

</div>

<div class="promo-card">

<h4>

Diskon Terbesar

</h4>

<h2>

<?= $max ?>%

</h2>

</div>

</div>


</div>

</body>

</html>