<?php
require_once 'config.php';

echo "<h2>Perbaikan Tampilan Gambar Artikel</h2>";

try {
    // 1. Cek dan buat folder uploads jika belum ada
    $uploads_dir = __DIR__ . '/uploads/';
    if (!is_dir($uploads_dir)) {
        mkdir($uploads_dir, 0755, true);
        echo "<p style='color: green;'>✓ Folder uploads dibuat</p>";
    } else {
        echo "<p style='color: blue;'>✓ Folder uploads sudah ada</p>";
    }

    // 2. Buat file .htaccess untuk uploads jika belum ada
    $htaccess_file = $uploads_dir . '.htaccess';
    if (!file_exists($htaccess_file)) {
        $htaccess_content = "# Allow access to uploaded images\nOptions +Indexes\nIndexOptions +FancyIndexing\n";
        file_put_contents($htaccess_file, $htaccess_content);
        echo "<p style='color: green;'>✓ File .htaccess dibuat untuk folder uploads</p>";
    }

    // 3. Ambil semua artikel
    $stmt = $pdo->query("SELECT id, title, image, status FROM articles ORDER BY created_at DESC");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Status Gambar Artikel:</h3>";
    echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
    echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Title</th><th>Status</th><th>Image Path</th><th>Status Gambar</th><th>Aksi</th></tr>";
    
    $fixed_count = 0;
    $total_articles = count($articles);
    
    foreach ($articles as $article) {
        echo "<tr>";
        echo "<td>{$article['id']}</td>";
        echo "<td>" . htmlspecialchars(substr($article['title'], 0, 30)) . "...</td>";
        echo "<td style='color: " . ($article['status'] == 'published' ? 'green' : ($article['status'] == 'pending' ? 'orange' : 'gray')) . ";'>{$article['status']}</td>";
        
        $image_path = $article['image'];
        echo "<td>" . htmlspecialchars($image_path) . "</td>";
        
        // Cek status gambar
        if (empty($image_path) || trim($image_path) === '') {
            echo "<td style='color: red;'>Tidak ada gambar</td>";
            echo "<td>-</td>";
        } elseif (filter_var($image_path, FILTER_VALIDATE_URL)) {
            echo "<td style='color: blue;'>URL eksternal</td>";
            echo "<td>OK</td>";
        } elseif (file_exists($image_path)) {
            echo "<td style='color: green;'>File ada</td>";
            echo "<td>OK</td>";
        } else {
            echo "<td style='color: red;'>File tidak ditemukan</td>";
            echo "<td><strong>PERLU DIPERBAIKI</strong></td>";
            $fixed_count++;
        }
        
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3>Ringkasan:</h3>";
    echo "<ul>";
    echo "<li>Total artikel: <strong>$total_articles</strong></li>";
    echo "<li>Artikel dengan masalah gambar: <strong>$fixed_count</strong></li>";
    echo "<li>Artikel OK: <strong>" . ($total_articles - $fixed_count) . "</strong></li>";
    echo "</ul>";
    
    // 4. Tambahkan beberapa gambar sample jika folder uploads kosong
    $image_files = glob($uploads_dir . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
    if (empty($image_files)) {
        echo "<h3>Menambahkan Gambar Sample:</h3>";
        
        // Download beberapa gambar sample
        $sample_images = [
            'sample1.jpg' => 'https://picsum.photos/800/600?random=1',
            'sample2.jpg' => 'https://picsum.photos/800/600?random=2',
            'sample3.jpg' => 'https://picsum.photos/800/600?random=3'
        ];
        
        foreach ($sample_images as $filename => $url) {
            $file_path = $uploads_dir . $filename;
            $image_data = @file_get_contents($url);
            if ($image_data) {
                file_put_contents($file_path, $image_data);
                echo "<p style='color: green;'>✓ Downloaded: $filename</p>";
            } else {
                echo "<p style='color: red;'>✗ Failed to download: $filename</p>";
            }
        }
    }
    
    echo "<h3>Test Akses Gambar:</h3>";
    $test_image = 'https://via.placeholder.com/300x200/3b82f6/ffffff?text=Test+Image';
    echo "<p>Test gambar placeholder:</p>";
    echo "<img src='$test_image' alt='Test Image' style='max-width: 300px; border: 1px solid #ccc;'>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='public_home.php'>← Kembali ke Halaman Utama</a></p>";
?>