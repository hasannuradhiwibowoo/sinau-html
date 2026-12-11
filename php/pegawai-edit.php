<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pegawai</title>
</head>
<body>
<h2>Edit Pegawai</h2>
<?php
include "koneksi.php";
$nip = $_GET['id'] ?? '';
$data = mysqli_query($koneksi, "select * from pegawai where nip='$nip'");
if (!$data) {
    die("Query pegawai gagal: " . mysqli_error($koneksi));
}
$tampil = mysqli_fetch_array($data);
if (!$tampil) {
    die("Data pegawai tidak ditemukan.");
}
?>
<form action="pegawai-edit-aksi.php" method="post">
    <input type="hidden" name="nip" value="<?php echo htmlspecialchars($tampil['nip']); ?>">
    <table>
        <tr>
            <td>Nama Pegawai</td>
            <td><input type="text" name="nama" value="<?php echo htmlspecialchars($tampil['nama']); ?>"></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><input type="text" name="alamat" value="<?php echo htmlspecialchars($tampil['alamat']); ?>"></td>
        </tr>
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" value="<?php echo htmlspecialchars($tampil['username']); ?>"></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="text" name="password" value="<?php echo htmlspecialchars($tampil['password']); ?>"></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Simpan"><a href="pegawai.php"> Kembali</a></td>
        </tr>
    </table>
</form>
</body>
</html>
