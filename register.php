<?php
include 'header.php'; // Panggil header
?>

<section class="wpu-section py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="contact-card"> <div class="contact-header text-center">
                        <h1 class="h2">Buat Akun Baru</h1>
                        <p class="lead text-muted">Daftar untuk mulai belajar di Diajar.in</p>
                    </div>

                    <form action="register_process.php" method="POST">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label fw-bold">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-danger btn-lg">Register</button>
                        </div>
                    </form>
                    
                    <p class="text-center text-muted mt-4 mb-0">
                        Sudah punya akun? <a href="login.php" style="color: var(--wpu-teal);">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
include 'footer.php'; // Panggil footer
?>