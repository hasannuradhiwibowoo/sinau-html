<?php
include "koneksi.php";
$id_barang = $_POST['id_barang'];
$qty = $_POST['qty'];
$nip = $_POST['nip'];

$data = mysqli_query($koneksi, "select * from barang where id_barang='$id_barang'");
if (!$data) {
    die("Query barang gagal: " . mysqli_error($koneksi));
}
$barang = mysqli_fetch_array($data);
if (!$barang) {
    die("Data barang tidak ditemukan.");
}

$harga = $barang['harga'];
$harga_total = $harga * $qty;

mysqli_query($koneksi, "insert into transaksi (id_barang, harga, qty, harga_total, nip) values('$id_barang', '$harga', '$qty', '$harga_total', '$nip')");
header("Location:transaksi.php?pesan=input");
?>
