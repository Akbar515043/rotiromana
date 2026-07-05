<?php

include "koneksi.php";

$data=[];

$query =
mysqli_query(
$conn,
"SELECT * FROM varian
ORDER BY nama_varian ASC"
);

while(
$row=mysqli_fetch_assoc($query)
){

$data[]=$row;

}

echo json_encode($data);

?>