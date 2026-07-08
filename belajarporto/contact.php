<?php
/**
 * ==========================================================
 * HALAMAN CONTACT
 * ==========================================================
 * Menampilkan form kontak (Nama, Email, Subjek, Pesan).
 * - Validasi format dilakukan di sisi JavaScript (client-side).
 * - Validasi ulang & pesan sukses ditangani oleh PHP (server-side)
 *   karena tidak menggunakan database, data tidak disimpan,
 *   hanya diproses lalu ditampilkan pesan konfirmasi.
 * ==========================================================
 */

$judul_halaman = 'Kontak';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/message_store.php';

// Variabel untuk menampung status pengiriman form
$pesan_sukses = '';
$pesan_error  = '';
$form_data    = ['nama' => '', 'email' => '', 'subjek' => '', 'pesan' => ''];

// Proses form ketika method POST (tombol "Kirim Pesan" ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil & bersihkan input menggunakan trim() dan htmlspecialchars()
    // untuk mencegah XSS sederhana karena tidak memakai database/prepared statement.
    $form_data['nama']   = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $form_data['email']  = htmlspecialchars(trim($_POST['email'] ?? ''));
    $form_data['subjek'] = htmlspecialchars(trim($_POST['subjek'] ?? ''));
    $form_data['pesan']  = htmlspecialchars(trim($_POST['pesan'] ?? ''));

    // Validasi server-side (sebagai lapisan kedua setelah validasi JavaScript)
    if (strlen($form_data['nama']) < 3) {
        $pesan_error = 'Nama harus diisi minimal 3 karakter.';
    } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $pesan_error = 'Format email tidak valid.';
    } elseif (strlen($form_data['subjek']) < 3) {
        $pesan_error = 'Subjek harus diisi minimal 3 karakter.';
    } elseif (strlen($form_data['pesan']) < 10) {
        $pesan_error = 'Pesan harus diisi minimal 10 karakter.';
    } else {
        // Simpan pesan ke file JSON agar admin bisa melihatnya.
        $saved = save_message($form_data);

        if ($saved) {
            $pesan_sukses = 'Terima kasih, ' . $form_data['nama'] . '! Pesan Anda berhasil terkirim dan tersimpan untuk admin.';
        } else {
            $pesan_sukses = 'Terima kasih, ' . $form_data['nama'] . '! Pesan Anda berhasil diterima, tetapi penyimpanan sementara gagal.';
        }

        // Reset form setelah sukses
        $form_data = ['nama' => '', 'email' => '', 'subjek' => '', 'pesan' => ''];
    }
}

$maps_alamat = trim($maps['alamat'] ?? '');
$maps_zoom   = !empty($maps['zoom']) ? (int)$maps['zoom'] : 15;
$has_maps_alamat = $maps_alamat !== '';
$maps_embed_url  = $has_maps_alamat
    ? 'https://www.google.com/maps?q=' . urlencode($maps_alamat) . '&z=' . $maps_zoom . '&output=embed'
    : '';

require_once __DIR__ . '/includes/header.php';
?>

<!-- ================= PAGE HEADER ================= -->
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Hubungi Saya</h1>
        <p data-aos="fade-up" data-aos-delay="100">Punya pertanyaan atau ingin berkolaborasi? Kirim pesan di bawah ini</p>
    </div>
</div>

