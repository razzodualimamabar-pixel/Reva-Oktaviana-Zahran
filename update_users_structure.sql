-- Update struktur tabel users untuk sistem pendaftaran baru
-- Jalankan script ini untuk memperbarui database

USE mading_sekolah;

-- Tambah kolom email jika belum ada
ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(255) UNIQUE;

-- Tambah kolom full_name jika belum ada (opsional untuk data lengkap)
ALTER TABLE users ADD COLUMN IF NOT EXISTS full_name VARCHAR(255);

-- Update enum role untuk menambahkan 'pending'
ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'guru', 'siswa', 'pending') DEFAULT 'pending';

-- Update password yang masih menggunakan MD5 ke password_hash (opsional)
-- Catatan: Password lama dengan MD5 masih bisa digunakan, tapi password baru akan menggunakan password_hash

-- Contoh data user pending (untuk testing)
-- INSERT INTO users (username, password, email, role) VALUES 
-- ('user_test', '$2y$10$example_hashed_password', 'test@example.com', 'pending');

SELECT 'Database structure updated successfully!' as message;