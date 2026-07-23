-- ============================================
-- Database: cv_db
-- Tugas 2 - Pemrograman Internet
-- CV Editable + Database (MySQL)
-- ============================================

CREATE DATABASE IF NOT EXISTS cv_db;
USE cv_db;

CREATE TABLE IF NOT EXISTS profil (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    judul_posisi VARCHAR(100) NOT NULL,
    universitas VARCHAR(150) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    instagram VARCHAR(100) DEFAULT '',
    github VARCHAR(100) DEFAULT '',
    deskripsi TEXT,
    ipk VARCHAR(10) DEFAULT '',
    semester VARCHAR(10) DEFAULT '',
    foto VARCHAR(255) DEFAULT 'IMG-20230910-WA0020.jpg',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal (diambil dari CV Tugas 1)
INSERT INTO profil
(nama_lengkap, judul_posisi, universitas, no_telepon, email, instagram, github, deskripsi, ipk, semester, foto)
VALUES
(
    'Angga Yudha Isgantara',
    'Mahasiswa Teknik Informatika',
    'Universitas Bale Bandung',
    '081912702068',
    'anggaisgantara27@gmail.com',
    'angga_yudha',
    'anggayudha14',
    'Saya adalah mahasiswa Teknik Informatika yang memiliki minat pada bidang Web Development, Artificial Intelligence, dan Data Mining. Saya mampu bekerja secara individu maupun tim dan selalu tertarik mempelajari teknologi baru.',
    '3.75',
    '5',
    'IMG-20230910-WA0020.jpg'
);
