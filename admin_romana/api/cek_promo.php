<?php

require_once "../koneksi.php";

header("Content-Type: application/json");

error_reporting(0);


$kode = strtoupper(trim($_GET['kode'] ?? ""));


if($kode==""){

echo json_encode([
    "success"=>false,
    "message"=>"Kode promo kosong"
]);

exit;

}



$query=mysqli_query(
$conn,
"
SELECT *
FROM promo
WHERE kode='$kode'
AND aktif=1
LIMIT 1
"
);



if(!$query){

echo json_encode([
    "success"=>false,
    "message"=>"Database error"
]);

exit;

}



if(mysqli_num_rows($query)==0){


echo json_encode([

"success"=>false,

"message"=>"Promo tidak ditemukan"

]);


exit;

}



$data=mysqli_fetch_assoc($query);



echo json_encode([

"success"=>true,

"kode"=>$data['kode'],

"diskon"=>(int)$data['diskon']

]);


?>