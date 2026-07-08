<?php
/**
 * ==========================================================
 * HALAMAN TENTANG SAYA
 * ==========================================================
 * Menampilkan biodata, pendidikan, pengalaman organisasi,
 * hobi, tujuan karier, dan timeline perjalanan belajar.
 * ==========================================================
 */

$judul_halaman = 'Tentang Saya';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= PAGE HEADER ================= -->
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Tentang Saya</h1>
        <p data-aos="fade-up" data-aos-delay="100">Mengenal lebih dekat siapa saya dan perjalanan saya</p>
    </div>
</div>

<!-- ================= BIODATA & FOTO ================= -->
<section>
    <div class="container">
        <div class="row g-5 align-items-start">
            <!-- Foto -->
            <div class="col-lg-4" data-aos="fade-right">
                <img src="images/profile.jpg" alt="Foto <?php echo $data_pribadi['nama']; ?>" class="about-photo img-fluid w-100">

                <!-- Hobi -->
                <div class="mt-4 text-center">
                    <h5 class="mb-3" style="color: var(--color-brown-dark);">Hobi Saya</h5>
                    <div>
                        <?php foreach ($hobi as $item): ?>
                            <span class="hobi-badge"><?php echo $item; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Biodata -->
            <div class="col-lg-8" data-aos="fade-left">
                <span class="section-label">Biodata Singkat</span>
                <h2 class="section-title mb-4">Halo, Saya <?php echo $data_pribadi['nama']; ?>!</h2>

                <ul class="info-list list-unstyled mb-4">
                    <li><span>Nama Lengkap</span><span><?php echo $data_pribadi['nama']; ?></span></li>
                    <li><span>Tempat, Tanggal Lahir</span><span><?php echo $biodata['tempat_lahir']; ?>, <?php echo $biodata['tanggal_lahir']; ?></span></li>
                    <li><span>Jenis Kelamin</span><span><?php echo $biodata['jenis_kelamin']; ?></span></li>
                    <li><span>Alamat</span><span><?php echo $biodata['alamat']; ?></span></li>
                    <li><span>Status</span><span><?php echo $biodata['status']; ?></span></li>
                    <li><span>Email</span><span><?php echo $data_pribadi['email']; ?></span></li>
                </ul>

                <!-- Tujuan Karier -->
                <div class="glass-card p-4 mb-4">
                    <h5 class="mb-2" style="color: var(--color-brown-dark);">
                        <i class="fa-solid fa-bullseye me-2" style="color: var(--color-primary);"></i>Tujuan Karier
                    </h5>
                    <p class="mb-0 text-muted">
                        Menjadi seorang Software Engineer / Web Developer profesional yang mampu membangun
                        produk digital berkualitas, terus belajar teknologi terbaru, dan memberikan dampak
                        positif melalui karya-karya yang saya buat.
                    </p>
                </div>

                <a href="<?php echo $data_pribadi['cv_file']; ?>" download class="btn-custom-primary">
                    <i class="fa-solid fa-download"></i> Download CV Saya
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
