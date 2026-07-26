<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

require_once "koneksi.php";

if(isset($_POST['simpan'])){

    $nama       = $_POST['nama_varian'];
    $deskripsi  = $_POST['deskripsi'];
    $stok       = $_POST['stok'];
    $status     = $_POST['status'];

    if($_FILES['gambar']['error'] == 0){

        $gambar =
        $_FILES['gambar']['name'];

        $tmp =
        $_FILES['gambar']['tmp_name'];

        $namaFile =
        time()."_".$gambar;

        move_uploaded_file(
$tmp,
"../uploads/".$namaFile
);

    }else{

        $namaFile =
        "default.jpg";

    }

    mysqli_query(
        $conn,
        "INSERT INTO varian
        (
        nama_varian,
        deskripsi,
        stok,
        terjual,
        status,
        gambar
        )
        VALUES
        (
        '$nama',
        '$deskripsi',
        '$stok',
        0,
        '$status',
        '$namaFile'
        )"
    );

    header(
        "location:varian.php"
    );

    exit;

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>
Tambah Varian
</title>

<link rel="stylesheet"
href="css/tambah_varian.css">

</head>

<body>

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<div class="form-container">

<h1 class="page-title">
🍞 Tambah Varian Roti
</h1>

<div class="info-box">
Tambahkan varian roti baru yang akan ditampilkan pada website Romana.
</div>

<form
method="POST"
enctype="multipart/form-data">

<div class="form-group">

<label>
Nama Varian
</label>

<input
type="text"
name="nama_varian"
required>

<label>
Deskripsi
</label>

<textarea
name="deskripsi"
rows="4"
required>
</textarea>

</div>

<label>
Stok
</label>

<input
type="number"
name="stok"
required>

<label>
Status
</label>

<select
name="status">

<option value="Aktif">
Aktif
</option>

<option value="Nonaktif">
Nonaktif
</option>

</select>

<div class="form-group">

<label>
Upload Gambar
</label>

<div class="preview-wrapper">

<img
src="assets/no-image.png"
id="previewImage"
class="preview-image">

</div>

<input
type="file"
name="gambar"
id="gambar"
accept="image/*"
required>

</div>


<div class="button-group">

<div class="button-group">

<button
type="submit"
name="simpan"
class="btn-save">

Simpan Varian

</button>

<a
href="varian.php"
class="btn-back">

Kembali

</a>

</div>

</form>

</div>

<script src="js/tambah_varian.js"></script>

</body>
</html>