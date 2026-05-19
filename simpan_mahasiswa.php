<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$prodi = $_POST['prodi'];

$sql = "INSERT INTO tb_mhs (nama, nim, prodi) VALUES ('$nama', '$nim', '$prodi')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
    header("Location: daftar_mahasiswa.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>