<?php

require_once "koneksi.php";

$data =
json_decode(
file_get_contents("php://input"),
true
);

$nama =
$data['nama'];

$hp =
$data['hp'];

$alamat =
$data['alamat'];

$total =
$data['total'];

$diskon =
$data['diskon'];

$totalBayar =
$data['total_bayar'];

$metode =
$data['metode'];

mysqli_query(
$conn,
"INSERT INTO pesanan(

nama_pelanggan,
telepon,
alamat,
catatan,
pengiriman,
metode_pembayaran,

total,
total_bayar,

kode_promo,
diskon,
potongan,

status

)

VALUES(

'$nama',
'$telepon',
'$alamat',
'$catatan',
'$pengiriman',
'$metode',
$total,
$totalBayar,
'$kodePromo',
$diskon,
$potongan,

'Pending'

)"
);

if($kodePromo!=""){

mysqli_query($conn,"

UPDATE promo

SET digunakan=
digunakan+1

WHERE kode_promo='$kodePromo'

");

}

echo json_encode([
"success"=>true
]);