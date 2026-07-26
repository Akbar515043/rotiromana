<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Romana</title>

<link rel="stylesheet" href="css/login.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="bg-animation"></div>

<div class="login-wrapper">

<div class="login-card">

<div class="logo-area">

<img
src="assets/Logo.png"
alt="Romana">

<h1>Admin Romana</h1>

<p>
Dashboard Management System
</p>

</div>

<form action="proses_login.php" method="POST">

<div class="input-group">

<i class="fa-solid fa-user-shield"></i>

<input
type="text"
id="username"
name="username"
autocomplete="username"
required>

<label>Username Admin</label>

</div>

<div class="input-group">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="password"
name="password"
autocomplete="current-password"
required>

<label>Password</label>

<button
type="button"
class="toggle-password"
id="togglePassword">

<i class="fa-solid fa-eye"></i>

</button>

</div>

<button
type="submit"
class="login-btn">

<span>Masuk Dashboard</span>

<i
class="fa-solid fa-arrow-right">

</i>

</button>

</form>

<div class="extra-links">

<a href="lupa_password.php">
Lupa Password?
</a>

</div>

</div>

</div>

<script src="js/login.js"></script>

</body>
</html>