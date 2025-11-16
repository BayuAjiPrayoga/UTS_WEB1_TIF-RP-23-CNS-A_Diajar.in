<?php
// Memanggil header (menu navigasi, <head>, dan css)
include 'header.php';
?>

<div class="container my-5 wpu-section">
    <div class="row">
        <div class="col-lg-10 offset-lg-1">
            
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold">Tentang Kami</h1>
                <p class="lead text-muted">Mengenal lebih jauh tentang misi, visi, dan tim di balik Diajar.in.</p>
                <div class="accent-line" style="margin-left: auto; margin-right: auto;"></div>
            </div>

            <img src="assets/images/hero/diajarin.png" class="img-fluid rounded shadow-sm mb-5" alt="Tim Diajar.in">

            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="fw-bold text-dark text-center mb-4">Apa Itu Diajar.in?</h2>
                    <p class="lead" style="text-align: justify;">Diajar.in adalah sebuah platform <strong>e-learning</strong> (pembelajaran online) yang berfokus pada pengembangan keterampilan di bidang teknologi, khususnya <i>web development</i> dan <i>software engineering</i>. Aplikasi kami dirancang untuk membantu siapa saja, dari pemula hingga profesional, untuk belajar dengan kurikulum terstruktur, mentor berpengalaman, dan komunitas yang suportif.</p>
                    
                    <h4 class="fw-bold text-dark mt-4 mb-3">Fitur Unggulan Kami:</h4>
                    <ul class="list-group list-group-flush fs-6">
                        <li class="list-group-item d-flex align-items-center border-0 px-0">
                            <i class="bi bi-play-circle-fill fs-4 me-3 text-danger"></i>
                            <strong>Materi Video Berkualitas:</strong> Belajar kapan saja dengan video HD yang diajarkan langsung oleh para ahli di industrinya.
                        </li>
                        <li class="list-group-item d-flex align-items-center border-0 px-0">
                            <i class="bi bi-signpost-split-fill fs-4 me-3 text-danger"></i>
                            <strong>Alur Belajar (Learning Path):</strong> Kurikulum terstruktur yang membimbing Anda dari nol hingga menjadi seorang profesional.
                        </li>
                        <li class="list-group-item d-flex align-items-center border-0 px-0">
                            <i class="bi bi-chat-left-dots-fill fs-4 me-3 text-danger"></i>
                            <strong>Komunitas Eksklusif:</strong> Bergabung dengan grup diskusi untuk bertanya, berkolaborasi, dan <i>networking</i> dengan sesama pelajar.
                        </li>
                        <li class="list-group-item d-flex align-items-center border-0 px-0">
                            <i class="bi bi-file-code-fill fs-4 me-3 text-danger"></i>
                            <strong>Studi Kasus Proyek Nyata:</strong> Terapkan ilmu Anda dengan membangun proyek-proyek yang relevan dengan kebutuhan industri.
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-5">

            <div class="row">
                <div class="col-lg-6">
                    <h3 class="fw-bold text-dark">Misi Kami</h3>
                    <p>Misi kami adalah menyediakan platform belajar coding berbahasa Indonesia yang berkualitas tinggi, mudah dipahami, dan dapat diakses oleh siapa saja, di mana saja. Kami percaya bahwa setiap orang berhak mendapatkan pendidikan teknologi terbaik untuk bersaing di era digital.</p>
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold text-dark">Visi Kami</h3>
                    <p>Menjadi platform e-learning coding nomor satu di Indonesia yang diakui secara global, menjembatani kesenjangan talenta digital, dan melahirkan generasi developer andal yang siap membangun masa depan teknologi bangsa.</p>
                </div>
            </div>

            <hr class="my-5">

            <div class="text-center">
                <h3 class="fw-bold text-dark mb-4">Apa Kata Mereka?</h3>
                <div class="col-lg-8 offset-lg-2">
                    <i class="bi bi-quote" style="font-size: 3rem; color: var(--wpu-teal);"></i>
                    <blockquote class="blockquote fs-5">
                        <p>"Materi di Diajar.in sangat terstruktur dan mudah diikuti, bahkan untuk pemula seperti saya. Terima kasih sudah membuat belajar coding jadi menyenangkan!"</p>
                        <footer class="blockquote-footer mt-2">Budi, Mahasiswa</footer>
                    </blockquote>
                </div>
            </div>

        </div>
    </div>
</div>
<?php
// Memanggil footer (copyright dan tag penutup)
include 'footer.php';
?>