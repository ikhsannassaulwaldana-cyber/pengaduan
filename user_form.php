<?php
require '../config.php';
wajib_role('admin');

$id = (int) ($_GET['id'] ?? 0);   // 0 = tambah akun baru
$daftar_role = ['pelapor', 'petugas', 'admin'];
$isian = ['nama' => '', 'username' => '', 'role' => 'pelapor'];
$error = '';

if ($id) {
    $isian = query('SELECT * FROM users WHERE id = ?', [$id])->fetch_assoc();
    if (!$isian) {
        redirect('admin/users.php');
    }
}
$isian['role'] = strtolower($isian['role']);
$role_lama = $isian['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $isian = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'role'     => $_POST['role'] ?? '',
    ];
    $password = $_POST['password'] ?? '';
    $kembar = query('SELECT id FROM users WHERE username = ? AND id <> ?', [$isian['username'], $id])->num_rows;

    if ($isian['nama'] === '' || $isian['username'] === '' || !in_array($isian['role'], $daftar_role, true)) {
        $error = 'Semua data wajib diisi.';
    } elseif ($kembar) {
        $error = 'Username sudah dipakai.';
    } elseif ((!$id || $password !== '') && strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($id === (int) $_SESSION['user_id'] && $isian['role'] !== $role_lama) {
        $error = 'Anda tidak dapat mengubah role akun sendiri.';
    } else {
        if ($id) {
            query('UPDATE users SET nama = ?, username = ?, role = ? WHERE id = ?',
                [$isian['nama'], $isian['username'], $isian['role'], $id]);
            if ($password !== '') {
                query('UPDATE users SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $id]);
            }
        } else {
            query('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)',
                [$isian['nama'], $isian['username'], password_hash($password, PASSWORD_DEFAULT), $isian['role']]);
        }
        pesan('Akun berhasil disimpan.');
        redirect('admin/users.php');
    }
}

tampil_header($id ? 'Ubah Akun' : 'Tambah Akun');
?>
<div class="card">
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_input() ?>
        <label for="nama">Nama</label>
        <input id="nama" name="nama" required value="<?= e($isian['nama']) ?>">
        <label for="username">Username</label>
        <input id="username" name="username" required value="<?= e($isian['username']) ?>">
        <label for="password">Password <?= $id ? '(kosongkan jika tidak diubah)' : '' ?></label>
        <input id="password" type="password" name="password" <?= $id ? '' : 'required' ?>>
        <label for="role">Role</label>
        <select id="role" name="role">
            <?php foreach ($daftar_role as $r): ?>
            <option value="<?= $r ?>" <?= $r === $isian['role'] ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn">Simpan</button>
    </form>
</div>
<?php tampil_footer(); ?>
