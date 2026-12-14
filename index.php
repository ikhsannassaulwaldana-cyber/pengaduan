<?php
require '../config.php';
wajib_role('admin');

$akun = query('SELECT COUNT(*) AS n FROM users')->fetch_assoc()['n'];
$jumlah = ['Baru' => 0, 'Diproses' => 0, 'Selesai' => 0];
foreach (query('SELECT status, COUNT(*) AS n FROM complaints GROUP BY status') as $r) {
    $jumlah[$r['status']] = $r['n'];
}
$laporan = query('SELECT c.nomor_pengaduan, c.judul, c.tanggal, c.status, u.nama, k.nama_kategori
    FROM complaints c
    JOIN users u ON u.id = c.user_id
    JOIN categories k ON k.id = c.category_id
    ORDER BY c.tanggal DESC, c.id DESC
    LIMIT 5');

tampil_header('Dashboard Admin');
?>
<section class="dashboard-intro">
    <div>
        <p class="eyebrow">Pusat kendali</p>
        <h2>Ringkasan layanan sekolah</h2>
        <p>Pantau aktivitas akun dan tindak lanjut pengaduan dalam satu tempat.</p>
    </div>
    <a class="btn" href="reports.php">Lihat semua laporan</a>
</section>

<section class="statistik" aria-label="Ringkasan statistik">
    <article class="card stat-card stat-primary">
        <span class="stat-icon" aria-hidden="true">◎</span>
        <div><b><?= $akun ?></b><span>Akun pengguna</span></div>
    </article>
    <?php foreach ($jumlah as $status => $n): ?>
    <article class="card stat-card">
        <span class="stat-icon <?= strtolower($status) ?>" aria-hidden="true">
            <?= $status === 'Baru' ? '✦' : ($status === 'Diproses' ? '↻' : '✓') ?>
        </span>
        <div><b><?= $n ?></b><span>Pengaduan <?= badge($status) ?></span></div>
    </article>
    <?php endforeach; ?>
</section>

<section class="card report-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Aktivitas terkini</p>
            <h2>Laporan pengaduan terbaru</h2>
        </div>
        <a class="text-link" href="reports.php">Buka daftar laporan <span aria-hidden="true">→</span></a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Nomor / Tanggal</th><th>Pelapor</th><th>Pengaduan</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($laporan as $p): ?>
                <tr>
                    <td><strong><?= e($p['nomor_pengaduan']) ?></strong><br><small><?= date('d M Y, H:i', strtotime($p['tanggal'])) ?></small></td>
                    <td><?= e($p['nama']) ?></td>
                    <td><strong><?= e($p['judul']) ?></strong><br><small><?= e($p['nama_kategori']) ?></small></td>
                    <td><?= badge($p['status']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if ($laporan->num_rows === 0): ?>
                <tr><td class="empty-state" colspan="4">Belum ada laporan pengaduan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="dashboard-actions">
    <a class="btn btn-secondary" href="users.php">Kelola akun pengguna</a>
</div>
<?php tampil_footer(); ?>
