# 🎓 Diajar.in - Platform Pembelajaran Online

**UTS Web Programming 1**  
**TIF RP-23 CNS A**  
**Nama:** Bayu Aji Prayoga  
**NIM:** 23552011194
**Link Web Hosting:** http://diajarin.wuaze.com

## 📋 Deskripsi Project

Diajar.in adalah platform pembelajaran online yang menyediakan course coding berkualitas tinggi dengan mentor berpengalaman. Website ini dibangun sebagai tugas UTS Web Programming 1 dengan fokus pada pengembangan fullstack web application menggunakan PHP native dan MySQL.

## ✨ Fitur Utama

### 🔐 Authentication System

- **User Registration** - Pendaftaran akun baru dengan validasi
- **User Login** - Sistem login dengan session management
- **Dashboard User** - Halaman dashboard personal untuk user yang login
- **Logout** - Sistem logout dengan penghapusan session

### 📚 Course Management

- **Course Catalog** - Tampilan semua course yang tersedia
- **Course Detail** - Informasi lengkap tentang course termasuk materi dan mentor
- **Course Enrollment** - User dapat mendaftar course (terintegrasi dengan dashboard)

### 🏠 Website Pages

- **Homepage** - Landing page dengan hero section dan informasi utama
- **About Page** - Informasi tentang platform dan tim founder
- **Contact Page** - Halaman kontak dengan informasi dan maps
- **Course Page** - Katalog semua course yang tersedia

### 🔌 REST API

API endpoints untuk operasi CRUD course:

- `GET /api/get.php` - Mengambil data course
- `POST /api/create.php` - Membuat course baru
- `PUT /api/update.php` - Update data course
- `DELETE /api/delete.php` - Menghapus course

## 🛠 Teknologi yang Digunakan

### Frontend

- **HTML5** - Struktur web modern
- **CSS3** - Styling dengan custom properties dan flexbox
- **Bootstrap 5.3.3** - Framework CSS untuk responsive design
- **JavaScript (Vanilla)** - Interactive elements dan form validation
- **Bootstrap Icons** - Icon library

### Backend

- **PHP 8.x** - Server-side scripting language
- **MySQL** - Database management system
- **PDO** - PHP Data Objects untuk database interaction

### Development Tools

- **Laragon** - Local development environment
- **Git & GitHub** - Version control system
- **VS Code** - Code editor

## 📁 Struktur Project

```
UTS_WEB1/
├── .git/                  # Git repository data
├── api/                   # REST API endpoints
│   ├── koneksi.php       # Database connection for API
│   ├── get.php           # GET course data
│   ├── create.php        # POST new course
│   ├── update.php        # PUT update course
│   └── delete.php        # DELETE course
├── assets/               # Static assets
│   ├── css/
│   │   └── images.css    # Custom styles for images
│   ├── images/
│   │   ├── founders/     # Founder profile photos
│   │   │   ├── bayu.jpg
│   │   │   ├── bayu1.jpg
│   │   │   ├── bintang.jpg
│   │   │   └── damar.jpg
│   │   ├── courses/      # Course thumbnails
│   │   │   ├── fullstack.png
│   │   │   ├── laravel-vue-course.png
│   │   │   └── tbcourse.jpg
│   │   ├── hero/         # Hero section images
│   │   │   ├── diajarin.png
│   │   │   └── mentor-illustration.svg
│   │   └── screenshot tampilan/  # Website screenshots
│   │       ├── Dashboard_Utama.png
│   │       ├── Course.png
│   │       ├── Lihat_Detail_SetelahDiKlik.png
│   │       ├── Form_login.png
│   │       ├── Form_register.png
│   │       ├── Dashboard_User_Setelah_login.png
│   │       ├── Kontak.png
│   │       ├── Tentang_Kami.png
│   │       └── mobile.jpg
│   └── README.md         # Assets documentation
├── Postman/              # API testing screenshots
│   ├── create.png
│   ├── delete.png
│   ├── get data.png
│   └── update.png
├── course.php            # Course catalog page
├── dashboard.php         # User dashboard
├── detail-course.php     # Course detail page
├── footer.php            # Footer component
├── header.php            # Header component
├── Home.php              # Homepage content
├── index.php             # Main entry point
├── koneksi.php           # Main database connection
├── kontak.php            # Contact page
├── login.php             # Login page
├── login_process.php     # Login processing
├── logout.php            # Logout handler
├── register.php          # Registration page
├── register_process.php  # Registration processing
├── tentang.php           # About page
└── README.md             # Project documentation
```

## 🗄 Database Schema

### Table: users

```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(255) NOT NULL,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Table: courses

```sql
CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Table: enrollments

```sql
CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    course_id INT,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
```

## 🚀 Instalasi dan Setup

### 1. Prerequisites

- PHP 8.x atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx) atau Laragon

### 2. Clone Repository

```bash
git clone https://github.com/BayuAjiPrayoga/UTS_WEB1_TIF-RP-23-CNS-A_Diajar.in.git
cd UTS_WEB1_TIF-RP-23-CNS-A_Diajar.in
```

### 3. Database Setup

1. Buat database baru bernama `diajarin_db`
2. Import struktur tabel (gunakan schema di atas)
3. Konfigurasi koneksi database di `koneksi.php` dan `api/koneksi.php`

### 4. Configuration

Update pengaturan database di `koneksi.php`:

