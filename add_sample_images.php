<?php
require_once 'config.php';

echo "<h2>Menambahkan Gambar Sample</h2>";

$sample_images = [
    'olahraga' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=500&h=300&fit=crop',
    'kegiatan' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500&h=300&fit=crop',
    'prestasi' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500&h=300&fit=crop',
    'informasi' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&h=300&fit=crop',
    'opini' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=500&h=300&fit=crop'
];

try {
    $stmt = $pdo->query("SELECT id, title, category FROM articles WHERE image IS NULL OR image = ''");
    $articles = $stmt->fetchAll();
    
    foreach ($articles as $article) {
        $category = strtolower($article['category']);
        $image_url = $sample_images[$category] ?? $sample_images['informasi'];
        
        $stmt = $pdo->prepare("UPDATE articles SET image = ? WHERE id = ?");
        $stmt->execute([$image_url, $article['id']]);
        
        echo "✓ " . htmlspecialchars($article['title']) . " - gambar ditambahkan<br>";
    }
    
    echo "<br><strong>Selesai!</strong><br>";
    echo "<a href='public_home.php'>Lihat Hasil</a>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>