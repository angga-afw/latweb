<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$prodi = $_POST['prodi'];

$sql = "UPDATE tb_mhs SET nama='$nama', prodi='$prodi' WHERE nim='$nim'";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully";
    header("Location: daftar_mahasiswa.php");
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>