<?php

session_start();

require "auth.php";

if(!superAdmin()){
    die("Akses ditolak");
}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Paket</title>

<link rel="stylesheet"
href="css/tambah_paket.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="form-container">

<h2>

<i class="fa-solid fa-box-open"></i>

Tambah Paket

</h2>


<form
id="formTambahPaket"
action="simpan_paket.php"
method="POST">


<div class="form-group">

<label>
Nama Paket
</label>

<input
type="text"
name="nama_paket"
id="nama_paket"
required>

</div>



<div class="form-group">

<label>
Isi Roti
</label>

<input
type="number"
name="isi_roti"
id="isi_roti"
required>

</div>



<div class="form-group">

<label>
Harga
</label>

<input
type="number"
name="harga"
id="harga"
required>

</div>



<div class="form-group">

<label>
Status
</label>

<select name="status">

<option value="Aktif">
Aktif
</option>

<option value="Nonaktif">
Nonaktif
</option>

</select>

</div>



<div class="button-area">


<button
type="submit"
class="btn-save">

<i class="fa-solid fa-floppy-disk"></i>

Simpan

</button>


<a
href="paket.php"
class="btn-back">

Kembali

</a>


</div>


</form>


</div>

<script src="js/tambah_paket.js"></script>

</body>

</html>