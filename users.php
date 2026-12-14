<?php
require '../config.php';
wajib_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $id = (int) ($_POST['hapus'] ?? 0);
    if ($id === (int) $_SESSION['user_id']) {
        pesan('Anda tidak dapat menghapus akun sendiri.', 'error');
    } elseif (query('SELECT id FROM complaints WHERE user_id = ?', [$id])->num_rows) {
        pesan('Akun memiliki pengaduan sehingga tidak dapat dihapus.', 'error');
    } else {
        query('DELETE FROM users WHERE id = ?', [$id]);
        pesan('Akun dihapus.');
    }
    redirect('admin/users.php');
}

$data = query('SELECT * FROM users ORDER BY role, nama');
tampil_header('Kelola Akun');
?>
<div class="card">
    <a class="btn" href="user_form.php">+ Tambah Akun</a>
    <table>
        <tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
        <?php foreach ($data as $u): ?>
        <tr>
            <td><?= e($u['nama']) ?></td>
            <td><?= e($u['username']) ?></td>
            <td><?= ucfirst(strtolower($u['role'])) ?></td>
            <td>
                <form method="post" class="inline" onsubmit="return confirm('Hapus akun ini?')">
                    <?= csrf_input() ?>
                    <a class="btn kecil" href="user_form.php?id=<?= $u['id'] ?>">Ubah</a>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <button class="btn kecil merah" name="hapus" value="<?= $u['id'] ?>">Hapus</button>
                    <?php endif; ?>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php tampil_footer(); ?>
