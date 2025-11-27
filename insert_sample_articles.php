<?php
require_once 'config.php';

try {
    // Check if articles exist
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM articles WHERE status = 'published'");
    $count = $stmt->fetch()['count'];
    
    if ($count == 0) {
        echo "Tidak ada artikel published. Menambahkan artikel sample...<br><br>";
        
        // Insert sample articles
        $articles = [
            [
                'title' => 'Selamat Datang di E-Mading Sekolah',
                'content' => 'Selamat datang di platform E-Mading digital sekolah kita! Platform ini dirancang untuk menjadi tempat berbagi informasi, kreativitas, dan prestasi siswa-siswi. Mari bersama-sama membangun komunitas digital yang positif dan edukatif. Melalui platform ini, siswa dapat menulis artikel, berbagi pengalaman, dan berinteraksi dengan sesama anggota komunitas sekolah.',
                'author' => 'Admin Sekolah',
                'category' => 'informasi',
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500',
                'status' => 'published'
            ],
            [
                'title' => 'Tips Belajar Efektif di Era Digital',
                'content' => 'Di era digital ini, cara belajar telah mengalami transformasi besar. Berikut adalah beberapa tips untuk belajar lebih efektif: 1) Manfaatkan teknologi dengan bijak untuk mencari sumber belajar yang berkualitas, 2) Buat jadwal belajar yang teratur dan konsisten, 3) Gunakan metode pembelajaran yang bervariasi seperti visual, audio, dan praktek langsung, 4) Jangan lupa untuk istirahat yang cukup agar otak dapat memproses informasi dengan optimal.',
                'author' => 'Guru BK',
                'category' => 'kegiatan',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500',
                'status' => 'published'
            ],
            [
                'title' => 'Prestasi Siswa dalam Olimpiade Sains',
                'content' => 'Selamat kepada tim olimpiade sains sekolah yang berhasil meraih medali emas dalam kompetisi tingkat provinsi. Pencapaian ini merupakan hasil dari kerja keras dan dedikasi yang luar biasa. Semoga prestasi ini dapat menginspirasi siswa lainnya untuk terus berprestasi dan mengharumkan nama sekolah. Tim yang terdiri dari 5 siswa terbaik telah mempersiapkan diri selama berbulan-bulan dengan bimbingan guru-guru yang berpengalaman.',
                'author' => 'Kepala Sekolah',
                'category' => 'prestasi',
                'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=500',
                'status' => 'published'
            ]
        ];
        
        foreach($articles as $article) {
            $stmt = $pdo->prepare("INSERT INTO articles (title, content, author, category, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([
                $article['title'],
                $article['content'],
                $article['author'],
                $article['category'],
                $article['image'],
                $article['status']
            ]);
            echo "✅ Artikel ditambahkan: " . $article['title'] . "<br>";
        }
        
        echo "<br>✅ Semua artikel sample berhasil ditambahkan!<br>";
    } else {
        echo "✅ Sudah ada $count artikel published.<br>";
    }
    
    // Show all articles
    $stmt = $pdo->query("SELECT id, title, status FROM articles ORDER BY id");
    $articles = $stmt->fetchAll();
    
    echo "<br><strong>Daftar Artikel:</strong><br>";
    foreach($articles as $article) {
        $link = "read.php?id=" . $article['id'];
        echo "- <a href='$link'>ID: {$article['id']} - {$article['title']} ({$article['status']})</a><br>";
    }
    
    echo "<br><a href='public_home.php'>🏠 Kembali ke Beranda</a>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>