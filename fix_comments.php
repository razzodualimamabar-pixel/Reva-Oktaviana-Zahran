<?php
require_once 'config.php';

try {
    // Cek apakah tabel comments ada
    $stmt = $pdo->query("SHOW TABLES LIKE 'comments'");
    if ($stmt->rowCount() == 0) {
        // Buat tabel comments baru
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
        echo "✅ Tabel comments berhasil dibuat!<br>";
    } else {
        // Cek struktur tabel
        $stmt = $pdo->query("DESCRIBE comments");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (!in_array('name', $columns)) {
            $pdo->exec("ALTER TABLE comments ADD COLUMN name VARCHAR(100) NOT NULL AFTER article_id");
            echo "✅ Kolom name ditambahkan!<br>";
        }
        
        if (!in_array('email', $columns)) {
            $pdo->exec("ALTER TABLE comments ADD COLUMN email VARCHAR(100) DEFAULT NULL AFTER name");
            echo "✅ Kolom email ditambahkan!<br>";
        }
        
        // Hapus kolom user_id jika ada
        if (in_array('user_id', $columns)) {
            $pdo->exec("ALTER TABLE comments DROP FOREIGN KEY comments_ibfk_2");
            $pdo->exec("ALTER TABLE comments DROP COLUMN user_id");
            echo "✅ Kolom user_id dihapus!<br>";
        }
        
        echo "✅ Struktur tabel comments sudah benar!<br>";
    }
    
    // Test insert
    $test_article_id = 6; // Ganti dengan ID artikel yang ada
    $stmt = $pdo->prepare("INSERT INTO comments (article_id, name, email, comment) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$test_article_id, 'Test User', 'test@email.com', 'Ini adalah komentar test']);
    
    if ($result) {
        echo "✅ Test insert berhasil!<br>";
        // Hapus test comment
        $pdo->exec("DELETE FROM comments WHERE name = 'Test User' AND comment = 'Ini adalah komentar test'");
        echo "✅ Test comment dihapus!<br>";
    }
    
    echo "<br><a href='read.php?id=6'>🔗 Test komentar di artikel</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>