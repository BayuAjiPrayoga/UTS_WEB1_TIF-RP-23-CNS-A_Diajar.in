<?php
// SELALU MULAI SESI di baris paling atas header
session_start();
// Mendapatkan nama file PHP yang sedang dibuka
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diajar.in - Website Belajar Coding</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS for images -->
    <link rel="stylesheet" href="assets/css/images.css">
    
    <style>
        /* (SEMUA CSS LAMA ANDA ADA DI SINI...) */
        
        :root {
            --wpu-teal: #0d5c63;
            --wpu-teal-dark: #073b40;
            --wpu-green-accent: #1abc9c;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
        }

        .diajarin-section {
             font-family: 'Nunito', sans-serif;
        }

        .navbar-brand { font-size: 1.5rem; font-weight: 800; }
        .brand-part { background-color: #dc3545; color: white; padding: 0.2rem 0.6rem; border-radius: 0.25rem; margin-left: 0.25rem; }
        
        .navbar-nav .nav-link { font-weight: 700; margin-right: 0.5rem; }
        .navbar-nav .nav-link.active { color: #dc3545 !important; }

        .hero-section { padding-top: 60px; padding-bottom: 60px; background: linear-gradient(135deg, rgba(255,230,230,0.3) 0%, rgba(255,245,245,0.9) 100%), linear-gradient(225deg, rgba(255,255,255,1) 50%, rgba(255,240,240,0.3) 100%); overflow: hidden; }
        .hero-section h1 { font-weight: 800; font-size: 3.5rem; }
        .tech-badge { font-size: 0.8rem; font-weight: bold; padding: 0.4em 0.8em; color: white; border-radius: 0.25rem; }
        .badge-laravel { background-color: #F05340; } .badge-vue { background-color: #42B883; } .badge-react { background-color: #61DAFB; color: #20232A; } .badge-react-native { background-color: #61DAFB; color: #20232A; } .badge-flutter { background-color: #027DFD; } .badge-js { background-color: #F7DF1E; color: #000; }
        .hero-search { border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.08); } .hero-search .form-control { border: none; } .hero-search .btn { border: none; }
        .hero-graphics { position: relative; min-height: 350px; } .hero-logo { position: absolute; border-radius: 50%; background-color: white; box-shadow: 0 5px 20px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: center; animation: float 6s ease-in-out infinite; } .logo-vue { width: 100px; height: 100px; top: 20%; right: 15%; animation-delay: 0s; } .logo-laravel { width: 130px; height: 130px; top: 40%; left: 30%; animation-delay: -2s; } .logo-react { width: 80px; height: 80px; top: 65%; right: 35%; animation-delay: -4s; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-15px); } 100% { transform: translateY(0px); } }

        .topics-banner { background-color: #c9212f; }
        .topic-item { display: flex; align-items: center; padding: 1rem; color: white; text-decoration: none; transition: background-color 0.2s; } .topic-item:hover { background-color: rgba(0,0,0,0.1); color: white; } .topic-icon { width: 50px; height: 50px; margin-right: 1rem; } .topic-item h5 { margin-bottom: 0.1rem; font-weight: 700; } .topic-item p { margin-bottom: 0; font-size: 0.9rem; opacity: 0.8; }
        
        .wpu-section { font-family: 'Poppins', sans-serif; }

        .why-us-section { background-color: var(--wpu-teal); color: white; padding: 80px 0; border-radius: 20px; } .why-us-section h2 { font-weight: 700; } .why-us-item { display: flex; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255, 255, 255, 0.2); } .why-us-item:last-child { border-bottom: none; margin-bottom: 0; } .why-us-icon { font-size: 2rem; margin-right: 1.5rem; padding: 0.75rem; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.5); } .why-us-item h5 { font-weight: 600; margin-bottom: 0.25rem; } .why-us-item p { margin-bottom: 0; opacity: 0.9; } .why-us-image { border-radius: 12px; object-fit: cover; width: 100%; height: 100%; }
        .special-offer-section { padding: 80px 0; } .special-offer-section h2 { font-weight: 700; color: var(--wpu-teal); } .countdown-timer { display: flex; gap: 1rem; margin: 1.5rem 0; } .countdown-item { text-align: center; } .countdown-item span { display: block; } .countdown-number { font-size: 2.5rem; font-weight: 700; color: var(--wpu-teal-dark); } .countdown-label { font-size: 0.9rem; color: #6c757d; } .btn-teal { background-color: var(--wpu-teal); color: white; font-weight: 600; padding: 0.75rem 1.5rem; } .btn-teal:hover { background-color: var(--wpu-teal-dark); color: white; } .course-card-image { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); } .discount-badge { background-color: var(--wpu-green-accent); color: white; font-weight: 700; }
        .founder-section { padding: 80px 0; background-color: #f8f9fa; } .founder-section h2 { font-weight: 700; color: var(--wpu-teal-dark); } .founder-section .lead { color: #6c757d; } .founder-section .accent-line { width: 80px; height: 4px; background-color: var(--wpu-teal); margin: 1rem auto; } .founder-card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); text-align: center; overflow: hidden; background-color: white; } .founder-card img { width: 100%; height: 300px; object-fit: cover; } .founder-card .card-body { padding: 1.5rem; } .founder-card .card-title { font-weight: 600; color: var(--wpu-teal-dark); } .founder-card .card-text { color: #6c757d; font-weight: 500; }

        .wpu-section .accent-line-teal { width: 80px; height: 4px; background-color: var(--wpu-teal); margin-bottom: 1rem; }
        .btn-outline-teal { color: var(--wpu-teal); border-color: var(--wpu-teal); font-weight: 600; padding: 0.75rem 1.5rem; }
        .btn-outline-teal:hover { background-color: var(--wpu-teal); color: white; }
        .hero-skill-section { padding: 80px 0; background-color: #f8f9fa; }
        .course-card { border: 1px solid #e9ecef; border-radius: 15px; background-color: white; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; overflow: hidden; text-decoration: none; color: var(--wpu-teal-dark); }
        .course-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .course-card-image-container { position: relative; } .course-card-image { width: 100%; height: 200px; object-fit: cover; }
        .course-card .discount-badge { position: absolute; top: 1rem; right: 1rem; font-size: 0.8rem; font-weight: 700; }
        .course-card .card-body { padding: 1.5rem; } .course-card .card-title { font-weight: 700; margin-bottom: 1rem; } .course-card .price-original { font-size: 0.9rem; color: #6c757d; } .course-card .price-discounted { font-size: 1.25rem; font-weight: 700; color: var(--wpu-teal-dark); }

        .course-detail-section h1 { font-weight: 700; color: var(--wpu-teal-dark); }
        .course-detail-section h2 { font-weight: 700; color: var(--wpu-teal-dark); margin-top: 2.5rem; margin-bottom: 1rem; }
        .course-action-card { border-radius: 15px; }
        .course-action-card.sticky-top { top: 100px; z-index: 100; }
        .course-action-card .list-group-item { border: none; padding-left: 0; font-weight: 500; }
        .course-action-card .list-group-item i { color: var(--wpu-teal); margin-right: 0.5rem; }
        .tools-list i { font-size: 2.5rem; margin-right: 1rem; color: var(--wpu-teal-dark); }
        .mentor-card-detail { background-color: #fff; border-radius: 15px; border: 1px solid #e9ecef; }

        .contact-header { text-align: center; margin-bottom: 3rem; }
        .contact-header h1 { font-weight: 800; color: var(--wpu-teal-dark); }
        .contact-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 2rem; height: 100%; background-color: white; transition: transform 0.3s; }
        .contact-card:hover { transform: translateY(-5px); }
        .contact-icon-box { width: 60px; height: 60px; background-color: rgba(13, 92, 99, 0.1); color: var(--wpu-teal); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 1.5rem; }
        .btn-whatsapp { background-color: #25D366; color: white; font-weight: 600; border: none; padding: 0.8rem 1.5rem; }
        .btn-whatsapp:hover { background-color: #20bd5a; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top diajarin-section">
        <div class="container">
            <a class="navbar-brand" href="home.php">
                Diajar<span class="brand-part">.in</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?php if ($currentPage == 'home.php') echo 'active'; ?>" href="home.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($currentPage == 'tentang.php') echo 'active'; ?>" href="tentang.php">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($currentPage == 'course.php' || $currentPage == 'detail-course.php') echo 'active'; ?>" href="course.php">Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($currentPage == 'kontak.php') echo 'active'; ?>" href="kontak.php">Kontak</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <a href="#" class="btn btn-light me-2"><i class="bi bi-search"></i></a>
                    <a href="#" class="btn btn-light me-3"><i class="bi bi-sun-fill"></i></a>

                    <?php if (isset($_SESSION['user_id'])): // JIKA SUDAH LOGIN ?>
                        
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); // Tampilkan nama ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
    <li><a class="dropdown-item" href="dashboard.php">Dashboard Saya</a></li>
    <li><a class="dropdown-item" href="course.php">Lihat Semua Course</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
</ul>
                        </div>

                    <?php else: // JIKA BELUM LOGIN ?>

                        <a href="login.php" class="btn btn-outline-secondary me-2">LOGIN</a>
                        <a href="register.php" class="btn btn-danger">REGISTER</a>

                    <?php endif; ?>
                </div>
                </div>
        </div>
    </nav>