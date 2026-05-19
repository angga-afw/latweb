<?php
include 'koneksi.php';

$sql = "SELECT * FROM tb_mhs";
$result = $conn->query($sql);
$mahasiswa = array();
if ($result->num_rows > 0) {
    foreach ($result as $row) {
        $mahasiswa[] = $row;
    }
}
header('Content-Type: application/json');
echo json_encode($mahasiswa);
?>