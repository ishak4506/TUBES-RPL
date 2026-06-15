<?php

include 'koneksi.php';

$barcode = $_POST['barcode'];
$nama_barang = $_POST['nama_barang'];
$merk = $_POST['merk'];
$kategori = $_POST['kategori'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];

mysqli_query($conn,"
INSERT INTO barang
(
barcode,
nama_barang,
merk,
kategori,
harga_beli,
harga_jual,
stok_total
)
VALUES
(
'$barcode',
'$nama_barang',
'$merk',
'$kategori',
'$harga_beli',
'$harga_jual',
0
)
");

header("Location: barang.php");

?>