<?php
// Memanggil header (menu navigasi, <head>, dan css)
include 'header.php';
?>

<section class="course-detail-section wpu-section py-5 bg-white">
    <div class="container">
        <div class="row">

            <div class="col-lg-8">
                <h1>Fullstack Go ReactJS: Sistem Project Management</h1>
                <p class="lead text-muted">Diajarkan oleh Bayu Aji Prayoga</p>
                
                <hr class="my-4">

                <h2>Tentang Course Ini</h2>
                <p>Course Fullstack Go ReactJS ini dirancang khusus untuk membantu Anda menjadi developer fullstack yang handal. Anda akan belajar membangun aplikasi web modern menggunakan Go (Golang) sebagai backend dan ReactJS sebagai frontend untuk membuat sistem project management yang kompleks dan fungsional.</p>
                <p>Dalam course ini, Anda akan mempelajari cara membangun RESTful API yang robust dengan Go, mengintegrasikannya dengan database, implementasi authentication dan authorization, serta membuat user interface yang responsive dan interaktif menggunakan ReactJS. Di akhir course, Anda akan memiliki portfolio project yang siap untuk dipresentasikan kepada calon employer.</p>

                <h2>Materi Yang Akan Dipelajari</h2>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Fundamental Go (Golang)</li>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> API (RESTful API)</li>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Database & SQL</li>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Authentication (JWT)</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Fundamental ReactJS</li>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> React Hooks</li>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> React Router</li>
                            <li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i> Deployment</li>
                        </ul>
                    </div>
                </div>

                <h2>Tools Yang Akan Digunakan</h2>
                <div class="tools-list">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="tool-item">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Go_Logo_Blue.svg" class="me-2">
                                <span>Go (Golang)</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tool-item">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a7/React-icon.svg" class="me-2">
                                <span>ReactJS</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tool-item">
                                <i class="bi bi-bootstrap-fill text-primary me-2"></i>
                                <span>Bootstrap</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tool-item">
                                <i class="bi bi-git text-danger me-2"></i>
                                <span>Git & GitHub</span>
                            </div>
                        </div>
                    </div>
                </div>

                <h2>Meet Your Mentor</h2>
                <div class="card mentor-card-detail p-4">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <img src="assets/images/founders/bayu.jpg" class="rounded-circle img-fluid" alt="Bayu Aji Prayoga">
                        </div>
                        <div class="col-md-9">
                            <h4 class="fw-bold">Bayu Aji Prayoga</h4>
                            <p class="text-muted mb-2">Chief Academic Officer</p>
                            <p>Dosen, YouTuber (Bayu Wanderlust), dan praktisi web development dengan pengalaman lebih dari 10 tahun. Memiliki passion untuk mengajar dan berbagi ilmu.</p>
                        </div>
                    </div>
                </div>

                <h2>FAQ (Tanya Jawab)</h2>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Apakah course ini untuk pemula?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, course ini dirancang untuk pemula yang ingin menjadi fullstack developer. Namun, pengetahuan dasar tentang HTML, CSS, dan JavaScript sangat disarankan.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Apakah saya akan dapat sertifikat?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Tentu saja. Setelah menyelesaikan semua materi dan kuis, Anda akan mendapatkan sertifikat penyelesaian.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Apakah ada grup diskusi?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, semua siswa akan diundang ke grup Discord eksklusif untuk bertanya langsung kepada mentor dan berdiskusi dengan siswa lain.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="card course-action-card shadow-sm sticky-top">
                    <img src="assets/images/courses/tbcourse.jpg"card-img-top" alt="Course Fullstack Go ReactJS">
                    <div class="card-body p-4">
                        <h3 class="fw-bold">Rp 447.000</h3>
                        <p class="text-muted"><del>Rp 1.500.000</del> <span class="badge discount-badge ms-1">70.2% Off</span></p>
                        <a href="#" class="btn btn-teal btn-lg w-100 mb-3">Beli Course Ini</a>
                        
                        <h5 class="fw-bold mt-4">Course Ini Termasuk:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="bi bi-camera-video-fill"></i> 120 Video</li>
                            <li class="list-group-item"><i class="bi bi-clock-fill"></i> 37.8 Jam</li>
                            <li class="list-group-item"><i class="bi bi-file-earmark-code-fill"></i> Source Code</li>
                            <li class="list-group-item"><i class="bi bi-infinity"></i> Akses Selamanya</li>
                            <li class="list-group-item"><i class="bi bi-patch-check-fill"></i> Sertifikat</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<?php
// Memanggil footer (copyright dan tag penutup)
include 'footer.php';
?>