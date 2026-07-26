<?php

require_once "koneksi.php";


if(!isset($_POST['id_paket'])){

    die("ID paket tidak ditemukan");

}



$id = (int)$_POST['id_paket'];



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

"UPDATE paket SET

nama_paket='$nama',

isi_roti='$isi',

harga='$harga',

status='$status'


WHERE id_paket='$id'"

);



if($query){


header(
"Location: paket.php?success=update"
);

exit;


}else{


echo mysqli_error($conn);


}


?>