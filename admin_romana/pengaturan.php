<?php

session_start();

if(!isset($_SESSION['admin'])){
header("location:login.php");
exit;
}


require_once "koneksi.php";


$q=mysqli_query(
$conn,
"SELECT * FROM admin_setting LIMIT 1"
);


$data=mysqli_fetch_assoc($q);


?>


<!DOCTYPE html>

<html>

<head>

<title>Pengaturan Admin</title>


<link rel="stylesheet"
href="css/pengaturan.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


</head>


<body>

<a href="dashboard.php" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i>
    Dashboard
</a>

<div class="setting-card">


<h1>
⚙️ Pengaturan Admin
</h1>



<form
id="settingForm"
action="simpan_pengaturan.php"
method="POST"
enctype="multipart/form-data">



<div class="profile">

    <img
        id="previewFoto"
        src="<?= !empty($data['foto'])
        ?
        '../uploads/profile/'.$data['foto']
        :
        'assets/no-image.png'; ?>">

    <label class="upload-btn" for="fotoInput">

        <i class="fa-solid fa-camera"></i>

        Ganti Foto

    </label>

    <input
        type="file"
        id="fotoInput"
        name="foto"
        accept="image/*"
        hidden>

</div>

<label>
Username
</label>


<input
type="text"
name="username"
value="<?= $data['username']; ?>">



<label>
Password Baru
</label>


<div class="password-box">

<input
type="password"
id="password"
name="password"
placeholder="Kosongkan jika tidak diganti">

<label>
Kode Pemulihan Password
</label>


<input
type="text"
name="reset_code"
value="<?= $data['reset_code']; ?>"
placeholder="Kode untuk lupa password">

<button
type="button"
id="togglePassword">

<i class="fa-solid fa-eye"></i>

</button>

</div>

<button>

💾 Simpan Pengaturan

</button>


</form>


</div>

<script src="js/pengaturan.js"></script>

</body>

</html>