<?php

include "koneksi.php";

$nama = $_POST['nama_varian'];
$stok = $_POST['stok'];
$status = $_POST['status'];

$gambar = "";

if(isset($_FILES['gambar'])){

    $gambar =
    time()."_".$_FILES['gambar']['name'];

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        "../admin/uploads/".$gambar
    );
}

$query = mysqli_query(

$conn,

"INSERT INTO varian
(
nama_varian,
stok,
gambar,
status
)

VALUES

(
'$nama',
'$stok',
'$gambar',
'$status'
)"

);

if($query){

echo "success";

}else{

echo "failed";

}

?>