<section>
    <div class="container">
        <div class="row g-5">

            <!-- ============ INFORMASI KONTAK ============ -->
            <div class="col-lg-4" data-aos="fade-right">
                <h4 class="mb-4" style="color: var(--color-brown-dark);">Informasi Kontak</h4>

                <div class="glass-card contact-info-card">
                    <div class="contact-info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="contact-info-text">
                        <h6>Email</h6>
                        <p><?php echo $data_pribadi['email']; ?></p>
                    </div>
                </div>

                <div class="glass-card contact-info-card">
                    <div class="contact-info-icon"><i class="fa-brands fa-whatsapp"></i></div>
                    <div class="contact-info-text">
                        <h6>WhatsApp</h6>
                        <p>+<?php echo $data_pribadi['whatsapp']; ?></p>
                    </div>
                </div>

                <div class="glass-card contact-info-card">
                    <div class="contact-info-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="contact-info-text">
                        <h6>Lokasi</h6>
                        <p><?php echo $data_pribadi['lokasi']; ?></p>
                    </div>
                </div>

                <!-- Sosial Media -->
                <h5 class="mt-4 mb-3" style="color: var(--color-brown-dark);">Sosial Media</h5>
                <div class="d-flex gap-2">
                    <a href="<?php echo $data_pribadi['instagram']; ?>" target="_blank" class="glass-card d-flex align-items-center justify-content-center" style="width:48px;height:48px;color:var(--color-primary);font-size:1.2rem;">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($data_pribadi['lokasi']); ?>" target="_blank" class="glass-card d-flex align-items-center justify-content-center" style="width:48px;height:48px;color:var(--color-primary);font-size:1.2rem;">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </a>
                    <a href="<?php echo $data_pribadi['facebook']; ?>" target="_blank" class="glass-card d-flex align-items-center justify-content-center" style="width:48px;height:48px;color:var(--color-primary);font-size:1.2rem;">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/<?php echo $data_pribadi['whatsapp']; ?>" target="_blank" class="glass-card d-flex align-items-center justify-content-center" style="width:48px;height:48px;color:var(--color-primary);font-size:1.2rem;">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                    <a href="mailto:<?php echo $data_pribadi['email']; ?>" class="glass-card d-flex align-items-center justify-content-center" style="width:48px;height:48px;color:var(--color-primary);font-size:1.2rem;">
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                </div>
            </div>

            <!-- ============ FORM KONTAK ============ -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="glass-card contact-form-card">
                    <h4 class="mb-4" style="color: var(--color-brown-dark);">Kirim Pesan</h4>

                    <?php if ($pesan_sukses): ?>
                        <!-- Pesan sukses ditampilkan oleh PHP setelah validasi server berhasil -->
                        <div class="alert-success-custom">
                            <i class="fa-solid fa-circle-check fa-lg"></i>
                            <span><?php echo $pesan_sukses; ?></span>
                        </div>
                    <?php elseif ($pesan_error): ?>
                        <div class="alert-success-custom" style="background: rgba(217,83,79,0.1); border-color: rgba(217,83,79,0.3); color:#c9302c;">
                            <i class="fa-solid fa-circle-exclamation fa-lg"></i>
                            <span><?php echo $pesan_error; ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- method POST agar data tidak tampil di URL; validasi ganda: JS (client) & PHP (server) -->
                    <form id="contactForm" action="contact.php" method="POST" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" class="form-control form-control-custom"
                                       placeholder="Masukkan nama Anda" value="<?php echo $form_data['nama']; ?>">
                                <div class="invalid-feedback-custom">Nama minimal 3 karakter.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" id="email" name="email" class="form-control form-control-custom"
                                       placeholder="contoh@email.com" value="<?php echo $form_data['email']; ?>">
                                <div class="invalid-feedback-custom">Masukkan alamat email yang valid.</div>
                            </div>
                            <div class="col-12">
                                <label for="subjek" class="form-label fw-semibold">Subjek</label>
                                <input type="text" id="subjek" name="subjek" class="form-control form-control-custom"
                                       placeholder="Topik pesan Anda" value="<?php echo $form_data['subjek']; ?>">
                                <div class="invalid-feedback-custom">Subjek minimal 3 karakter.</div>
                            </div>
                            <div class="col-12">
                                <label for="pesan" class="form-label fw-semibold">Pesan</label>
                                <textarea id="pesan" name="pesan" rows="5" class="form-control form-control-custom"
                                          placeholder="Tulis pesan Anda di sini..."><?php echo $form_data['pesan']; ?></textarea>
                                <div class="invalid-feedback-custom">Pesan minimal 10 karakter.</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-custom-primary w-100 justify-content-center">
                                    <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= PETA LOKASI ================= -->
<section class="section-bg-alt">
    <div class="container" data-aos="fade-up">
        <div class="text-center mb-4">
            <span class="section-label">Lokasi Saya</span>
            <h2 class="section-title mb-3"><?php echo $data_pribadi['lokasi']; ?></h2>
            <p class="section-subtitle mx-auto">
                Terbuka untuk bekerja secara remote maupun tatap muka di sekitar wilayah tersebut.
            </p>
        </div>

        <?php if ($has_maps_alamat): ?>
            <div class="map-embed-wrapper glass-card">
                <iframe
                    src="<?php echo $maps_embed_url; ?>"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Peta lokasi <?php echo $data_pribadi['nama']; ?>">
                </iframe>
            </div>
        <?php else: ?>
            <div class="map-placeholder glass-card">
                <div class="map-placeholder-icon">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h5>Google Maps akan tampil di sini</h5>
                <p>Silakan isi alamat lokasi di file konfigurasi untuk menampilkan peta secara langsung.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
