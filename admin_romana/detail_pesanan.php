<?php

require_once "koneksi.php";

$id = $_GET['id'];

$pesanan = mysqli_query(
$conn,
"SELECT *
FROM pesanan
WHERE id_pesanan='$id'
LIMIT 1"
);

$data =
mysqli_fetch_assoc($pesanan);

$detail = mysqli_query(
$conn,
"SELECT *
FROM detail_pesanan
WHERE id_pesanan='$id'"
);

?>

<div class="detail-box">

<h3>
Pesanan #RM<?= $data['id_pesanan']; ?>
</h3>

<hr>

<p>
<b>Nama :</b>
<?= $data['nama_pelanggan']; ?>
</p>

<p>
<b>HP :</b>
<?= $data['no_hp']; ?>
</p>

<p>
<b>Alamat :</b>
<?= $data['alamat']; ?>
</p>

<p>
<b>Pengiriman :</b>
<?= $data['pengiriman']; ?>
</p>

<p>
<b>Pembayaran :</b>
<?= $data['metode_pembayaran']; ?>
</p>

<p>
<b>Kode Promo :</b>
<?= !empty($data['kode_promo'])
? $data['kode_promo']
: "-"; ?>
</p>

<p>
<b>Status :</b>
<?= $data['status']; ?>
</p>

<p>
<b>Catatan :</b><br>

<?= !empty($data['catatan'])
? nl2br($data['catatan'])
: '-'; ?>

</p>

<hr>

<h4>
📦 Detail Paket
</h4>

<pre class="detail-paket">

<?= !empty($data['detail_paket'])
? htmlspecialchars($data['detail_paket'])
: '-'; ?>

</pre>

<h4>
🥖 Varian Roti
</h4>

<ul class="detail-varian">

<?php

while($item = mysqli_fetch_assoc($detail)){

?>

<li>

🍞

<?= htmlspecialchars($item['nama_varian']); ?>

<b>

x<?= $item['jumlah']; ?>

</b>

</li>

<?php } ?>

</ul>

<hr>

<div class="total-box">

<p>

Subtotal :

<b>

Rp <?= number_format($data['total'],0,",","."); ?>

</b>

</p>

<p>

Diskon :

<b>

Rp <?= number_format($data['diskon'],0,",","."); ?>

</b>

</p>

<hr>

<h3>

Total Bayar

<br>

Rp <?= number_format($data['total_bayar'],0,",","."); ?>

</h3>

</div>

<hr>

<h4>Ubah Status</h4>

<select id="statusPesanan">

<option value="Pending"
<?= $data['status']=="Pending"?"selected":""; ?>>
Pending
</option>

<option value="Diproses"
<?= $data['status']=="Diproses"?"selected":""; ?>>
Diproses
</option>

<option value="Selesai"
<?= $data['status']=="Selesai"?"selected":""; ?>>
Selesai
</option>

<option value="Dibatalkan"
<?= $data['status']=="Dibatalkan"?"selected":""; ?>>
Dibatalkan
</option>

</select>

<button
onclick="updateStatus(<?= $data['id_pesanan']; ?>)"
class="btn-save-status">

Simpan Status

</button>

</div>