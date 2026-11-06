<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
</head>
<body>
    <h2>Tambah Barang</h2>
    <form action="barang-input-aksi.php" method="post">
        <table>
            <tr>
                <td><label for="id_barang">ID Barang</label></td>
                <td><input type="text" id="id_barang" name="id_barang" inputmode="numeric" required></td>
            </tr>
            <tr>
                <td><label for="nama_barang">Nama Barang</label></td>
                <td><input type="text" id="nama_barang" name="nama_barang" required></td>
            </tr>
            <tr>
                <td><label for="harga">Harga</label></td>
                <td><input type="number" id="harga" name="harga" min="0" required></td>
            </tr>
            <tr>
                <td><label for="stok">Stok</label></td>
                <td><input type="number" id="stok" name="stok" min="0" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" value="Simpan">
                    <a href="barang.php">Kembali</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>

