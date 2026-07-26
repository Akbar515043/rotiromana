<?php

require_once "koneksi.php";


if(!isset($_POST['nama_paket'])){

    die("Data tidak ditemukan");

}



$nama = mysqli_real_escape_string(
$conn,
$_POST['nama_paket']
);


$isi = (int)$_POST['isi_roti'];


$harga = (int)$_POST['harga'];


$status = mysqli_real_escape_string(
$conn,
$_POST['status']
);



$query = mysqli_query(

$conn,

"INSERT INTO paket
(
nama_paket,
isi_roti,
harga,
status
)

VALUES
(
'$nama',
'$isi',
'$harga',
'$status'
)"

);



if($query){

header(
"Location: paket.php?success=tambah"
);

exit;


}else{


echo mysqli_error($conn);


}


?>