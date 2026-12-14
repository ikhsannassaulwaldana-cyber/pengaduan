<?php
require '../config.php';
wajib_role('petugas');

$daftar_status = ['Baru', 'Diproses', 'Selesai'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $status = $_POST['status'] ?? '';
    if (in_array($status, $daftar_status, true)) {
        query('UPDATE complaints SET status = ? WHERE id = ?', [$status, (int) ($_POST['id'] ?? 0)]);
        pesan('Status pengaduan diperbarui.');
    }
    redirect('petugas/index.php');
}

$data = query('SELECT c.*, k.nama_kategori, u.nama FROM complaints c
    JOIN categories k ON k.id = c.category_id
    JOIN users u ON u.id = c.user_id
    ORDER BY c.id DESC');

tampil_header('Daftar Pengaduan');
?>
<div class="card">
    <table>
        <tr><th>Nomor / Tanggal</th><th>Pelapor</th><th>Pengaduan</th><th>Status</th><th>Ubah Status</th></tr>
        <?php foreach ($data as $p): ?>
        <tr>
            <td><?= e($p['nomor_pengaduan']) ?><br><small><?= date('d/m/Y H:i', strtotime($p['tanggal'])) ?></small></td>
            <td><?= e($p['nama']) ?></td>
            <td><b><?= e($p['judul']) ?></b> <small>(<?= e($p['nama_kategori']) ?>)</small><br><?= nl2br(e($p['isi'])) ?></td>
            <td><?= badge($p['status']) ?></td>
            <td>
                <form method="post" class="inline">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <select name="status">
                        <?php foreach ($daftar_status as $s): ?>
                        <option <?= $s === $p['status'] ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn kecil">Simpan</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if ($data->num_rows === 0): ?><tr><td colspan="5">Belum ada pengaduan.</td></tr><?php endif; ?>
    </table>
</div>
<?php tampil_footer(); ?>
