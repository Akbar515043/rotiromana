<?php

header("Content-Type: application/json");

require_once "koneksi.php";

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$nama    = $data['nama'];
$wa      = $data['wa'];
$alamat  = $data['alamat'];
$total   = $data['total'];
$payment = $data['payment'];

$query = mysqli_query(
$conn,
"INSERT INTO pesanan
(
nama_pelanggan,
no_hp,
alamat,
total,
diskon,
total_bayar,
metode_pembayaran,
status
)

VALUES
(
'$nama',
'$wa',
'$alamat',
'$total',
0,
'$total',
'$payment',
'Pending'
)"
);

if($query){

echo json_encode([
"success" => true
]);

}else{

echo json_encode([
"success" => false
]);

}

?>