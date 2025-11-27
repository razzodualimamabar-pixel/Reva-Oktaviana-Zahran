<?php
require_once 'config.php';

echo "<h2>Reset Gambar Default</h2>";

try {
    // Hapus gambar default yang dipaksa oleh fix_images.php
    $stmt = $pdo->prepare("UPDATE articles SET image = '' WHERE image LIKE 'https://images.unsplash.com/%'");
    $stmt->execute();
    $affected = $stmt->rowCount();
    
    echo "✓ " . $affected . " artikel direset (gambar default dihapus)<br>";
    
    // Tampilkan artikel yang masih punya gambar upload
    $stmt = $pdo->query("SELECT id, title, image FROM articles WHERE image != '' AND image IS NOT NULL");
    $articles = $stmt->fetchAll();
    
    echo "<br><h3>Artikel dengan gambar upload:</h3>";
    if (count($articles) > 0) {
        foreach ($articles as $article) {
            echo "- " . htmlspecialchars($article['title']) . " (" . $article['image'] . ")<br>";
        }
    } else {
        echo "Tidak ada artikel dengan gambar upload.<br>";
    }
    
    echo "<br><a href='siswa_create.php'>Coba Upload Gambar Baru</a> | ";
    echo "<a href='debug_images.php'>Lihat Status</a>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>