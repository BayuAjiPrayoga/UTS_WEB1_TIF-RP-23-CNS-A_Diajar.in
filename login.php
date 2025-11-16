<?php
include 'header.php'; // Panggil header
?>

<section class="wpu-section py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="contact-card"> <div class="contact-header text-center">
                        <h1 class="h2">Selamat Datang Kembali</h1>
                        <p class="lead text-muted">Login ke akun Diajar.in Anda</p>
                    </div>

                    <?php if (isset($_GET['status']) && $_GET['status'] == 'register_sukses'): ?>
                        <div class="alert alert-success" role="alert">
                            Registrasi berhasil! Silakan login.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($_GET['error']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div id="error-message" class="alert alert-danger" style="display: none;" role="alert"></div>

                    <form id="loginForm" action="login_process.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold">Username</label>
                            <input type="text" class="form-control" id="username" name="username">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-teal btn-lg">Login</button> </div>
                    </form>
                    
                    <p class="text-center text-muted mt-4 mb-0">
                        Belum punya akun? <a href="register.php" style="color: #dc3545;">Daftar di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
include 'footer.php'; // Panggil footer
?>

<script>
// Pastikan semua konten HTML selesai dimuat sebelum menjalankan script
document.addEventListener("DOMContentLoaded", function() {
    
    // 1. Ambil elemen form, input, dan pesan error
    const loginForm = document.getElementById("loginForm");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");
    const errorMessage = document.getElementById("error-message");

    // 2. Tambahkan event listener saat form di-submit
    loginForm.addEventListener("submit", function(event) {
        
        // Ambil nilai dari input (hapus spasi di awal/akhir)
        const username = usernameInput.value.trim();
        const password = passwordInput.value.trim();

        // 3. STRUKTUR PERCABANGAN IF (Validasi)
        if (username === "" || password === "") {
            // JIKA salah satu atau kedua field kosong...
            
            // Tampilkan pesan error
            errorMessage.textContent = "Username dan Password tidak boleh kosong!";
            errorMessage.style.display = "block";
            
            // Hentikan form agar tidak terkirim ke "login_process.php"
            event.preventDefault(); 
            
        } else {
            // JIKA kedua field sudah terisi...
            
            // Sembunyikan pesan error (jika sebelumnya muncul)
            errorMessage.style.display = "none";
            
            // Biarkan form terkirim ke "login_process.php" untuk dicek ke database
            // Kita tidak memanggil event.preventDefault() di sini
        }
    });
});
</script>