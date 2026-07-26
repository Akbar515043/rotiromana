<?php

header("Content-Type: application/json");


if(!isset($_FILES["bukti"])){

    echo json_encode([
        "success"=>false,
        "message"=>"Tidak ada file"
    ]);

    exit;

}


$file = $_FILES["bukti"];


$allowed = [
    "image/jpeg",
    "image/png",
    "image/jpg"
];


if(!in_array($file["type"],$allowed)){


    echo json_encode([
        "success"=>false,
        "message"=>"Format tidak valid"
    ]);

    exit;

}



$folder = "../../uploads/bukti/";


if(!is_dir($folder)){

    mkdir($folder,0777,true);

}



$ext = pathinfo(
    $file["name"],
    PATHINFO_EXTENSION
);



$nama =
"ROM-".
date("YmdHis").
".".$ext;



$path = $folder.$nama;



if(move_uploaded_file(
    $file["tmp_name"],
    $path
)){


    echo json_encode([

        "success"=>true,

        "file"=>$nama

    ]);


}else{


    echo json_encode([

        "success"=>false,

        "message"=>"Upload gagal"

    ]);


}


?>