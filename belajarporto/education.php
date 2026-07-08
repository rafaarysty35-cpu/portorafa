<?php
$judul_halaman = 'Pendidikan';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Pendidikan</h1>
        <p data-aos="fade-up" data-aos-delay="100">Riwayat pendidikan dan perjalanan belajar saya</p>
    </div>
</div>

<section>
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label">Pendidikan</span>
            <h2 class="section-title">Timeline Perjalanan Belajar</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="timeline">
                    <?php foreach ($timeline as $index => $poin): ?>
                    <div class="timeline-item" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="timeline-icon">
                            <i class="fa-solid <?php echo $poin['icon']; ?>"></i>
                        </div>
                        <div class="timeline-content glass-card p-4">
                            <span class="timeline-year"><?php echo $poin['tahun']; ?></span>
                            <h5><?php echo $poin['judul']; ?></h5>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>