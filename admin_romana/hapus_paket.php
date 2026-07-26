<?php

require_once "koneksi.php";


if(!isset($_GET['id'])){

    die("ID paket tidak ditemukan");

}



$id = (int)$_GET['id'];



$query = mysqli_query(

$conn,

"DELETE FROM paket

WHERE id_paket='$id'"

);



if($query){


header(
"Location: paket.php?success=hapus"
);

exit;


}else{


echo mysqli_error($conn);


}


?>