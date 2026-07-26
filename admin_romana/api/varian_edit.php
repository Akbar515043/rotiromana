<?php

include "koneksi.php";


$id =
$_POST['id_produk'];


$nama =
$_POST['nama_produk'];


$harga =
$_POST['harga'];


$stok =
$_POST['stok'];



$query =
mysqli_query(
$conn,

"UPDATE produk SET

nama_produk='$nama',

harga='$harga',

stok='$stok'


WHERE id_produk='$id'

"

);



if($query){

echo "success";

}else{

echo "error";

}

?>