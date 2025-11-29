-- Database: wulusmart
-- Dibuat untuk: Buku Tamu Digital Perpustakaan
-- Nama aplikasi: WoluSmart

CREATE DATABASE IF NOT EXISTS wulusmart;
USE wulusmart;

-- Tabel pengaturan (nama app, sekolah, dll)
CREATE TABLE IF NOT EXISTS pengaturan (
    id INT NOT NULL DEFAULT 1,
    nama_app VARCHAR(100) NOT NULL DEFAULT 'WoluSmart',
    nama_sekolah VARCHAR(150) NOT NULL DEFAULT 'SMPN 8',
    logo_path VARCHAR(255) NOT NULL DEFAULT 'assets/logo.png',
    PRIMARY KEY (id)
);

INSERT INTO pengaturan (id, nama_app, nama_sekolah, logo_path) 
VALUES (1, 'WoluSmart', 'SMPN 8', 'assets/logo.png')
ON DUPLICATE KEY UPDATE id=id;

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kelas VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

-- Contoh data siswa (bisa dihapus/diganti lewat CSV nanti)
INSERT INTO siswa (kelas, nama) VALUES
('VII-A', 'Ananda Putri'),
('VII-A', 'Budi Santoso'),
('VII-B', 'Citra Dewi'),
('VIII-A', 'Dedi Firmansyah'),
('VIII-B', 'Eka Lestari');

-- Tabel petugas (termasuk admin & tim jurnalistik)
CREATE TABLE IF NOT EXISTS petugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas'
);

-- Password default: admin → 'admin' (hashed dengan password_hash)
-- Hash ini dihasilkan dari: password_hash('admin', PASSWORD_DEFAULT)
INSERT INTO petugas (username, password, nama, role) VALUES
('admin', '$2y$10$McMuXWM8IoxllAc8Z3v/0Opl9zW0/TcPOWtrMB0jtph90MxtKAWnS', 'Admin Utama', 'admin'),
('jurnalis1', '$2y$10$W8W8ixtJMoZQ2kYXVAGj7OwbdBNmwhDrtkGnTn8B4HCtjygeWlPPO', 'Tim Jurnalistik', 'petugas');

-- Tabel kunjungan
CREATE TABLE IF NOT EXISTS kunjungan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    keterangan TEXT,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
);