<?php
// login_process.php
session_start(); // Wajib ada untuk memulai sesi
include 'koneksi.php'; // Hubungkan ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        // Cari pengguna berdasarkan username
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$username]);
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifikasi pengguna dan password
        // $user -> apakah usernya ada?
        // password_verify(...) -> apakah passwordnya cocok?
        if ($user && password_verify($password, $user['password'])) {
            
            // Password cocok! Simpan data pengguna ke SESSION
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['username'] = $user['username'];

            // Arahkan ke halaman utama (home.php)
            header("Location: dashboard.php");
            exit();

        } else {
            // Jika username atau password salah
            header("Location: login.php?error=Username atau password salah");
            exit();
        }

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: home.php");
    exit();
}
?>