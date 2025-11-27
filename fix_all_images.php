<?php
require_once 'config.php';

echo "<h2>Memperbaiki Semua Gambar Artikel</h2>";

// Gambar yang pasti berfungsi
$working_images = [
    'https://picsum.photos/500/300?random=1',
    'https://picsum.photos/500/300?random=2', 
    'https://picsum.photos/500/300?random=3',
    'https://picsum.photos/500/300?random=4',
    'https://picsum.photos/500/300?random=5'
];

try {
    // Update semua artikel dengan gambar yang pasti berfungsi
    $stmt = $pdo->query("SELECT id, title FROM articles");
    $articles = $stmt->fetchAll();
    
    foreach ($articles as $index => $article) {
        $image_url = $working_images[$index % count($working_images)];
        
        $stmt = $pdo->prepare("UPDATE articles SET image = ? WHERE id = ?");
        $stmt->execute([$image_url, $article['id']]);
        
        echo "✓ " . htmlspecialchars($article['title']) . " - gambar diperbaiki<br>";
    }
    
    echo "<br><strong>Semua gambar sudah diperbaiki!</strong><br>";
    echo "<a href='public_home.php'>Lihat Hasil</a>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>