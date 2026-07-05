<?php

require_once "koneksi.php";

$id =
$_GET['id'];

$status =
$_GET['status'];

mysqli_query(

$conn,

"UPDATE pesanan
SET status='$status'
WHERE id_pesanan='$id'"

);

header(
"Location: detail_pesanan.php?id=".$id
);

?>