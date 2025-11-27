<?php
require_once 'config.php';

echo "<h2>Perbaikan Gambar Artikel</h2>";

try {
    // Update artikel yang judulnya "Badminton" dan "Basket" untuk set image kosong
    $stmt = $pdo->prepare("UPDATE articles SET image = '' WHERE title IN ('Badminton', 'Basket')");
    $result = $stmt->execute();
    
    echo "✅ Artikel Badminton dan Basket direset gambarnya<br>";
    
    // Tampilkan status artikel
    $stmt = $pdo->query("SELECT id, title, image, status FROM articles ORDER BY created_at DESC LIMIT 10");
    $articles = $stmt->fetchAll();
    
    echo "<h3>Status Artikel:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Judul</th><th>Status</th><th>Gambar</th></tr>";
    
    foreach($articles as $article) {
        echo "<tr>";
        echo "<td>" . $article['id'] . "</td>";
        echo "<td>" . htmlspecialchars($article['title']) . "</td>";
        echo "<td>" . $article['status'] . "</td>";
        echo "<td>";
        if (empty($article['image']) || trim($article['image']) === '') {
            echo "<span style='color: red;'>KOSONG - akan pakai random</span>";
        } else {
            echo "<span style='color: green;'>" . $article['image'] . "</span>";
        }
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<br><p><a href='public_home.php'>🏠 Lihat Hasil</a></p>";
    
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>