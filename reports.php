<?php
require '../config.php';
wajib_role('admin');

$data = query('SELECT c.nomor_pengaduan, c.judul, c.isi, c.tanggal, c.status, u.nama, k.nama_kategori
    FROM complaints c
    JOIN users u ON u.id = c.user_id
    JOIN categories k ON k.id = c.category_id
    ORDER BY c.tanggal DESC, c.id DESC');

tampil_header('Laporan Pengaduan');
?>
<section class="card report-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Arsip layanan</p>
            <h2>Semua laporan</h2>
            <p class="section-description">Daftar laporan yang masuk beserta status tindak lanjutnya.</p>
        </div>
        <span class="report-count"><?= $data->num_rows ?> laporan</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Nomor / Tanggal</th><th>Pelapor</th><th>Pengaduan</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($data as $p): ?>
                <tr>
                    <td><strong><?= e($p['nomor_pengaduan']) ?></strong><br><small><?= date('d M Y, H:i', strtotime($p['tanggal'])) ?></small></td>
                    <td><?= e($p['nama']) ?></td>
                    <td>
                        <strong><?= e($p['judul']) ?></strong>
                        <small class="report-category"><?= e($p['nama_kategori']) ?></small>
                        <p class="report-description"><?= nl2br(e($p['isi'])) ?></p>
                    </td>
                    <td><?= badge($p['status']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if ($data->num_rows === 0): ?>
                <tr><td class="empty-state" colspan="4">Belum ada laporan pengaduan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php tampil_footer(); ?>
