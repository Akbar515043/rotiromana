<?php

session_start();

if(!isset($_SESSION['admin'])){
    exit;
}

require_once "koneksi.php";


$usernameLogin = $_SESSION['admin'];


$username = mysqli_real_escape_string(
    $conn,
    $_POST['username']
);

$reset_code = mysqli_real_escape_string(
    $conn,
    $_POST['reset_code']
);

$q = mysqli_query(
    $conn,
    "SELECT * FROM admin_setting 
     WHERE username='$usernameLogin'
     LIMIT 1"
);


$old = mysqli_fetch_assoc($q);



$password = $old['password'];



if(
isset($_POST['password']) &&
trim($_POST['password']) != ""
){

    $password = mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );

}


$foto = $old['foto'];



if(
    isset($_FILES['foto']) &&
    $_FILES['foto']['error'] == 0
){


    $ext = pathinfo(
        $_FILES['foto']['name'],
        PATHINFO_EXTENSION
    );


    if(
        !empty($old['foto']) &&
        $old['foto'] != "no-image.png" &&
        file_exists("../uploads/profile/".$old['foto'])
    ){

        unlink(
            "../uploads/profile/".$old['foto']
        );

    }



    $foto = time().".".$ext;



    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "../uploads/profile/".$foto
    );

}



mysqli_query(
    $conn,

    "UPDATE admin_setting SET

username='$username',

password='$password',

foto='$foto',

reset_code='$reset_code'

WHERE username='$usernameLogin'"
);



$_SESSION['admin'] = $username;



header(
    "location:pengaturan.php?success=1"
);

exit;

?>