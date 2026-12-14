<?php
// Koneksi database + fungsi bantu yang dipakai semua halaman
session_start();
date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Pengaturan bawaan XAMPP/Laragon: user root tanpa password
$db = new mysqli('localhost', 'root', '', 'pengaduan_sekolah');
$db->set_charset('utf8mb4');

// Alamat folder aplikasi, otomatis (mis. /pengaduan_sekolah)
$folder = dirname($_SERVER['SCRIPT_NAME']);
$folder = preg_replace('#/(admin|petugas|pelapor)$#i', '', str_replace('\\', '/', $folder));
define('BASE', rtrim($folder, '/'));

// Query aman (prepared statement) untuk mencegah SQL Injection
function query($sql, $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    if ($params) {
        $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}

// Mencegah XSS saat menampilkan data
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function redirect($halaman) {
    header('Location: ' . BASE . '/' . $halaman);
    exit;
}

// Hanya pengguna dengan role tertentu yang boleh membuka halaman
function wajib_role($role) {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
    // Ambil ulang dari database agar akun yang diubah/dihapus langsung berlaku
    $user = query('SELECT id, nama, role FROM users WHERE id = ?', [$_SESSION['user_id']])->fetch_assoc();
    if (!$user) {
        session_destroy();
        redirect('login.php');
    }
    // Samakan menjadi huruf kecil ("Admin" dianggap sama dengan "admin")
    $user['role'] = strtolower(trim($user['role']));
    $_SESSION['role'] = $user['role'];
    if ($user['role'] !== $role) {
        http_response_code(403);
        tampil_header('Akses Ditolak');
        echo '<div class="alert error">Anda tidak memiliki hak akses ke halaman ini.</div>';
        echo '<a class="btn" href="' . BASE . '/index.php">Kembali ke dashboard</a>';
        tampil_footer();
        exit;
    }
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];
}

// Token CSRF agar formulir tidak bisa dikirim dari situs lain
function csrf_input() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function cek_csrf() {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Pesan singkat yang muncul sekali setelah pindah halaman
function pesan($teks, $jenis = 'sukses') {
    $_SESSION['pesan'] = [$teks, $jenis];
}

function badge($status) {
    return '<span class="badge ' . strtolower(e($status)) . '">' . e($status) . '</span>';
}

function tampil_header($judul, $kelas = '') {
    $role = $_SESSION['role'] ?? null;
    $menu = [
        'pelapor' => ['pelapor/index.php' => 'Pengaduan Saya', 'pelapor/form.php' => 'Buat Pengaduan'],
        'petugas' => ['petugas/index.php' => 'Daftar Pengaduan'],
        'admin'   => ['admin/index.php' => 'Dashboard', 'admin/reports.php' => 'Laporan', 'admin/users.php' => 'Kelola Akun'],
    ];
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($judul) . ' - Pengaduan Sekolah</title>';
    echo '<link rel="stylesheet" href="' . BASE . '/assets/style.css"></head><body class="' . e($kelas) . '">';
    echo '<nav><strong>Sistem Pengaduan Layanan Sekolah</strong><div>';
    if ($role) {
        foreach ($menu[$role] as $url => $label) {
            echo '<a href="' . BASE . '/' . $url . '">' . $label . '</a>';
        }
        echo '<span>' . e($_SESSION['nama']) . ' (' . ucfirst($role) . ')</span>';
        echo '<a class="keluar" href="' . BASE . '/logout.php">Logout</a>';
    }
    echo '</div></nav><main><h1>' . e($judul) . '</h1>';
    if (!empty($_SESSION['pesan'])) {
        [$teks, $jenis] = $_SESSION['pesan'];
        echo '<div class="alert ' . $jenis . '">' . e($teks) . '</div>';
        unset($_SESSION['pesan']);
    }
}

function tampil_footer() {
    echo '</main></body></html>';
}
