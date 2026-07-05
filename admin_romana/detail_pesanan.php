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
Daftar Pesanan
</h4>

<ul>

<?php

while(
$item =
mysqli_fetch_assoc($detail)
){

?>

<li>

<?= $item['nama_varian']; ?>

(
<?= $item['jumlah']; ?> pcs
)

</li>

<?php } ?>

</ul>

<hr>

<h3>

Total :
Rp <?= number_format(
$data['total_bayar'],
0,
",",
"."
); ?>

</h3>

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