<?php
require_once 'config.php';

try {
    // Cek struktur tabel articles
    $stmt = $pdo->query("DESCRIBE articles");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h2>Memperbaiki Tabel Articles</h2>";
    
    // Tambah kolom status jika belum ada
    if (!in_array('status', $columns)) {
        $pdo->exec("ALTER TABLE articles ADD COLUMN status ENUM('draft', 'pending', 'verified', 'published') DEFAULT 'published'");
        echo "✅ Kolom status berhasil ditambahkan!<br>";
    } else {
        // Update enum values jika sudah ada
        $pdo->exec("ALTER TABLE articles MODIFY COLUMN status ENUM('draft', 'pending', 'verified', 'published') DEFAULT 'published'");
        echo "✅ Kolom status berhasil diperbarui!<br>";
    }
    
    // Set status default untuk artikel yang belum punya status
    $pdo->exec("UPDATE articles SET status = 'published' WHERE status IS NULL OR status = ''");
    echo "✅ Status default berhasil diset untuk artikel lama!<br>";
    
    // Tampilkan struktur tabel setelah perbaikan
    echo "<br><strong>Struktur tabel articles setelah perbaikan:</strong><br>";
    $stmt = $pdo->query("DESCRIBE articles");
    $columns = $stmt->fetchAll();
    foreach($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")<br>";
    }
    
    echo "<br><a href='guru_moderate.php'>🔗 Test verifikasi guru</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>