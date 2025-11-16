<?php
// Memanggil header (menu navigasi, <head>, dan css)
include 'header.php';
?>

<section class="wpu-section py-5" style="background-color: #f8f9fa;">
    <div class="container">
        
        <div class="contact-header">
            <h1>Kontak Kami</h1>
            <p class="lead text-muted">Kami siap membantu Anda. Hubungi kami melalui informasi di bawah ini.</p>
            <div class="accent-line-teal mx-auto"></div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-5">
                <div class="contact-card">
                    <div class="contact-icon-box">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3 class="fw-bold mb-3">Butuh Bantuan?</h3>
                    <p class="text-muted mb-4">
                        Kontak ini dapat digunakan untuk diskusi mengenai kerja sama bisnis bersama Diajar.in, dan untuk student yang mengalami kendala dalam menggunakan platform atau ingin berkonsultasi terkait course.
                    </p>
                    
                    <h5 class="fw-bold mt-4"><i class="bi bi-clock me-2 text-success"></i> Jam Operasional</h5>
                    <p class="text-muted">
                        Senin s/d Jumat<br>
                        Pukul 08.00 WIB - 17.00 WIB
                    </p>

                    <hr class="my-4">
                    
                    <div class="d-grid">
                        <a href="https://wa.me/" target="_blank" class="btn btn-whatsapp rounded-pill">
                            <i class="bi bi-whatsapp me-2"></i> Kontak Melalui WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-card p-0 overflow-hidden d-flex flex-column h-100">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126748.56347862248!2d107.57311705236174!3d-6.903444341687889!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6398252477f%3A0x146a1f93d3e815b2!2sBandung%2C%20Kota%20Bandung%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1646623122666!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0; min-height: 350px; flex-grow: 1;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                    
                    <div class="p-4 bg-white">
                        <h5 class="fw-bold mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i> Lokasi Kami</h5>
                        <p class="text-muted mb-0">
                            Jl. Setiabudi No. 193, Bandung, Jawa Barat, Indonesia.<br>
                            Email: support@diajar.in
                        </p>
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