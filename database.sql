-- Database: mading_sekolah
-- Tabel untuk menyimpan artikel e-magazine

CREATE DATABASE IF NOT EXISTS mading_sekolah;
USE mading_sekolah;

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) DEFAULT 'artikel',
    image VARCHAR(255) DEFAULT 'placeholder.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel users untuk login multiuser
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel likes untuk fitur suka
CREATE TABLE IF NOT EXISTS likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tambah kolom status dan verified ke tabel articles
ALTER TABLE articles ADD COLUMN IF NOT EXISTS status ENUM('draft', 'pending', 'published') DEFAULT 'published';
ALTER TABLE articles ADD COLUMN IF NOT EXISTS verified BOOLEAN DEFAULT 0;

-- Tabel categories untuk admin kelola kategori
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel comments untuk siswa berkomentar
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT,
    user_id INT,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Prestasi', 'Pencapaian siswa dan sekolah'),
('Opini', 'Pendapat dan pemikiran siswa'),
('Kegiatan', 'Aktivitas dan event sekolah'),
('Informasi', 'Pengumuman dan info penting');

-- Insert sample users
INSERT INTO users (username, password, role) VALUES
('admin', MD5('admin123'), 'admin'),
('guru1', MD5('guru123'), 'guru'),
('siswa1', MD5('siswa123'), 'siswa');

-- Insert sample data
INSERT INTO articles (title, content, author, image, status) VALUES
('Selamat Datang di E-Magazine Sekolah', 'Ini adalah artikel pembuka untuk e-magazine digital sekolah kita. Platform ini akan menjadi tempat berbagi informasi, kreativitas, dan prestasi siswa-siswi. Mari bersama-sama membangun komunitas digital yang positif dan edukatif.', 'Admin', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500'),

('Tips Belajar Efektif di Era Digital', 'Di era digital ini, cara belajar telah mengalami transformasi besar. Berikut adalah beberapa tips untuk belajar lebih efektif: 1) Manfaatkan teknologi dengan bijak, 2) Buat jadwal belajar yang teratur, 3) Gunakan metode pembelajaran yang bervariasi, 4) Jangan lupa untuk istirahat yang cukup.', 'Guru BK', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500'),

('Prestasi Siswa dalam Olimpiade Sains', 'Selamat kepada tim olimpiade sains sekolah yang berhasil meraih medali emas dalam kompetisi tingkat provinsi. Pencapaian ini merupakan hasil dari kerja keras dan dedikasi yang luar biasa. Semoga prestasi ini dapat menginspirasi siswa lainnya.', 'Kepala Sekolah', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500');