<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
</head>
<body>
<h2>Edit Barang</h2>
<?php
include "koneksi.php";
$id_barang = $_GET['id'] ?? '';
$data = mysqli_query($koneksi, "select * from barang where id_barang='$id_barang'");
if (!$data) {
    die("Query barang gagal: " . mysqli_error($koneksi));
}
$tampil = mysqli_fetch_array($data);
if (!$tampil) {
    die("Data barang tidak ditemukan.");
}
?>
<form action="barang-edit-aksi.php" method="post">
    <input type="hidden" name="id_barang" value="<?php echo htmlspecialchars($tampil['id_barang']); ?>">
    <table>
        <tr>
            <td>Nama Barang</td>
            <td><input type="text" name="nama_barang" value="<?php echo htmlspecialchars($tampil['nama_barang']); ?>"></td>
        </tr>
        <tr>
            <td>Harga</td>
            <td><input type="text" name="harga" inputmode="numeric" value="<?php echo htmlspecialchars($tampil['harga']); ?>"></td>
        </tr>
        <tr>
            <td>Stok</td>
            <td><input type="text" name="stok" inputmode="numeric" value="<?php echo htmlspecialchars($tampil['stok']); ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"><a href="barang.php"> Kembali</a></td>
        </tr>
    </table>
</form>
</body>
</html>

