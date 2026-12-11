<html>
<head>
    <link rel="stylesheet" href="../css/style.css">
    <title>Data Transaksi</title>
</head>
<body>
    <table>
        <tr>
            <td colspan="2">
                <h2>Data Transaksi</h2>
            </td>
        </tr>
        <tr>
            <?php include "sidebar.php"; ?>
            <td class="konten">
                <a href="transaksi-input.php">+ Tambah Transaksi</a>
                <table border="1">
                    <tr>
                        <th>ID Transaksi</th>
                        <th>ID Barang</th>
                        <th>harga</th>
                        <th>Qty</th>
                        <th>Harga Total</th>
                        <th>nip</th>
                        <th>Aksi</th>
                    </tr>
                    <?php
                    include "koneksi.php";
                    $data = mysqli_query($koneksi, "select * from transaksi");
                    while ($tampil = mysqli_fetch_array($data)) {
                    ?>
                    <tr>
                        <td><?php echo $tampil['id_transaksi']; ?></td>
                        <td><?php echo $tampil['id_barang']; ?></td>
                        <td><?php echo $tampil['harga']; ?></td>
                        <td><?php echo $tampil['qty']; ?></td>
                        <td><?php echo $tampil['harga_total']; ?></td>
                        <td><?php echo $tampil['nip']; ?></td>
                        <td>
                            <a href="transaksi-edit.php?id=<?php echo $tampil['id_transaksi']; ?>">Edit</a>
                            <a href="transaksi-hapus.php?id=<?php echo $tampil['id_transaksi']; ?>">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <p>&copy; 2026 Toko</p>
            </td>
        </tr>
    </table>
</body>
</html>

