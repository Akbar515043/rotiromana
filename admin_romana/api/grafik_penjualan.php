<?php

require_once "../koneksi.php";

$data = [];

$query = mysqli_query(
$conn,
"SELECT
DATE(tanggal) as tgl,
SUM(total_bayar) as total
FROM pesanan
WHERE status='Selesai'
GROUP BY DATE(tanggal)
ORDER BY DATE(tanggal) ASC
LIMIT 7"
);

while($row = mysqli_fetch_assoc($query)){

    $data[] = [
        "tanggal" => $row['tgl'],
        "total" => $row['total']
    ];

}

header('Content-Type: application/json');

echo json_encode($data);

?>