```php
$host = 'localhost';
$db_name = 'diajarin_db';
$username = 'root';
$password = '';
```

### 5. Run Application

- Jika menggunakan Laragon: Akses via `http://localhost/UTS_WEB1`
- Jika menggunakan XAMPP: Copy ke folder `htdocs` dan akses via browser

## 📱 Responsive Design

Website ini dioptimalkan untuk berbagai ukuran layar:

- **Desktop** (1200px+) - Full layout dengan sidebar
- **Tablet** (768px - 1199px) - Adapted layout
- **Mobile** (< 768px) - Mobile-first responsive design

## 🔒 Security Features

- **Password Hashing** - Menggunakan `password_hash()` dan `password_verify()`
- **SQL Injection Prevention** - Prepared statements dengan PDO
- **Session Management** - Proper session handling untuk authentication
- **Input Validation** - Client-side dan server-side validation
- **CSRF Protection** - Form validation dan secure headers

## 🎨 Design System

### Color Palette

- **Primary:** `#0d5c63` (Teal)
- **Secondary:** `#073b40` (Dark Teal)
- **Accent:** `#dc3545` (Red)
- **Success:** `#1abc9c` (Green)

### Typography

- **Primary Font:** Nunito (Google Fonts)
- **Secondary Font:** Poppins (Google Fonts)

## 📊 API Documentation

### GET /api/get.php

Mengambil data course.

<li>Get.php:
<img src="/Postman/get data.png" alt="get">
</li>
**Parameters:**

- `id` (optional) - ID course specific

**Response:**

```json
{
  "id": 1,
  "title": "Fullstack Go ReactJS",
  "description": "Course description",
  "price": 447000,
  "image_url": "path/to/image.jpg"
}
```

### POST /api/create.php

Membuat course baru.

<li>create.php:
      <img src="/Postman/create.png" alt="get">
    </li>
**Body:**

```json
{
  "title": "Course Title",
  "description": "Course Description",
  "price": 500000,
  "image_url": "path/to/image.jpg"
}
```

### PUT /api/update.php?id={id}

Update course existing.

<li>update.php:
      <img src="/Postman/update.png" alt="get">
    </li>

### DELETE /api/delete.php?id={id}

Menghapus course berdasarkan ID.

<li>delete.php:
      <img src="/Postman/delete.png" alt="get">
    </li>

## 📸 Tampilan Website

### 🏠 Halaman Utama (Homepage)

<div align="center">
<img src="/assets/images/screenshot tampilan/Dashboard_Utama.png" alt="Homepage Diajar.in" width="800"/>
<p><em>Landing page dengan hero section dan informasi course terbaru</em></p>
</div>

### 📚 Halaman Course

<div align="center">
<img src="/assets/images/screenshot tampilan/Course.png" alt="Course Page" width="800"/>
<p><em>Katalog lengkap semua course yang tersedia dengan filter dan pencarian</em></p>
</div>

### 📖 Detail Course

<div align="center">
<img src="/assets/images/screenshot tampilan/Lihat_Detail_SetelahDiKlik.png" alt="Detail Course" width="800"/>
<p><em>Informasi lengkap course termasuk materi, mentor, dan tools yang digunakan</em></p>
</div>

### 🔐 Halaman Login

<div align="center">
<img src="/assets/images/screenshot tampilan/Form_login.png" alt="Login Page" width="800"/>
<p><em>Form login dengan validasi untuk autentikasi user</em></p>
</div>

### ✍️ Halaman Register

<div align="center">
<img src="/assets/images/screenshot tampilan/Form_register.png" alt="Register Page" width="800"/>
<p><em>Form pendaftaran akun baru dengan validasi lengkap</em></p>
</div>

### 🏛️ Dashboard User

<div align="center">
<img src="/assets/images/screenshot tampilan/Dashboard_User_Setelah_login.png" alt="User Dashboard" width="800"/>
<p><em>Dashboard personal user dengan statistik dan course yang diikuti</em></p>
</div>

### 📞 Halaman Kontak

<div align="center">
<img src="/assets/images/screenshot tampilan/Kontak.png" alt="Contact Page" width="800"/>
<p><em>Informasi kontak lengkap dengan peta lokasi dan jam operasional</em></p>
</div>

### ℹ️ Halaman Tentang Kami

<div align="center">
<img src="/assets/images/screenshot tampilan/Tentang_Kami.png" alt="About Page" width="800"/>
<p><em>Informasi tentang platform, visi misi, dan tim founder</em></p>
</div>

### 📱 Responsive Design

<div align="center">
<img src="/assets/images/screenshot tampilan/mobile.jpg" alt="Mobile Responsive" width="400"/>
<p><em>Tampilan mobile yang responsive untuk semua perangkat</em></p>
</div>

## 👥 Tim Founder

- **Damar Satriatama Putra** - Chief Executive Officer
- **Bayu Aji Prayoga** - Chief Academic Officer
- **Bintang Akmal Kurniawan** - Chief Technology Officer

## 📞 Kontak

- **Email:** info@diajar.in
- **Website:** [diajar.in](http://diajarin.wuaze.com)
- **GitHub:** [BayuAjiPrayoga](https://github.com/BayuAjiPrayoga)

## 📝 License

This project is created for educational purposes as part of UTS Web Programming 1 assignment.

---

**Developed with ❤️ by Bayu Aji Prayoga**  
_Universitas Teknologi Bandunng (UTB)_
