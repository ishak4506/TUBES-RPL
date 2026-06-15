<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
</head>
<body>

<h2>Tambah Barang</h2>

<form action="proses_tambah_barang.php" method="POST">

    Barcode :
    <input type="text" name="barcode" required>
    <br><br>

    Nama Barang :
    <input type="text" name="nama_barang" required>
    <br><br>

    Merk :
    <input type="text" name="merk" required>
    <br><br>

    Kategori :
    <input type="text" name="kategori" required>
    <br><br>

    Harga Beli :
    <input type="number" name="harga_beli" required>
    <br><br>

    Harga Jual :
    <input type="number" name="harga_jual" required>
    <br><br>

    <button type="submit">Simpan</button>

</form>

</body>
</html>