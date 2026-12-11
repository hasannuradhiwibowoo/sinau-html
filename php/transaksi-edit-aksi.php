<?php
include "koneksi.php";
$id_transaksi = $_POST['id_transaksi'];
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

mysqli_query($koneksi, "update transaksi set id_barang='$id_barang', harga='$harga', qty='$qty', harga_total='$harga_total', nip='$nip' where id_transaksi='$id_transaksi'");
header("location:transaksi.php?pesan=update");
?>
