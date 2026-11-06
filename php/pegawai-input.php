<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
</head>
<html>
   <form action="pegawai-input-aksi.php" method="post">
        <table border="1">
            <tr>
                <td>NIP</td>
                <td><input type="text" name="nip" inputmode="numeric"></td>
            </tr>
            <tr>
                <td>Nama Pegawai</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"><a href="pegawai.php"> Kembali</a></td>
            </tr>
        </table>
</html>
