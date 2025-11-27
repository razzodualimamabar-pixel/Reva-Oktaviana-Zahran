<?php
require_once 'config.php';

echo "<h2>Test Database Connection</h2>";

try {
    // Test koneksi
    echo "✅ Koneksi database berhasil!<br><br>";
    
    // Cek tabel articles
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM articles");
    $article_count = $stmt->fetch()['count'];
    echo "📄 Jumlah artikel: " . $article_count . "<br>";
    
    // Cek tabel comments
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM comments");
        $comment_count = $stmt->fetch()['count'];
        echo "💬 Jumlah komentar: " . $comment_count . "<br>";
        
        // Cek struktur tabel comments
        $stmt = $pdo->query("DESCRIBE comments");
        $columns = $stmt->fetchAll();
        echo "<br><strong>Struktur tabel comments:</strong><br>";
        foreach($columns as $col) {
            echo "- " . $col['Field'] . " (" . $col['Type'] . ")<br>";
        }
        
    } catch(PDOException $e) {
        echo "❌ Tabel comments tidak ada atau bermasalah: " . $e->getMessage() . "<br>";
        echo "<a href='fix_comments.php'>🔧 Perbaiki tabel comments</a><br>";
    }
    
    echo "<br><a href='read.php?id=6'>🔗 Test komentar</a>";
    
} catch(PDOException $e) {
    echo "❌ Error koneksi database: " . $e->getMessage();
}
?>