<?php

session_start();


if(!isset($_SESSION['admin'])){
exit;
}


require_once "koneksi.php";


$username=mysqli_real_escape_string(
$conn,
$_POST['username']
);


$whatsapp=mysqli_real_escape_string(
$conn,
$_POST['whatsapp']
);


$q=mysqli_query(
$conn,
"SELECT * FROM admin_setting LIMIT 1"
);


$old=mysqli_fetch_assoc($q);



$password=$old['password'];



if(!empty($_POST['password'])){


$password =
password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);


}



$foto=$old['foto'];



if(
isset($_FILES['foto']) &&
$_FILES['foto']['error']==0
){


$ext =
pathinfo(
$_FILES['foto']['name'],
PATHINFO_EXTENSION
);

if(
!empty($old['foto']) &&
file_exists("../uploads/profile/".$old['foto'])
){

unlink("../uploads/profile/".$old['foto']);

}

$foto =
time().".".$ext;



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

whatsapp='$whatsapp'

WHERE id=1"

);



header(
"location:pengaturan.php?success=1"
);


?>