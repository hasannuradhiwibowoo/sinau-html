<?php
include "koneksi.php";
$nip = $_GET['id'];

mysqli_query($koneksi, "delete from pegawai where nip='$nip'");
header("Location:pegawai.php?pesan=hapus");
?>
