<?php

require_once "koneksi.php";

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
Lupa Password Admin | Romana
</title>


<link rel="stylesheet" href="css/lupa_password.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


</head>


<body>


<!-- FLOATING BACKGROUND -->

<div class="blob blob1"></div>
<div class="blob blob2"></div>
<div class="blob blob3"></div>



<div class="reset-container">


<div class="reset-card">



<div class="logo">

<img src="assets/Logo.png">

</div>



<h1>
Lupa Password
</h1>


<p>
Reset password akun admin Roti Romana
</p>



<form action="reset_password.php" method="POST">



<div class="input-group">

<i class="fa-solid fa-user"></i>

<input 
type="text"
name="username"
placeholder="Username Admin"
required>

</div>




<div class="input-group">

<i class="fa-solid fa-key"></i>

<input 
type="text"
name="reset_code"
placeholder="Kode Pemulihan"
required>

</div>




<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input 
type="password"
name="password"
placeholder="Password Baru"
required>

</div>




<button>

<i class="fa-solid fa-rotate"></i>

Reset Password

</button>



</form>




<a href="login.php" class="back-login">

<i class="fa-solid fa-arrow-left"></i>

Kembali ke Login

</a>



</div>


</div>



</body>

</html>