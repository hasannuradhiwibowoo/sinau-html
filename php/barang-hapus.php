<?php
include "koneksi.php";
$id_barang = $_GET['id'];

mysqli_query($koneksi, "delete from barang where id_barang='$id_barang'");
header("Location:barang.php?pesan=hapus");
?>
