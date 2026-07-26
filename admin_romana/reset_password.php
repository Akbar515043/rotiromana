<?php

require_once "koneksi.php";


$username=mysqli_real_escape_string(
$conn,
$_POST['username']
);


$reset_code=mysqli_real_escape_string(
$conn,
$_POST['reset_code']
);


$password=mysqli_real_escape_string(
$conn,
$_POST['password']
);



$q=mysqli_query(
$conn,

"SELECT * FROM admin_setting
WHERE username='$username'
AND reset_code='$reset_code'"
);



$data=mysqli_fetch_assoc($q);



if(!$data){

echo "
<script>
alert('Username atau kode pemulihan salah');
location='lupa_password.php';
</script>
";

exit;

}



mysqli_query(
$conn,

"UPDATE admin_setting SET

password='$password'

WHERE username='$username'"
);



echo "

<script>

alert('Password berhasil diganti');

location='login.php';

</script>

";


?>