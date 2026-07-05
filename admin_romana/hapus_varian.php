<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("location:login.php");
    exit;
}

require_once "koneksi.php";

$id = $_GET['id'];

$data =
mysqli_query(
$conn,
"SELECT gambar
FROM varian
WHERE id_varian='$id'"
);

$row =
mysqli_fetch_assoc($data);

if(
file_exists(
"uploads/".$row['gambar']
)
){
    unlink(
    "uploads/".$row['gambar']
    );
}

mysqli_query(
$conn,
"DELETE FROM varian
WHERE id_varian='$id'"
);

header(
"location:varian.php"
);

exit;