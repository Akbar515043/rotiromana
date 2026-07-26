<?php

require_once "koneksi.php";

$id = $_GET['id'];

/* hapus detail pesanan */

mysqli_query(
    $conn,
    "DELETE FROM detail_pesanan
     WHERE id_pesanan='$id'"
);

/* hapus pesanan */

mysqli_query(
    $conn,
    "DELETE FROM pesanan
     WHERE id_pesanan='$id'"
);

header("Location: pesanan.php");
exit;

?>