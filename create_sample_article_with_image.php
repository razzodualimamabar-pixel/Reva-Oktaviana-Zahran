<?php
require_once 'config.php';

echo "<h2>📝 Membuat Artikel Sample dengan Gambar</h2>";

try {
    // Buat artikel sample dengan URL gambar eksternal
    $sample_articles = [
        [
            'title' => 'Prestasi Siswa dalam Olimpiade Sains',
            'content' => 'Siswa-siswi sekolah kita berhasil meraih prestasi gemilang dalam Olimpiade Sains Nasional. Mereka berhasil membawa pulang medali emas dan perak dalam berbagai kategori. Prestasi ini merupakan hasil dari kerja keras dan dedikasi yang tinggi dari para siswa dan guru pembimbing.',
            'author' => 'reva',
            'category' => 'prestasi',
            'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800&h=400&fit=crop',
            'status' => 'published'
        ],
        [
            'title' => 'Kegiatan Bakti Sosial Sekolah',
            'content' => 'Sekolah mengadakan kegiatan bakti sosial untuk membantu masyarakat sekitar. Kegiatan ini meliputi pembagian sembako, pengobatan gratis, dan penyuluhan kesehatan. Antusiasme siswa dan guru sangat tinggi dalam mengikuti kegiatan ini.',
            'author' => 'reva',
            'category' => 'kegiatan',
            'image' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=800&h=400&fit=crop',
            'status' => 'published'
        ],
        [
            'title' => 'Festival Seni dan Budaya Sekolah',
            'content' => 'Festival seni dan budaya sekolah menampilkan berbagai pertunjukan dari siswa-siswi berbakat. Mulai dari tarian tradisional, musik modern, hingga pameran karya seni rupa. Acara ini menjadi ajang untuk mengapresiasi kreativitas siswa.',
            'author' => 'reva',
            'category' => 'olahraga',
            'image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=800&h=400&fit=crop',
            'status' => 'published'
        ]
    ];
    
    foreach ($sample_articles as $article) {
        $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $result = $stmt->execute([
            $article['title'],
            $article['content'],
            $article['author'],
            $article['category'],
            $article['image'],
            $article['status']
        ]);
        
        if ($result) {
            echo "<p>✅ Artikel berhasil dibuat: " . htmlspecialchars($article['title']) . "</p>";
        } else {
            echo "<p>❌ Gagal membuat artikel: " . htmlspecialchars($article['title']) . "</p>";
        }
    }
    
    echo "<hr>";
    echo "<h3>🎉 Selesai!</h3>";
    echo "<p>Artikel sample dengan gambar telah dibuat. Sekarang Anda dapat melihat hasilnya di halaman beranda.</p>";
    
} catch (PDOException $e) {
    echo "<p>❌ Error database: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>🔗 Link Navigasi:</h3>";
echo "<p><a href='public_home.php'>🏠 Lihat Halaman Beranda</a></p>";
echo "<p><a href='debug_articles_images.php'>🔍 Debug Artikel</a></p>";
echo "<p><a href='siswa_create.php'>✏️ Buat Artikel Baru</a></p>";
?>