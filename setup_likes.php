<?php
require_once 'config.php';

try {
    // Buat tabel likes jika belum ada
    $sql = "CREATE TABLE IF NOT EXISTS likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        article_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_like (article_id, user_id),
        FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql);
    echo "✅ Tabel likes berhasil dibuat/sudah ada<br>";
    
    // Cek struktur tabel
    $stmt = $pdo->query("DESCRIBE likes");
    $columns = $stmt->fetchAll();
    
    echo "<h3>Struktur Tabel Likes:</h3>";
    foreach($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")<br>";
    }
    
    echo "<br><p>✅ Setup likes selesai!</p>";
    echo "<p><a href='public_home.php'>🏠 Test Like di Home</a></p>";
    echo "<p><a href='read.php?id=1'>📖 Test Like di Artikel</a></p>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>