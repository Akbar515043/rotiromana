<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="checkout-container">

<h2>Data Pemesan</h2>

<form id="checkoutForm">

<input
type="text"
id="nama"
placeholder="Nama Lengkap"
required>

<input
type="text"
id="hp"
placeholder="Nomor WhatsApp"
required>

<textarea
id="alamat"
placeholder="Alamat Lengkap"
required>
</textarea>

<select id="metode">

<option value="COD">
COD
</option>

<option value="Transfer">
Transfer
</option>

</select>

<button type="submit">

Pesan Sekarang

</button>

</form>

</div>

<script src="js/checkout.js"></script>

</body>
</html>