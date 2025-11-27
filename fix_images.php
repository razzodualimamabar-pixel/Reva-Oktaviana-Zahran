<?php
require_once 'config.php';

echo "<h2>Memperbaiki Gambar Artikel</h2>";

// Buat folder uploads jika belum ada
$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
    echo "✓ Folder uploads dibuat<br>";
} else {
    echo "✓ Folder uploads sudah ada<br>";
}

// Update artikel yang tidak memiliki gambar dengan gambar default
$default_images = [
    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&h=300&fit=crop',
    'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500&h=300&fit=crop',
    'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500&h=300&fit=crop',
    'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=500&h=300&fit=crop',
    'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=500&h=300&fit=crop'
];

try {
    // Ambil artikel yang tidak memiliki gambar atau gambar kosong
    $stmt = $pdo->query("SELECT id, title FROM articles WHERE image IS NULL OR image = '' OR image = 'placeholder.jpg'");
    $articles = $stmt->fetchAll();
    
    if (count($articles) > 0) {
        echo "<br>Menambahkan gambar default untuk " . count($articles) . " artikel:<br>";
        
        foreach ($articles as $index => $article) {
            $default_image = $default_images[$index % count($default_images)];
            
            $stmt = $pdo->prepare("UPDATE articles SET image = ? WHERE id = ?");
            $stmt->execute([$default_image, $article['id']]);
            
            echo "✓ " . htmlspecialchars($article['title']) . " - gambar ditambahkan<br>";
        }
    } else {
        echo "<br>✓ Semua artikel sudah memiliki gambar<br>";
    }
    
    echo "<br><strong>Perbaikan selesai!</strong><br>";
    echo "<a href='public_home.php'>Lihat Hasil</a> | <a href='siswa_create.php'>Test Upload</a>";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage();
}
?>