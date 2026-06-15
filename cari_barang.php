<?php

include 'koneksi.php';

$barcode = $_GET['barcode'];

$query = mysqli_query($conn,
"SELECT * FROM barang
WHERE barcode='$barcode'");

$data = mysqli_fetch_assoc($query);

if($data){

    echo json_encode([
        "status"=>"ada",
        "nama_barang"=>$data['nama_barang']
    ]);

}else{

    echo json_encode([
        "status"=>"tidak"
    ]);

}
?>