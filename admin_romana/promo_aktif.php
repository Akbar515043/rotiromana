<?php

require_once "auth.php";
loginCheck();

require_once "koneksi.php";

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE promo
SET aktif=1
WHERE id=$id
");

header("Location: promo.php");
exit;