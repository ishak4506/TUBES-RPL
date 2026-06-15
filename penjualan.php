<?php
include 'koneksi.php';

$barang = mysqli_query($conn,"SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Penjualan</title>
</head>
<body>

<h2>Penjualan Barang</h2>

<form action="proses_penjualan.php" method="POST">

Nama Pembeli :
<br>
<input type="text" name="nama_pembeli" required>
<br><br>

No HP :
<br>
<input type="text" name="no_hp" required>
<br><br>

Barang :
<br>
<select name="id_barang" required>

<option value="">-- Pilih Barang --</option>

<?php
while($b = mysqli_fetch_assoc($barang)){
?>

<option value="<?= $b['id_barang']; ?>">

<?= $b['nama_barang']; ?>

(Stok : <?= $b['stok_total']; ?>)

</option>

<?php } ?>

</select>

<br><br>

Jumlah :
<br>
<input type="number" name="jumlah" required>

<br><br>

<button type="submit">

Simpan Penjualan

</button>

</form>

</body>
</html>