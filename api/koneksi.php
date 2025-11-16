<?php
// api/koneksi.php
$host = 'localhost';
$db_name = 'diajarin_db';
$username = 'root'; 
$password = ''; 

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan error
    // Kita tambahkan json_encode agar errornya juga tampil di Postman
    http_response_code(500);
    echo json_encode(['message' => 'Koneksi database gagal: ' . $e->getMessage()]);
    exit();
}
?>