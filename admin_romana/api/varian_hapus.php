<?php

include "koneksi.php";

$id = $_GET['id'];

mysqli_query(

$conn,

"DELETE FROM varian
WHERE id_varian='$id'"

);

echo "success";

?>