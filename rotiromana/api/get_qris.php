<?php

header("Content-Type: application/json");


$file = "uploads/qrcode/qris.png";


echo json_encode([

    "sukses" => true,

    "gambar" => $file

]);

?>