<?php
// Memanggil header (menu navigasi, <head>, dan css)
include 'header.php';
?>

<section class="hero-section diajarin-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4">Diajar<span class="brand-part">.in</span></h1>
                <p class="lead my-3">
                    Website Belajar Coding bahasa Indonesia terlengkap dan mudah dipahami, seperti:
                </p>
                <div class="mb-4">
                    <span class="badge tech-badge badge-laravel me-2">LARAVEL</span>
                    <span class="badge tech-badge badge-vue me-2">VUE</span>
                    <span class="badge tech-badge badge-react me-2">REACT</span>
                    <span class="badge tech-badge badge-react-native me-2">REACT NATIVE</span>
                    <span class="badge tech-badge badge-flutter me-2">FLUTTER</span>
                    <span class="badge tech-badge badge-js me-2">JAVASCRIPT</span>
                </div>
                <form>
                    <div class="input-group input-group-lg hero-search rounded-pill p-2">
                        <input type="text" class="form-control rounded-pill" placeholder="Apa yang ingin Anda pelajari?">
                        <button class="btn btn-danger rounded-circle px-3" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-graphics">
                    <div class="hero-logo logo-vue">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/95/Vue.js_Logo_2.svg" alt="Vue.js" height="50">
                    </div>
                    <div class="hero-logo logo-laravel">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Laravel" height="70">
                    </div>
                    <div class="hero-logo logo-react">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg" alt="React" height="45">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="topics-banner diajarin-section">
    <div class="container">
        <div class="row">
            <div class="col-6 col-lg-3"><a href="#" class="topic-item"><img src="https://placehold.co/50x50/FFFFFF/c9212f?text=I" alt="Inertia.js" class="topic-icon rounded"><div><h5>Inertia.js</h5><p>The Modern Monolith</p></div></a></div>
            <div class="col-6 col-lg-3"><a href="#" class="topic-item"><img src="https://placehold.co/50x50/FFFFFF/c9212f?text=L" alt="Laravel" class="topic-icon rounded"><div><h5>Laravel</h5><p>Framework for Web Artisans</p></div></a></div>
            <div class="col-6 col-lg-3"><a href="#" class="topic-item"><img src="https://placehold.co/50x50/FFFFFF/c9212f?text=V" alt="Vue" class="topic-icon rounded"><div><h5>Vue</h5><p>JavaScript Framework</p></div></a></div>
            <div class="col-6 col-lg-3"><a href="#" class="topic-item"><img src="https://placehold.co/50x50/FFFFFF/c9212f?text=N" alt="Next.js" class="topic-icon rounded"><div><h5>Next.js</h5><p>The React Framework</p></div></a></div>
        </div>
    </div>
</section>
<section class="special-offer-section wpu-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <p class="mb-2">
                    <span class="text-decoration-line-through text-muted">Rp 1.500.000</span>
                    <span class="badge rounded-pill discount-badge ms-2">70.2% Off</span>
                </p>
                <h3 class="fw-bold h1">Rp 447.000</h3>
                <img src="assets/images/courses/tbcourse.jpg" class="img-fluid course-card-image mt-3" alt="Course Fullstack Go ReactJS">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <div class="countdown-timer">
    <div class="countdown-item"><span class="countdown-number" id="countdown-hari">0</span><span class="countdown-label">Hari</span></div>
    <div class="countdown-item"><span class="countdown-number" id="countdown-jam">5</span><span class="countdown-label">Jam</span></div>
    <div class="countdown-item"><span class="countdown-number" id="countdown-menit">38</span><span class="countdown-label">Menit</span></div>
    <div class="countdown-item"><span class="countdown-number" id="countdown-detik">51</span><span class="countdown-label">Detik</span></div>
</div>
                <h2 class="mb-3">Nikmati Penawaran Spesial</h2>
                <p class="lead">Diajar.in Course menawarkan diskon eksklusif kepada student yang ingin belajar di platform kami. Detail course dan materi yang akan dipelajari sudah bisa kamu akses pada halaman course.</p>
                
                <a href="detail-course.php" class="btn btn-teal rounded-pill mt-3">Lihat Detail Course</a>
            </div>
        </div>
    </div>
</section>

<section class="wpu-section py-5">
    <div class="container">
        <div class="why-us-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h2 class="mb-3">Kenapa Harus Belajar Di Diajar.in?</h2>
                        <p class="lead mb-4" style="opacity: 0.9;">Temukan pengalaman belajar terbaik dengan mentor berpengalaman dan course yang dirancang khusus untukmu sesuai standar industri.</p>
                        <div class="why-us-item"><i class="bi bi-person-video why-us-icon"></i><div><h5>Mentor Terbaik</h5><p>Belajar langsung bersama Pak Sandhika, Kang Avip, Kang Agung dan mentor lainnya.</p></div></div>
                        <div class="why-us-item"><i class="bi bi-infinity why-us-icon"></i><div><h5>Akses Selamanya</h5><p>Sekali beli course, kamu bisa akses selamanya tanpa batas waktu.</p></div></div>
                        <div class="why-us-item"><i class="bi bi-people-fill why-us-icon"></i><div><h5>Connect Komunitas IT Terbesar</h5><p>Diajar.in memiliki komunitas IT terbesar dengan jumlah lebih dari 50.000 member.</p></div></div>
                    </div>
                    <div class="col-lg-6"><img class="why-us-image" src="assets/images/founders/bayu.jpg" alt="Mentor Diajar.in"></div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="founder-section wpu-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <h2 class="mb-3">Meet Our Founder</h2>
                <p class="lead">Bertemu dengan para founder Diajar.in yang berpengalaman di bidang teknologi dan memiliki passion mengajar.</p>
                <div class="accent-line"></div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="founder-card"><img src="assets/images/founders/damar.jpg" alt="Damar Satriatama Putra"><div class="card-body"><h5 class="card-title">Damar Satriatama Putra</h5><p class="card-text">Chief Executive Officer</p></div></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="founder-card"><img src="assets/images/founders/bayu1.jpg" alt="Bayu Aji Prayoga"><div class="card-body"><h5 class="card-title">Bayu Aji Prayoga</h5><p class="card-text">Chief Academic Officer</p></div></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="founder-card"><img src="assets/images/founders/bintang.jpg" alt="Bintang Akmal Kurniawan"><div class="card-body"><h5 class="card-title">Bintang Akmal Kurniawan</h5><p class="card-text">Chief Technology Officer</p></div></div>
            </div>
        </div>
    </div>
</section>

<?php
// Memanggil footer (copyright dan tag penutup)
include 'footer.php';
?>