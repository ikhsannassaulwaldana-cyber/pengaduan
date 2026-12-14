<?php
require '../config.php';
wajib_role('pelapor');

$id = (int) ($_GET['id'] ?? 0);   // 0 = pengaduan baru, selain itu = ubah
$isian = ['category_id' => '', 'judul' => '', 'isi' => ''];
$error = '';

if ($id) {
    // Hanya pengaduan milik sendiri yang masih berstatus Baru
    $isian = query("SELECT * FROM complaints WHERE id = ? AND user_id = ? AND status = 'Baru'",
        [$id, $_SESSION['user_id']])->fetch_assoc();
    if (!$isian) {
        pesan('Pengaduan tidak ditemukan atau tidak boleh diubah.', 'error');
        redirect('pelapor/index.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $isian = [
        'category_id' => (int) ($_POST['category_id'] ?? 0),
        'judul'       => trim($_POST['judul'] ?? ''),
        'isi'         => trim($_POST['isi'] ?? ''),
    ];
    $kategori_ada = query('SELECT id FROM categories WHERE id = ?', [$isian['category_id']])->num_rows;

    if (!$kategori_ada || $isian['judul'] === '' || $isian['isi'] === '') {
        $error = 'Kategori, judul, dan isi pengaduan wajib diisi.';
    } elseif ($id) {
        query("UPDATE complaints SET category_id = ?, judul = ?, isi = ?
            WHERE id = ? AND user_id = ? AND status = 'Baru'",
            [$isian['category_id'], $isian['judul'], $isian['isi'], $id, $_SESSION['user_id']]);
        pesan('Pengaduan berhasil diubah.');
        redirect('pelapor/index.php');
    } else {
        // Nomor dan tanggal dibuat otomatis oleh sistem
        $db->begin_transaction();
        query('INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal)
            VALUES (?, ?, ?, ?, ?, ?)',
            [uniqid('TMP'), $_SESSION['user_id'], $isian['category_id'], $isian['judul'], $isian['isi'], date('Y-m-d H:i:s')]);
        $baru = $db->insert_id;
        $nomor = 'PGD-' . date('Ymd') . '-' . str_pad($baru, 4, '0', STR_PAD_LEFT);
        query('UPDATE complaints SET nomor_pengaduan = ? WHERE id = ?', [$nomor, $baru]);
        $db->commit();
        pesan("Pengaduan terkirim dengan nomor $nomor.");
        redirect('pelapor/index.php');
    }
}

$kategori = query('SELECT * FROM categories ORDER BY nama_kategori');
tampil_header($id ? 'Ubah Pengaduan' : 'Buat Pengaduan');
?>
<div class="card">
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_input() ?>
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Pilih kategori --</option>
            <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>" <?= $k['id'] == $isian['category_id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="judul">Judul</label>
        <input id="judul" name="judul" maxlength="150" required value="<?= e($isian['judul']) ?>">
        <label for="isi">Isi Pengaduan</label>
        <textarea id="isi" name="isi" rows="6" required><?= e($isian['isi']) ?></textarea>
        <button class="btn"><?= $id ? 'Simpan Perubahan' : 'Kirim Pengaduan' ?></button>
    </form>
</div>
<?php tampil_footer(); ?>
