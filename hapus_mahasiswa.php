<?php
include 'koneksi.php';

$nim = $_GET['nim'];
$sql = "DELETE FROM tb_mhs WHERE nim='$nim'";

if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
    header("Location: daftar_mahasiswa.php");
    exit();
} else {
    echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>