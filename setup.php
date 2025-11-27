<?php
require_once 'config.php';

echo "<h2>Setup Database E-Mading</h2>";

try {
    // Create tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        author VARCHAR(100) NOT NULL,
        category VARCHAR(50) DEFAULT 'artikel',
        image VARCHAR(255) DEFAULT 'placeholder.jpg',
        status ENUM('draft', 'pending', 'published') DEFAULT 'published',
        verified BOOLEAN DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        article_id INT,
        user_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        article_id INT,
        user_id INT,
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Tabel untuk notifikasi
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        message TEXT NOT NULL,
        type VARCHAR(50) DEFAULT 'info',
        is_read BOOLEAN DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Tabel untuk settings/konfigurasi
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Tabel untuk file uploads
    $pdo->exec("CREATE TABLE IF NOT EXISTS uploads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        filename VARCHAR(255) NOT NULL,
        original_name VARCHAR(255) NOT NULL,
        file_path VARCHAR(500) NOT NULL,
        file_size INT,
        mime_type VARCHAR(100),
        uploaded_by INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
    )");

    // Pastikan tabel yang sudah ada memiliki kolom yang diperlukan
    $pdo->exec("ALTER TABLE articles ADD COLUMN IF NOT EXISTS status ENUM('draft', 'pending', 'published') DEFAULT 'published'");
    $pdo->exec("ALTER TABLE articles ADD COLUMN IF NOT EXISTS verified BOOLEAN DEFAULT 0");
    $pdo->exec("ALTER TABLE articles ADD COLUMN IF NOT EXISTS category VARCHAR(50) DEFAULT 'artikel'");
    
    echo "<p><i class="fas fa-check-mark-button"></i> Semua tabel berhasil dibuat/diperbarui!</p>";

    // Insert sample users
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', md5('admin123'), 'admin']);
    $stmt->execute(['guru1', md5('guru123'), 'guru']);
    $stmt->execute(['siswa1', md5('siswa123'), 'siswa']);

    // Insert sample categories
    $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute(['Prestasi', 'Pencapaian siswa dan sekolah']);
    $stmt->execute(['Opini', 'Pendapat dan pemikiran siswa']);
    $stmt->execute(['Kegiatan', 'Aktivitas dan event sekolah']);
    $stmt->execute(['Informasi', 'Pengumuman dan info penting']);

    // Insert sample articles
    $stmt = $pdo->prepare("INSERT IGNORE INTO articles (title, content, author, category, image, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute(['Selamat Datang di E-Mading Sekolah', 'Ini adalah artikel pembuka untuk e-magazine digital sekolah kita. Platform ini akan menjadi tempat berbagi informasi, kreativitas, dan prestasi siswa-siswi. Mari bersama-sama membangun komunitas digital yang positif dan edukatif.', 'admin', 'informasi', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500', 'published']);
    $stmt->execute(['Tips Belajar Efektif di Era Digital', 'Di era digital ini, cara belajar telah mengalami transformasi besar. Berikut adalah beberapa tips untuk belajar lebih efektif: 1) Manfaatkan teknologi dengan bijak, 2) Buat jadwal belajar yang teratur, 3) Gunakan metode pembelajaran yang bervariasi, 4) Jangan lupa untuk istirahat yang cukup.', 'guru1', 'kegiatan', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500', 'published']);
    $stmt->execute(['Prestasi Siswa dalam Olimpiade Sains', 'Selamat kepada tim olimpiade sains sekolah yang berhasil meraih medali emas dalam kompetisi tingkat provinsi. Pencapaian ini merupakan hasil dari kerja keras dan dedikasi yang luar biasa. Semoga prestasi ini dapat menginspirasi siswa lainnya.', 'siswa1', 'prestasi', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500', 'published']);

    // Insert sample settings
    $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    $stmt->execute(['site_name', 'E-Mading Sekolah']);
    $stmt->execute(['site_description', 'Platform digital untuk mading sekolah']);
    $stmt->execute(['max_upload_size', '5242880']); // 5MB
    $stmt->execute(['allowed_extensions', 'jpg,jpeg,png,gif,pdf,doc,docx']);

    // Insert sample notifications
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $admin_id = $stmt->fetch()['id'] ?? 1;
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
    $stmt->execute([$admin_id, 'Selamat datang di E-Mading! Sistem berhasil disetup.', 'success']);

    echo "<div style='color: green; padding: 20px; background: #f0f9ff; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3><i class="fas fa-check-mark-button"></i> Setup Berhasil!</h3>";
    echo "<p>Database dan tabel telah dibuat dengan data sample.</p>";
    echo "<p><strong>Login Default:</strong></p>";
    echo "<ul>";
    echo "<li>Admin: admin / admin123</li>";
    echo "<li>Guru: guru1 / guru123</li>";
    echo "<li>Siswa: siswa1 / siswa123</li>";
    echo "</ul>";
    echo "<p><a href='welcome.php' style='background: #1e40af; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Kembali ke Beranda</a></p>";
    echo "</div>";

} catch(PDOException $e) {
    echo "<div style='color: red; padding: 20px; background: #fef2f2; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3><i class="fas fa-cross-mark"></i> Error Setup Database</h3>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "<p>Pastikan MySQL sudah berjalan dan database 'mading_sekolah' sudah dibuat.</p>";
    echo "</div>";
}
?>