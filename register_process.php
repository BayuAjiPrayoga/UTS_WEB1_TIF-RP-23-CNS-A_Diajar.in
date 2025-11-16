<?php
// register_process.php
session_start();
include 'koneksi.php'; // Hubungkan ke database

// Periksa apakah metode request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil data dari formulir
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validasi sederhana (Anda bisa tambahkan lebih banyak)
    if (empty($nama_lengkap) || empty($username) || empty($email) || empty($password)) {
        die("Semua field wajib diisi.");
    }

    // HASH PASSWORD! Jangan pernah simpan password sebagai teks biasa.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Siapkan SQL statement untuk memasukkan data
        $sql = "INSERT INTO users (nama_lengkap, username, email, password) VALUES (?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        
        // Eksekusi statement dengan data
        $stmt->execute([$nama_lengkap, $username, $email, $hashed_password]);

        // Jika berhasil, arahkan ke halaman login
        header("Location: login.php?status=register_sukses");
        exit();

    } catch (PDOException $e) {
        // Tangani error, misalnya jika username/email sudah ada
        if ($e->errorInfo[1] == 1062) {
            die("Error: Username atau Email sudah terdaftar.");
        } else {
            die("Error: " . $e->getMessage());
        }
    }
} else {
    // Jika ada yang mencoba mengakses file ini secara langsung, tendang ke home
    header("Location: home.php");
    exit();
}
?>