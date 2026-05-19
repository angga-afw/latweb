<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Mahasiswa</h1>
    <?php
    include 'koneksi.php';
    if (isset($_GET['nim'])) {
        $nim = $_GET['nim'];
        $sql = "SELECT * FROM tb_mhs WHERE nim='$nim'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            ?>
            <form action="update_mahasiswa.php" method="post">
                <input type="hidden" name="nim" value="<?php echo $row['nim']; ?>">
                <table style="border: 1px solid #ccc; border-collapse: collapse; width: 100%; text-align: left;">
                    <tr>
                        <td>Nama:</td>
                        <td><input type="text" name="nama" value="<?php echo $row['nama']; ?>" required></td>
                    </tr>
                    <tr>
                        <td>NIM:</td>
                        <td><input type="text" name="nim_display" value="<?php echo $row['nim']; ?>" disabled></td>
                    </tr>
                    <tr>
                        <td>Jurusan:</td>
                        <td>
                            <input type="radio" name="prodi" value="Informatika" <?php if ($row['prodi'] == 'Informatika') echo 'checked'; ?> required> Informatika
                            <input type="radio" name="prodi" value="Sistem Informasi" <?php if ($row['prodi'] == 'Sistem Informasi') echo 'checked'; ?> required> Sistem Informasi
                            <input type="radio" name="prodi" value="Akuntansi" <?php if ($row['prodi'] == 'Akuntansi') echo 'checked'; ?> required> Akuntansi
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <input type="submit" value="Update">
                            <a href="daftar_mahasiswa.php">Batal</a>
                        </td>
                    </tr>
                </table>
            </form>
            <?php
        } else {
            echo "Data not found";
        }
    } else {
        echo "NIM not provided";
    }
    $conn->close();
    ?>
</body>
</html>