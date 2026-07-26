<?php

require_once "auth.php";
loginCheck();

require_once "koneksi.php";

if(!isset($_GET['id'])){

    header("Location: promo.php");
    exit;

}

$id = (int)$_GET['id'];

$data = mysqli_query($conn,"
SELECT *
FROM promo
WHERE id='$id'
LIMIT 1
");

if(mysqli_num_rows($data)==0){

    header("Location: promo.php");
    exit;

}

$promo = mysqli_fetch_assoc($data);


if(isset($_POST['simpan'])){

$kodeBaru=strtoupper(trim($_POST['kode']));
$diskon=(int)$_POST['diskon'];
$aktif=(int)$_POST['aktif'];

mysqli_query($conn,"
UPDATE promo

SET

kode='$kodeBaru',
diskon='$diskon',
aktif='$aktif'

WHERE id='$id'
");

header("Location:promo.php");
exit;

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Promo</title>

<link rel="stylesheet" href="css/promo.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="form-page">

<h1>

🎁 Edit Promo

</h1>


<!-- PREVIEW -->

<div class="promo-preview">

<div class="promo-preview-code"
id="previewKode">

<?= $promo['kode']; ?>

</div>

<div class="promo-preview-disc">

DISKON

<span id="previewDiskon">

<?= $promo['diskon']; ?>

</span>

%

</div>

</div>


<form method="post">

<label>

Kode Promo

</label>

<input

type="text"

name="kode"

id="kode"

value="<?= htmlspecialchars($promo['kode']); ?>"

required

>

<small
id="cekKode">

</small>


<label>

Diskon

</label>

<input

type="range"

min="1"

max="100"

name="diskon"

id="diskon"

value="<?= $promo['diskon']; ?>"

>

<h2>

<span id="diskonText">

<?= $promo['diskon']; ?>

</span>

%

</h2>


<label>

Status

</label>

<select name="aktif">

<option
value="1"
<?= $promo['aktif']?"selected":""; ?>>

Aktif

</option>

<option
value="0"
<?= !$promo['aktif']?"selected":""; ?>>

Nonaktif

</option>

</select>

<br><br>

<button
class="btn-save"
name="simpan">

💾 Simpan Perubahan

</button>

<a

class="btn-danger"

href="promo_hapus.php?id=<?= $promo['id']; ?>"

onclick="return confirm('Nonaktifkan promo ini?')">

🚫 Nonaktifkan

</a>

<a
class="btn-back"

href="promo.php">

Kembali

</a>

</form>

</div>

<script src="js/promo.js"></script>

</body>

</html>