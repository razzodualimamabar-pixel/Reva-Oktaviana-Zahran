<?php
require_once 'config.php';

echo "<h2>Menambahkan Gambar Sample ke Artikel</h2>";

try {
    // Ambil artikel yang tidak memiliki gambar atau gambar kosong
    $stmt = $pdo->query("SELECT id, title, image FROM articles WHERE image IS NULL OR image = '' OR image = ' '");
    $articles_without_images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($articles_without_images)) {
        echo "<p style='color: green;'>✓ Semua artikel sudah memiliki gambar!</p>";
    } else {
        echo "<p>Ditemukan " . count($articles_without_images) . " artikel tanpa gambar.</p>";
        
        // Array gambar sample yang bagus untuk artikel sekolah
        $sample_images = [
            'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&h=600&fit=crop', // Universitas
            'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800&h=600&fit=crop', // Perpustakaan
            'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=600&fit=crop', // Kelas
            'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=800&h=600&fit=crop', // Sekolah
            'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&h=600&fit=crop', // Siswa belajar
            'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=800&h=600&fit=crop', // Buku
            'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800&h=600&fit=crop', // Menulis
            'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&h=600&fit=crop', // Diskusi
            'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?w=800&h=600&fit=crop', // Presentasi
            'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=800&h=600&fit=crop'  // Komputer
        ];
        
        $updated_count = 0;
        
        echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
        echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Title</th><th>Gambar Baru</th><th>Status</th></tr>";
        
        foreach ($articles_without_images as $index => $article) {
            // Pilih gambar secara berurutan dari array
            $selected_image = $sample_images[$index % count($sample_images)];
            
            // Update artikel dengan gambar baru
            $stmt = $pdo->prepare("UPDATE articles SET image = ? WHERE id = ?");
            $success = $stmt->execute([$selected_image, $article['id']]);
            
            echo "<tr>";
            echo "<td>{$article['id']}</td>";
            echo "<td>" . htmlspecialchars(substr($article['title'], 0, 40)) . "...</td>";
            echo "<td><img src='$selected_image' style='max-width: 100px; max-height: 60px; object-fit: cover;'></td>";
            
            if ($success) {
                echo "<td style='color: green;'>✓ Berhasil</td>";
                $updated_count++;
            } else {
                echo "<td style='color: red;'>✗ Gagal</td>";
            }\n            echo "</tr>";
        }
        
        echo "</table>";
        
        echo "<h3>Hasil:</h3>";
        echo "<ul>";
        echo "<li>Artikel yang diupdate: <strong>$updated_count</strong></li>";
        echo "<li>Total artikel tanpa gambar: <strong>" . count($articles_without_images) . "</strong></li>";
        echo "</ul>";
    }
    
    // Tampilkan status semua artikel sekarang
    echo "<h3>Status Semua Artikel Sekarang:</h3>";
    $stmt = $pdo->query("SELECT id, title, image, status FROM articles ORDER BY created_at DESC LIMIT 10");
    $all_articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
    echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Title</th><th>Status</th><th>Gambar</th><th>Preview</th></tr>";
    
    foreach ($all_articles as $article) {
        echo "<tr>";
        echo "<td>{$article['id']}</td>";
        echo "<td>" . htmlspecialchars(substr($article['title'], 0, 30)) . "...</td>";
        echo "<td style='color: " . ($article['status'] == 'published' ? 'green' : ($article['status'] == 'pending' ? 'orange' : 'gray')) . ";'>{$article['status']}</td>";
        
        if (!empty($article['image'])) {
            echo "<td style='color: green;'>Ada gambar</td>";
            echo "<td><img src='{$article['image']}' style='max-width: 80px; max-height: 50px; object-fit: cover;' onerror='this.src=\"https://via.placeholder.com/80x50/cccccc/666666?text=Error\"'></td>";
        } else {
            echo "<td style='color: red;'>Tidak ada</td>";
            echo "<td>-</td>";
        }
        
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='public_home.php'>← Kembali ke Halaman Utama</a> | <a href='fix_images_display.php'>Cek Status Gambar</a></p>";
?>