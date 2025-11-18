<?php
// Memanggil header (menu navigasi, <head>, dan css)
include 'header.php';
?>

<section class="hero-skill-section wpu-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Dapatkan Skill Digital Baru Bersama Diajar.in</h1>
                <p class="lead text-muted mb-4">Online course kami bisa bantu kamu dalam meningkatkan skill digital yang sesuai dengan kebutuhan industri. Kamu bisa belajar kapanpun dan dimanapun kamu mau. Kami juga menyediakan mentor yang berpengalaman di bidangnya yang siap membantu kamu dalam proses belajar.</p>
                <a href="#" class="btn btn-teal rounded-pill me-2">Pilih Course</a>
                <a href="#" class="btn btn-outline-teal rounded-pill">Konsultasi Gratis</a>
            </div>
            <div class="col-lg-6">
                <img src="assets/images/hero/mentor-illustration.svg" class="img-fluid rounded-3 shadow" alt="Mentor Diajar.in">
            </div>
        </div>
    </div>
</section>

<section class="course-grid-section wpu-section py-5 bg-white">
    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold">Course Terbaru Kami</h2>
                <div class="accent-line-teal"></div>
                <p class="lead text-muted">Kami menyediakan berbagai macam course yang dapat membantu kamu dalam mengembangkan kemampuan dan keterampilan digital.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="detail-course.php" class="course-card">
                    <div class="course-card-image-container">
                        <img src="assets/images/courses/tbcourse.jpg" class="course-card-image" alt="Fullstack Go ReactJS">
                        <span class="badge rounded-pill discount-badge bg-success">70.2% Off</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Fullstack Go ReactJS: Sistem Project Management</h5>
                        <p class="price-original"><del>Rp 1.500.000</del></p>
                        <p class="price-discounted">Rp 447.000</p>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <a href="detail-course.php" class="course-card">
                    <div class="course-card-image-container">
                        <img src="assets/images/courses/fullstack.png" class="course-card-image" alt="Fullstack Next JS">
                        <span class="badge rounded-pill discount-badge bg-success">77% Off</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Full Stack Next JS : Realtime Point Of Sale Apps</h5>
                        <p class="price-original"><del>Rp 1.500.000</del></p>
                        <p class="price-discounted">Rp 345.000</p>
                    </div>
                </a>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <a href="detail-course.php" class="course-card">
                    <div class="course-card-image-container">
                        <img src="assets/images/courses/laravel-vue-course.png" class="course-card-image" alt="Belajar Laravel">
                        <span class="badge rounded-pill discount-badge bg-success">70.2% Off</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Belajar Laravel</h5>
                        <p class="price-original"><del>Rp 1.500.000</del></p>
                        <p class="price-discounted">Rp 447.000</p>
                    </div>
                </a>
            </div>
            
            </div>
    </div>
</section>

<?php
// Memanggil footer (copyright dan tag penutup)
include 'footer.php';
?>