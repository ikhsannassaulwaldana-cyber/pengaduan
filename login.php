<?php
require 'config.php';

if (!empty($_SESSION['role'])) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = query('SELECT * FROM users WHERE username = ?', [$username])->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = strtolower(trim($user['role']));
        redirect('index.php');
    }
    $error = 'Username atau password salah.';
}

tampil_header('Masuk ke akun', 'halaman-auth');
?>
<div class="auth-layout">
    <section class="auth-welcome">
        <span class="auth-mark" aria-hidden="true">S</span>
        <p class="eyebrow">Layanan sekolah</p>
        <h2>Suara Anda membantu sekolah menjadi lebih baik.</h2>
        <p>Masuk untuk menyampaikan pengaduan atau mengelola layanan dengan mudah dan aman.</p>
    </section>
    <section class="card auth-card">
        <p class="eyebrow">Selamat datang kembali</p>
        <h2>Masuk ke akun</h2>
        <p class="auth-hint">Gunakan username dan password akun Anda.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?= csrf_input() ?>
            <label for="username">Username</label>
            <input id="username" name="username" autocomplete="username" placeholder="Masukkan username" required autofocus>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
            <button class="btn auth-submit">Masuk ke dashboard <span aria-hidden="true">→</span></button>
        </form>
    </section>
</div>
<?php tampil_footer(); ?>
