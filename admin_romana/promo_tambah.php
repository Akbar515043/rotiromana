<?php

require_once "auth.php";
loginCheck();

require_once "koneksi.php";

if(isset($_POST['simpan'])){

    $kode = strtoupper(trim($_POST['kode']));
    $diskon = (int)$_POST['diskon'];
    $aktif = (int)$_POST['aktif'];

    $cek = mysqli_query($conn,"
    SELECT *
    FROM promo
    WHERE kode='$kode'
    ");

    if(mysqli_num_rows($cek)>0){

        $error = "Kode promo sudah digunakan.";

    }else{

        mysqli_query($conn,"
        INSERT INTO promo
        (kode,diskon,aktif,dipakai)

        VALUES

        (
        '$kode',
        '$diskon',
        '$aktif',
        0
        )
        ");

        header("Location: promo.php");
        exit;

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah Promo</title>

<link rel="stylesheet" href="css/promo.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="form-page">

<h1>

Tambah Promo

</h1>

<?php

if(isset($error)){

echo "<div class='error-box'>$error</div>";

}

?>

<form method="post">

<label>

Kode Promo

</label>

<input
type="text"
name="kode"
required>

<label>

Diskon (%)

</label>

<input
type="number"
name="diskon"
min="1"
max="100"
required>

<label>

Status

</label>

<select name="aktif">

<option value="1">

Aktif

</option>

<option value="0">

Nonaktif

</option>

</select>

<br><br>

<button
type="submit"
name="simpan"
class="btn-save">

Simpan Promo

</button>

<a
href="promo.php"
class="btn-back">

Kembali

</a>

</form>

</div>

</body>

</html>