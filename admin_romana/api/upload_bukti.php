<?php

$folder = "../../uploads/bukti/";

if(!is_dir($folder)){
    mkdir($folder,0777,true);
}


if(isset($_FILES['bukti'])){


    $nama =
    time()."_".
    basename($_FILES['bukti']['name']);


    $target =
    $folder.$nama;


    if(move_uploaded_file(
        $_FILES['bukti']['tmp_name'],
        $target
    )){


        echo json_encode([
            "success"=>true,
            "file"=>$nama
        ]);

    }else{

        echo json_encode([
            "success"=>false
        ]);

    }


}else{

echo json_encode([
    "success"=>false
]);

}

?>