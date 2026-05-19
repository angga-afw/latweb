<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>
    <form action="simpan_mahasiswa.php" method="post">
        <table style="border: 1px solid #ccc; border-collapse: collapse; width: 100%; text-align: left;">
            <tr>
                <td>Nama:</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>NIM:</td>
                <td><input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Jurusan:</td>
                <td>
                    <input type="radio" name="prodi" value="Informatika" required> Informatika
                    <input type="radio" name="prodi" value="Sistem Informasi" required> Sistem Informasi
                    <input type="radio" name="prodi" value="Akuntansi" required> Akuntansi
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="submit" value="Simpan">
                    <a href="daftar_mahasiswa.php">Batal</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>