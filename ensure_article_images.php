<?php
require_once 'config.php';

echo "<h2>Memastikan Semua Artikel Memiliki Gambar</h2>";

try {
    // 1. Cek artikel yang tidak memiliki gambar atau gambar kosong
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM articles");
    $total_articles = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as empty_images FROM articles WHERE image IS NULL OR image = '' OR TRIM(image) = ''");
    $empty_images = $stmt->fetch()['empty_images'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as published FROM articles WHERE status = 'published'");
    $published_articles = $stmt->fetch()['published'];
    
    echo "<div style='background: #f0f8ff; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;'>";
    echo "<h3>Statistik Artikel:</h3>";
    echo "<ul>";
    echo "<li>Total artikel: <strong>$total_articles</strong></li>";
    echo "<li>Artikel published: <strong>$published_articles</strong></li>";
    echo "<li>Artikel tanpa gambar: <strong>$empty_images</strong></li>";
    echo "<li>Artikel dengan gambar: <strong>" . ($total_articles - $empty_images) . "</strong></li>";
    echo "</ul>";
    echo "</div>";
    
    // 2. Jika ada artikel tanpa gambar, berikan opsi untuk menambahkan
    if ($empty_images > 0) {
        echo "<div style='background: #fff3cd; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;'>";
        echo "<h3>⚠️ Artikel Tanpa Gambar Ditemukan</h3>";
        echo "<p>Ada $empty_images artikel yang tidak memiliki gambar. Ini akan menyebabkan tampilan yang tidak optimal di halaman publik.</p>";
        echo "<p><a href='add_sample_images_to_articles.php' style='background: #007bff; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;'>Tambahkan Gambar Sample</a></p>";
        echo "</div>";
    }
    
    // 3. Tampilkan preview artikel published dengan gambar
    echo "<h3>Preview Artikel Published:</h3>";
    $stmt = $pdo->query("SELECT id, title, image, author, created_at FROM articles WHERE status = 'published' ORDER BY created_at DESC LIMIT 6");
    $published = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($published)) {
        echo "<div style='background: #f8d7da; padding: 1rem; border-radius: 8px;'>";
        echo "<p>Tidak ada artikel yang dipublikasikan. Silakan publikasikan beberapa artikel terlebih dahulu.</p>";
        echo "</div>";
    } else {
        echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;'>";
        
        foreach ($published as $article) {
            echo "<div style='border: 1px solid #ddd; border-radius: 8px; padding: 1rem; background: white;'>";
            
            // Tampilkan gambar
            if (!empty($article['image']) && trim($article['image']) !== '') {
                $image_value = $article['image'];
                if (filter_var($image_value, FILTER_VALIDATE_URL)) {
                    $image_src = $image_value;
                    $image_status = "URL eksternal";
                    $status_color = "blue";
                } elseif (file_exists($image_value)) {
                    $image_src = $image_value;
                    $image_status = "File lokal";
                    $status_color = "green";
                } else {
                    $image_src = 'https://via.placeholder.com/300x200/cccccc/666666?text=File+Tidak+Ditemukan';
                    $image_status = "File tidak ditemukan";
                    $status_color = "red";
                }
            } else {
                $image_src = 'https://via.placeholder.com/300x200/cccccc/666666?text=Tidak+Ada+Gambar';
                $image_status = "Tidak ada gambar";
                $status_color = "red";
            }
            
            echo "<img src='$image_src' style='width: 100%; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 0.5rem;' onerror='this.src=\"https://via.placeholder.com/300x150/ff6b6b/ffffff?text=Error\"'>";
            echo "<h4 style='margin: 0.5rem 0; font-size: 1rem;'>" . htmlspecialchars(substr($article['title'], 0, 50)) . "...</h4>";
            echo "<p style='color: #666; font-size: 0.9rem; margin: 0.25rem 0;'>Oleh: " . htmlspecialchars($article['author']) . "</p>";
            echo "<p style='color: $status_color; font-size: 0.8rem; margin: 0.25rem 0;'>Status gambar: $image_status</p>";
            echo "<p style='color: #999; font-size: 0.8rem;'>" . date('d M Y', strtotime($article['created_at'])) . "</p>";
            
            echo "</div>";
        }
        
        echo "</div>";
    }
    
    // 4. Link untuk testing
    echo "<div style='background: #d4edda; padding: 1rem; border-radius: 8px; margin-top: 2rem;'>";
    echo "<h3>🔗 Link Testing:</h3>";
    echo "<ul>";
    echo "<li><a href='public_home.php' target='_blank'>Lihat Halaman Publik</a></li>";
    if (!empty($published)) {
        echo "<li><a href='read.php?id=" . $published[0]['id'] . "' target='_blank'>Baca Artikel: " . htmlspecialchars(substr($published[0]['title'], 0, 30)) . "...</a></li>";
    }
    echo "<li><a href='fix_images_display.php'>Cek Status Detail Gambar</a></li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 1rem; border-radius: 8px;'>";
    echo "<h3>❌ Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='public_home.php'>← Kembali ke Halaman Utama</a></p>";
?>