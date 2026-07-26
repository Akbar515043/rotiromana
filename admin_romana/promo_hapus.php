<?php

require_once "auth.php";
loginCheck();

require_once "koneksi.php";

if(!isset($_GET['id'])){

    header("Location: promo.php");
    exit;

}

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE promo
SET aktif=0
WHERE id='$id'
");

header("Location: promo.php");
exit;