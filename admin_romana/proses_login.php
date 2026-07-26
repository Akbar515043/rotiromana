<?php

session_start();

require_once "koneksi.php";


$username = $_POST['username'];
$password = $_POST['password'];



$query = mysqli_query(
$conn,
"
SELECT *
FROM admin_setting
WHERE username='$username'
LIMIT 1
"
);



$admin = mysqli_fetch_assoc($query);



if($admin){


    if($password == $admin['password']){


        $_SESSION['admin']=$admin['username'];


if($admin['username']=="admin_utama"){

    $_SESSION['role']="super";

}else{

    $_SESSION['role']="staff";

}



        header(
        "location:dashboard.php"
        );

        exit;


    }


}



echo "

<script>

alert('Username atau password salah');

location='login.php';

</script>";

?>