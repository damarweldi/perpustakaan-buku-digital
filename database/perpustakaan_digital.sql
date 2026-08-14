CREATE DATABASE IF NOT EXISTS perpustakaan_digital
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE perpustakaan_digital;

DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE buku (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    penulis VARCHAR(150) NOT NULL,
    penerbit VARCHAR(150) NULL,
    tahun_terbit YEAR NULL,
    kategori VARCHAR(100) NULL,
    jumlah_halaman INT UNSIGNED NULL,
    deskripsi TEXT NULL,
    file_buku VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Login: admin / password
INSERT INTO users (nama, username, password) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaA1l0mN4K8w5yZ9Z8gK2gQJ5y');

INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, jumlah_halaman, deskripsi) VALUES
('Pemrograman PHP untuk Pemula', 'Budi Santoso', 'Informatika', 2023, 'Pemrograman', 240, 'Panduan dasar pemrograman PHP untuk pemula.'),
('Belajar MySQL dan Database', 'Andi Wijaya', 'Elex Media', 2022, 'Database', 310, 'Pengenalan database relasional dan MySQL.'),
('CodeIgniter 4 Praktis', 'Rizky Pratama', 'Gramedia', 2024, 'Web Development', 280, 'Panduan membangun aplikasi web dengan CodeIgniter 4.'),
('Dasar-Dasar Jaringan Komputer', 'Dewi Lestari', 'Informatika', 2021, 'Jaringan', 350, 'Konsep dasar jaringan komputer dan komunikasi data.'),
('Artificial Intelligence Modern', 'Fajar Nugroho', 'Andi Publisher', 2025, 'Artificial Intelligence', 420, 'Pengenalan AI dan penerapannya pada era digital.'),
('Pemrograman Web dengan Bootstrap', 'Sinta Maharani', 'Media Komputindo', 2023, 'Web Development', 260, 'Membangun antarmuka web responsif menggunakan Bootstrap.'),
('Algoritma dan Struktur Data', 'Agus Setiawan', 'Informatika', 2020, 'Algoritma', 390, 'Pembahasan algoritma dan struktur data untuk mahasiswa.'),
('Sistem Informasi Manajemen', 'Rina Kurnia', 'Prenada Media', 2022, 'Sistem Informasi', 300, 'Konsep sistem informasi untuk organisasi modern.'),
('Keamanan Sistem Informasi', 'Yoga Permana', 'Andi Publisher', 2024, 'Keamanan', 330, 'Dasar keamanan aplikasi dan sistem informasi.'),
('Analisis dan Perancangan Sistem', 'Nadia Putri', 'Elex Media', 2021, 'Analisis Sistem', 275, 'Metode analisis dan perancangan sistem informasi.');
