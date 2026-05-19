<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <div style="margin-bottom: 20px;">
        <a href="tambah_mahasiswa.php">Tambah Mahasiswa</a>
    </div>
    <table border="1" style="border: 1px solid #ccc; border-collapse: collapse; width: 100%; text-align: left;">
        <tr>
            <th>No</th>
            <th>Aksi</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
        </tr>
        <?php
        include 'koneksi.php';
        $sql = "SELECT * FROM tb_mhs";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $no = 1;
            foreach ($result as $row) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td><a href='edit_mahasiswa.php?nim=" . $row["nim"] . "'>Edit</a> | 
                <a href='hapus_mahasiswa.php?nim=" . $row["nim"] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus mahasiswa ini?\")'>Hapus</a></td>";
                echo "<td>" . $row["nama"] . "</td>";
                echo "<td>" . $row["nim"] . "</td>";
                echo "<td>" . $row["prodi"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No data found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>