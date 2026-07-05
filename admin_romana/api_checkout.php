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
no_hp,
alamat,
total,
diskon,
total_bayar,
metode_pembayaran,
status

)

VALUES(

'$nama',
'$hp',
'$alamat',
'$total',
'$diskon',
'$totalBayar',
'$metode',
'Pending'

)"
);

echo json_encode([
"success"=>true
]);