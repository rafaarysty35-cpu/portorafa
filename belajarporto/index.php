<?php
/**
 * ==========================================================
 * HALAMAN HOME
 * ==========================================================
 * Menampilkan foto profil, nama, profesi (dengan efek
 * typing animation), deskripsi singkat, dan tombol aksi.
 * ==========================================================
 */

$judul_halaman = 'Home';
require_once __DIR__ . '/includes/header.php';
// Catatan: $data_pribadi sudah tersedia karena di-load di dalam header.php
?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center">
            <!-- Kolom Teks -->
            <div class="col-lg-6 order-2 order-lg-1 text-center text-lg-start" data-aos="fade-right">
                <span class="hero-badge-pill mb-3"><i class="fa-solid fa-circle" style="font-size:0.5rem; color:#0D9488;"></i> Terbuka untuk peluang baru</span>
                <p class="hero-greeting mb-2 mt-3">👋 Halo, perkenalkan saya</p>
                <h1 class="hero-name mb-2"><?php echo $data_pribadi['nama']; ?></h1>

                <!-- Typing animation: data profesi dikirim sebagai JSON ke JavaScript -->
                <h2 class="hero-profession mb-3">
                    <span id="typing-text" data-profesi='<?php echo json_encode($data_pribadi['profesi']); ?>'></span><span class="cursor">|</span>
                </h2>

                <p class="hero-desc mb-4 mx-auto mx-lg-0"><?php echo $data_pribadi['deskripsi']; ?></p>

                <div class="hero-btn-group justify-content-center justify-content-lg-start">
                    <a href="<?php echo $data_pribadi['cv_file']; ?>" download class="btn-custom-primary">
                        <i class="fa-solid fa-download"></i> Download CV
                    </a>
                    <a href="contact.php" class="btn-custom-outline">
                        <i class="fa-solid fa-paper-plane"></i> Hubungi Saya
                    </a>
                </div>
            </div>

            <!-- Kolom Foto -->
            <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left">
                <div class="hero-photo-wrapper">
                    <div class="hero-photo-frame">
                        <img src="images/profile.jpg" alt="Foto Profil <?php echo $data_pribadi['nama']; ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-scroll-indicator">
        <i class="fa-solid fa-chevron-down fa-lg"></i>
    </div>
</section>

<!-- ================= SEKILAS TENTANG SAYA ================= -->
<section id="tentang-singkat">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-up">
                <span class="section-label">Tentang Saya</span>
                <h2 class="section-title mb-3">Mengubah Ide Menjadi Website yang Nyata</h2>
                <p class="section-subtitle mb-4" style="max-width: 100%;">
                    Sebagai mahasiswa teknik informatika saya senang mempelajari teknologi baru dan menerapkannya dalam proyek nyata. Saya percaya bahwa desain yang baik
                    dan kode yang bersih adalah kunci dari sebuah produk digital yang berkualitas.
                </p>
                <a href="about.php" class="btn-custom-primary">
                    <i class="fa-solid fa-user"></i> Selengkapnya Tentang Saya
                </a>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="glass-card stat-card">
                            <i class="fa-solid fa-graduation-cap stat-icon"></i>
                            <h3 class="stat-number mb-0">3+</h3>
                            <p class="text-muted mb-0">Tahun Belajar</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="glass-card stat-card">
                            <i class="fa-solid fa-mug-hot stat-icon"></i>
                            <h3 class="stat-number mb-0">50+</h3>
                            <p class="text-muted mb-0">Cangkir Kopi</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="glass-card stat-card">
                            <i class="fa-solid fa-users stat-icon"></i>
                            <h3 class="stat-number mb-0">5+</h3>
                            <p class="text-muted mb-0">Klien Puas</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="glass-card stat-card">
                            <i class="fa-solid fa-fire stat-icon"></i>
                            <h3 class="stat-number mb-0">100%</h3>
                            <p class="text-muted mb-0">Dedikasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA SECTION ================= -->
<section class="section-bg-alt">
    <div class="container text-center" data-aos="zoom-in">
        <span class="section-label">Tertarik Bekerja Sama?</span>
        <h2 class="section-title mb-3">Mari Wujudkan Ide Digital Anda</h2>
        <p class="section-subtitle mx-auto mb-4">
            Saya terbuka untuk kolaborasi, kerja freelance, maupun kesempatan magang.
            Jangan ragu untuk menghubungi saya kapan saja.
        </p>
        <a href="contact.php" class="btn-custom-primary">
            <i class="fa-solid fa-envelope"></i> Hubungi Saya Sekarang
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
