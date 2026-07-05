<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

require_once "koneksi.php";

$id =
(int)$_GET['id'];

$data = mysqli_query(
$conn,
"SELECT *
FROM varian
WHERE id_varian='$id'"
);

$row =
mysqli_fetch_assoc($data);

if(!$row){

    die("Data varian tidak ditemukan.");

}

if(isset($_POST['update'])){

    $nama =
$_POST['nama_varian'];

$deskripsi =
$_POST['deskripsi'];

$stok =
$_POST['stok'];

    $status =
    $_POST['status'];

    $gambarBaru = $row['gambar'];

if(isset($_FILES['gambar']) && $_FILES['gambar']['error']==0){

    $namaUpload =
    time().'_'.basename($_FILES['gambar']['name']);

    if(
        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$namaUpload
        )
    ){

        if(

    !empty($row['gambar']) &&

    $row['gambar'] != "default.jpg" &&

    is_file("../uploads/".$row['gambar'])

){

    unlink("../uploads/".$row['gambar']);

}

        $gambarBaru = $namaUpload;
    }
}

    mysqli_query(
$conn,
"UPDATE varian SET

nama_varian='$nama',
deskripsi='$deskripsi',
stok='$stok',
status='$status',
gambar='$gambarBaru'

WHERE id_varian='$id'"
);

}
?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet"
href="css/edit_varian.css">

<meta charset="UTF-8">

<title>
Edit Varian
</title>

</head>

<body>

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>

<div class="edit-container">

<h1>
✏️ Edit Varian Roti
</h1>

<form
method="POST"
enctype="multipart/form-data">

<label>
Nama Varian
</label>

<input
type="text"
name="nama_varian"
value="<?= htmlspecialchars($row['nama_varian']); ?>"
required>

<label>
Deskripsi
</label>

<textarea
name="deskripsi"
rows="4"
required><?= htmlspecialchars($row['deskripsi']); ?></textarea>

<label>
Stok
</label>

<input
type="number"
name="stok"
value="<?= $row['stok']; ?>"
required>

<label>
Status
</label>

<select
name="status">

<option
value="Aktif"
<?= $row['status']=="Aktif"?"selected":""; ?>>
Aktif
</option>

<option
value="Nonaktif"
<?= $row['status']=="Nonaktif"?"selected":""; ?>>
Nonaktif
</option>

</select>

<label>Gambar Saat Ini</label>

<div class="preview-wrapper">

    <img
        id="preview"
        src="../uploads/<?= htmlspecialchars($row['gambar']); ?>"
        alt="<?= htmlspecialchars($row['nama_varian']); ?>">

</div>

<label>Ganti Gambar</label>

<input
type="file"
name="gambar"
id="gambar"
accept="image/*">

<p class="upload-info">
📷 Pilih gambar baru jika ingin mengganti gambar lama.
</p>

<div class="button-group">

<button
type="submit"
name="update"
class="btn-save">

💾 Update Varian

</button>

<a
href="varian.php"
class="btn-back">

← Kembali

</a>

</div>

</form>

</div>

<script src="js/edit_varian.js"></script>

</body>
</html>