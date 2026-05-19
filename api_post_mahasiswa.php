<?php
include 'koneksi.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$data = json_decode(file_get_contents('php://input'), true);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = isset($_POST['nim']) ? $_POST['nim'] : (isset($data['nim']) ? $data['nim'] : null);
    $nama = isset($_POST['nama']) ? $_POST['nama'] : (isset($data['nama']) ? $data['nama'] : null);
    $prodi = isset($_POST['prodi']) ? $_POST['prodi'] : (isset($data['prodi']) ? $data['prodi'] : null);

    if (!$nim || !$nama || !$prodi) {
        http_response_code(400);
        echo json_encode(['message' => 'Data tidak lengkap']);
        exit;
    }

    $sql = "INSERT INTO tb_mhs (nim, nama, prodi) VALUES ('$nim', '$nama', '$prodi')";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['message' => 'Data berhasil ditambahkan']);
    } else {
        http_response_code(500);
        echo json_encode(['message' => 'Gagal menambahkan data']);
    }
} else {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
}
?>