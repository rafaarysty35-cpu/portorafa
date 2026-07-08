<?php
require_once __DIR__ . '/includes/message_store.php';

$admin_password = 'rafa352511';
$access_granted = false;
$login_error = '';
$delete_success = '';
$delete_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    if (trim($_POST['admin_password']) === $admin_password) {
        $access_granted = true;
    } else {
        $login_error = 'Password salah. Silakan coba lagi.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = trim($_POST['delete_id'] ?? '');

    if ($delete_id !== '' && delete_message($delete_id)) {
        $delete_success = 'Pesan berhasil dihapus.';
    } else {
        $delete_error = 'Pesan gagal dihapus.';
    }
}

$messages = load_messages();
$judul_halaman = 'Admin';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-up">Halaman Admin</h1>
        <p data-aos="fade-up" data-aos-delay="100">Pantau pesan yang masuk dari form kontak</p>
    </div>
</div>

<section>
    <div class="container">
        <?php if (!$access_granted): ?>
            <div class="row justify-content-center">
                <div class="col-lg-5" data-aos="fade-up">
                    <div class="glass-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="map-placeholder-icon mb-3">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <h3 class="mb-2">Akses Admin</h3>
                            <p class="mb-0">Masukkan password untuk melihat pesan masuk.</p>
                        </div>

                        <?php if ($login_error): ?>
                            <div class="alert-success-custom mb-4" style="background: rgba(217,83,79,0.1); border-color: rgba(217,83,79,0.3); color:#c9302c;">
                                <i class="fa-solid fa-circle-exclamation fa-lg"></i>
                                <span><?php echo htmlspecialchars($login_error); ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label for="admin_password" class="form-label fw-semibold">Password</label>
                                <input type="password" id="admin_password" name="admin_password" class="form-control form-control-custom" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn-custom-primary w-100 justify-content-center">
                                <i class="fa-solid fa-right-to-bracket"></i> Masuk
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php else: ?>

        <?php if ($delete_success): ?>
            <div class="alert-success-custom mb-4">
                <i class="fa-solid fa-circle-check fa-lg"></i>
                <span><?php echo htmlspecialchars($delete_success); ?></span>
            </div>
        <?php elseif ($delete_error): ?>
            <div class="alert-success-custom mb-4" style="background: rgba(217,83,79,0.1); border-color: rgba(217,83,79,0.3); color:#c9302c;">
                <i class="fa-solid fa-circle-exclamation fa-lg"></i>
                <span><?php echo htmlspecialchars($delete_error); ?></span>
            </div>
        <?php endif; ?>

        <div class="glass-card admin-summary-card p-4 mb-4" data-aos="fade-up">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <span class="section-label">Admin Panel</span>
                    <h3 class="mb-1">Pesan Kontak</h3>
                    <p class="mb-0">Total pesan saat ini: <strong><?php echo count($messages); ?></strong></p>
                </div>
                <div class="admin-summary-badge">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <span>Inbox</span>
                </div>
            </div>
        </div>

        <?php if (empty($messages)): ?>
            <div class="glass-card p-5 text-center admin-empty-state" data-aos="fade-up">
                <div class="map-placeholder-icon mb-3">
                    <i class="fa-solid fa-inbox"></i>
                </div>
                <h4 class="mb-3">Belum ada pesan</h4>
                <p class="mb-0">Pesan yang masuk dari form kontak akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($messages as $message): ?>
                    <div class="col-12" data-aos="fade-up">
                        <div class="glass-card p-4 admin-message-card">
                            <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
                                <div>
                                    <h5 class="mb-1"><?php echo htmlspecialchars($message['nama']); ?></h5>
                                    <p class="mb-0 text-muted small"><?php echo htmlspecialchars($message['email']); ?></p>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="message-time"><?php echo htmlspecialchars($message['created_at']); ?></span>
                                    <form method="post" class="d-inline" onsubmit="return confirm('Hapus pesan ini?');">
                                        <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($message['id'] ?? ''); ?>">
                                        <button type="submit" class="btn btn-sm btn-custom-outline">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="admin-message-body">
                                <p class="mb-2"><strong>Subjek:</strong> <?php echo htmlspecialchars($message['subjek']); ?></p>
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($message['pesan'])); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>