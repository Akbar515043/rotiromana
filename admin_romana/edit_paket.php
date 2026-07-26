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


if(!isset($_GET['id'])){

    die("ID paket tidak ditemukan");

}

$id = (int)$_GET['id'];


$query = mysqli_query(
$conn,
"SELECT *
FROM paket
WHERE id_paket='$id'"
);


$data = mysqli_fetch_assoc($query);


if(!$data){

    die("Data paket tidak ditemukan");

}


?>


<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">


<title>Edit Paket Romana</title>


<link rel="stylesheet"
href="css/edit_paket.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


</head>


<body>


<div class="container">


<a href="paket.php" class="back">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>



<div class="card">


<h1>

<i class="fa-solid fa-pen"></i>

Edit Paket Roti

</h1>



<form action="update_paket.php"
method="POST">



<input type="hidden"
name="id_paket"
value="<?= $data['id_paket']; ?>">



<div class="form-group">

<label>
Nama Paket
</label>

<input type="text"
name="nama_paket"
value="<?= htmlspecialchars($data['nama_paket']); ?>"
required>

</div>




<div class="form-group">

<label>
Isi Roti
</label>


<input type="number"
name="isi_roti"
value="<?= $data['isi_roti']; ?>"
required>


</div>





<div class="form-group">


<label>
Harga
</label>


<input type="number"
name="harga"
value="<?= $data['harga']; ?>"
required>


</div>






<div class="form-group">


<label>
Status
</label>


<select name="status">


<option value="Aktif"

<?= $data['status']=="Aktif"?"selected":""; ?>

>

Aktif

</option>



<option value="Nonaktif"

<?= $data['status']=="Nonaktif"?"selected":""; ?>

>

Nonaktif

</option>



</select>


</div>




<button type="submit"
class="btn-save">


<i class="fa-solid fa-save"></i>

Simpan Perubahan


</button>

<a href="paket.php" class="btn-back">

Kembali

</a>



</form>


</div>


</div>



<script src="js/edit_paket.js"></script>


</body>

</html>