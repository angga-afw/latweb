<?php
include 'koneksi.php';
header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT * FROM tb_mhs";
    $result = $conn->query($sql);
    
    $mahasiswa = array();
    if ($result && $result->num_rows > 0) {
        foreach ($result as $row) {
            $mahasiswa[] = $row;
        }
    }
    echo json_encode($mahasiswa);
}else {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    exit;
}
?>