<?php
require_once 'config.php';

echo "<h2>🔍 Cek Status Gambar</h2>";

// Cek artikel dengan gambar
$stmt = $pdo->query("SELECT id, title, image, status FROM articles WHERE status = 'published' ORDER BY created_at DESC LIMIT 5");
$articles = $stmt->fetchAll();

echo "<h3>Artikel Published:</h3>";
foreach ($articles as $article) {
    echo "<div style='border: 1px solid #ddd; padding: 1rem; margin: 1rem 0;'>";
    echo "<p><strong>ID:</strong> {$article['id']}</p>";
    echo "<p><strong>Title:</strong> " . htmlspecialchars($article['title']) . "</p>";
    echo "<p><strong>Image Path:</strong> " . ($article['image'] ?: 'KOSONG') . "</p>";
    
    if ($article['image']) {
        echo "<p><strong>File exists:</strong> " . (file_exists($article['image']) ? 'YES' : 'NO') . "</p>";
        if (file_exists($article['image'])) {
            echo "<p><strong>Preview:</strong></p>";
            echo "<img src='{$article['image']}' style='max-width: 200px; border: 1px solid #ccc;'>";
        }
    }
    echo "</div>";
}

// Cek folder uploads
echo "<h3>File di Folder Uploads:</h3>";
$files = glob('uploads/*');
if ($files) {
    foreach ($files as $file) {
        if (is_file($file)) {
            echo "<p>" . basename($file) . " - " . filesize($file) . " bytes</p>";
        }
    }
} else {
    echo "<p>Tidak ada file di folder uploads</p>";
}

echo "<hr>";
echo "<p><a href='siswa_create.php'>Test Upload Artikel</a></p>";
echo "<p><a href='public_home.php'>Lihat Halaman Beranda</a></p>";
?>