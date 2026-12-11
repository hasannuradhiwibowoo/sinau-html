<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
</head>
<body>
<h2>Edit Transaksi</h2>
<?php
include "koneksi.php";
$id_transaksi = $_GET['id'] ?? '';
$data = mysqli_query($koneksi, "select * from transaksi where id_transaksi='$id_transaksi'");
if (!$data) {
    die("Query transaksi gagal: " . mysqli_error($koneksi));
}
$tampil = mysqli_fetch_array($data);
if (!$tampil) {
    die("Data transaksi tidak ditemukan.");
}
?>
<form action="transaksi-edit-aksi.php" method="post">
    <input type="hidden" name="id_transaksi" value="<?php echo htmlspecialchars($tampil['id_transaksi']); ?>">
    <table>
        <tr>
            <td>ID Barang</td>
            <td><input type="text" name="id_barang" value="<?php echo htmlspecialchars($tampil['id_barang']); ?>"></td>
        </tr>
        <tr>
            <td>Qty</td>
            <td><input type="number" name="qty" min="1" value="<?php echo htmlspecialchars($tampil['qty']); ?>"></td>
        </tr>
        <tr>
            <td>NIP Pegawai</td>
            <td><input type="text" name="nip" inputmode="numeric" value="<?php echo htmlspecialchars($tampil['nip']); ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"><a href="transaksi.php"> Kembali</a></td>
        </tr>
    </table>
</form>
</body>
</html>
