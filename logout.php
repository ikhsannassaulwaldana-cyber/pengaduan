<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $_SESSION = [];
    session_destroy();
    tampil_header('Anda telah keluar', 'halaman-auth');
    ?>
    <section class="card logout-card">
        <span class="logout-mark" aria-hidden="true">✓</span>
        <p class="eyebrow">Sesi berakhir</p>
        <h2>Anda berhasil keluar</h2>
        <p>Terima kasih telah menggunakan Sistem Pengaduan Layanan Sekolah.</p>
        <a class="btn auth-submit" href="<?= BASE ?>/login.php">Masuk kembali <span aria-hidden="true">→</span></a>
    </section>
    <?php
    tampil_footer();
    exit;
}

tampil_header('Keluar dari akun', 'halaman-auth');
?>
<section class="card logout-card">
    <span class="logout-mark logout-mark-muted" aria-hidden="true">↗</span>
    <p class="eyebrow">Konfirmasi</p>
    <h2>Yakin ingin keluar?</h2>
    <p>Anda perlu masuk kembali untuk mengakses dashboard dan layanan pengaduan.</p>
    <div class="logout-actions">
        <a class="btn btn-secondary" href="<?= BASE ?>/index.php">Kembali ke dashboard</a>
        <form method="post">
            <?= csrf_input() ?>
            <button class="btn btn-danger" type="submit">Ya, keluar</button>
        </form>
    </div>
</section>
<?php tampil_footer(); ?>
