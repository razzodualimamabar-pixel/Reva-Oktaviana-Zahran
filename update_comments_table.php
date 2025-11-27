<?php
require_once 'config.php';

try {
    // Backup existing comments if any
    $pdo->exec("CREATE TABLE IF NOT EXISTS comments_backup AS SELECT * FROM comments");
    
    // Drop existing comments table
    $pdo->exec("DROP TABLE IF EXISTS comments");
    
    // Create new comments table structure
    $pdo->exec("
        CREATE TABLE comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            article_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) DEFAULT NULL,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
        )
    ");
    
    // Update likes table to support IP-based likes for non-logged users
    $pdo->exec("ALTER TABLE likes ADD COLUMN IF NOT EXISTS ip_address VARCHAR(45) DEFAULT NULL");
    $pdo->exec("ALTER TABLE likes MODIFY user_id INT DEFAULT NULL");
    
    echo "✅ Tabel comments berhasil diperbarui untuk mendukung komentar tanpa login!<br>";
    echo "✅ Tabel likes berhasil diperbarui untuk mendukung like berdasarkan IP!<br>";
    echo "<a href='read.php?id=6'>🔗 Test komentar di artikel</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>