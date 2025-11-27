<?php
require_once 'config.php';

try {
    // Drop dan buat ulang tabel comments
    $pdo->exec("DROP TABLE IF EXISTS comments");
    
    $pdo->exec("
        CREATE TABLE comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            article_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) DEFAULT NULL,
            comment TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    echo "✅ Tabel comments berhasil dibuat ulang!<br>";
    
    // Test insert
    $stmt = $pdo->prepare("INSERT INTO comments (article_id, name, email, comment) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([1, 'Test User', 'test@email.com', 'Test comment']);
    
    if ($result) {
        echo "✅ Test insert berhasil!<br>";
        // Hapus test comment
        $pdo->exec("DELETE FROM comments WHERE name = 'Test User'");
        echo "✅ Test comment dihapus!<br>";
    }
    
    echo "<br><a href='read.php?id=1'>🔗 Test komentar</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>