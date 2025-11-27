<?php
require_once 'config.php';

echo "<h2>Debug Artikel dan Gambar</h2>";

try {
    // Ambil semua artikel
    $stmt = $pdo->query("SELECT id, title, author, image, created_at FROM articles ORDER BY created_at DESC LIMIT 10");
    $articles = $stmt->fetchAll();
    
    echo "<h3>10 Artikel Terbaru:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Judul</th><th>Author</th><th>Gambar</th><th>Tanggal</th></tr>";
    
    foreach($articles as $article) {
        echo "<tr>";
        echo "<td>" . $article['id'] . "</td>";
        echo "<td>" . htmlspecialchars(substr($article['title'], 0, 30)) . "...</td>";
        echo "<td>" . htmlspecialchars($article['author']) . "</td>";
        echo "<td>";
        if (!empty($article['image'])) {
            if (strpos($article['image'], 'uploads/') === 0) {
                echo "<span style='color: green;'>FILE UPLOAD: " . $article['image'] . "</span>";
            } else {
                echo "<span style='color: blue;'>URL: " . substr($article['image'], 0, 50) . "...</span>";
            }
        } else {
            echo "<span style='color: red;'>KOSONG</span>";
        }
        echo "</td>";
        echo "<td>" . date('d M Y H:i', strtotime($article['created_at'])) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Cek file di folder uploads
    echo "<h3>File di Folder Uploads:</h3>";
    $upload_dir = 'uploads/';
    if (is_dir($upload_dir)) {
        $files = scandir($upload_dir);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..' && $file != '.htaccess') {
                echo "<div style='margin: 10px 0; padding: 10px; border: 1px solid #ddd;'>";
                echo "<strong>File:</strong> " . $file . "<br>";
                echo "<strong>Size:</strong> " . filesize($upload_dir . $file) . " bytes<br>";
                if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif'])) {
                    echo "<img src='" . $upload_dir . $file . "' style='max-width: 200px; max-height: 150px; object-fit: cover; border: 1px solid #ccc;'><br>";
                }
                echo "</div>";
            }
        }
        if (count($files) <= 3) {
            echo "<p style='color: #666;'>Tidak ada file gambar yang diupload</p>";
        }
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<p><a href="siswa_create.php">← Test Upload Artikel</a></p>
<p><a href="public_home.php">← Lihat Artikel</a></p>