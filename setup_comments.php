<?php
require_once 'config.php';

try {
    // Tabel comments
    $pdo->exec("CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        article_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255),
        comment TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
    )");
    
    // Tabel likes
    $pdo->exec("CREATE TABLE IF NOT EXISTS likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        article_id INT NOT NULL,
        ip_address VARCHAR(45) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_like (article_id, ip_address),
        FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
    )");
    
    echo "✅ Tabel comments dan likes berhasil dibuat!<br>";
    echo "<a href='public_home.php'>← Kembali ke Beranda</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>