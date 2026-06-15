<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Barang Masuk</title>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        body{
            font-family: Arial;
            margin:20px;
        }

        #reader{
            width:300px;
        }

        input{
            padding:8px;
            margin:5px;
        }
    </style>
</head>
<body>

<h2>Barang Masuk</h2>

<div id="reader"></div>

<br>

<form action="proses_barang_masuk.php" method="POST">

    Barcode :
    <input type="text" id="barcode" name="barcode" required>
    <br><br>

    Nama Barang :
    <input type="text" id="nama_barang" readonly>

    <br><br>

    Jumlah Masuk :
    <input type="number" name="jumlah_masuk" required>

    <br><br>

    <button type="submit">
        Simpan Barang Masuk
    </button>

</form>

<script>

function onScanSuccess(decodedText){

    document.getElementById("barcode").value = decodedText;

    fetch("cari_barang.php?barcode="+decodedText)
    .then(response => response.json())
    .then(data => {

        if(data.status=="ada"){
            document.getElementById("nama_barang").value =
            data.nama_barang;
        }else{
            alert("Barang tidak ditemukan!");
        }

    });

}

let html5QrcodeScanner =
new Html5QrcodeScanner(
"reader",
{ fps:10, qrbox:250 }
);

html5QrcodeScanner.render(onScanSuccess);

</script>

</body>
</html>