<?php

include 'koneksi.php';

$id_barang = $_POST['id_barang'];
$barcode = $_POST['barcode'];
$nama_barang = $_POST['nama_barang'];
$merk = $_POST['merk'];
$kategori = $_POST['kategori'];
$harga_beli = $_POST['harga_beli'];
$harga_jual = $_POST['harga_jual'];

mysqli_query($conn,"
UPDATE barang SET

barcode='$barcode',
nama_barang='$nama_barang',
merk='$merk',
kategori='$kategori',
harga_beli='$harga_beli',
harga_jual='$harga_jual'

WHERE id_barang='$id_barang'
");

header("Location: barang.php");

?>