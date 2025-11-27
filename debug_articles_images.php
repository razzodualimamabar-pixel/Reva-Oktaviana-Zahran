<?php
require_once 'config.php';

echo "<h2>🔍 Debug Artikel dan Gambar</h2>";

try {
    // Ambil semua artikel
    $stmt = $pdo->query("SELECT id, title, image, status, created_at FROM articles ORDER BY created_at DESC LIMIT 10");
    $articles = $stmt->fetchAll();
    
    echo "<h3>📄 Artikel Terbaru (10 terakhir):</h3>";
    
    if (empty($articles)) {
        echo "<p>❌ Tidak ada artikel ditemukan</p>";
    } else {
        foreach ($articles as $article) {
            echo "<div style='border: 1px solid #ddd; padding: 1rem; margin: 1rem 0; border-radius: 8px;'>";
            echo "<h4>ID: {$article['id']} - " . htmlspecialchars($article['title']) . "</h4>";
            echo "<p><strong>Status:</strong> {$article['status']}</p>";
            echo "<p><strong>Tanggal:</strong> {$article['created_at']}</p>";
            echo "<p><strong>Path Gambar:</strong> " . ($article['image'] ?: '<em>Kosong</em>') . "</p>";
            
            if ($article['image']) {
                $image_path = $article['image'];
                echo "<p><strong>File Exists:</strong> " . (file_exists($image_path) ? '✅ Ya' : '❌ Tidak') . "</p>";
                
                // Cek berbagai kemungkinan path
                if (!file_exists($image_path)) {
                    $alt_path = './' . $image_path;
                    echo "<p><strong>Alt Path (./):</strong> " . (file_exists($alt_path) ? '✅ Ya' : '❌ Tidak') . "</p>";
                }
                
                // Cek jika URL
                if (filter_var($image_path, FILTER_VALIDATE_URL)) {
                    echo "<p><strong>URL Valid:</strong> ✅ Ya</p>";
                } else {
                    echo "<p><strong>URL Valid:</strong> ❌ Tidak</p>";
                }
                
                // Preview gambar jika ada
                if (file_exists($image_path) || filter_var($image_path, FILTER_VALIDATE_URL)) {
                    echo "<p><strong>Preview:</strong></p>";
                    echo "<img src='{$image_path}' style='max-width: 200px; max-height: 150px; border: 1px solid #ccc; border-radius: 4px;' onerror='this.style.display=\"none\"; this.nextSibling.style.display=\"block\";'>";
                    echo "<div style='display: none; color: red;'>❌ Gambar tidak dapat dimuat</div>";
                }
            }
            echo "</div>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p>❌ Error database: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>📁 Isi Folder Uploads:</h3>";
$upload_files = glob('uploads/*');
if ($upload_files) {
    foreach ($upload_files as $file) {
        if (is_file($file)) {
            $size = filesize($file);
            $modified = date('Y-m-d H:i:s', filemtime($file));
            echo "<p>📄 " . basename($file) . " ({$size} bytes, modified: {$modified})</p>";
        }
    }
} else {
    echo "<p>📁 Folder uploads kosong</p>";
}

echo "<hr>";
echo "<h3>🔗 Link Navigasi:</h3>";
echo "<p><a href='fix_image_upload.php'>🔧 Perbaiki Upload</a></p>";
echo "<p><a href='siswa_create.php'>✏️ Test Buat Artikel</a></p>";
echo "<p><a href='public_home.php'>🏠 Halaman Beranda</a></p>";
?>