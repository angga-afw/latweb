<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "latihan";
$port = 3306;

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}else {
    // echo "Connected successfully";
}
?>