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

$data = mysqli_query(
$conn,
"SELECT *
FROM pesanan
ORDER BY id_pesanan DESC"
);

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Pesanan Romana</title>

<link rel="stylesheet"
href="css/pesanan.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<a href="dashboard.php" class="back-btn">

<i class="fa-solid fa-arrow-left"></i>

Dashboard

</a>

<div class="container">

<h1>

<i class="fa-solid fa-box-open"></i>

Data Pesanan

</h1>

<div class="search-box">

<i class="fa-solid fa-magnifying-glass"></i>

<input
type="text"
id="searchInput"
placeholder="Cari nama atau nomor HP pelanggan">

</div>

<table>

<thead>

<tr>

<th>ID</th>
<th>Nama</th>
<th>No.HP</th>
<th>Paket</th>
<th>Total</th>
<th>Pembayaran</th>
<th>Bukti</th>
<th>Pengiriman</th>
<th>Status</th>
<th>Tanggal & Waktu</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td>
<?= $row['id_pesanan']; ?>
</td>

<td>
<?= $row['nama_pelanggan']; ?>
</td>

<td>
<?= $row['no_hp']; ?>
</td>

<td>

<pre class="paket-text">

<?= htmlspecialchars($row['detail_paket']); ?>

</pre>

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

<?php if(!empty($row['bukti_pembayaran'])){ ?>

<img 
src="../uploads/bukti/<?= $row['bukti_pembayaran']; ?>"
class="bukti-preview"
onclick="showImage(this.src)"
>

<?php }else{ ?>

<span class="no-bukti">
-
</span>

<?php } ?>

</td>

<td>
<?= $row['pengiriman']; ?>
</td>

<td class="status-cell">


<span class="
<?php

if($row['status']=="Pending"){
echo "pending";
}

elseif($row['status']=="Diproses"){
echo "diproses";
}

elseif($row['status']=="Selesai"){
echo "selesai";
}

else{
echo "dibatalkan";
}

?>
">

<?= $row['status']; ?>

</span>



<form
class="status-form"
action="update_status.php"
method="POST">


<input
type="hidden"
name="id"
value="<?= $row['id_pesanan']; ?>">



<select name="status">

<option value="Pending"
<?= $row['status']=="Pending"?"selected":"";?>>
Pending
</option>


<option value="Diproses"
<?= $row['status']=="Diproses"?"selected":"";?>>
Diproses
</option>


<option value="Selesai"
<?= $row['status']=="Selesai"?"selected":"";?>>
Selesai
</option>


<option value="Dibatalkan"
<?= $row['status']=="Dibatalkan"?"selected":"";?>>
Dibatalkan
</option>


</select>



<button type="submit">

<i class="fa-solid fa-check"></i>

</button>


</form>


</td>

<td>
<?= $row['tanggal']; ?>
</td>

<td class="action-cell">

<button
class="btn-detail"

data-id="<?= $row['id_pesanan']; ?>"

data-nama="<?= htmlspecialchars($row['nama_pelanggan']); ?>"

data-hp="<?= htmlspecialchars($row['no_hp']); ?>"

data-alamat="<?= htmlspecialchars($row['alamat']); ?>"

data-pengiriman="<?= htmlspecialchars($row['pengiriman']); ?>"

data-catatan="<?= htmlspecialchars($row['catatan']); ?>"

data-paket="<?= htmlspecialchars($row['detail_paket']); ?>"

data-total="<?= number_format($row['total_bayar'],0,",","."); ?>"

data-metode="<?= $row['metode_pembayaran']; ?>"

data-status="<?= $row['status']; ?>">

Detail

</button>


<a
class="btn-delete"
href="hapus_pesanan.php?id=<?= $row['id_pesanan']; ?>"
onclick="return confirm('Yakin ingin menghapus pesanan ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<div id="modalDetail" class="modal">

<div class="modal-content">

<span class="close">
&times;
</span>

<h2>
Detail Pesanan
</h2>

<div id="detailContent">
</div>

</div>

</div>

<div id="imgPreviewModal" class="img-preview-modal">

<img id="bigPreview">

</div>

<script src="js/pesanan.js"></script>

</body>
</html>