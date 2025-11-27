<?php
require_once 'config.php';

echo "<h2>Debug Gambar Artikel</h2>";

// Cek artikel dan path gambarnya
$stmt = $pdo->query("SELECT id, title, image, author FROM articles ORDER BY created_at DESC LIMIT 10");
$articles = $stmt->fetchAll();

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>ID</th><th>Judul</th><th>Author</th><th>Path Gambar</th><th>File Exists</th><th>Preview</th></tr>";

foreach ($articles as $article) {
    $image_path = $article['image'];
    $file_exists = 'N/A';
    
    if (!empty($image_path)) {
        if (strpos($image_path, 'http') === 0) {
            $file_exists = 'URL External';
        } else {
            $file_exists = file_exists($image_path) ? 'YES' : 'NO';
        }
    }
    
    echo "<tr>";
    echo "<td>" . $article['id'] . "</td>";
    echo "<td>" . htmlspecialchars($article['title']) . "</td>";
    echo "<td>" . htmlspecialchars($article['author']) . "</td>";
    echo "<td>" . htmlspecialchars($image_path) . "</td>";
    echo "<td>" . $file_exists . "</td>";
    echo "<td>";
    if (!empty($image_path)) {
        echo "<img src='" . $image_path . "' style='width: 100px; height: 60px; object-fit: cover;' onerror='this.style.display=\"none\"'>";
    }
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

// Cek folder uploads
echo "<br><h3>Folder Uploads:</h3>";
$upload_dir = 'uploads/';
if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    echo "Files in uploads folder:<br>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "- " . $file . "<br>";
        }
    }
} else {
    echo "Folder uploads tidak ada!";
}
?>