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


</head>


<body>


<div class="setting-card">


<h1>
⚙️ Pengaturan Admin
</h1>



<form action="simpan_pengaturan.php"
method="POST"
enctype="multipart/form-data">



<div class="profile">


<img
src="<?= !empty($data['foto'])
?
'../uploads/profile/'.$data['foto']
:
'assets/no-image.png'; ?>">


</div>


<label>
Foto Profil Admin
</label>


<input
type="file"
name="foto">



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


<input
type="password"
name="password"
placeholder="Kosongkan jika tidak diganti">



<label>
WhatsApp Pemilik
</label>


<input
type="text"
name="whatsapp"
value="<?= $data['whatsapp']; ?>">



<button>

💾 Simpan Pengaturan

</button>


</form>


</div>



</body>

</html>