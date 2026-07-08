<?php
/**
 * ==========================================================
 * HEADER / NAVBAR — Dipakai di semua halaman
 * ==========================================================
 * Berisi: <head>, loading screen, dan navbar transparan
 * yang berubah warna saat halaman di-scroll.
 * Desain: tema baru "Slate & Teal" — modern, elegan, minimalis.
 * ==========================================================
 */

// Mengambil data pribadi (nama, dsb) yang sudah didefinisikan di config.php
require_once __DIR__ . '/config.php';

// Mendeteksi nama file halaman aktif untuk menandai menu "active" di navbar
$halaman_aktif = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($judul_halaman) ? $judul_halaman . ' - ' . $data_pribadi['nama'] : $data_pribadi['nama']; ?></title>
    <meta name="description" content="Website portofolio pribadi <?php echo $data_pribadi['nama']; ?>">

    <!-- Google Fonts: Space Grotesk (heading) & Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- CSS Kustom -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ================= LOADING SCREEN ================= -->
    <div id="loading-screen">
        <div class="loader-content">
            <div class="loader-ring"><span></span><span></span><span></span></div>
            <p class="loader-text">Memuat<span class="dots">...</span></p>
        </div>
    </div>

    <!-- ================= TOMBOL DARK MODE ================= -->
    <button id="theme-toggle" class="theme-toggle-btn" title="Ganti Mode Gelap/Terang">
        <i class="fa-solid fa-moon"></i>
    </button>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <span class="brand-mark"><?php echo $data_pribadi['inisial']; ?></span>
                <span class="brand-name d-none d-sm-inline"><?php echo $data_pribadi['nama']; ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($halaman_aktif == 'index.php') ? 'active' : ''; ?>" href="index.php">
                            <i class="fa-solid fa-house d-lg-none me-2"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($halaman_aktif == 'about.php') ? 'active' : ''; ?>" href="about.php">
                            <i class="fa-solid fa-user d-lg-none me-2"></i>Tentang Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($halaman_aktif == 'education.php') ? 'active' : ''; ?>" href="education.php">Pendidikan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($halaman_aktif == 'skills.php') ? 'active' : ''; ?>" href="skills.php">Skill</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-contact-nav <?php echo ($halaman_aktif == 'contact.php') ? 'active' : ''; ?>" href="contact.php">
                            <i class="fa-solid fa-envelope d-lg-none me-2"></i>Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($halaman_aktif == 'admin.php') ? 'active' : ''; ?>" href="admin.php">
                            <i class="fa-solid fa-lock d-lg-none me-2"></i>Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
