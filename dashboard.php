<?php
// SELALU MULAI SESI
session_start();
include 'koneksi.php'; // Hubungkan ke database

// 1. Cek Autentikasi: Apakah pengguna sudah login?
if (!isset($_SESSION['user_id'])) {
    // Jika belum, "tendang" ke halaman login dengan pesan error
    header("Location: login.php?error=Anda harus login untuk mengakses dashboard");
    exit(); // Pastikan skrip berhenti setelah redirect
}

// 2. Ambil data pengguna dari Sesi
$user_id = $_SESSION['user_id'];
$nama_lengkap = $_SESSION['nama_lengkap'];
$username = $_SESSION['username']; // Kita ambil juga username

// 3. Ambil data course yang didaftar oleh pengguna ini
try {
    $sql = "SELECT c.id, c.title, c.description, c.image_url 
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.user_id = ?";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([$user_id]);
    $my_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error mengambil data course: " . $e->getMessage());
}

// 4. Siapkan data untuk stat cards (kartu statistik)
$total_kelas = count($my_courses);
// Kita buat data dummy untuk 'Sedang Berjalan' dan 'Sertifikat'
$sedang_berjalan = ($total_kelas > 0) ? 1 : 0; // Jika punya kelas, kita anggap 1 sedang berjalan
$sertifikat = 0; // Kita hardcode 0

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Belajar - Diajar.in</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --wpu-teal: #0d5c63;
            --wpu-teal-dark: #073b40;
            --sidebar-bg: #ffffff;
            --main-bg: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--main-bg);
        }

        /* == SIDEBAR == */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background-color: var(--sidebar-bg);
            padding: 1.5rem;
            border-right: 1px solid #dee2e6;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: #212529;
            text-decoration: none;
            margin-bottom: 2rem;
        }
        .sidebar-brand .brand-part {
            background-color: #dc3545;
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 0.25rem;
            margin-left: 0.25rem;
        }

        .sidebar .nav-link {
            font-size: 0.95rem;
            font-weight: 600;
            color: #495057;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .sidebar .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.2rem;
        }
        .sidebar .nav-link:hover {
            background-color: #f1f3f5;
        }
        .sidebar .nav-link.active {
            background-color: var(--wpu-teal);
            color: white;
        }
        
        /* Logout & Bantuan di bawah */
        .sidebar-footer {
            margin-top: auto; /* Mendorong ke bawah */
        }
        .sidebar-footer .nav-link {
            background-color: transparent;
            color: #495057;
        }
        .sidebar-footer .btn-bantuan {
            background-color: var(--wpu-teal);
            color: white;
            font-weight: 600;
        }
        .sidebar-footer .btn-bantuan:hover {
            background-color: var(--wpu-teal-dark);
        }

        /* == MAIN CONTENT == */
        .main-content {
            margin-left: 260px; /* Lebar sidebar */
            padding: 2rem;
        }

        /* == STAT CARDS (Atas) == */
        .stat-card {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            border: 1px solid #dee2e6;
        }
        .stat-card h5 {
            font-size: 1rem;
            color: #6c757d;
            font-weight: 500;
        }
        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--wpu-teal-dark);
        }
        
        /* Kartu User */
        .user-card {
            display: flex;
            align-items: center;
        }
        .user-card img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }
        .user-card .user-info {
            line-height: 1.3;
        }
        .user-card .user-info span {
            display: block;
            font-weight: 600;
            color: var(--wpu-teal-dark);
        }
        .user-card .user-info small {
            color: #6c757d;
        }
        
        /* == COURSE CARD (Lanjutkan Belajar) == */
        .course-progress-card {
            background-color: white;
            border-radius: 0.75rem;
            border: 1px solid #dee2e6;
            overflow: hidden; /* Agar gambar tidak keluar */
            text-decoration: none;
            color: #212529;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .course-progress-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .course-progress-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .course-progress-card .card-body {
            padding: 1.5rem;
        }
        .course-progress-card .card-title {
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .progress {
            height: 8px;
        }

    </style>
</head>
<body>

    <div class="sidebar">
        <a class="sidebar-brand" href="home.php">
            Diajar<span class="brand-part">.in</span>
        </a>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="dashboard.php">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-rocket-takeoff-fill"></i> Bootcamp
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="course.php">
                    <i class="bi bi-journal-bookmark-fill"></i> Course
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-patch-check-fill"></i> Sertifikat
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-receipt-cutoff"></i> Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-gear-fill"></i> Pengaturan
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                </li>
            </ul>
            <a href="#" class="btn btn-bantuan w-100 rounded-pill mt-2">
                <i class="bi bi-question-circle-fill"></i> Bantuan
            </a>
        </div>
    </div>

    <div class="main-content">
        
        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="stat-card user-card h-100">
                    <img src="https://placehold.co/100x100/EEEEEE/333333?text=User" alt="User Avatar">
                    <div class="user-info">
                        <span><?php echo htmlspecialchars($nama_lengkap); ?></span>
                        <small>@<?php echo htmlspecialchars($username); ?></small>
                    </div>
                </div>
            </div>
            <div class="col-lg">
                <div class="stat-card h-100">
                    <h5>Total Kelas</h5>
                    <div class="value"><?php echo $total_kelas; ?></div>
                </div>
            </div>
            <div class="col-lg">
                <div class="stat-card h-100">
                    <h5>Sedang Berjalan</h5>
                    <div class="value"><?php echo $sedang_berjalan; ?></div>
                </div>
            </div>
            <div class="col-lg">
                <div class="stat-card h-100">
                    <h5>Sertifikat</h5>
                    <div class="value"><?php echo $sertifikat; ?></div>
                </div>
            </div>
        </div>

        <h3 class="fw-bold mb-3 mt-5">Lanjutkan Belajar</h3>
        
        <div class="row g-4">
            <?php if (empty($my_courses)): // JIKA BELUM PUNYA COURSE ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        Anda belum mendaftar course apapun. <a href="course.php">Cari course di sini!</a>
                    </div>
                </div>
            <?php else: // JIKA SUDAH PUNYA COURSE ?>
                <?php foreach ($my_courses as $course): ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="detail-course.php?id=<?php echo $course['id']; ?>" class="course-progress-card">
                            <img src="<?php echo htmlspecialchars($course['image_url']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                                <div class="progress-info">
                                    <span>Progress</span>
                                    <span class="fw-bold">4%</span> 
                                </div>
                                <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="4" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar bg-success" style="width: 4%"></div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>