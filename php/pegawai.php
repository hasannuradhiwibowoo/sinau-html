<html>
<head>
    <link rel="stylesheet" href="../css/style.css">
    <title>Data Pegawai</title>
</head>
<body>
    <table>
        <tr>
            <td colspan="2">
                <h2>Data Pegawai</h2>
            </td>
        </tr>
        <tr>
            <?php include "sidebar.php"; ?>
            <td class="konten">
                <a href="pegawai-input.php">+ Tambah Pegawai</a>
                <table border="1">
                    <tr>
                        <th>NIP</th>
                        <th>Nama Pegawai</th>
                        <th>Alamat</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Aksi</th>
                    </tr>
                    <?php
                    include "koneksi.php";
                    $data = mysqli_query($koneksi, "select * from pegawai");
                    while ($tampil = mysqli_fetch_array($data)) {
                    ?>
                    <tr>
                        <td><?php echo $tampil['nip']; ?></td>
                        <td><?php echo $tampil['nama']; ?></td>
                        <td><?php echo $tampil['alamat']; ?></td>
                        <td><?php echo $tampil['username']; ?></td>
                        <td><?php echo $tampil['password']; ?></td>
                        <td>
                            <a href="pegawai-edit.php?id=<?php echo $tampil['nip']; ?>">Edit</a>
                            <a href="pegawai-hapus.php?id=<?php echo $tampil['nip']; ?>">Hapus</a>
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

