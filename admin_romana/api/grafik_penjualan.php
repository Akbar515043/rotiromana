<?php

require_once "../koneksi.php";


$data=[];


$query=mysqli_query(
$conn,
"
SELECT 
DATE(tanggal) AS tanggal,
SUM(total_bayar) AS total

FROM pesanan

WHERE status='Selesai'

GROUP BY DATE(tanggal)

ORDER BY tanggal ASC

LIMIT 7
"
);



while($row=mysqli_fetch_assoc($query)){

$data[]=$row;

}



header('Content-Type: application/json');

echo json_encode($data);

?>