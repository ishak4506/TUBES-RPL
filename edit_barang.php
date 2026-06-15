<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM barang WHERE id_barang='$id'");

$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
</head>
<body>

<h2>Edit Barang</h2>

<form action="proses_edit_barang.php" method="POST">

<input type="hidden"
name="id_barang"
value="<?= $row['id_barang']; ?>">

Barcode :
<input type="text"
name="barcode"
value="<?= $row['barcode']; ?>" required>
<br><br>

Nama Barang :
<input type="text"
name="nama_barang"
value="<?= $row['nama_barang']; ?>" required>
<br><br>

Merk :
<input type="text"
name="merk"
value="<?= $row['merk']; ?>" required>
<br><br>

Kategori :
<input type="text"
name="kategori"
value="<?= $row['kategori']; ?>" required>
<br><br>

Harga Beli :
<input type="number"
name="harga_beli"
value="<?= $row['harga_beli']; ?>" required>
<br><br>

Harga Jual :
<input type="number"
name="harga_jual"
value="<?= $row['harga_jual']; ?>" required>
<br><br>

<button type="submit">
Simpan Perubahan
</button>

</form>

</body>
</html>