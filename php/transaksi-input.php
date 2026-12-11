<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
</head>
<body>
    <h2>Tambah Transaksi</h2>
    <p>Harga dan harga total diisi otomatis dari data barang.</p>
    <form action="transaksi-input-aksi.php" method="post">
        <table>
            <tr>
                <td><label for="id_barang">ID Barang</label></td>
                <td><input type="text" id="id_barang" name="id_barang" inputmode="numeric" required></td>
            </tr>
            <tr>
                <td><label for="qty">Qty</label></td>
                <td><input type="number" id="qty" name="qty" min="1" required></td>
            </tr>
            <tr>
                <td><label for="nip">NIP Pegawai</label></td>
                <td><input type="text" id="nip" name="nip" inputmode="numeric" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Simpan">
                    <a href="transaksi.php">Kembali</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
