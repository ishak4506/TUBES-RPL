<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>

<a href="tambah_barang.php">
    <button>+ Tambah Barang</button>
</a>

<br><br>

    <title>Data Barang</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #ddd;
            padding:10px;
            text-align:center;
        }

        th{
            background:#f2f2f2;
        }

        h2{
            text-align:center;
        }
    </style>

</head>
<body>

<h2>DATA BARANG</h2>

<table>

<tr>
    <th>No</th>
    <th>Barcode</th>
    <th>Nama Barang</th>
    <th>Merk</th>
    <th>Kategori</th>
    <th>Harga Beli</th>
    <th>Harga Jual</th>
    <th>Stok</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['barcode']; ?></td>
    <td><?= $row['nama_barang']; ?></td>
    <td><?= $row['merk']; ?></td>
    <td><?= $row['kategori']; ?></td>
    <td><?= $row['harga_beli']; ?></td>
    <td><?= $row['harga_jual']; ?></td>
    <td><?= $row['stok_total']; ?></td>

    <td>
    <a href="edit_barang.php?id=<?= $row['id_barang']; ?>">
        Edit
    </a>

    |

    <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
       onclick="return confirm('Yakin ingin menghapus barang ini?')">
        Hapus
    </a>
</td>
</tr>

<?php } ?>

</table>

</body>
</html>