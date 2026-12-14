CREATE DATABASE IF NOT EXISTS pengaduan_sekolah;
USE pengaduan_sekolah;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('pelapor','petugas','admin') NOT NULL
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_pengaduan VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATETIME NOT NULL,
    status ENUM('Baru','Diproses','Selesai') NOT NULL DEFAULT 'Baru',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Akun contoh (password disimpan dalam bentuk hash)
-- admin/admin123, petugas/petugas123, pelapor/pelapor123
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$KdZjbkduo/20YN6u.usGuOf9nQhOA.qsbWTS69iqOvRcf8Qi8bQ1K', 'admin'),
('Petugas Layanan', 'petugas', '$2y$10$ti/iy.Rp4n6zcaaukTJiPOtzqUa4avvlnaF/38vtQQnw6bgsal1du', 'petugas'),
('Siswa Contoh', 'pelapor', '$2y$10$XGM9P1uc6.4rQfuujtNdAutbg9vODvOof3s4Mw8wKu.q5BHS6cPTS', 'pelapor');

INSERT INTO categories (nama_kategori) VALUES
('Sarana dan Prasarana'), ('Kebersihan'), ('Layanan Administrasi'), ('Kegiatan Belajar'), ('Keamanan');
