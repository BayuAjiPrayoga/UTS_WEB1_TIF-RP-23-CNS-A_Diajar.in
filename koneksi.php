<?php
// db.php
$host = 'localhost';
$db_name = 'diajarin_db';
$username = 'root'; // Username default XAMPP
$password = ''; // Password default XAMPP (kosong)

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Jika koneksi gagal, hentikan skrip dan tampilkan error
    die("Koneksi database gagal: " . $e->getMessage());
}
?>