<?php
/**
 * Database Setup dan Maintenance
 * Menggabungkan fungsi dari setup.php dan fix_admin_pages.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config.php';

class DatabaseSetup {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function createTables() {
        echo "<h3>🔧 Membuat/Memperbarui Tabel Database</h3>";
        
        // Tabel articles
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS articles (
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
        echo "✓ Tabel articles<br>";

        // Tabel users
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        echo "✓ Tabel users<br>";

        // Tabel categories
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        echo "✓ Tabel categories<br>";

        // Tabel likes
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS likes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            article_id INT,
            user_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        echo "✓ Tabel likes<br>";

        // Tabel comments
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            article_id INT,
            user_id INT,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        echo "✓ Tabel comments<br>";

        // Tabel notifications
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            message TEXT NOT NULL,
            type VARCHAR(50) DEFAULT 'info',
            is_read BOOLEAN DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");
        echo "✓ Tabel notifications<br>";

        // Tabel settings
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        echo "✓ Tabel settings<br>";

        // Tabel uploads
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS uploads (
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
        echo "✓ Tabel uploads<br>";
    }
    
    public function updateTableStructure() {
        echo "<h3>🔄 Memperbarui Struktur Tabel</h3>";
        
        // Update articles table - dari fix_admin_pages.php
        try {
            $this->pdo->exec("ALTER TABLE articles ADD COLUMN IF NOT EXISTS status ENUM('draft', 'pending', 'published') DEFAULT 'published'");
            echo "✓ Kolom status ditambahkan ke articles<br>";
        } catch (Exception $e) {
            echo "✓ Kolom status sudah ada di articles<br>";
        }
        
        try {
            $this->pdo->exec("ALTER TABLE articles ADD COLUMN IF NOT EXISTS verified BOOLEAN DEFAULT 0");
            echo "✓ Kolom verified ditambahkan ke articles<br>";
        } catch (Exception $e) {
            echo "✓ Kolom verified sudah ada di articles<br>";
        }
        
        try {
            $this->pdo->exec("ALTER TABLE articles ADD COLUMN IF NOT EXISTS category VARCHAR(50) DEFAULT 'artikel'");
            echo "✓ Kolom category ditambahkan ke articles<br>";
        } catch (Exception $e) {
            echo "✓ Kolom category sudah ada di articles<br>";
        }
    }
    
    public function insertSampleData() {
        echo "<h3>📝 Menambahkan Data Sample</h3>";
        
        // Sample users
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute(['admin', md5('admin123'), 'admin']);
        $stmt->execute(['guru1', md5('guru123'), 'guru']);
        $stmt->execute(['siswa1', md5('siswa123'), 'siswa']);
        echo "✓ Sample users<br>";

        // Sample categories - dari fix_admin_pages.php
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM categories");
        $count = $stmt->fetchColumn();
        
        if ($count == 0) {
            $categories = [
                ['Prestasi', 'Pencapaian siswa dan sekolah'],
                ['Opini', 'Pendapat dan pemikiran siswa'],
                ['Kegiatan', 'Aktivitas dan event sekolah'],
                ['Informasi', 'Pengumuman dan info penting']
            ];
            
            $stmt = $this->pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            foreach ($categories as $cat) {
                $stmt->execute($cat);
            }
            echo "✓ Sample categories ditambahkan ($count kategori)<br>";
        } else {
            echo "✓ Categories sudah ada ($count kategori)<br>";
        }

        // Sample articles
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO articles (title, content, author, category, image, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['Selamat Datang di E-Mading Sekolah', 'Ini adalah artikel pembuka untuk e-magazine digital sekolah kita. Platform ini akan menjadi tempat berbagi informasi, kreativitas, dan prestasi siswa-siswi.', 'admin', 'informasi', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500', 'published']);
        $stmt->execute(['Tips Belajar Efektif di Era Digital', 'Di era digital ini, cara belajar telah mengalami transformasi besar. Berikut adalah beberapa tips untuk belajar lebih efektif.', 'guru1', 'kegiatan', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500', 'published']);
        $stmt->execute(['Prestasi Siswa dalam Olimpiade Sains', 'Selamat kepada tim olimpiade sains sekolah yang berhasil meraih medali emas dalam kompetisi tingkat provinsi.', 'siswa1', 'prestasi', 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500', 'published']);
        echo "✓ Sample articles<br>";

        // Sample settings
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt->execute(['site_name', 'E-Mading Sekolah']);
        $stmt->execute(['site_description', 'Platform digital untuk mading sekolah']);
        $stmt->execute(['max_upload_size', '5242880']);
        $stmt->execute(['allowed_extensions', 'jpg,jpeg,png,gif,pdf,doc,docx']);
        echo "✓ Sample settings<br>";
    }
    
    public function runFullSetup() {
        echo "<h2>🚀 Setup Database E-Mading</h2>";
        
        try {
            echo "✓ Koneksi database berhasil<br><br>";
            
            $this->createTables();
            $this->updateTableStructure();
            $this->insertSampleData();
            
            echo "<div style='color: green; padding: 20px; background: #f0f9ff; border-radius: 8px; margin: 20px 0;'>";
            echo "<h3>✅ Setup Berhasil!</h3>";
            echo "<p>Database dan tabel telah dibuat dengan data sample.</p>";
            echo "<p><strong>Login Default:</strong></p>";
            echo "<ul>";
            echo "<li>Admin: admin / admin123</li>";
            echo "<li>Guru: guru1 / guru123</li>";
            echo "<li>Siswa: siswa1 / siswa123</li>";
            echo "</ul>";
            echo "<p><strong>Halaman Admin:</strong></p>";
            echo "<ul>";
            echo "<li><a href='../admin_categories.php' target='_blank'>Kelola Kategori</a></li>";
            echo "<li><a href='../admin_articles.php' target='_blank'>Kelola Artikel</a></li>";
            echo "<li><a href='../admin_reports.php' target='_blank'>Laporan</a></li>";
            echo "</ul>";
            echo "<p><a href='../welcome.php' style='background: #1e40af; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Kembali ke Beranda</a></p>";
            echo "</div>";
            
        } catch(PDOException $e) {
            echo "<div style='color: red; padding: 20px; background: #fef2f2; border-radius: 8px; margin: 20px 0;'>";
            echo "<h3>❌ Error Setup Database</h3>";
            echo "<p>Error: " . $e->getMessage() . "</p>";
            echo "<p>Pastikan MySQL sudah berjalan dan database 'mading_sekolah' sudah dibuat.</p>";
            echo "</div>";
        }
    }
}

// Jalankan setup jika file diakses langsung
if (basename($_SERVER['PHP_SELF']) == 'database_setup.php') {
    $setup = new DatabaseSetup($pdo);
    $setup->runFullSetup();
}
?>