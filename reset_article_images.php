<?php
require_once 'config.php';

echo "<h2>Reset Gambar Artikel</h2>";

try {
    // Reset semua gambar artikel yang menggunakan URL external menjadi kosong
    $stmt = $pdo->prepare("UPDATE articles SET image = '' WHERE image NOT LIKE 'uploads/%' AND image != ''");
    $result = $stmt->execute();
    $affected = $stmt->rowCount();
    
    echo "✅ Berhasil reset " . $affected . " artikel yang menggunakan gambar URL external<br>";
    
    // Tampilkan artikel yang masih punya gambar upload
    $stmt = $pdo->query("SELECT id, title, image FROM articles WHERE image LIKE 'uploads/%'");
    $upload_articles = $stmt->fetchAll();
    
    echo "<h3>Artikel dengan gambar upload (tetap dipertahankan):</h3>";
    if (empty($upload_articles)) {
        echo "<p>Tidak ada artikel dengan gambar upload</p>";
    } else {
        foreach($upload_articles as $article) {
            echo "- ID " . $article['id'] . ": " . htmlspecialchars($article['title']) . " (" . $article['image'] . ")<br>";
        }
    }
    
    echo "<br><strong>✅ Reset selesai!</strong><br>";
    echo "<p>Sekarang coba buat artikel baru dengan upload gambar dari komputer.</p>";
    echo "<p><a href='siswa_create.php'>🔗 Buat Artikel Baru</a></p>";
    echo "<p><a href='check_articles.php'>🔍 Cek Status Artikel</a></p>";
    echo "<p><a href='public_home.php'>🏠 Lihat Artikel</a></p>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>