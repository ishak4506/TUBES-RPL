<?php

include 'koneksi.php';

$barcode = $_POST['barcode'];
$jumlah_masuk = $_POST['jumlah_masuk'];

$cari = mysqli_query($conn,
"SELECT * FROM barang WHERE barcode='$barcode'");

$barang = mysqli_fetch_assoc($cari);

$id_barang = $barang['id_barang'];

$tanggal_masuk = date('Y-m-d');

$garansi_sampai = date(
'Y-m-d',
strtotime('+1 year')
);

/* Simpan ke tabel barang_masuk */

mysqli_query($conn,"
INSERT INTO barang_masuk
(
id_barang,
tanggal_masuk,
jumlah_masuk,
sisa_stok,
garansi_sampai
)
VALUES
(
'$id_barang',
'$tanggal_masuk',
'$jumlah_masuk',
'$jumlah_masuk',
'$garansi_sampai'
)
");

/* Tambah stok barang */

mysqli_query($conn,"
UPDATE barang
SET stok_total = stok_total + $jumlah_masuk
WHERE id_barang='$id_barang'
");

echo "
<script>
alert('Barang Masuk Berhasil');
window.location='barang.php';
</script>
";

?>