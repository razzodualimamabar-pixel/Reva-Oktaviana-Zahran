<?php
require_once 'config.php';

// Buat folder uploads jika belum ada
$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
    echo "✅ Folder uploads berhasil dibuat!<br>";
}

// Array gambar default berdasarkan kategori
$default_images = [
    'prestasi' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500',
    'kegiatan' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=500',
    'informasi' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500',
    'opini' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500',
    'default' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=500'
];

try {
    // Ambil artikel yang belum punya gambar
    $stmt = $pdo->query("SELECT id, category FROM articles WHERE image IS NULL OR image = ''");
    $articles = $stmt->fetchAll();
    
    echo "<h2>Menambahkan gambar default untuk artikel...</h2>";
    
    foreach($articles as $article) {
        $category = strtolower($article['category']);
        $image_url = isset($default_images[$category]) ? $default_images[$category] : $default_images['default'];
        
        $stmt = $pdo->prepare("UPDATE articles SET image = ? WHERE id = ?");
        $stmt->execute([$image_url, $article['id']]);
        
        echo "✅ Artikel ID {$article['id']} - Kategori: {$category} - Gambar ditambahkan<br>";
    }
    
    echo "<br><strong>✅ Selesai! " . count($articles) . " artikel berhasil ditambahkan gambar default.</strong><br>";
    echo "<br><a href='siswa_create.php'>🔗 Test upload gambar</a><br>";
    echo "<a href='public_home.php'>🏠 Lihat artikel dengan gambar</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>