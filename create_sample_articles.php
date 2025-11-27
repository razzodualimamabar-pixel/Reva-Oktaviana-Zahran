<?php
require_once 'config.php';

echo "<h2>Membuat Artikel Sample dengan Gambar</h2>";

try {
    // Cek apakah sudah ada artikel
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM articles");
    $total_articles = $stmt->fetch()['total'];
    
    if ($total_articles > 0) {
        echo "<p style='color: blue;'>Sudah ada $total_articles artikel di database.</p>";
        echo "<p><a href='ensure_article_images.php'>Cek Status Gambar Artikel</a></p>";
    } else {
        echo "<p>Database kosong. Membuat artikel sample...</p>";
        
        // Data artikel sample
        $sample_articles = [
            [
                'title' => 'Selamat Datang di E-Mading Digital Sekolah',
                'content' => 'E-Mading Digital adalah platform modern untuk berbagi informasi, artikel, dan kreativitas siswa. Dengan fitur yang mudah digunakan, siswa dapat menulis artikel, berbagi pengalaman, dan berinteraksi dengan komunitas sekolah. Platform ini mendukung upload gambar, komentar, dan sistem like untuk meningkatkan engagement antar siswa.',
                'author' => 'admin',
                'category' => 'Pengumuman',
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&h=600&fit=crop',
                'status' => 'published'
            ],
            [
                'title' => 'Tips Belajar Efektif untuk Siswa Modern',
                'content' => 'Belajar di era digital membutuhkan strategi yang tepat. Beberapa tips yang bisa diterapkan: 1) Buat jadwal belajar yang konsisten, 2) Gunakan teknologi sebagai alat bantu, bukan gangguan, 3) Aktif dalam diskusi kelas, 4) Manfaatkan sumber belajar online yang berkualitas, 5) Jangan lupa istirahat yang cukup. Dengan menerapkan tips ini, diharapkan prestasi akademik dapat meningkat.',
                'author' => 'siswa_demo',
                'category' => 'Pendidikan',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&h=600&fit=crop',
                'status' => 'published'
            ],
            [
                'title' => 'Kegiatan Ekstrakurikuler: Mengembangkan Bakat dan Minat',
                'content' => 'Ekstrakurikuler bukan hanya kegiatan tambahan, tetapi wadah untuk mengembangkan potensi diri. Melalui berbagai kegiatan seperti olahraga, seni, sains, dan organisasi siswa, kita dapat menemukan passion dan mengasah kemampuan leadership. Bergabunglah dengan ekstrakurikuler yang sesuai dengan minat dan bakat kalian!',
                'author' => 'guru_demo',
                'category' => 'Kegiatan',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&h=600&fit=crop',
                'status' => 'published'
            ],
            [
                'title' => 'Pentingnya Literasi Digital di Era Modern',
                'content' => 'Literasi digital bukan hanya tentang kemampuan menggunakan teknologi, tetapi juga memahami, mengevaluasi, dan menggunakan informasi digital secara bijak. Siswa perlu dibekali kemampuan untuk membedakan informasi yang valid dan hoax, menggunakan media sosial dengan bertanggung jawab, dan memanfaatkan teknologi untuk pembelajaran.',
                'author' => 'siswa_demo',
                'category' => 'Teknologi',
                'image' => 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=800&h=600&fit=crop',
                'status' => 'published'
            ],
            [
                'title' => 'Menjaga Kesehatan Mental Siswa',
                'content' => 'Kesehatan mental sama pentingnya dengan kesehatan fisik. Tekanan akademik, pergaulan, dan perubahan masa remaja dapat mempengaruhi kondisi mental siswa. Penting untuk memiliki support system yang baik, melakukan aktivitas yang menyenangkan, dan tidak ragu untuk meminta bantuan ketika mengalami kesulitan. Sekolah juga menyediakan konseling untuk mendukung kesejahteraan mental siswa.',
                'author' => 'guru_demo',
                'category' => 'Kesehatan',
                'image' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=800&h=600&fit=crop',
                'status' => 'published'
            ]
        ];
        
        $created_count = 0;
        
        foreach ($sample_articles as $article) {
            $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $success = $stmt->execute([
                $article['title'],
                $article['content'],
                $article['author'],
                $article['category'],
                $article['image'],
                $article['status']
            ]);
            
            if ($success) {
                $created_count++;
                echo "<p style='color: green;'>✓ Artikel dibuat: " . htmlspecialchars($article['title']) . "</p>";
            } else {
                echo "<p style='color: red;'>✗ Gagal membuat: " . htmlspecialchars($article['title']) . "</p>";
            }
        }
        
        echo "<h3>Hasil:</h3>";
        echo "<p>Berhasil membuat <strong>$created_count</strong> artikel sample dari " . count($sample_articles) . " artikel.</p>";
        
        // Pastikan ada kategori
        $categories = ['Pengumuman', 'Pendidikan', 'Kegiatan', 'Teknologi', 'Kesehatan', 'Olahraga', 'Seni'];
        
        foreach ($categories as $category) {
            $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name) VALUES (?)");
            $stmt->execute([$category]);
        }
        
        echo "<p style='color: blue;'>✓ Kategori artikel telah ditambahkan.</p>";
    }
    
    // Tampilkan artikel yang ada
    echo "<h3>Artikel di Database:</h3>";
    $stmt = $pdo->query("SELECT id, title, author, category, image, status, created_at FROM articles ORDER BY created_at DESC LIMIT 10");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($articles)) {
        echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
        echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Image</th><th>Created</th></tr>";
        
        foreach ($articles as $article) {
            echo "<tr>";
            echo "<td>{$article['id']}</td>";
            echo "<td>" . htmlspecialchars(substr($article['title'], 0, 40)) . "...</td>";
            echo "<td>" . htmlspecialchars($article['author']) . "</td>";
            echo "<td>" . htmlspecialchars($article['category']) . "</td>";
            echo "<td style='color: " . ($article['status'] == 'published' ? 'green' : ($article['status'] == 'pending' ? 'orange' : 'gray')) . ";'>{$article['status']}</td>";
            echo "<td>";
            if (!empty($article['image'])) {
                echo "<img src='{$article['image']}' style='max-width: 60px; max-height: 40px; object-fit: cover;' onerror='this.style.display=\"none\"; this.nextSibling.style.display=\"inline\";'>";
                echo "<span style='display: none; color: red; font-size: 0.8em;'>Error</span>";
            } else {
                echo "<span style='color: red;'>No image</span>";
            }
            echo "</td>";
            echo "<td>" . date('d M Y', strtotime($article['created_at'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Langkah selanjutnya:</strong></p>";
echo "<ul>";
echo "<li><a href='public_home.php' target='_blank'>Lihat Halaman Publik</a></li>";
echo "<li><a href='ensure_article_images.php'>Cek Status Gambar</a></li>";
echo "<li><a href='auth_login.php'>Login ke Dashboard</a></li>";
echo "</ul>";
?>