<?php
require '../config.php';
wajib_role('pelapor');

$p = query('SELECT c.*, k.nama_kategori FROM complaints c
    JOIN categories k ON k.id = c.category_id
    WHERE c.id = ? AND c.user_id = ?', [(int) ($_GET['id'] ?? 0), $_SESSION['user_id']])->fetch_assoc();

if (!$p) {
    pesan('Pengaduan tidak ditemukan atau bukan milik Anda.', 'error');
    redirect('pelapor/index.php');
}

tampil_header('Detail Pengaduan');
?>
<div class="card">
    <p><b>Nomor:</b> <?= e($p['nomor_pengaduan']) ?></p>
    <p><b>Tanggal:</b> <?= date('d/m/Y H:i', strtotime($p['tanggal'])) ?></p>
    <p><b>Kategori:</b> <?= e($p['nama_kategori']) ?></p>
    <p><b>Status:</b> <?= badge($p['status']) ?></p>
    <h3><?= e($p['judul']) ?></h3>
    <p><?= nl2br(e($p['isi'])) ?></p>
    <a class="btn" href="index.php">Kembali</a>
</div>
<?php tampil_footer(); ?>
