<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "../koneksi.php";

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$kodePromo =
mysqli_real_escape_string(
$conn,
$data['kode_promo'] ?? ""
);

$diskon =
(float)($data['diskon'] ?? 0);

$potongan =
(float)(
($data['total'] ?? 0)
-
($data['total_bayar'] ?? 0)
);

file_put_contents(
    "log.txt",
    print_r($data,true)
);

if(!$data){

    die(
        json_encode([
            "success"=>false,
            "message"=>"Data tidak diterima"
        ])
    );

}

$nama = $data['nama'];
$telepon = $data['telepon'];
$alamat = $data['alamat'];
$total = $data['subtotal'];
$diskon = $data['diskon'];
$total_bayar = $data['total_bayar'];
$metode = $data['metode'];
$paket =
$data['paket'] ?? [];
$detailPaket = "";

foreach($paket as $item){

    $detailPaket .=
    $item['nama'] .
    " x" .
    $item['qty'] .
    " (Isi " .
    $item['isi'] .
    " Roti)\n";

}
$catatan = $data['catatan'] ?? '';
$pengiriman = $data['pengiriman'] ?? '';

$cekPelanggan = mysqli_query(

$conn,

"SELECT id_pelanggan

FROM pelanggan

WHERE telepon='$telepon'"

);

if(
mysqli_num_rows(
$cekPelanggan
)==0
){

mysqli_query(

$conn,

"INSERT INTO pelanggan
(
nama,
telepon,
alamat
)

VALUES
(
'$nama',
'$telepon',
'$alamat'
)"

);

}


$sql = "INSERT INTO pesanan
(
nama_pelanggan,
no_hp,
alamat,
pengiriman,
detail_paket,
catatan,
total,
diskon,
kode_promo,
total_bayar,
metode_pembayaran,
bukti_pembayaran,
status
)

VALUES
(
'$nama',
'$telepon',
'$alamat',
'$pengiriman',
'$detailPaket',
'$catatan',
'$total',
'$diskon',
'$kodePromo',
'$total_bayar',
'$metode',
'".$data['bukti_pembayaran']."',
'Pending'
)";

$result = mysqli_query($conn, $sql);

if(!$result){

    die(
        json_encode([
            "success"=>false,
            "error"=>mysqli_error($conn)
        ])
    );

}


$id =
mysqli_insert_id($conn);



if(isset($data['cart']) && is_array($data['cart'])){


foreach($data['cart'] as $item){


    $varian = $item['name'];
    $jumlah = $item['qty'];


    $cekVarian = mysqli_query(
        $conn,
        "SELECT id_varian
         FROM varian
         WHERE nama_varian='$varian'
         LIMIT 1"
    );


    $dataVarian = mysqli_fetch_assoc($cekVarian);


    $idVarian = $dataVarian['id_varian'] ?? NULL;


    mysqli_query(
    $conn,
    "INSERT INTO detail_pesanan
    (
    id_pesanan,
    id_varian,
    nama_varian,
    jumlah
    )

    VALUES
    (
    '$id',
    '$idVarian',
    '$varian',
    '$jumlah'
    )"
    );


    if($idVarian){

    mysqli_query(
    $conn,
    "UPDATE varian
     SET stok = stok - $jumlah,
     terjual = terjual + $jumlah
     WHERE id_varian='$idVarian'"
    );

    }


}

}

if($kodePromo!=""){

mysqli_query($conn,"
UPDATE promo
SET dipakai=dipakai+1
WHERE kode='$kodePromo'
");

}


echo json_encode([

"success"=>true

]);

?>