-- Update struktur tabel untuk mendukung komentar tanpa login
USE mading_sekolah;

-- Backup existing comments if any
CREATE TABLE IF NOT EXISTS comments_backup AS SELECT * FROM comments;

-- Drop existing comments table
DROP TABLE IF EXISTS comments;

-- Create new comments table structure
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);

-- Update likes table to support IP-based likes for non-logged users
ALTER TABLE likes ADD COLUMN IF NOT EXISTS ip_address VARCHAR(45) DEFAULT NULL;
ALTER TABLE likes MODIFY user_id INT DEFAULT NULL;

-- Insert sample comments for testing
INSERT INTO comments (article_id, name, email, comment) VALUES
(6, 'Ahmad Siswa', 'ahmad@email.com', 'Artikel yang sangat inspiratif! Terima kasih telah berbagi prestasi ini.'),
(6, 'Siti Guru', 'siti.guru@sekolah.edu', 'Selamat untuk para siswa yang berprestasi. Semoga dapat memotivasi yang lain.'),
(6, 'Budi', NULL, 'Keren sekali! Kapan ada olimpiade lagi?');