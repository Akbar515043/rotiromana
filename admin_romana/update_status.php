<?php

require_once "koneksi.php";

$id = $_POST['id'];
$status = $_POST['status'];

mysqli_query(
    $conn,
    "UPDATE pesanan
     SET status='$status'
     WHERE id_pesanan='$id'"
);

header("Location: pesanan.php");
exit;

?>